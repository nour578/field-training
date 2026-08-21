<?php

namespace App\Models;

use App\Core\Model;

class Company extends Model
{
    protected string $table = 'companies';

    // 1. جلب الشركات النشطة مرتبة أبجدياً
    public function getActiveCompanies(): array
    {
        $stmt = $this->db->prepare("SELECT * FROM companies WHERE status = 'active' ORDER BY company_name ASC");
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC) ?: [];
    }

    // 2. إنشاء شركة جديدة
    public function createCompany(array $data): bool
    {
        return $this->create($data);
    }

    // 3. تحديث بيانات الشركة عبر company_id
    public function updateCompany(int $id, array $data): bool
    {
        $fields = [];
        $params = [':id' => $id];

        foreach ($data as $key => $value) {
            $fields[] = "`$key` = :$key";
            $params[":$key"] = $value;
        }

        $sql = "UPDATE `companies` SET " . implode(', ', $fields) . " WHERE `company_id` = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    // 4. حذف الشركة عبر company_id
    public function deleteCompany(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM `companies` WHERE `company_id` = :id");
        return $stmt->execute([':id' => $id]);
    }

    // 5. جلب كافة الشركات بترتيب المفتاح الرئيسي الصحيح company_id
    public function findAll(): array
    {
        $stmt = $this->db->prepare("SELECT * FROM companies ORDER BY company_id DESC");
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC) ?: [];
    }

    // 6. جلب الشركات النشطة (متوافق مع استدعاء الـ Controller)
    public function getAllActive(): array
    {
        $stmt = $this->db->prepare("SELECT * FROM companies WHERE status = 'active' ORDER BY company_name ASC");
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC) ?: [];
    }

    // 7. جلب طلبات اعتماد جهة التدريب الخاصة بطالب معين
    public function getRequestsByStudentId(int $studentId): array
    {
        $stmt = $this->db->prepare("SELECT * FROM training_requests WHERE student_id = :student_id ORDER BY request_id DESC");
        $stmt->execute([':student_id' => $studentId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC) ?: [];
    }

    // 8. إنشاء طلب اعتماد جهة تدريب جديدة
    public function createTrainingRequest($data)
    {
        $opportunityId = !empty($data['opportunity_id']) ? $data['opportunity_id'] : 0;

        $sql = "INSERT INTO training_requests (student_id, company_id, opportunity_id, status, application_date, notes, created_at) 
                VALUES (:student_id, :company_id, :opportunity_id, :status, CURDATE(), :notes, NOW())";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'student_id'     => $data['student_id'] ?? null,
            'company_id'     => $data['company_id'] ?? null,
            'opportunity_id' => $opportunityId,
            'status'         => $data['status'] ?? 'pending',
            'notes'          => $data['notes'] ?? ''
        ]);
    }
}