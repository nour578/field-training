<?php

namespace App\Models;

use App\Core\Model;

class SupervisorAssignment extends Model
{
    protected string $table = 'training_assignments'; // أو جدول الربط لديك

    // جلب الطلاب مع المشرف المرتبط بهم
    public function getAllAssignments(): array
    {
        $sql = "SELECT s.student_id, s.full_name as student_name, s.specialization,
                       sup.supervisor_id, sup.full_name as supervisor_name,
                       ta.assignment_id
                FROM students s
                LEFT JOIN training_assignments ta ON s.student_id = ta.student_id
                LEFT JOIN supervisors sup ON ta.supervisor_id = sup.supervisor_id
                ORDER BY s.student_id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // تعيين مشرف لطالب
    public function assignSupervisor(int $studentId, int $supervisorId): bool
    {
        // التحقق مما إذا كان الطالب له تعيين سابق
        $check = $this->db->prepare("SELECT assignment_id FROM training_assignments WHERE student_id = :student_id");
        $check->execute([':student_id' => $studentId]);
        $exists = $check->fetch();

        if ($exists) {
            $sql = "UPDATE training_assignments SET supervisor_id = :supervisor_id WHERE student_id = :student_id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':supervisor_id' => $supervisorId, ':student_id' => $studentId]);
        } else {
            $sql = "INSERT INTO training_assignments (student_id, supervisor_id) VALUES (:student_id, :supervisor_id)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':student_id' => $studentId, ':supervisor_id' => $supervisorId]);
        }
    }
}