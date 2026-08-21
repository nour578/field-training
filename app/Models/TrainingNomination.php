<?php

namespace App\Models;

use App\Core\Model;

class TrainingNomination extends Model
{
    protected string $table = 'training_nominations';
    protected string $primaryKey = 'nomination_id';

    public function getNominationByStudent(int $studentUserId, int $semesterId): ?array
    {
        $sql = "SELECT n.*, o.title as opportunity_title, c.company_name 
                FROM {$this->table} n
                JOIN training_opportunities o ON n.opportunity_id = o.opportunity_id
                JOIN companies c ON o.company_id = c.company_id
                WHERE n.student_user_id = :student_id AND n.semester_id = :semester_id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['student_id' => $studentUserId, 'semester_id' => $semesterId]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
}