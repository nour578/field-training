<?php

namespace App\Models;

use App\Core\Model;

class Department extends Model
{
    protected string $table = 'departments';
    protected string $primaryKey = 'department_id';

    public function getActiveDepartments(): array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE status = 'active' ORDER BY department_name ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}