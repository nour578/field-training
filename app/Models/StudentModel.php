<?php

class StudentModel {
    private $db;

    public function __construct($databaseConnection) {
        $this->db = $databaseConnection;
    }

    // جلب بيانات الطالب الحالية وعلاقته بالمشرف الأكاديمي والشركة
    public function getStudentByUserId($userId) {
        $sql = "SELECT s.*, u.name AS student_name, u.email AS student_email, u.phone AS student_phone,
                       sup.name AS supervisor_name, sup.email AS supervisor_email, sup.phone AS supervisor_phone
                FROM students s
                JOIN users u ON s.user_id = u.id
                LEFT JOIN users sup ON s.supervisor_id = sup.id
                WHERE s.user_id = ?";
        return $this->db->fetch($sql, [$userId]);
    }

    // جلب الإحصائيات الخاصة بلواجهة الرئيسية للطالب
    public function getStudentDashboardStats($studentId) {
        $reportsCount = $this->db->fetch("SELECT COUNT(*) as total FROM reports WHERE student_id = ?", [$studentId])['total'] ?? 0;
        $approvedReports = $this->db->fetch("SELECT COUNT(*) as total FROM reports WHERE student_id = ? AND status = 'reviewed'", [$studentId])['total'] ?? 0;
        $latestRequest = $this->db->fetch("SELECT status, company_name FROM training_requests WHERE student_id = ? ORDER BY id DESC LIMIT 1", [$studentId]);

        return [
            'reports_count'    => $reportsCount,
            'approved_reports' => $approvedReports,
            'request_status'   => $latestRequest['status'] ?? 'pending',
            'company_name'     => $latestRequest['company_name'] ?? 'غير محددة'
        ];
    }

    // 📩 إضافة طلب تدريب جديد (ليظهر في صفحة الطلبات عند المشرف)
    public function submitTrainingRequest($data) {
        $sql = "INSERT INTO training_requests (student_id, supervisor_id, company_name, company_address, company_supervisor_name, company_supervisor_phone, company_supervisor_email, request_file, status, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())";
        return $this->db->execute($sql, [
            $data['student_id'],
            $data['supervisor_id'],
            $data['company_name'],
            $data['company_address'],
            $data['company_supervisor_name'],
            $data['company_supervisor_phone'],
            $data['company_supervisor_email'],
            $data['request_file']
        ]);
    }

    // جلب سجل طلبات التدريب الخاصة بالطالب
    public function getStudentRequests($studentId) {
        $sql = "SELECT * FROM training_requests WHERE student_id = ? ORDER BY id DESC";
        return $this->db->fetchAll($sql, [$studentId]);
    }

    // 📄 تقديم تقرير جديد (ليظهر في صفحة التقارير عند المشرف)
    public function storeReport($data) {
        $sql = "INSERT INTO reports (student_id, supervisor_id, week_number, title, description, file_path, status, created_at)
                VALUES (?, ?, ?, ?, ?, ?, 'submitted', NOW())";
        return $this->db->execute($sql, [
            $data['student_id'],
            $data['supervisor_id'],
            $data['week_number'],
            $data['title'],
            $data['description'],
            $data['file_path']
        ]);
    }

    // جلب التقارير المسلمة وملاحظات المشرف عليها
    public function getStudentReports($studentId) {
        $sql = "SELECT * FROM reports WHERE student_id = ? ORDER BY week_number DESC";
        return $this->db->fetchAll($sql, [$studentId]);
    }

    // 🔔 جلب إشعارات الطالب
    public function getNotifications($userId) {
        $sql = "SELECT * FROM notifications WHERE user_id = ? ORDER BY id DESC LIMIT 20";
        return $this->db->fetchAll($sql, [$userId]);
    }

    // ⏱️ تسجيل أو تحديث حضور الطالب اليومي (ليظهر مباشرة عند المشرف)
    public function storeAttendance($data) {
        $sql = "INSERT INTO attendance (student_id, week_number, institution_id, attendance_date, check_in, status, notes, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
                ON DUPLICATE KEY UPDATE 
                    status = VALUES(status),
                    check_in = VALUES(check_in),
                    institution_id = VALUES(institution_id)";
        
        return $this->db->execute($sql, [
            $data['student_id'],
            $data['week_number'] ?? 1,
            $data['institution_id'] ?? 1,
            $data['attendance_date'] ?? date('Y-m-d'),
            $data['check_in'] ?? date('H:i:s'),
            $data['status'] ?? 'present',
            $data['notes'] ?? ''
        ]);
    }
}