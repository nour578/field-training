<?php

namespace App\Models;

use App\Core\Model;

class Task extends Model
{
    protected string $table = 'tasks';
    protected string $primaryKey = 'task_id';

    /**
     * جلب مهام طالب محدد مرتبة من الأحدث.
     */
    public function getByStudentId(int $studentId): array
    {
        if ($studentId <= 0) {
            return [];
        }

        $stmt = $this->db->prepare("
            SELECT *
            FROM {$this->table}
            WHERE student_id = :student_id
            ORDER BY
                CASE status
                    WHEN 'pending' THEN 1
                    WHEN 'in_progress' THEN 2
                    WHEN 'completed' THEN 3
                    ELSE 4
                END,
                due_date IS NULL, due_date ASC,
                created_at DESC
        ");
        $stmt->execute(['student_id' => $studentId]);
        return $stmt->fetchAll() ?: [];
    }

    /**
     * تحديث حالة مهمة يملكها الطالب فقط.
     */
    public function updateStatusForStudent(int $taskId, int $studentId, string $status): bool
    {
        $allowed = ['pending', 'in_progress', 'completed'];
        if (!in_array($status, $allowed, true) || $taskId <= 0 || $studentId <= 0) {
            return false;
        }

        $stmt = $this->db->prepare("
            UPDATE {$this->table}
            SET status = :status
            WHERE task_id = :task_id AND student_id = :student_id
        ");

        return $stmt->execute([
            'status'     => $status,
            'task_id'    => $taskId,
            'student_id' => $studentId,
        ]);
    }
}
