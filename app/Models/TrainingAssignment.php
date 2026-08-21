<?php

namespace App\Models;

use App\Core\Model;

class TrainingAssignment extends Model
{
    protected string $table = 'training_assignments';
    protected string $primaryKey = 'assignment_id';

    /**
     * جلب التكليف الفعال/المعتمد للطالب باستخدام user_id الخاص به
     */
    public function getActiveAssignment(int $studentUserId): ?array
    {
        // تم دعم حالتي 'active' و 'approved' لضمان مطابقة النظام
        $sql = "SELECT 
                    a.*, 
                    COALESCE(c.name, c.company_name) as company_name, 
                    u_sup.full_name as supervisor_name 
                FROM {$this->table} a
                JOIN students s ON (a.student_id = s.student_id OR a.student_id = s.id)
                LEFT JOIN companies c ON (a.company_id = c.company_id OR a.company_id = c.id)
                LEFT JOIN supervisors sup ON a.supervisor_id = sup.supervisor_id
                LEFT JOIN users u_sup ON sup.user_id = u_sup.user_id
                WHERE s.user_id = :student_user_id 
                  AND (a.status = 'active' OR a.status = 'approved') 
                ORDER BY a.assignment_id DESC
                LIMIT 1";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['student_user_id' => $studentUserId]);
            $result = $stmt->fetch();

            return $result ?: null;
        } catch (\PDOException $e) {
            return null;
        }
    }

    /**
     * جلب جميع التكاليف الخاصة بطالب معين (سواء كانت معلقة، معتمدة، أو منتهية)
     */
    public function getStudentAssignments(int $studentId): array
    {
        $sql = "SELECT a.*, COALESCE(c.name, c.company_name) as company_name
                FROM {$this->table} a
                LEFT JOIN companies c ON (a.company_id = c.company_id OR a.company_id = c.id)
                WHERE a.student_id = :student_id
                ORDER BY a.assignment_id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['student_id' => $studentId]);
        return $stmt->fetchAll();
    }

    /**
     * إنشاء أو تحديث التكليف عند قبول طلب الطالب
     */
    public function assignStudent(int $studentId, int $companyId, ?int $supervisorId = null, string $status = 'approved'): bool
    {
        // التحقق مما إذا كان هناك تكليف سابق لتحديثه أو إنشاء جديد
        $chk = $this->db->prepare("SELECT assignment_id FROM {$this->table} WHERE student_id = :st_id AND company_id = :comp_id");
        $chk->execute(['st_id' => $studentId, 'comp_id' => $companyId]);
        $exists = $chk->fetch();

        if ($exists) {
            $sql = "UPDATE {$this->table} SET status = :status, supervisor_id = :sup_id WHERE assignment_id = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                'status' => $status,
                'sup_id' => $supervisorId,
                'id'     => $exists['assignment_id']
            ]);
        } else {
            $sql = "INSERT INTO {$this->table} (student_id, company_id, supervisor_id, status) VALUES (:st_id, :comp_id, :sup_id, :status)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                'st_id'   => $studentId,
                'comp_id' => $companyId,
                'sup_id'  => $supervisorId,
                'status'  => $status
            ]);
        }
    }
}