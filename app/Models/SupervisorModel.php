<?php

namespace App\Models;

use PDO;

class SupervisorModel
{
    private $db;

    public function __construct($pdo)
    {
        $this->db = $pdo;
    }

    /**
     * الطلاب الذين تم تعيينهم للمشرف من لوحة الإدارة.
     */
    private function assignedStudentsSubquery(): string
    {
        return "
            SELECT student_id
            FROM training_assignments
            WHERE supervisor_id = :sid
              AND status IN ('pending', 'active', 'approved', 'completed')

            UNION

            SELECT student_id
            FROM training_requests
            WHERE supervisor_id = :sid2
              AND status IN ('pending', 'approved', 'completed')
        ";
    }

    public function isStudentAssignedToSupervisor(int $studentId, int $supervisorId): bool
    {
        if ($studentId <= 0 || $supervisorId <= 0) {
            return false;
        }

        $sql = "
            SELECT 1
            FROM (
                {$this->assignedStudentsSubquery()}
            ) assigned
            WHERE assigned.student_id = :student_id
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':sid' => $supervisorId,
            ':sid2' => $supervisorId,
            ':student_id' => $studentId,
        ]);

        return (bool) $stmt->fetchColumn();
    }

    // -------------------------------------------------
    // 1. إحصائيات لوحة التحكم
    // -------------------------------------------------
    public function getDashboardStats($supervisor_id)
    {
        $stats = [
            'total_students' => 0,
            'pending_requests' => 0,
            'pending_reports' => 0,
        ];

        $sid = (int) $supervisor_id;

        if ($sid <= 0) {
            return $stats;
        }

        try {
            $stmt = $this->db->prepare("
                SELECT COUNT(DISTINCT student_id)
                FROM (
                    {$this->assignedStudentsSubquery()}
                ) t
            ");

            $stmt->execute([
                ':sid' => $sid,
                ':sid2' => $sid
            ]);

            $stats['total_students'] = (int) $stmt->fetchColumn();

        } catch (\Throwable $e) {
            $stats['total_students'] = 0;
        }

        try {
            $stmt = $this->db->prepare("
                SELECT COUNT(*)
                FROM training_requests tr
                WHERE tr.status = 'pending'
                  AND (
                        tr.supervisor_id = :sid
                        OR tr.student_id IN (
                            SELECT student_id
                            FROM training_assignments
                            WHERE supervisor_id = :sid2
                              AND status IN ('pending', 'active', 'approved', 'completed')
                        )
                  )
            ");

            $stmt->execute([
                ':sid' => $sid,
                ':sid2' => $sid
            ]);

            $stats['pending_requests'] = (int) $stmt->fetchColumn();

        } catch (\Throwable $e) {
            $stats['pending_requests'] = 0;
        }

        try {
            $stmt = $this->db->prepare("
                SELECT COUNT(*)
                FROM weekly_reports wr
                WHERE (
                    wr.status = 'submitted'
                    OR wr.status = 'pending'
                    OR wr.status IS NULL
                )
                AND wr.student_id IN (
                    SELECT student_id
                    FROM training_assignments
                    WHERE supervisor_id = :sid
                      AND status IN ('pending', 'active', 'approved', 'completed')
                )
            ");

            $stmt->execute([
                ':sid' => $sid
            ]);

            $stats['pending_reports'] = (int) $stmt->fetchColumn();

        } catch (\Throwable $e) {
            $stats['pending_reports'] = 0;
        }

        return $stats;
    }

    // -------------------------------------------------
    // 2. جلب الطلاب المعيّنين للمشرف
    // -------------------------------------------------
    public function getAssignedStudents(int $supervisorId): array
    {
        if ($supervisorId <= 0) {
            return [];
        }

        /*
         * يجلب جميع الطلاب المرتبطين بالمشرف من:
         * 1) training_assignments
         * 2) training_requests
         *
         * ثم يعرض كل طالب مرة واحدة فقط.
         */
        $sql = "
            SELECT
                s.*,

                COALESCE(
                    NULLIF(u.full_name, ''),
                    CONCAT('طالب رقم ', s.student_id)
                ) AS name,

                COALESCE(
                    NULLIF(u.full_name, ''),
                    CONCAT('طالب رقم ', s.student_id)
                ) AS full_name,

                u.email,
                u.phone,

                COALESCE(
                    NULLIF(s.student_number, ''),
                    ''
                ) AS academic_id,

                COALESCE(
                    NULLIF(s.student_number, ''),
                    ''
                ) AS student_number,

                COALESCE(
                    NULLIF(s.academic_major, ''),
                    'غير محدد'
                ) AS academic_major,

                COALESCE(
                    NULLIF(s.academic_major, ''),
                    'غير محدد'
                ) AS specialization,

                COALESCE(
                    NULLIF(ca.company_name, ''),
                    NULLIF(cr.company_name, ''),
                    'غير محدد'
                ) AS company_name,

                CASE
                    WHEN (
                        latest_ta.ta_status = 'completed'
                        OR latest_tr.tr_status = 'completed'
                        OR s.training_status = 'completed'
                    ) THEN 'completed'

                    WHEN (
                        latest_ta.ta_status IN ('active', 'approved')
                        OR latest_tr.tr_status = 'approved'
                        OR s.training_status = 'training'
                    ) THEN 'active'

                    ELSE 'pending'
                END AS status

            FROM students s

            INNER JOIN (
                SELECT student_id
                FROM training_assignments
                WHERE supervisor_id = :sid
                  AND status IN ('pending', 'active', 'approved', 'completed')

                UNION

                SELECT student_id
                FROM training_requests
                WHERE supervisor_id = :sid2
                  AND status IN ('pending', 'approved', 'completed')
            ) assigned
                ON assigned.student_id = s.student_id

            LEFT JOIN users u
                ON u.user_id = s.user_id

            LEFT JOIN (
                SELECT
                    ta1.student_id,
                    ta1.company_id,
                    ta1.status AS ta_status
                FROM training_assignments ta1
                INNER JOIN (
                    SELECT
                        student_id,
                        MAX(assignment_id) AS max_assignment_id
                    FROM training_assignments
                    WHERE supervisor_id = :sid3
                      AND status IN ('pending', 'active', 'approved', 'completed')
                    GROUP BY student_id
                ) x
                    ON x.max_assignment_id = ta1.assignment_id
            ) latest_ta
                ON latest_ta.student_id = s.student_id

            LEFT JOIN companies ca
                ON ca.company_id = latest_ta.company_id

            LEFT JOIN (
                SELECT
                    tr1.student_id,
                    tr1.company_id,
                    tr1.status AS tr_status
                FROM training_requests tr1
                INNER JOIN (
                    SELECT
                        student_id,
                        MAX(request_id) AS max_request_id
                    FROM training_requests
                    WHERE supervisor_id = :sid4
                      AND status IN ('pending', 'approved', 'completed')
                    GROUP BY student_id
                ) y
                    ON y.max_request_id = tr1.request_id
            ) latest_tr
                ON latest_tr.student_id = s.student_id

            LEFT JOIN companies cr
                ON cr.company_id = latest_tr.company_id

            ORDER BY s.student_id DESC
        ";

        try {
            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                ':sid'  => $supervisorId,
                ':sid2' => $supervisorId,
                ':sid3' => $supervisorId,
                ':sid4' => $supervisorId,
            ]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        } catch (\Throwable $e) {
            return [];
        }
    }

    // -------------------------------------------------
    // 3. جلب طلبات التدريب القديمة
    // -------------------------------------------------
    public function getRequestsByStatus($status = null, $supervisorId = null)
    {
        $sql = "
            SELECT
                tr.*,
                u.full_name AS student_name,
                c.company_name,
                o.title AS opportunity_title

            FROM training_requests tr

            JOIN students s
                ON tr.student_id = s.student_id

            JOIN users u
                ON s.user_id = u.user_id

            LEFT JOIN companies c
                ON tr.company_id = c.company_id

            LEFT JOIN training_opportunities o
                ON tr.opportunity_id = o.opportunity_id

            WHERE 1 = 1
        ";

        $params = [];

        if ($supervisorId !== null && (int) $supervisorId > 0) {

            $sql .= "
                AND (
                    tr.supervisor_id = :sup_id

                    OR tr.student_id IN (
                        SELECT student_id
                        FROM training_assignments
                        WHERE supervisor_id = :sup_id2
                          AND status IN ('pending', 'active', 'approved', 'completed')
                    )
                )
            ";

            $params[':sup_id'] = (int) $supervisorId;
            $params[':sup_id2'] = (int) $supervisorId;
        }

        if ($status) {
            $sql .= " AND tr.status = :status";
            $params[':status'] = $status;
        }

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);

            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        } catch (\Throwable $e) {
            return [];
        }
    }

    public function updateRequestStatus($request_id, $supervisor_id, $status, $notes)
    {
        $sql = "
            UPDATE training_requests
            SET
                status = :status,
                supervisor_id = :supervisor_id,
                notes = :notes,
                decision_date = CURDATE()
            WHERE request_id = :request_id
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':status' => $status,
            ':supervisor_id' => $supervisor_id,
            ':notes' => $notes,
            ':request_id' => $request_id
        ]);
    }

    // -------------------------------------------------
    // 4. التقارير اليومية
    // -------------------------------------------------
    public function getAllReports()
    {
        $sql = "
            SELECT
                dr.*,
                u.full_name AS student_name
            FROM daily_reports dr
            JOIN students s
                ON dr.student_id = s.student_id
            JOIN users u
                ON s.user_id = u.user_id
            ORDER BY dr.report_date DESC
        ";

        return $this->db
            ->query($sql)
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateReportStatus($report_id, $status, $comment)
    {
        $sql = "
            UPDATE daily_reports
            SET
                status = :status,
                supervisor_comment = :comment
            WHERE report_id = :report_id
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':status' => $status,
            ':comment' => $comment,
            ':report_id' => $report_id
        ]);
    }

    // -------------------------------------------------
    // 5. الحضور والغياب
    // -------------------------------------------------
    public function getAttendanceRecords()
    {
        $sql = "
            SELECT
                a.*,
                u.full_name AS student_name
            FROM attendance a
            JOIN students s
                ON a.student_id = s.student_id
            JOIN users u
                ON s.user_id = u.user_id
            ORDER BY a.attendance_date DESC
        ";

        return $this->db
            ->query($sql)
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    // -------------------------------------------------
    // 6. التقييمات
    // -------------------------------------------------
    public function getEvaluations()
    {
        $sql = "
            SELECT
                e.*,
                u.full_name AS student_name
            FROM evaluations e
            JOIN students s
                ON e.student_id = s.student_id
            JOIN users u
                ON s.user_id = u.user_id
        ";

        return $this->db
            ->query($sql)
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function saveEvaluation($data)
    {
        $sql = "
            INSERT INTO evaluations
            (
                student_id,
                supervisor_id,
                institution_id,
                attendance_score,
                performance_score,
                skills_score,
                commitment_score,
                total_score,
                comments,
                evaluation_date
            )
            VALUES
            (
                :student_id,
                :supervisor_id,
                :institution_id,
                :attendance_score,
                :performance_score,
                :skills_score,
                :commitment_score,
                :total_score,
                :comments,
                CURDATE()
            )
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute($data);
    }

    // -------------------------------------------------
    // 7. الإشعارات
    // -------------------------------------------------
    public function getNotifications($user_id)
    {
        $sql = "
            SELECT *
            FROM notifications
            WHERE user_id = :user_id
            ORDER BY created_at DESC
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':user_id' => $user_id
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}