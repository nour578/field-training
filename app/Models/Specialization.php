<?php

namespace App\Models;

use App\Core\Model;

class Specialization extends Model
{
    protected string $table = 'specializations';
    protected string $primaryKey = 'specialization_id';

    public function getByDepartment(int $departmentId): array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE department_id = :dept_id AND status = 'active'");
        $stmt->execute(['dept_id' => $departmentId]);
        return $stmt->fetchAll();
    }
}