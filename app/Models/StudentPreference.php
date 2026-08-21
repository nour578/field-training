<?php

namespace App\Models;

use App\Core\Model;

class StudentPreference extends Model
{
    protected string $table = 'student_preferences';
    protected string $primaryKey = 'preference_id';

    public function getStudentPreferences(int $studentUserId, int $semesterId): array
    {
        $sql = "SELECT p.*, o.title, c.company_name 
                FROM {$this->table} p
                JOIN training_opportunities o ON p.opportunity_id = o.opportunity_id
                JOIN companies c ON o.company_id = c.company_id
                WHERE p.student_user_id = :student_id AND p.semester_id = :semester_id
                ORDER BY p.priority_order ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['student_id' => $studentUserId, 'semester_id' => $semesterId]);
        return $stmt->fetchAll();
    }
}