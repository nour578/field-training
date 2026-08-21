<?php

namespace App\Models;

use App\Core\Model;
use PDO;
use PDOException;

class Message extends Model
{
    protected string $table = 'messages';
    protected string $primaryKey = 'message_id';

    private bool $schemaReady = false;

    /**
     * يضمن وجود جدول الرسائل وعمود is_read.
     */
    public function ensureSchema(): void
    {
        if ($this->schemaReady) {
            return;
        }

        $this->db->exec("
            CREATE TABLE IF NOT EXISTS messages (
                message_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                sender_id INT UNSIGNED NOT NULL,
                receiver_id INT UNSIGNED NOT NULL,
                message TEXT NOT NULL,
                is_read TINYINT(1) NOT NULL DEFAULT 0,
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_messages_receiver (receiver_id),
                INDEX idx_messages_sender (sender_id),
                INDEX idx_messages_created (created_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        // جداول قديمة بلا is_read
        try {
            $col = $this->db->query("SHOW COLUMNS FROM messages LIKE 'is_read'")->fetch();
            if (!$col) {
                $this->db->exec("ALTER TABLE messages ADD COLUMN is_read TINYINT(1) NOT NULL DEFAULT 0 AFTER message");
            }
        } catch (PDOException $e) {
            // تجاهل إن تعذر التعديل؛ القراءة ستعمل بدون وسم المقروء
        }

        // جداول قديمة تستخدم id بدل message_id
        try {
            $pk = $this->db->query("SHOW COLUMNS FROM messages LIKE 'message_id'")->fetch();
            if (!$pk) {
                $idCol = $this->db->query("SHOW COLUMNS FROM messages LIKE 'id'")->fetch();
                if ($idCol) {
                    $this->primaryKey = 'id';
                }
            }
        } catch (PDOException $e) {
        }

        $this->schemaReady = true;
    }

    private function pkColumn(): string
    {
        $this->ensureSchema();
        try {
            $pk = $this->db->query("SHOW COLUMNS FROM messages LIKE 'message_id'")->fetch();
            if ($pk) {
                return 'message_id';
            }
        } catch (PDOException $e) {
        }
        return 'id';
    }

    private function hasIsRead(): bool
    {
        $this->ensureSchema();
        try {
            return (bool) $this->db->query("SHOW COLUMNS FROM messages LIKE 'is_read'")->fetch();
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * إرسال رسالة من مستخدم إلى آخر.
     */
    public function send(int $senderId, int $receiverId, string $content): int
    {
        $this->ensureSchema();
        $content = trim($content);
        if ($senderId <= 0 || $receiverId <= 0 || $content === '') {
            return 0;
        }

        $stmt = $this->db->prepare("
            INSERT INTO messages (sender_id, receiver_id, message, created_at)
            VALUES (:sender_id, :receiver_id, :message, NOW())
        ");
        $stmt->execute([
            'sender_id'   => $senderId,
            'receiver_id' => $receiverId,
            'message'     => $content,
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * صندوق وارد الطالب (receiver_id = users.user_id).
     */
    public function getInboxForUser(int $userId, int $limit = 100): array
    {
        $this->ensureSchema();
        if ($userId <= 0) {
            return [];
        }

        $pk = $this->pkColumn();
        $isReadSelect = $this->hasIsRead() ? 'm.is_read' : '0 AS is_read';

        $stmt = $this->db->prepare("
            SELECT
                m.{$pk} AS message_id,
                m.sender_id,
                m.receiver_id,
                m.message,
                {$isReadSelect},
                m.created_at,
                COALESCE(c.company_name, su.full_name, 'المؤسسة') AS sender_name,
                su.full_name AS sender_user_name
            FROM messages m
            LEFT JOIN users su ON su.user_id = m.sender_id
            LEFT JOIN companies c ON c.user_id = m.sender_id
            WHERE m.receiver_id = :uid
            ORDER BY m.created_at DESC
            LIMIT :lim
        ");
        $stmt->bindValue('uid', $userId, PDO::PARAM_INT);
        $stmt->bindValue('lim', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    /**
     * رسالة واحدة للمستلم فقط (حماية النطاق).
     */
    public function findForReceiver(int $messageId, int $receiverUserId): ?array
    {
        $this->ensureSchema();
        if ($messageId <= 0 || $receiverUserId <= 0) {
            return null;
        }

        $pk = $this->pkColumn();
        $isReadSelect = $this->hasIsRead() ? 'm.is_read' : '0 AS is_read';

        $stmt = $this->db->prepare("
            SELECT
                m.{$pk} AS message_id,
                m.sender_id,
                m.receiver_id,
                m.message,
                {$isReadSelect},
                m.created_at,
                COALESCE(c.company_name, su.full_name, 'المؤسسة') AS sender_name,
                su.full_name AS sender_user_name
            FROM messages m
            LEFT JOIN users su ON su.user_id = m.sender_id
            LEFT JOIN companies c ON c.user_id = m.sender_id
            WHERE m.{$pk} = :mid AND m.receiver_id = :uid
            LIMIT 1
        ");
        $stmt->execute(['mid' => $messageId, 'uid' => $receiverUserId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    /**
     * تعليم رسالة كمقروءة للمستلم فقط.
     */
    public function markAsRead(int $messageId, int $receiverUserId): bool
    {
        $this->ensureSchema();
        if (!$this->hasIsRead() || $messageId <= 0 || $receiverUserId <= 0) {
            return false;
        }

        $pk = $this->pkColumn();
        $stmt = $this->db->prepare("
            UPDATE messages
            SET is_read = 1
            WHERE {$pk} = :mid AND receiver_id = :uid
        ");

        return $stmt->execute(['mid' => $messageId, 'uid' => $receiverUserId]);
    }

    /**
     * رسائل المؤسسة (مرسلة أو مستلمة من حساب المؤسسة).
     */
    public function getForInstitutionUser(int $userId, int $limit = 50): array
    {
        $this->ensureSchema();
        if ($userId <= 0) {
            return [];
        }

        $pk = $this->pkColumn();
        $isReadSelect = $this->hasIsRead() ? 'm.is_read' : '0 AS is_read';

        $stmt = $this->db->prepare("
            SELECT
                m.{$pk} AS message_id,
                m.sender_id,
                m.receiver_id,
                m.message,
                {$isReadSelect},
                m.created_at,
                CASE
                    WHEN m.sender_id = :uid1 THEN 'sent'
                    ELSE 'received'
                END AS direction,
                CASE
                    WHEN m.sender_id = :uid2 THEN COALESCE(ru.full_name, 'طالب')
                    ELSE COALESCE(su.full_name, 'مستخدم')
                END AS other_party_name
            FROM messages m
            LEFT JOIN users su ON su.user_id = m.sender_id
            LEFT JOIN users ru ON ru.user_id = m.receiver_id
            WHERE m.sender_id = :uid3 OR m.receiver_id = :uid4
            ORDER BY m.created_at DESC
            LIMIT :lim
        ");
        $stmt->bindValue('uid1', $userId, PDO::PARAM_INT);
        $stmt->bindValue('uid2', $userId, PDO::PARAM_INT);
        $stmt->bindValue('uid3', $userId, PDO::PARAM_INT);
        $stmt->bindValue('uid4', $userId, PDO::PARAM_INT);
        $stmt->bindValue('lim', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function countUnreadForUser(int $userId): int
    {
        $this->ensureSchema();
        if ($userId <= 0 || !$this->hasIsRead()) {
            return 0;
        }

        $stmt = $this->db->prepare("
            SELECT COUNT(*) FROM messages
            WHERE receiver_id = :uid AND is_read = 0
        ");
        $stmt->execute(['uid' => $userId]);

        return (int) $stmt->fetchColumn();
    }
}
