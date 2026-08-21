<?php
// app/Models/TrainingSystemModel.php

class TrainingSystemModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    // إحصائيات لوحة التحكم
    public function getDashboardStats() {
        return [
            'students' => $this->db->query("SELECT COUNT(*) FROM students")->fetchColumn(),
            'companies' => $this->db->query("SELECT COUNT(*) FROM companies")->fetchColumn(),
            'opportunities' => $this->db->query("SELECT COUNT(*) FROM training_opportunities")->fetchColumn(),
            'requests' => $this->db->query("SELECT COUNT(*) FROM training_requests")->fetchColumn()
        ];
    }

    // إدارة الطلاب والقبول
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

    // عمليات التسجيل والطلبات
    public function getTrainingRequests() {
        $stmt = $this->db->prepare("
            SELECT tr.*, s.university_id, u.full_name as student_name, c.company_name 
            FROM training_requests tr
            JOIN students s ON tr.student_id = s.student_id
            JOIN users u ON s.user_id = u.user_id
            JOIN companies c ON tr.company_id = c.company_id
            ORDER BY tr.request_id DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // السجلات الأكاديمية والدرجات
    public function getAcademicRecords() {
        $stmt = $this->db->prepare("
            SELECT ar.*, s.university_id, u.full_name as student_name 
            FROM academic_records ar
            JOIN students s ON ar.student_id = s.student_id
            JOIN users u ON s.user_id = u.user_id
            ORDER BY ar.record_id DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>