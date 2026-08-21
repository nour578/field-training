<?php

namespace App\Models;

use App\Core\Model;

class Student extends Model
{
    protected string $table = 'students';

    public function getPendingStudents(): array
    {
        try {
            $sql = "SELECT s.*, u.full_name, u.email 
                    FROM {$this->table} s 
                    JOIN users u ON s.user_id = u.id 
                    WHERE s.status = 'pending' OR s.status = 'inactive'";
            return $this->db->query($sql)->fetchAll();
        } catch (\Exception $e) {
            return [];
        }
    }

public function getAllStudents()
{
    $sql = "SELECT 
                students.*, 
                COALESCE(users.full_name, users.name, students.name, 'طالب') AS name, 
                users.email, 
                users.phone, 
                COALESCE(users.status, students.status, 'pending') AS status,
                COALESCE(students.academic_number, students.university_number, students.academic_id, '-') AS academic_id,
                COALESCE(students.company_name, students.training_place, 'غير محدد') AS company_name,
                COALESCE(students.major, 'نظم معلومات إدارية') AS major
            FROM students 
            LEFT JOIN users ON students.user_id = users.id";
            
    return $this->db->query($sql)->fetchAll(\PDO::FETCH_ASSOC);
}
}