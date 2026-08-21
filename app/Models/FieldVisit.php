<?php

namespace App\Models;

use App\Core\Model;

class FieldVisit extends Model
{
    protected string $table = 'field_visits';
    protected string $primaryKey = 'visit_id';

    public function getVisitsByAssignment(int $assignmentId): array
    {
        $sql = "SELECT fv.*, u.full_name as supervisor_name 
                FROM {$this->table} fv
                JOIN users u ON fv.supervisor_user_id = u.user_id
                WHERE fv.assignment_id = :assignment_id
                ORDER BY fv.visit_date DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['assignment_id' => $assignmentId]);
        return $stmt->fetchAll();
    }
}