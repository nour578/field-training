<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class Evaluation extends Model
{
    protected string $table = 'evaluations';
    protected string $primaryKey = 'evaluation_id';

    public const STATUS_DRAFT = 'draft';
    public const STATUS_SENT_TO_SUPERVISOR = 'sent_to_supervisor';
    public const STATUS_SENT_TO_ADMISSION = 'sent_to_admission';

    /**
     * تقييم جهة التدريب / المؤسسة للطالب (institution_id مملوء).
     */
    public function getInstitutionEvaluationForStudent(int $studentId): ?array
    {
        $sql = "SELECT e.*,
                       i.institution_name
                FROM {$this->table} e
                LEFT JOIN institutions i ON e.institution_id = i.institution_id
                WHERE e.student_id = :student_id
                  AND e.institution_id IS NOT NULL
                  AND e.institution_id > 0
                  AND (e.supervisor_id IS NULL OR e.supervisor_id = 0)
                ORDER BY e.evaluation_id DESC
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['student_id' => $studentId]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    /**
     * تقييم المشرف الأكاديمي للطالب (supervisor_id مملوء، أو صف قديم بدون مؤسسة).
     */
    public function getSupervisorEvaluationForStudent(int $studentId): ?array
    {
        $sql = "SELECT e.*,
                       u.full_name AS supervisor_name
                FROM {$this->table} e
                LEFT JOIN supervisors sp ON e.supervisor_id = sp.supervisor_id
                LEFT JOIN users u ON sp.user_id = u.user_id
                WHERE e.student_id = :student_id
                  AND (
                        (e.supervisor_id IS NOT NULL AND e.supervisor_id > 0)
                     OR (
                            (e.supervisor_id IS NULL OR e.supervisor_id = 0)
                        AND (e.institution_id IS NULL OR e.institution_id = 0)
                     )
                  )
                ORDER BY
                    CASE WHEN e.supervisor_id IS NOT NULL AND e.supervisor_id > 0 THEN 0 ELSE 1 END,
                    e.evaluation_id DESC
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['student_id' => $studentId]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    /**
     * تطبيع صف التقييم لواجهة الطالب.
     */
    public function formatForStudentView(?array $row, string $source): ?array
    {
        if (!$row) {
            return null;
        }

        $attendance  = (float) ($row['attendance_score'] ?? 0);
        $performance = (float) ($row['performance_score'] ?? 0);
        $skills      = (float) ($row['skills_score'] ?? 0);
        $commitment  = (float) ($row['commitment_score'] ?? 0);
        $total       = (float) ($row['total_score'] ?? 0);

        if ($total <= 0 && ($attendance + $performance + $skills + $commitment) > 0) {
            $total = $attendance + $performance + $skills + $commitment;
        }

        $hasCriteria = ($attendance + $performance + $skills + $commitment) > 0;

        return [
            'source'             => $source,
            'score'              => round($total, 1),
            'attendance'         => $attendance,
            'performance'        => $performance,
            'skills'             => $skills,
            'commitment'         => $commitment,
            'has_criteria'       => $hasCriteria,
            'notes'              => $row['comments'] ?? '',
            'evaluation_date'    => $row['evaluation_date'] ?? null,
            'institution_name'   => $row['institution_name'] ?? null,
            'supervisor_name'    => $row['supervisor_name'] ?? null,
            'workflow_status'    => $row['workflow_status'] ?? self::STATUS_DRAFT,
        ];
    }

    /** هل أعمدة مسار الإرسال موجودة؟ */
    public function hasWorkflowColumns(): bool
    {
        static $cached = null;
        if ($cached !== null) {
            return $cached;
        }
        try {
            $stmt = $this->db->query("SHOW COLUMNS FROM {$this->table} LIKE 'workflow_status'");
            $cached = (bool) $stmt->fetch();
        } catch (\Throwable $e) {
            $cached = false;
        }
        return $cached;
    }

    /**
     * إرسال تقييم المؤسسة للمشرف الأكاديمي المعيّن للطالب.
     */
    public function sendInstitutionEvaluationToSupervisor(int $evaluationId, int $institutionId): bool
    {
        if (!$this->hasWorkflowColumns()) {
            throw new \RuntimeException('أعمدة مسار التقييم غير مثبتة. نفّذ ملف الهجرة أولاً.');
        }

        $stmt = $this->db->prepare("
            SELECT evaluation_id, student_id, workflow_status
            FROM {$this->table}
            WHERE evaluation_id = :eid
              AND institution_id = :iid
              AND (supervisor_id IS NULL OR supervisor_id = 0)
            LIMIT 1
        ");
        $stmt->execute(['eid' => $evaluationId, 'iid' => $institutionId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return false;
        }

        $upd = $this->db->prepare("
            UPDATE {$this->table}
            SET workflow_status = :st,
                sent_to_supervisor_at = NOW()
            WHERE evaluation_id = :eid
        ");
        return $upd->execute([
            'st'  => self::STATUS_SENT_TO_SUPERVISOR,
            'eid' => $evaluationId,
        ]);
    }

    /**
     * إرسال تقييم المشرف للقبول والتسجيل.
     */
    public function sendSupervisorEvaluationToAdmission(int $evaluationId, int $supervisorId): bool
    {
        if (!$this->hasWorkflowColumns()) {
            throw new \RuntimeException('أعمدة مسار التقييم غير مثبتة. نفّذ ملف الهجرة أولاً.');
        }

        $stmt = $this->db->prepare("
            SELECT evaluation_id, student_id, workflow_status
            FROM {$this->table}
            WHERE evaluation_id = :eid
              AND supervisor_id = :sid
            LIMIT 1
        ");
        $stmt->execute(['eid' => $evaluationId, 'sid' => $supervisorId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return false;
        }

        $upd = $this->db->prepare("
            UPDATE {$this->table}
            SET workflow_status = :st,
                sent_to_admission_at = NOW()
            WHERE evaluation_id = :eid
        ");
        return $upd->execute([
            'st'  => self::STATUS_SENT_TO_ADMISSION,
            'eid' => $evaluationId,
        ]);
    }

    /**
     * تقييمات المؤسسة المرسلة لطلاب مشرف معيّن.
     */
    public function getInstitutionEvalsSentToSupervisor(int $supervisorId): array
    {
        $statusFilter = $this->hasWorkflowColumns()
            ? "AND ie.workflow_status IN ('sent_to_supervisor','sent_to_admission')"
            : '';

        $sql = "
            SELECT ie.*,
                   COALESCE(u.full_name, CONCAT('طالب ', s.student_id)) AS student_name,
                   COALESCE(s.university_number, s.student_number, '-') AS academic_id,
                   COALESCE(c.company_name, i.institution_name, 'جهة تدريب') AS company_name,
                   i.institution_name
            FROM {$this->table} ie
            INNER JOIN students s ON s.student_id = ie.student_id
            LEFT JOIN users u ON u.user_id = s.user_id
            LEFT JOIN institutions i ON i.institution_id = ie.institution_id
            LEFT JOIN training_assignments ta ON ta.student_id = ie.student_id
                AND ta.supervisor_id = :sid
                AND ta.status IN ('pending','active','completed')
            LEFT JOIN training_requests tr ON tr.student_id = ie.student_id
                AND tr.supervisor_id = :sid2
                AND tr.status IN ('approved','completed')
            LEFT JOIN companies c ON c.company_id = COALESCE(ta.company_id, tr.company_id)
            WHERE ie.institution_id IS NOT NULL AND ie.institution_id > 0
              AND (ie.supervisor_id IS NULL OR ie.supervisor_id = 0)
              AND (ta.assignment_id IS NOT NULL OR tr.request_id IS NOT NULL)
              {$statusFilter}
            ORDER BY ie.evaluation_id DESC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['sid' => $supervisorId, 'sid2' => $supervisorId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    /**
     * تقييمات وصلت للقبول والتسجيل (من المشرف).
     */
    public function getEvaluationsSentToAdmission(): array
    {
        $statusCond = $this->hasWorkflowColumns()
            ? "AND se.workflow_status = 'sent_to_admission'"
            : '';

        $instStatus = $this->hasWorkflowColumns()
            ? "AND ie.workflow_status IN ('sent_to_supervisor','sent_to_admission')"
            : '';

        $wfCols = $this->hasWorkflowColumns()
            ? "se.sent_to_admission_at, se.workflow_status AS supervisor_workflow_status,"
            : "NULL AS sent_to_admission_at, 'draft' AS supervisor_workflow_status,";

        $sql = "
            SELECT
                se.evaluation_id AS supervisor_evaluation_id,
                se.student_id,
                se.total_score AS supervisor_score,
                se.comments AS supervisor_comments,
                se.evaluation_date AS supervisor_date,
                {$wfCols}
                COALESCE(su.full_name, 'المشرف') AS supervisor_name,
                COALESCE(u.full_name, CONCAT('طالب ', s.student_id)) AS student_name,
                COALESCE(s.university_number, s.student_number, '-') AS academic_id,
                ie.evaluation_id AS institution_evaluation_id,
                ie.total_score AS institution_score,
                ie.attendance_score,
                ie.performance_score,
                ie.skills_score,
                ie.commitment_score,
                ie.comments AS institution_comments,
                ie.evaluation_date AS institution_date,
                COALESCE(inst.institution_name, c.company_name, 'جهة تدريب') AS institution_name
            FROM {$this->table} se
            INNER JOIN students s ON s.student_id = se.student_id
            LEFT JOIN users u ON u.user_id = s.user_id
            LEFT JOIN supervisors sp ON sp.supervisor_id = se.supervisor_id
            LEFT JOIN users su ON su.user_id = sp.user_id
            LEFT JOIN {$this->table} ie ON ie.student_id = se.student_id
                AND ie.institution_id IS NOT NULL AND ie.institution_id > 0
                AND (ie.supervisor_id IS NULL OR ie.supervisor_id = 0)
                {$instStatus}
            LEFT JOIN institutions inst ON inst.institution_id = ie.institution_id
            LEFT JOIN training_assignments ta ON ta.student_id = se.student_id
                AND ta.status IN ('pending','active','completed')
            LEFT JOIN companies c ON c.company_id = ta.company_id
            WHERE se.supervisor_id IS NOT NULL AND se.supervisor_id > 0
              {$statusCond}
            GROUP BY se.evaluation_id
            ORDER BY COALESCE(se.sent_to_admission_at, se.evaluation_date) DESC, se.evaluation_id DESC
        ";

        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    /**
     * إشعار مستخدم عبر جدول notifications إن وُجد.
     */
    public function notifyUser(int $userId, string $title, string $message, string $type = 'evaluation'): void
    {
        if ($userId <= 0) {
            return;
        }
        try {
            $stmt = $this->db->prepare("
                INSERT INTO notifications (user_id, title, message, type, is_read, created_at)
                VALUES (:uid, :title, :msg, :type, 0, NOW())
            ");
            $stmt->execute([
                'uid'   => $userId,
                'title' => $title,
                'msg'   => $message,
                'type'  => $type,
            ]);
        } catch (\Throwable $e) {
            // تجاهل فشل الإشعار حتى لا يعطل مسار الإرسال
        }
    }

    /** user_id للمشرف الأكاديمي المعيّن للطالب */
    public function resolveAssignedSupervisorUserId(int $studentId): int
    {
        if ($studentId <= 0) {
            return 0;
        }

        /*
         * نحاول الوصول للمشرف من جميع مصادر الربط المستخدمة فعلياً في النظام:
         * 1) training_assignments
         * 2) training_student_company
         * 3) training_requests
         *
         * القيمة supervisor_id في هذه الجداول يفترض أن تكون supervisors.supervisor_id.
         */

        $queries = [
            "
                SELECT sp.user_id
                FROM training_assignments ta
                INNER JOIN supervisors sp
                    ON sp.supervisor_id = ta.supervisor_id
                WHERE ta.student_id = :sid
                  AND ta.supervisor_id IS NOT NULL
                  AND ta.supervisor_id > 0
                  AND ta.status IN ('pending','active','approved','completed')
                  AND sp.user_id IS NOT NULL
                  AND sp.user_id > 0
                ORDER BY
                    CASE
                        WHEN ta.status = 'active' THEN 0
                        WHEN ta.status = 'approved' THEN 1
                        WHEN ta.status = 'pending' THEN 2
                        ELSE 3
                    END,
                    ta.assignment_id DESC
                LIMIT 1
            ",
            "
                SELECT sp.user_id
                FROM training_student_company tsc
                INNER JOIN supervisors sp
                    ON sp.supervisor_id = tsc.supervisor_id
                WHERE tsc.student_id = :sid
                  AND tsc.supervisor_id IS NOT NULL
                  AND tsc.supervisor_id > 0
                  AND tsc.status IN ('pending','active','approved','completed')
                  AND sp.user_id IS NOT NULL
                  AND sp.user_id > 0
                ORDER BY
                    CASE
                        WHEN tsc.status = 'active' THEN 0
                        WHEN tsc.status = 'approved' THEN 1
                        WHEN tsc.status = 'pending' THEN 2
                        ELSE 3
                    END,
                    tsc.id DESC
                LIMIT 1
            ",
            "
                SELECT sp.user_id
                FROM training_requests tr
                INNER JOIN supervisors sp
                    ON sp.supervisor_id = tr.supervisor_id
                WHERE tr.student_id = :sid
                  AND tr.supervisor_id IS NOT NULL
                  AND tr.supervisor_id > 0
                  AND tr.status IN ('pending','approved','active','completed')
                  AND sp.user_id IS NOT NULL
                  AND sp.user_id > 0
                ORDER BY
                    CASE
                        WHEN tr.status = 'active' THEN 0
                        WHEN tr.status = 'approved' THEN 1
                        WHEN tr.status = 'pending' THEN 2
                        ELSE 3
                    END,
                    tr.request_id DESC
                LIMIT 1
            ",
        ];

        foreach ($queries as $sql) {
            try {
                $stmt = $this->db->prepare($sql);
                $stmt->execute(['sid' => $studentId]);

                $userId = (int) ($stmt->fetchColumn() ?: 0);
                if ($userId > 0) {
                    return $userId;
                }
            } catch (\Throwable $e) {
                // انتقل لمصدر الربط التالي
            }
        }

        /*
         * توافق مع بيانات قديمة محتملة:
         * أحياناً قد تكون قيمة supervisor_id مخزنة كـ users.user_id بدلاً من
         * supervisors.supervisor_id. نتحقق منها فقط إذا كان المستخدم مشرفاً فعلاً.
         */
        $legacyQueries = [
            "SELECT supervisor_id FROM training_assignments
             WHERE student_id = :sid
               AND supervisor_id IS NOT NULL AND supervisor_id > 0
               AND status IN ('pending','active','approved','completed')
             ORDER BY assignment_id DESC LIMIT 1",

            "SELECT supervisor_id FROM training_student_company
             WHERE student_id = :sid
               AND supervisor_id IS NOT NULL AND supervisor_id > 0
               AND status IN ('pending','active','approved','completed')
             ORDER BY id DESC LIMIT 1",

            "SELECT supervisor_id FROM training_requests
             WHERE student_id = :sid
               AND supervisor_id IS NOT NULL AND supervisor_id > 0
               AND status IN ('pending','approved','active','completed')
             ORDER BY request_id DESC LIMIT 1",
        ];

        foreach ($legacyQueries as $sql) {
            try {
                $stmt = $this->db->prepare($sql);
                $stmt->execute(['sid' => $studentId]);
                $possibleUserId = (int) ($stmt->fetchColumn() ?: 0);

                if ($possibleUserId <= 0) {
                    continue;
                }

                $checkUser = $this->db->prepare("
                    SELECT user_id
                    FROM users
                    WHERE user_id = :uid
                      AND status = 'active'
                      AND (
                            LOWER(role) IN ('supervisor','academic_supervisor')
                            OR role LIKE '%مشرف%'
                      )
                    LIMIT 1
                ");
                $checkUser->execute(['uid' => $possibleUserId]);

                $userId = (int) ($checkUser->fetchColumn() ?: 0);
                if ($userId > 0) {
                    return $userId;
                }
            } catch (\Throwable $e) {
                // تجاهل بيانات التوافق القديمة
            }
        }

        return 0;
    }

    /** إشعار موظفي القبول والتسجيل */
    public function notifyAdmissionUsers(string $title, string $message): void
    {
        try {
            $stmt = $this->db->query("
                SELECT user_id, role FROM users
                WHERE status = 'active'
            ");
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
            foreach ($users as $user) {
                $role = mb_strtolower(trim((string) ($user['role'] ?? '')));
                $ok = in_array($role, ['admission', 'registrar', 'training_officer', 'admin', 'employee'], true)
                    || mb_strpos((string) $user['role'], 'قبول') !== false
                    || mb_strpos((string) $user['role'], 'تسجيل') !== false;
                if ($ok) {
                    $this->notifyUser((int) $user['user_id'], $title, $message, 'evaluation');
                }
            }
        } catch (\Throwable $e) {
        }
    }

    public static function workflowStatusLabel(?string $status): string
    {
        return match ($status) {
            self::STATUS_SENT_TO_SUPERVISOR => 'أُرسل للمشرف',
            self::STATUS_SENT_TO_ADMISSION  => 'أُرسل للقبول والتسجيل',
            default                         => 'مسودة',
        };
    }
}