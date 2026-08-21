<?php

namespace App\Models;

use App\Core\Model;

class AttendanceLog extends Model
{
    protected string $table = 'attendance_logs';
    protected string $primaryKey = 'log_id';

    public function getStudentAttendance(int $assignmentId): array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE assignment_id = :assignment_id ORDER BY attendance_date DESC");
        $stmt->execute(['assignment_id' => $assignmentId]);
        return $stmt->fetchAll();
    }
}