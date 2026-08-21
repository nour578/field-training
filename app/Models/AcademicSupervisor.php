<?php

namespace App\Models;

use App\Core\Model;

class AcademicSupervisor extends Model
{
    protected string $table = 'supervisors';
    protected string $primaryKey = 'supervisor_id';

    public function findByUserId(?int $userId): ?array
    {
        if (!$userId) {
            return null;
        }

        // تم التعديل إلى u.user_id ليناسب هيكلية جدول users لديكِ
        $sql = "SELECT sup.*, u.* 
                FROM {$this->table} sup
                JOIN users u ON sup.user_id = u.user_id
                WHERE sup.user_id = :user_id 
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $userId]);
        $result = $stmt->fetch();

        if ($result) {
            $result['full_name'] = $this->extractFullName($result);
        }

        return $result ?: null;
    }

    public function getAllWithDetails(): array
    {
        $sql = "SELECT sup.*, u.* 
                FROM {$this->table} sup
                JOIN users u ON sup.user_id = u.user_id
                ORDER BY sup.id ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $results = $stmt->fetchAll();

        foreach ($results as &$row) {
            $row['full_name'] = $this->extractFullName($row);
        }

        return $results;
    }

    /**
     * دالة مساعدة لاستخراج اسم المستخدم مهما كانت تسمية حقوله
     */
    private function extractFullName(array $row): string
    {
        if (!empty($row['name'])) {
            return $row['name'];
        }
        if (!empty($row['full_name'])) {
            return $row['full_name'];
        }
        if (!empty($row['username'])) {
            return $row['username'];
        }

        $firstName = $row['first_name'] ?? $row['fname'] ?? '';
        $lastName  = $row['last_name']  ?? $row['lname'] ?? '';
        $combined  = trim($firstName . ' ' . $lastName);

        return !empty($combined) ? $combined : 'مشرف أكاديمي';
    }
}