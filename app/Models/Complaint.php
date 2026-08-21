<?php

namespace App\Models;

use App\Core\Model;

class Complaint extends Model
{
    protected string $table = 'complaints';
    protected string $primaryKey = 'complaint_id';

    public function getStudentComplaints(int $studentUserId): array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE student_user_id = :user_id ORDER BY created_at DESC");
        $stmt->execute(['user_id' => $studentUserId]);
        return $stmt->fetchAll();
    }
}