<?php

namespace App\Models;

use App\Core\Model;

class AcademicEvaluation extends Model
{
    protected string $table = 'academic_evaluations';
    protected string $primaryKey = 'evaluation_id';

    public function getByAssignment(int $assignmentId): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE assignment_id = :assignment_id LIMIT 1");
        $stmt->execute(['assignment_id' => $assignmentId]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
}