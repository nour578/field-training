<?php
// app/Models/StudentModel.php

class StudentModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAllStudents() {
        $stmt = $this->db->prepare("
            SELECT s.*, u.full_name, u.email, u.phone 
            FROM students s 
            JOIN users u ON s.user_id = u.user_id
            ORDER BY s.student_id DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>