<?php

namespace App\Models;

use App\Core\Model;
use PDO;
use PDOException;

class Opportunity extends Model
{
    protected string $table = 'training_opportunities';

    public function getAllOpportunitiesWithCompany(): array
    {
        $sql = "
            SELECT
                o.*,
                c.company_name,
                c.user_id AS company_user_id
            FROM training_opportunities o
            LEFT JOIN companies c
                ON c.company_id = o.company_id
            ORDER BY o.created_at DESC, o.opportunity_id DESC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createOpportunity(array $data): bool
    {
        $companyId = (int)($data['company_id'] ?? 0);
        $title = trim((string)($data['title'] ?? ''));
        $specialization = trim((string)($data['specialization'] ?? ''));
        $slots = max(1, (int)($data['slots'] ?? 1));

        $status = (string)($data['status'] ?? 'open');
        if (!in_array($status, ['open', 'closed', 'pending'], true)) {
            $status = 'open';
        }

        if ($companyId <= 0 || $title === '') {
            return false;
        }

        try {
            $this->db->beginTransaction();

            // لا نحفظ فرصة إلا على سجل شركة مرتبط فعلياً بحساب مؤسسة.
            $companyStmt = $this->db->prepare("
                SELECT c.company_id
                FROM companies c
                INNER JOIN users u
                    ON u.user_id = c.user_id
                WHERE c.company_id = :company_id
                  AND c.user_id IS NOT NULL
                  AND c.user_id <> 0
                  AND c.status = 'active'
                  AND u.role = 'institution'
                  AND u.status = 'active'
                LIMIT 1
                FOR UPDATE
            ");

            $companyStmt->execute([
                ':company_id' => $companyId
            ]);

            if (!$companyStmt->fetchColumn()) {
                $this->db->rollBack();
                return false;
            }

            $stmt = $this->db->prepare("
                INSERT INTO training_opportunities
                (
                    company_id,
                    specialization,
                    slots,
                    title,
                    seats,
                    status,
                    created_at
                )
                VALUES
                (
                    :company_id,
                    :specialization,
                    :slots,
                    :title,
                    :seats,
                    :status,
                    NOW()
                )
            ");

            $success = $stmt->execute([
                ':company_id'     => $companyId,
                ':specialization' => $specialization !== '' ? $specialization : null,
                ':slots'          => $slots,
                ':title'          => $title,
                ':seats'          => $slots,
                ':status'         => $status
            ]);

            if (!$success) {
                $this->db->rollBack();
                return false;
            }

            $this->db->commit();
            return true;

        } catch (PDOException $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            return false;
        }
    }

    public function updateOpportunity(int $id, array $data): bool
    {
        if ($id <= 0) {
            return false;
        }

        $allowedFields = [
            'company_id',
            'specialization',
            'slots',
            'title',
            'description',
            'seats',
            'department',
            'status'
        ];

        $fields = [];
        $params = [':id' => $id];

        foreach ($data as $key => $value) {
            if (!in_array($key, $allowedFields, true)) {
                continue;
            }

            if ($key === 'company_id') {
                $value = (int)$value;
                if ($value <= 0) {
                    return false;
                }
            }

            if ($key === 'slots' || $key === 'seats') {
                $value = max(1, (int)$value);
            }

            if ($key === 'status') {
                $value = (string)$value;
                if (!in_array($value, ['open', 'closed', 'pending'], true)) {
                    $value = 'open';
                }
            }

            $fields[] = "`{$key}` = :{$key}";
            $params[":{$key}"] = $value;
        }

        if (empty($fields)) {
            return false;
        }

        if (isset($data['company_id'])) {
            $companyStmt = $this->db->prepare("
                SELECT c.company_id
                FROM companies c
                INNER JOIN users u
                    ON u.user_id = c.user_id
                WHERE c.company_id = :company_id
                  AND c.user_id IS NOT NULL
                  AND c.user_id <> 0
                  AND c.status = 'active'
                  AND u.role = 'institution'
                  AND u.status = 'active'
                LIMIT 1
            ");

            $companyStmt->execute([
                ':company_id' => (int)$data['company_id']
            ]);

            if (!$companyStmt->fetchColumn()) {
                return false;
            }
        }

        $sql = "
            UPDATE training_opportunities
            SET " . implode(', ', $fields) . "
            WHERE opportunity_id = :id
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute($params);
    }

    public function deleteOpportunity(int $id): bool
    {
        if ($id <= 0) {
            return false;
        }

        $stmt = $this->db->prepare("
            DELETE FROM training_opportunities
            WHERE opportunity_id = :id
        ");

        return $stmt->execute([
            ':id' => $id
        ]);
    }
}