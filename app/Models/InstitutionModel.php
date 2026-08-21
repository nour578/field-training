<?php

namespace App\Models;

use PDO;
use Exception;

class InstitutionModel
{
    private $db;

    public function __construct($databaseConnection)
    {
        $this->db = $databaseConnection;
    }

    // جلب بيانات المؤسسة الحالية عن طريق user_id
    public function getByUserId($userId)
    {
        if (!$this->db) return false;

        $stmt = $this->db->prepare("
            SELECT i.*, u.full_name as owner_name, u.email as user_email, u.profile_image 
            FROM institutions i
            JOIN users u ON i.user_id = u.user_id
            WHERE i.user_id = :user_id LIMIT 1
        ");
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 1. لوحة التحكم - الإحصائيات
    public function getDashboardStats($institutionId)
    {
        if (!$this->db) {
            return [
                'active_students'  => 0,
                'pending_requests' => 0,
                'pending_reports'  => 0
            ];
        }

        // عدد الطلاب المتدربين المقبولين
        $stmt1 = $this->db->prepare("
            SELECT COUNT(DISTINCT tr.student_id) 
            FROM training_requests tr
            JOIN opportunities o ON tr.opportunity_id = o.opportunity_id
            WHERE o.institution_id = :inst_id AND tr.status = 'approved'
        ");
        $stmt1->execute(['inst_id' => $institutionId]);

        // طلبات الانضمام المعلقة
        $stmt2 = $this->db->prepare("
            SELECT COUNT(*) FROM training_requests tr
            JOIN opportunities o ON tr.opportunity_id = o.opportunity_id
            WHERE o.institution_id = :inst_id AND tr.status = 'pending'
        ");
        $stmt2->execute(['inst_id' => $institutionId]);

        // عدد التقارير اليومية التي تحتاج مراجعة
        $stmt3 = $this->db->prepare("
            SELECT COUNT(*) FROM daily_reports dr
            JOIN training_requests tr ON dr.student_id = tr.student_id
            JOIN opportunities o ON tr.opportunity_id = o.opportunity_id
            WHERE o.institution_id = :inst_id AND dr.status = 'submitted'
        ");
        $stmt3->execute(['inst_id' => $institutionId]);

        return [
            'active_students'  => $stmt1->fetchColumn() ?: 0,
            'pending_requests' => $stmt2->fetchColumn() ?: 0,
            'pending_reports'  => $stmt3->fetchColumn() ?: 0
        ];
    }

    // 2. قائمة الطلاب المتدربين في هذه المؤسسة
    public function getStudents($institutionId)
    {
        if (!$this->db) return [];

        $stmt = $this->db->prepare("
            SELECT s.*, u.full_name, u.email, u.phone, u.profile_image, o.title as opportunity_title, tr.status as request_status
            FROM training_requests tr
            JOIN opportunities o ON tr.opportunity_id = o.opportunity_id
            JOIN students s ON tr.student_id = s.student_id
            JOIN users u ON s.user_id = u.user_id
            WHERE o.institution_id = :inst_id AND tr.status = 'approved'
            ORDER BY u.full_name ASC
        ");
        $stmt->execute(['inst_id' => $institutionId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 3. الحضور والغياب
    public function getAttendanceByDate($institutionId, $date)
    {
        if (!$this->db) return [];

        $stmt = $this->db->prepare("
            SELECT s.student_id, u.full_name, a.attendance_id, a.check_in, a.check_out, a.status, a.notes
            FROM training_requests tr
            JOIN opportunities o ON tr.opportunity_id = o.opportunity_id
            JOIN students s ON tr.student_id = s.student_id
            JOIN users u ON s.user_id = u.user_id
            LEFT JOIN attendance a ON s.student_id = a.student_id AND a.attendance_date = :att_date AND a.institution_id = :inst_id
            WHERE o.institution_id = :inst_id AND tr.status = 'approved'
        ");
        $stmt->execute(['inst_id' => $institutionId, 'att_date' => $date]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function saveAttendance($institutionId, $studentId, $date, $checkIn, $checkOut, $status, $notes)
    {
        if (!$this->db) return false;

        $stmt = $this->db->prepare("
            INSERT INTO attendance (student_id, institution_id, attendance_date, check_in, check_out, status, notes)
            VALUES (:student_id, :institution_id, :att_date, :check_in, :check_out, :status, :notes)
            ON DUPLICATE KEY UPDATE 
                check_in = VALUES(check_in),
                check_out = VALUES(check_out),
                status = VALUES(status),
                notes = VALUES(notes)
        ");
        return $stmt->execute([
            'student_id'     => $studentId,
            'institution_id' => $institutionId,
            'att_date'       => $date,
            'check_in'       => $checkIn ?: null,
            'check_out'      => $checkOut ?: null,
            'status'         => $status,
            'notes'          => $notes ?: null
        ]);
    }

    // 4. التقييمات
    public function saveEvaluation($institutionId, $data)
    {
        if (!$this->db) return false;

        $stmt = $this->db->prepare("
            INSERT INTO evaluations (student_id, institution_id, attendance_score, performance_score, skills_score, commitment_score, total_score, comments, evaluation_date)
            VALUES (:student_id, :institution_id, :att_score, :perf_score, :skill_score, :comm_score, :total_score, :comments, CURRENT_DATE)
        ");
        return $stmt->execute([
            'student_id'        => $data['student_id'],
            'institution_id'    => $institutionId,
            'att_score'         => $data['attendance_score'],
            'perf_score'        => $data['performance_score'],
            'skill_score'       => $data['skills_score'],
            'comm_score'        => $data['commitment_score'],
            'total_score'       => $data['total_score'],
            'comments'          => $data['comments'] ?? null
        ]);
    }

    // 5. التنبيهات الخاصة بالمؤسسة
    public function getNotifications($userId)
    {
        if (!$this->db) return [];

        $stmt = $this->db->prepare("SELECT * FROM notifications WHERE user_id = :user_id ORDER BY created_at DESC");
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 6. تحديث إعدادات حساب المؤسسة
    public function updateProfile($institutionId, $userId, $data)
    {
        if (!$this->db) return false;

        $this->db->beginTransaction();
        try {
            $stmt1 = $this->db->prepare("
                UPDATE institutions 
                SET institution_name = :name, phone = :phone, address = :address, description = :desc 
                WHERE institution_id = :inst_id
            ");
            $stmt1->execute([
                'name'    => $data['institution_name'],
                'phone'   => $data['phone'],
                'address' => $data['address'],
                'desc'    => $data['description'],
                'inst_id' => $institutionId
            ]);

            $stmt2 = $this->db->prepare("UPDATE users SET full_name = :name, phone = :phone WHERE user_id = :user_id");
            $stmt2->execute([
                'name'    => $data['institution_name'],
                'phone'   => $data['phone'],
                'user_id' => $userId
            ]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }
}