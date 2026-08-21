<?php

namespace App\Models;

use App\Core\Model;

class EvaluationRubric extends Model
{
    protected string $table = 'evaluation_rubrics';
    protected string $primaryKey = 'rubric_id';

    public function getActiveRubricsByType(string $type): array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE rubric_type = :type AND is_active = 1 ORDER BY display_order ASC");
        $stmt->execute(['type' => $type]);
        return $stmt->fetchAll();
    }
}