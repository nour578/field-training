<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Models\SupervisorModel;
use PDO;
use PDOException;

class SupervisorController {
    private $model;
    private $pdo;

    public function __construct($pdo = null) {
        if ($pdo === null) {
            try {
                $host = 'localhost';
                $db   = 'field_training_system';
                $user = 'root';
                $pass = '';
                $charset = 'utf8mb4';

                $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
                $pdo = new PDO($dsn, $user, $pass, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
            } catch (PDOException $e) {
                die("خطأ في الاتصال بقاعدة البيانات: " . $e->getMessage());
            }
        }

        $this->pdo = $pdo;
        $this->model = new SupervisorModel($pdo);
    }

    public function dashboard() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $supervisor_id = $this->resolveCurrentSupervisorId();

        $stats = $this->model->getDashboardStats($supervisor_id);
        $pendingRequests = $this->model->getRequestsByStatus('pending', $supervisor_id);

        require_once __DIR__ . '/../Views/supervisor/dashboard.php';
    }

   public function students() {
        $supervisor_id = $this->resolveCurrentSupervisorId();
        $students = $this->model->getAssignedStudents($supervisor_id);

        require_once __DIR__ . '/../Views/supervisor/students.php';
    }

    public function showStudent() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $studentId = $_GET['id'] ?? null;
        $supervisorId = $this->resolveCurrentSupervisorId();

        if (!$studentId) {
            header("Location: /field-training-system/public/supervisor/students");
            exit;
        }

        $student = null;

        try {
            if ($supervisorId > 0 && !$this->model->isStudentAssignedToSupervisor((int) $studentId, $supervisorId)) {
                header("Location: /field-training-system/public/supervisor/students");
                exit;
            }

            $sql = "
                SELECT 
                    students.*,
                    COALESCE(users.full_name, 'طالب') AS name,
                    users.email,
                    users.phone,
                    COALESCE(users.status, 'active') AS status,
                    COALESCE(students.student_number, '-') AS academic_id,
                    COALESCE(students.academic_major, 'غير محدد') AS academic_major
                FROM students 
                LEFT JOIN users ON students.user_id = users.user_id
                WHERE students.student_id = ? OR students.user_id = ?
            ";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$studentId, $studentId]);
            $student = $stmt->fetch(\PDO::FETCH_ASSOC);

        } catch (\Exception $e) {
            $student = null;
        }

        require_once __DIR__ . '/../Views/supervisor/student_profile.php';
    }

    public function pendingRequests() {
        $supervisor_id = $this->resolveCurrentSupervisorId();
        $requests = $this->model->getRequestsByStatus('pending', $supervisor_id);
        require_once __DIR__ . '/../Views/supervisor/pending_requests.php';
    }

    public function requests() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $supervisor_id = $this->resolveCurrentSupervisorId();

        $students = [];
        $companies = [];
        $opportunities = [];
        $registrations = [];

        try {
            $stmt = $this->pdo->prepare("
                SELECT DISTINCT
                    s.student_id,
                    s.user_id,
                    COALESCE(NULLIF(s.student_number, ''), '') AS student_number,
                    COALESCE(u.full_name, CONCAT('طالب رقم ', s.student_id)) AS full_name,
                    COALESCE(NULLIF(s.academic_major, ''), 'غير محدد') AS academic_major
                FROM students s
                LEFT JOIN users u ON u.user_id = s.user_id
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
                ORDER BY u.full_name ASC, s.student_id ASC
            ");
            $stmt->execute([
                ':sid' => $supervisor_id,
                ':sid2' => $supervisor_id,
            ]);
            $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Throwable $e) {
            $students = [];
            $_SESSION['error'] = 'تعذر تحميل طلاب المشرف: ' . $e->getMessage();
        }

        try {
            /*
             * السجلات المعتمدة بعد فحص قاعدة البيانات:
             * بالتل: 16 بدل 1
             * النجوم: 13 بدل 12
             * السلام 2: 15 بدل 14
             *
             * 10 و 11 (الحلول البرمجية الممتازة) يبقيان مؤقتاً لأن كليهما
             * مرتبط بحساب institution مختلف، ولا ندمجهما قبل تحديد الحساب الصحيح.
             */
            $stmt = $this->pdo->query("
                SELECT c.*
                FROM companies c
                WHERE c.status = 'active'
                  AND c.company_id NOT IN (1, 12, 14)
                ORDER BY c.company_name ASC, c.company_id ASC
            ");
            $companies = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Throwable $e) {
            $companies = [];
            $_SESSION['error'] = 'تعذر تحميل المؤسسات: ' . $e->getMessage();
        }

        try {
            $stmt = $this->pdo->query("
                SELECT o.*
                FROM training_opportunities o
                INNER JOIN companies c
                    ON c.company_id = o.company_id
                WHERE o.status = 'open'
                  AND c.status = 'active'
                  AND o.company_id NOT IN (1, 12, 14)
                ORDER BY o.opportunity_id DESC
            ");
            $opportunities = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Throwable $e) {
            $opportunities = [];
            $_SESSION['error'] = 'تعذر تحميل الفرص التدريبية: ' . $e->getMessage();
        }

        try {
            $stmt = $this->pdo->prepare("
                SELECT *
                FROM training_student_company
                WHERE supervisor_id = ?
                ORDER BY id DESC
            ");
            $stmt->execute([$supervisor_id]);
            $registrations = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Throwable $e) {
            $registrations = [];
        }

        require_once __DIR__ . '/../Views/supervisor/requests.php';
    }

    public function storeTrainingRegistration() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /field-training-system/public/supervisor/requests');
            exit;
        }

        $supervisorId = $this->resolveCurrentSupervisorId();
        $studentId = (int) ($_POST['student_id'] ?? 0);
        $companyId = (int) ($_POST['company_id'] ?? 0);
        $opportunityId = (int) ($_POST['opportunity_id'] ?? 0);
        $trainingStartDate = trim($_POST['training_start_date'] ?? '');
        $supervisorMessage = trim($_POST['supervisor_message'] ?? '');
        $trainingHours = 120;

        if ($supervisorId <= 0 || $studentId <= 0 || $companyId <= 0 || $trainingStartDate === '') {
            $_SESSION['error'] = 'يرجى تعبئة جميع البيانات المطلوبة.';
            header('Location: /field-training-system/public/supervisor/requests');
            exit;
        }

        try {
            if (!$this->model->isStudentAssignedToSupervisor($studentId, $supervisorId)) {
                throw new \RuntimeException('هذا الطالب غير مكلف لهذا المشرف.');
            }

            $studentStmt = $this->pdo->prepare("
                SELECT
                    s.student_id,
                    COALESCE(s.student_number, '') AS student_number,
                    COALESCE(u.full_name, 'طالب') AS student_name,
                    COALESCE(NULLIF(s.academic_major, ''), 'غير محدد') AS specialization
                FROM students s
                LEFT JOIN users u ON s.user_id = u.user_id
                WHERE s.student_id = ?
                LIMIT 1
            ");
            $studentStmt->execute([$studentId]);
            $student = $studentStmt->fetch(PDO::FETCH_ASSOC);

            if (!$student) {
                throw new \RuntimeException('لم يتم العثور على بيانات الطالب.');
            }

            $companyStmt = $this->pdo->prepare("
                SELECT company_id, company_name
                FROM companies
                WHERE company_id = ? AND status = 'active'
                LIMIT 1
            ");
            $companyStmt->execute([$companyId]);
            $company = $companyStmt->fetch(PDO::FETCH_ASSOC);

            if (!$company) {
                throw new \RuntimeException('المؤسسة المختارة غير موجودة أو غير فعالة.');
            }

            $opportunityTitle = null;

            if ($opportunityId > 0) {
                $opportunityStmt = $this->pdo->prepare("
                    SELECT opportunity_id, company_id, title
                    FROM training_opportunities
                    WHERE opportunity_id = ? AND status = 'open'
                    LIMIT 1
                ");
                $opportunityStmt->execute([$opportunityId]);
                $opportunity = $opportunityStmt->fetch(PDO::FETCH_ASSOC);

                if (!$opportunity) {
                    throw new \RuntimeException('الفرصة التدريبية المختارة غير متاحة.');
                }

                if ((int) $opportunity['company_id'] !== $companyId) {
                    throw new \RuntimeException('الفرصة التدريبية لا تتبع المؤسسة المختارة.');
                }

                $opportunityTitle = $opportunity['title'] ?? null;
            }

            if (
                !isset($_FILES['institution_letter']) ||
                $_FILES['institution_letter']['error'] !== UPLOAD_ERR_OK
            ) {
                throw new \RuntimeException('يرجى رفع كتاب طلب التدريب للمؤسسة.');
            }

            $allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png'];
            $originalName = basename($_FILES['institution_letter']['name']);
            $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

            if (!in_array($extension, $allowedExtensions, true)) {
                throw new \RuntimeException('نوع ملف الكتاب غير مسموح. استخدم PDF أو JPG أو PNG.');
            }

            $uploadDir = __DIR__ . '/../../public/uploads/training_letters/';

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $fileName = 'training_letter_' . $studentId . '_' . time() . '.' . $extension;
            $targetPath = $uploadDir . $fileName;

            if (!move_uploaded_file($_FILES['institution_letter']['tmp_name'], $targetPath)) {
                throw new \RuntimeException('تعذر رفع كتاب المؤسسة.');
            }

            $letterPath = 'uploads/training_letters/' . $fileName;

            if ($supervisorMessage === '') {
                $supervisorMessage =
                    'نفيدكم بأن الطالب ' . $student['student_name'] .
                    ' معتمد للتدريب لديكم بواقع 120 ساعة تدريبية ضمن متطلبات التدريب الميداني.';
            }

            $this->pdo->beginTransaction();

            /*
             * الكتاب الآن طلب وارد للمؤسسة.
             * لا يتم تفعيل التدريب ولا تغيير حالة الطالب إلى training
             * إلا بعد اعتماد المؤسسة في الخطوة التالية.
             */
            $checkStmt = $this->pdo->prepare("
                SELECT id
                FROM training_student_company
                WHERE student_id = ?
                  AND status IN ('pending', 'active')
                ORDER BY id DESC
                LIMIT 1
            ");
            $checkStmt->execute([$studentId]);
            $existingRegistrationId = (int) ($checkStmt->fetchColumn() ?: 0);

            if ($existingRegistrationId > 0) {
                $updateRegistration = $this->pdo->prepare("
                    UPDATE training_student_company
                    SET student_number = ?,
                        student_name = ?,
                        specialization = ?,
                        training_start_date = ?,
                        company_id = ?,
                        company_name = ?,
                        opportunity_id = ?,
                        opportunity_title = ?,
                        supervisor_id = ?,
                        supervisor_message = ?,
                        training_hours = ?,
                        institution_letter_path = ?,
                        status = 'pending'
                    WHERE id = ?
                ");

                $updateRegistration->execute([
                    $student['student_number'],
                    $student['student_name'],
                    $student['specialization'],
                    $trainingStartDate,
                    $companyId,
                    $company['company_name'],
                    $opportunityId > 0 ? $opportunityId : null,
                    $opportunityTitle,
                    $supervisorId,
                    $supervisorMessage,
                    $trainingHours,
                    $letterPath,
                    $existingRegistrationId
                ]);
            } else {
                $insertRegistration = $this->pdo->prepare("
                    INSERT INTO training_student_company
                    (
                        student_id,
                        student_number,
                        student_name,
                        specialization,
                        training_start_date,
                        company_id,
                        company_name,
                        opportunity_id,
                        opportunity_title,
                        supervisor_id,
                        supervisor_message,
                        training_hours,
                        institution_letter_path,
                        status
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')
                ");

                $insertRegistration->execute([
                    $studentId,
                    $student['student_number'],
                    $student['student_name'],
                    $student['specialization'],
                    $trainingStartDate,
                    $companyId,
                    $company['company_name'],
                    $opportunityId > 0 ? $opportunityId : null,
                    $opportunityTitle,
                    $supervisorId,
                    $supervisorMessage,
                    $trainingHours,
                    $letterPath
                ]);
            }

            /*
             * نبقي تكليف المشرف Pending لحين موافقة المؤسسة.
             * لا ننشئ تدريب Active هنا.
             */
            $assignmentStmt = $this->pdo->prepare("
                SELECT assignment_id
                FROM training_assignments
                WHERE student_id = ?
                  AND supervisor_id = ?
                ORDER BY assignment_id DESC
                LIMIT 1
            ");
            $assignmentStmt->execute([$studentId, $supervisorId]);
            $assignmentId = (int) ($assignmentStmt->fetchColumn() ?: 0);

            if ($assignmentId > 0) {
                $updateAssignment = $this->pdo->prepare("
                    UPDATE training_assignments
                    SET company_id = ?,
                        supervisor_id = ?,
                        status = 'pending',
                        start_date = ?
                    WHERE assignment_id = ?
                ");
                $updateAssignment->execute([
                    $companyId,
                    $supervisorId,
                    $trainingStartDate,
                    $assignmentId
                ]);
            } else {
                $insertAssignment = $this->pdo->prepare("
                    INSERT INTO training_assignments
                    (student_id, company_id, supervisor_id, status, start_date)
                    VALUES (?, ?, ?, 'pending', ?)
                ");
                $insertAssignment->execute([
                    $studentId,
                    $companyId,
                    $supervisorId,
                    $trainingStartDate
                ]);
            }

            $this->pdo->commit();

            $_SESSION['success'] =
                'تم إرسال كتاب التدريب إلى المؤسسة بنجاح، والطلب الآن بانتظار اعتماد المؤسسة.';

        } catch (\Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            $_SESSION['error'] = $e->getMessage();
        }

        header('Location: /field-training-system/public/supervisor/requests');
        exit;
    }


    public function reports() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $supervisor_id = $this->resolveCurrentSupervisorId();
        $search = $_GET['search'] ?? '';
        $status = $_GET['status'] ?? '';

        try {
            $sql = "
                SELECT 
                    r.id,
                    r.week_number,
                    CONCAT('التقرير الأسبوعي رقم ', r.week_number) AS title,
                    r.created_at AS submitted_at,
                    r.file_path,
                    r.status,
                    COALESCE(u.full_name, 'طالب غير معروف') AS student_name,
                    COALESCE(s.student_number, 'غير متوفر') AS academic_id
                FROM weekly_reports r
                INNER JOIN students s ON r.student_id = s.student_id
                LEFT JOIN users u ON s.user_id = u.user_id
                WHERE r.student_id IN (
                    SELECT student_id FROM training_assignments
                    WHERE supervisor_id = :sid AND status IN ('pending','active','completed')
                    UNION
                    SELECT student_id FROM training_requests
                    WHERE supervisor_id = :sid2 AND status IN ('approved','completed','pending')
                )
            ";
            $params = [
                'sid' => $supervisor_id,
                'sid2' => $supervisor_id,
            ];

            if (!empty($search)) {
                $sql .= " AND (r.week_number LIKE :q1 OR u.full_name LIKE :q2 OR s.student_number LIKE :q3)";
                $params['q1'] = "%$search%";
                $params['q2'] = "%$search%";
                $params['q3'] = "%$search%";
                            }

            if (!empty($status)) {
                $sql .= " AND r.status = :status";
                $params['status'] = $status;
            }

            $sql .= " ORDER BY r.id DESC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            $reports = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            $pendingStmt = $this->pdo->prepare("
                SELECT COUNT(*) FROM weekly_reports wr
                WHERE (wr.status = 'submitted' OR wr.status = 'pending' OR wr.status IS NULL)
                  AND wr.student_id IN (
                        SELECT student_id FROM training_assignments
                        WHERE supervisor_id = ? AND status IN ('pending','active','completed')
                    )
            ");
            $pendingStmt->execute([$supervisor_id]);
            $pendingReportsCount = $pendingStmt->fetchColumn();

        } catch (\Exception $e) {
            $reports = [];
            $pendingReportsCount = 0;
        }

        require_once __DIR__ . '/../Views/supervisor/reports.php';
    }
public function updateReport($reportId = null) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // استقبال المعرف بدقة
        $reportId = $reportId ?? $_POST['report_id'] ?? $_POST['id'] ?? null;
        $status = $_POST['status'] ?? 'reviewed'; 

        if (!$reportId) {
            $_SESSION['error'] = 'معرف التقرير غير موجود.';
            header("Location: /field-training-system/public/supervisor/reports");
            exit;
        }

        try {
            // التحديث المباشر على جدول weekly_reports المطابق للصورة لديك
            $stmt = $this->pdo->prepare("
                UPDATE weekly_reports 
                SET status = ? 
                WHERE id = ?
            ");
            $stmt->execute([$status, $reportId]);

            $_SESSION['success'] = 'تم تحديث حالة التقرير بنجاح وتغييرها في قاعدة البيانات.';

        } catch (\Exception $e) {
            $_SESSION['error'] = 'خطأ في قاعدة البيانات: ' . $e->getMessage();
        }
    }

    header("Location: /field-training-system/public/supervisor/reports");
    exit;
}

    public function attendance() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $supervisor_id = $this->resolveCurrentSupervisorId();
        $search = $_GET['search'] ?? '';
        $date = $_GET['date'] ?? '';

        $sql = "
            SELECT 
                a.attendance_id,
                a.attendance_date,
                a.week_number,
                a.file_path,
                COALESCE(u.full_name, CONCAT('طالب رقم ', a.student_id)) AS student_name, 
                COALESCE(s.student_number, 'غير متوفر') AS university_id,
                'جهة التدريب' AS institution_name
            FROM attendance a
            INNER JOIN students s ON a.student_id = s.student_id
            LEFT JOIN users u ON s.user_id = u.user_id
            WHERE a.student_id IN (
                SELECT student_id FROM training_assignments
                WHERE supervisor_id = :sid AND status IN ('pending','active','completed')
                UNION
                SELECT student_id FROM training_requests
                WHERE supervisor_id = :sid2 AND status IN ('approved','completed','pending')
            )
            ORDER BY a.attendance_id DESC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['sid' => $supervisor_id, 'sid2' => $supervisor_id]);
        $attendances = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $attendance = $attendances;
        $attendanceRecords = $attendances;
        $records = $attendances;

        require_once __DIR__ . '/../Views/supervisor/attendance.php';
    }

    private function resolveCurrentSupervisorId(): int
    {
        if (class_exists(Auth::class)) {
            $fromAuth = Auth::supervisorId();
            if ($fromAuth > 0) {
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }
                $_SESSION['supervisor_id'] = $fromAuth;
                return $fromAuth;
            }
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $supervisorId = (int) ($_SESSION['supervisor_id'] ?? 0);
        if ($supervisorId > 0) {
            return $supervisorId;
        }

        $userId = (int) ($_SESSION['user_id'] ?? 0);
        if ($userId > 0) {
            try {
                $stmt = $this->pdo->prepare("SELECT supervisor_id FROM supervisors WHERE user_id = ? LIMIT 1");
                $stmt->execute([$userId]);
                $supervisorId = (int) ($stmt->fetchColumn() ?: 0);
                if ($supervisorId > 0) {
                    $_SESSION['supervisor_id'] = $supervisorId;
                }
            } catch (\Throwable $e) {
                $supervisorId = 0;
            }
        }

        return $supervisorId > 0 ? $supervisorId : 0;
    }

    public function evaluations() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $supervisor_id = $this->resolveCurrentSupervisorId();
        $search = trim($_GET['search'] ?? '');
        $status_filter = $_GET['status'] ?? '';
        $evaluations = [];
        $completedEvaluationsCount = 0;

        try {
            $hasWorkflow = false;
            try {
                $col = $this->pdo->query("SHOW COLUMNS FROM evaluations LIKE 'workflow_status'");
                $hasWorkflow = (bool) $col->fetch();
            } catch (\Throwable $e) {
                $hasWorkflow = false;
            }

            $instStatusSql = $hasWorkflow
                ? "AND e3.workflow_status IN ('sent_to_supervisor','sent_to_admission')"
                : '';
            $supStatusSelect = $hasWorkflow
                ? "se.workflow_status AS supervisor_workflow_status,"
                : "'draft' AS supervisor_workflow_status,";

            $sql = "
                SELECT
                    s.student_id,
                    COALESCE(u.full_name, CONCAT('طالب ', s.student_id)) AS student_name,
                    COALESCE(s.student_number, '-') AS academic_id,
                    COALESCE(c.company_name, 'غير محدد') AS company_name,
                    se.evaluation_id AS supervisor_evaluation_id,
                    se.total_score AS supervisor_score,
                    se.comments AS supervisor_comments,
                    {$supStatusSelect}
                    ie.evaluation_id AS institution_evaluation_id,
                    ie.total_score AS company_score,
                    ie.attendance_score AS company_attendance,
                    ie.performance_score AS company_performance,
                    ie.skills_score AS company_skills,
                    ie.commitment_score AS company_commitment,
                    ie.comments AS company_comments,
                    ie.evaluation_date AS company_eval_date,
                    CASE
                        WHEN se.evaluation_id IS NOT NULL AND se.total_score IS NOT NULL THEN 'evaluated'
                        ELSE 'pending'
                    END AS status
                FROM students s
                INNER JOIN (
                    SELECT student_id FROM training_assignments
                    WHERE supervisor_id = :sid AND status IN ('pending','active','completed')
                    UNION
                    SELECT student_id FROM training_requests
                    WHERE supervisor_id = :sid2 AND status IN ('approved','completed')
                ) assigned ON assigned.student_id = s.student_id
                LEFT JOIN users u ON s.user_id = u.user_id
                LEFT JOIN training_assignments ta ON ta.student_id = s.student_id
                    AND ta.supervisor_id = :sid3
                    AND ta.status IN ('pending','active','completed')
                LEFT JOIN training_requests tr ON tr.student_id = s.student_id
                    AND tr.status IN ('approved','completed')
                LEFT JOIN companies c ON c.company_id = COALESCE(ta.company_id, tr.company_id)
                LEFT JOIN evaluations se ON se.evaluation_id = (
                    SELECT e2.evaluation_id FROM evaluations e2
                    WHERE e2.student_id = s.student_id
                      AND e2.supervisor_id IS NOT NULL AND e2.supervisor_id > 0
                    ORDER BY e2.evaluation_id DESC
                    LIMIT 1
                )
                LEFT JOIN evaluations ie ON ie.evaluation_id = (
                    SELECT e3.evaluation_id FROM evaluations e3
                    WHERE e3.student_id = s.student_id
                      AND e3.institution_id IS NOT NULL AND e3.institution_id > 0
                      AND (e3.supervisor_id IS NULL OR e3.supervisor_id = 0)
                      {$instStatusSql}
                    ORDER BY e3.evaluation_id DESC
                    LIMIT 1
                )
                WHERE 1=1
            ";

            $params = [
                'sid' => $supervisor_id,
                'sid2' => $supervisor_id,
                'sid3' => $supervisor_id,
            ];

            if ($search !== '') {
                $sql .= " AND (u.full_name LIKE :q1 OR s.student_number LIKE :q2)";
                $params['q1'] = "%{$search}%";
                $params['q2'] = "%{$search}%";
                            }

            if ($status_filter === 'evaluated') {
                $sql .= " AND se.evaluation_id IS NOT NULL AND se.total_score IS NOT NULL";
            } elseif ($status_filter === 'pending') {
                $sql .= " AND (se.evaluation_id IS NULL OR se.total_score IS NULL)";
            } elseif ($status_filter === 'from_institution') {
                $sql .= " AND ie.evaluation_id IS NOT NULL";
            }

            $sql .= " GROUP BY s.student_id ORDER BY u.full_name ASC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            $evaluations = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            // حساب عدد التقييمات المكتملة من نفس القائمة المعروضة للمشرف
            // حتى يطابق العداد الصفوف التي تظهر فعلياً بحالة "تم التقييم".
            $completedEvaluationsCount = 0;

            foreach ($evaluations as $evaluationRow) {
                $score = $evaluationRow['supervisor_score'] ?? null;

                if ($score !== null && $score !== '') {
                    $completedEvaluationsCount++;
                }
            }

        } catch (\Exception $e) {
            $evaluations = [];
            $completedEvaluationsCount = 0;
        }

        require_once __DIR__ . '/../Views/supervisor/evaluations.php';
    }

    public function evaluate() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $supervisor_id = $this->resolveCurrentSupervisorId();
        $studentId = $_GET['student_id'] ?? null;

        if (!$studentId) {
            header("Location: /field-training-system/public/supervisor/evaluations");
            exit;
        }

        $student = null;
        $evaluation = null;

        try {
            if ($supervisor_id > 0 && !$this->model->isStudentAssignedToSupervisor((int) $studentId, $supervisor_id)) {
                header("Location: /field-training-system/public/supervisor/evaluations");
                exit;
            }

            $sql = "
                SELECT 
                    s.student_id,
                    COALESCE(u.full_name, 'طالب غير معروف') AS student_name,
                    COALESCE(s.student_number, '-') AS academic_id,
                    COALESCE(c.company_name, 'غير محدد') AS company_name,
                    c.company_id AS institution_id,
                    e.attendance_score,
                    e.performance_score,
                    e.skills_score,
                    e.commitment_score,
                    e.total_score,
                    e.comments,
                    e.evaluation_id
                FROM students s
                LEFT JOIN users u ON s.user_id = u.user_id
                LEFT JOIN training_requests tr ON s.student_id = tr.student_id
                LEFT JOIN companies c ON tr.company_id = c.company_id
                LEFT JOIN evaluations e ON s.student_id = e.student_id
                    AND e.supervisor_id IS NOT NULL AND e.supervisor_id > 0
                WHERE s.student_id = ?
                LIMIT 1
            ";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$studentId]);
            $student = $stmt->fetch(\PDO::FETCH_ASSOC);

        } catch (\Exception $e) {
            $student = null;
        }

        if (!$student) {
            header("Location: /field-training-system/public/supervisor/evaluations");
            exit;
        }

        require_once __DIR__ . '/../Views/supervisor/evaluate.php';
    }

    public function saveEvaluation() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }

            $studentId = (int) ($_POST['student_id'] ?? 0);
            $totalScore = $_POST['total_score'] ?? null;
            $comments = trim($_POST['comments'] ?? '');

            if ($studentId > 0 && $totalScore !== null && $totalScore !== '') {
                try {
                    $pdo = $this->pdo;
                    $supervisorId = $this->resolveCurrentSupervisorId();
                    if ($supervisorId <= 0) {
                        throw new \RuntimeException('تعذر تحديد هوية المشرف.');
                    }
                    if (!$this->model->isStudentAssignedToSupervisor($studentId, $supervisorId)) {
                        throw new \RuntimeException('هذا الطالب غير مكلف لك.');
                    }

                    $hasWorkflow = false;
                    try {
                        $col = $pdo->query("SHOW COLUMNS FROM evaluations LIKE 'workflow_status'");
                        $hasWorkflow = (bool) $col->fetch();
                    } catch (\Throwable $e) {
                        $hasWorkflow = false;
                    }

                    $checkStmt = $pdo->prepare("
                        SELECT evaluation_id, workflow_status
                        FROM evaluations
                        WHERE student_id = ?
                          AND (
                                (supervisor_id IS NOT NULL AND supervisor_id > 0)
                             OR ((supervisor_id IS NULL OR supervisor_id = 0) AND (institution_id IS NULL OR institution_id = 0))
                          )
                        ORDER BY evaluation_id DESC
                        LIMIT 1
                    ");
                    $checkStmt->execute([$studentId]);
                    $exists = $checkStmt->fetch(PDO::FETCH_ASSOC);

                    if ($exists) {
                        if ($hasWorkflow) {
                            $currentWf = $exists['workflow_status'] ?? 'draft';
                            // لا تُرجع حالة «أُرسل للقبول» إلى مسودة عند التعديل
                            if ($currentWf === 'sent_to_admission') {
                                $updateStmt = $pdo->prepare("
                                    UPDATE evaluations
                                    SET supervisor_id = ?,
                                        total_score = ?,
                                        comments = ?,
                                        evaluation_date = CURDATE()
                                    WHERE evaluation_id = ?
                                ");
                                $updateStmt->execute([
                                    $supervisorId,
                                    $totalScore,
                                    $comments,
                                    $exists['evaluation_id']
                                ]);
                            } else {
                                $updateStmt = $pdo->prepare("
                                    UPDATE evaluations
                                    SET supervisor_id = ?,
                                        total_score = ?,
                                        comments = ?,
                                        evaluation_date = CURDATE(),
                                        workflow_status = 'draft'
                                    WHERE evaluation_id = ?
                                ");
                                $updateStmt->execute([
                                    $supervisorId,
                                    $totalScore,
                                    $comments,
                                    $exists['evaluation_id']
                                ]);
                            }
                        } else {
                            $updateStmt = $pdo->prepare("
                                UPDATE evaluations
                                SET supervisor_id = ?,
                                    total_score = ?,
                                    comments = ?,
                                    evaluation_date = CURDATE()
                                WHERE evaluation_id = ?
                            ");
                            $updateStmt->execute([
                                $supervisorId,
                                $totalScore,
                                $comments,
                                $exists['evaluation_id']
                            ]);
                        }
                    } else {
                        if ($hasWorkflow) {
                            $insertStmt = $pdo->prepare("
                                INSERT INTO evaluations
                                (student_id, supervisor_id, attendance_score, performance_score, skills_score, commitment_score, total_score, comments, evaluation_date, workflow_status)
                                VALUES (?, ?, 0, 0, 0, 0, ?, ?, CURDATE(), 'draft')
                            ");
                        } else {
                            $insertStmt = $pdo->prepare("
                                INSERT INTO evaluations
                                (student_id, supervisor_id, attendance_score, performance_score, skills_score, commitment_score, total_score, comments, evaluation_date)
                                VALUES (?, ?, 0, 0, 0, 0, ?, ?, CURDATE())
                            ");
                        }
                        $insertStmt->execute([$studentId, $supervisorId, $totalScore, $comments]);
                    }

                    $_SESSION['success_message'] = 'تم حفظ تقييم المشرف. يمكنك إرساله للقبول والتسجيل من الجدول.';
                    header('Location: /field-training-system/public/supervisor/evaluations');
                    exit;

                } catch (PDOException $e) {
                    die("خطأ في قاعدة البيانات: " . $e->getMessage());
                }
            }
        }
        
        header('Location: /field-training-system/public/supervisor/evaluations');
        exit;
    }

    /**
     * إرسال تقييم المشرف للقبول والتسجيل.
     */
    public function sendEvaluationToAdmission()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /field-training-system/public/supervisor/evaluations');
            exit;
        }

        $supervisorId = $this->resolveCurrentSupervisorId();
        $evaluationId = (int) ($_POST['evaluation_id'] ?? 0);
        $studentId = (int) ($_POST['student_id'] ?? 0);

        try {
            if ($supervisorId <= 0) {
                throw new \RuntimeException('تعذر تحديد هوية المشرف.');
            }

            // إن لم يُمرَّر evaluation_id، ابحث عن آخر تقييم للمشرف لهذا الطالب
            if ($evaluationId <= 0 && $studentId > 0) {
                $find = $this->pdo->prepare("
                    SELECT evaluation_id FROM evaluations
                    WHERE student_id = ? AND supervisor_id = ?
                    ORDER BY evaluation_id DESC LIMIT 1
                ");
                $find->execute([$studentId, $supervisorId]);
                $evaluationId = (int) ($find->fetchColumn() ?: 0);
            }

            if ($evaluationId <= 0) {
                throw new \RuntimeException('لا يوجد تقييم مشرف لإرساله. احفظ التقييم أولاً.');
            }

            require_once __DIR__ . '/../Models/Evaluation.php';
            $evalModel = new \App\Models\Evaluation();

            $rowStmt = $this->pdo->prepare("
                SELECT evaluation_id, student_id, total_score, workflow_status
                FROM evaluations
                WHERE evaluation_id = ? AND supervisor_id = ?
                LIMIT 1
            ");
            $rowStmt->execute([$evaluationId, $supervisorId]);
            $row = $rowStmt->fetch(PDO::FETCH_ASSOC);
            if (!$row) {
                throw new \RuntimeException('التقييم غير موجود أو لا يخصك.');
            }
            if (($row['workflow_status'] ?? '') === 'sent_to_admission') {
                $_SESSION['success_message'] = 'هذا التقييم مُرسل مسبقاً للقبول والتسجيل.';
                header('Location: /field-training-system/public/supervisor/evaluations');
                exit;
            }
            if ($row['total_score'] === null || $row['total_score'] === '') {
                throw new \RuntimeException('يجب إدخال درجة التقييم قبل الإرسال.');
            }

            if (!$evalModel->sendSupervisorEvaluationToAdmission($evaluationId, $supervisorId)) {
                throw new \RuntimeException('تعذر تحديث حالة الإرسال.');
            }

            $studentName = '';
            try {
                $n = $this->pdo->prepare("
                    SELECT COALESCE(u.full_name, CONCAT('طالب ', s.student_id))
                    FROM students s LEFT JOIN users u ON u.user_id = s.user_id
                    WHERE s.student_id = ? LIMIT 1
                ");
                $n->execute([(int) $row['student_id']]);
                $studentName = (string) ($n->fetchColumn() ?: '');
            } catch (\Throwable $e) {}

            $evalModel->notifyAdmissionUsers(
                'تقييم تدريب ميداني من المشرف',
                'وصلك تقييم المشرف الأكاديمي للطالب: ' . ($studentName ?: ('#' . $row['student_id'])) . '. راجع صفحة تقييمات التدريب الميداني.'
            );

            $_SESSION['success_message'] = 'تم إرسال التقييم للقبول والتسجيل بنجاح.';
        } catch (\Exception $e) {
            $_SESSION['error_message'] = 'فشل الإرسال: ' . $e->getMessage();
        }

        header('Location: /field-training-system/public/supervisor/evaluations');
        exit;
    }

    public function notifications() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $userId = (int) ($_SESSION['user_id'] ?? 0);
        $notifications = [];
        $search = trim((string) ($_GET['search'] ?? ''));
        $typeFilter = trim((string) ($_GET['type'] ?? ''));

        if ($userId <= 0) {
            $_SESSION['error_message'] = 'تعذر تحديد حساب المشرف الحالي.';
            require_once __DIR__ . '/../Views/supervisor/notifications.php';
            return;
        }

        try {
            $columns = [];
            $colsStmt = $this->pdo->query("SHOW COLUMNS FROM notifications");

            foreach ($colsStmt->fetchAll(PDO::FETCH_ASSOC) as $col) {
                if (!empty($col['Field'])) {
                    $columns[$col['Field']] = true;
                }
            }

            // دعم اسم المفتاح الأساسي في جميع نسخ الجدول.
            if (isset($columns['notification_id'])) {
                $idColumn = 'notification_id';
            } elseif (isset($columns['id'])) {
                $idColumn = 'id';
            } else {
                throw new \RuntimeException('جدول notifications لا يحتوي مفتاح إشعار معروف.');
            }

            $typeSelect = isset($columns['type'])
                ? "COALESCE(type, 'info') AS type"
                : "'info' AS type";

            $targetUrlSelect = isset($columns['target_url'])
                ? "target_url"
                : "NULL AS target_url";

            $createdAtSelect = isset($columns['created_at'])
                ? "created_at"
                : "NULL AS created_at";

            $isReadSelect = isset($columns['is_read'])
                ? "COALESCE(is_read, 0) AS is_read"
                : "0 AS is_read";

            $sql = "
                SELECT
                    {$idColumn} AS id,
                    title,
                    message,
                    {$createdAtSelect},
                    {$isReadSelect},
                    {$typeSelect},
                    {$targetUrlSelect}
                FROM notifications
                WHERE user_id = :user_id
            ";

            $params = [':user_id' => $userId];

            if ($search !== '') {
                $sql .= " AND (title LIKE :search_title OR message LIKE :search_message)";
                $params[':search_title'] = '%' . $search . '%';
                $params[':search_message'] = '%' . $search . '%';
            }

            if ($typeFilter !== '' && isset($columns['type'])) {
                $sql .= " AND type = :type";
                $params[':type'] = $typeFilter;
            }

            $sql .= " ORDER BY {$idColumn} DESC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (\Throwable $e) {
            $notifications = [];
            $_SESSION['error_message'] = 'تعذر تحميل الإشعارات: ' . $e->getMessage();
        }

        require_once __DIR__ . '/../Views/supervisor/notifications.php';
    }

    public function markNotificationRead() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /field-training-system/public/supervisor/notifications');
            exit;
        }

        $userId = (int) ($_SESSION['user_id'] ?? 0);
        $notificationId = (int) ($_POST['notification_id'] ?? $_POST['id'] ?? 0);

        try {
            if ($userId <= 0 || $notificationId <= 0) {
                throw new \RuntimeException('بيانات الإشعار غير صحيحة.');
            }

            $columns = [];
            $colsStmt = $this->pdo->query("SHOW COLUMNS FROM notifications");
            foreach ($colsStmt->fetchAll(PDO::FETCH_ASSOC) as $col) {
                if (!empty($col['Field'])) {
                    $columns[$col['Field']] = true;
                }
            }

            $idColumn = isset($columns['notification_id'])
                ? 'notification_id'
                : (isset($columns['id']) ? 'id' : null);

            if ($idColumn === null) {
                throw new \RuntimeException('تعذر تحديد مفتاح الإشعار.');
            }

            if (!isset($columns['is_read'])) {
                throw new \RuntimeException('جدول notifications لا يحتوي عمود is_read.');
            }

            $stmt = $this->pdo->prepare("
                UPDATE notifications
                SET is_read = 1
                WHERE {$idColumn} = ? AND user_id = ?
            ");
            $stmt->execute([$notificationId, $userId]);

            $_SESSION['success_message'] = 'تم تحديد الإشعار كمقروء.';
        } catch (\Throwable $e) {
            $_SESSION['error_message'] = 'تعذر تحديث الإشعار: ' . $e->getMessage();
        }

        header('Location: /field-training-system/public/supervisor/notifications');
        exit;
    }

    public function markAllNotificationsRead() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /field-training-system/public/supervisor/notifications');
            exit;
        }

        $userId = (int) ($_SESSION['user_id'] ?? 0);

        try {
            if ($userId <= 0) {
                throw new \RuntimeException('تعذر تحديد حساب المشرف الحالي.');
            }

            $stmt = $this->pdo->prepare("
                UPDATE notifications
                SET is_read = 1
                WHERE user_id = ? AND COALESCE(is_read, 0) = 0
            ");
            $stmt->execute([$userId]);

            $_SESSION['success_message'] = 'تم تحديد جميع الإشعارات كمقروء.';
        } catch (\Throwable $e) {
            $_SESSION['error_message'] = 'تعذر تحديث الإشعارات: ' . $e->getMessage();
        }

        header('Location: /field-training-system/public/supervisor/notifications');
        exit;
    }

    private function createSupervisorNotification(
        int $userId,
        string $title,
        string $message,
        string $type = 'info',
        ?string $targetUrl = null
    ): void {
        if ($userId <= 0) {
            return;
        }

        try {
            $columns = [];
            $colsStmt = $this->pdo->query("SHOW COLUMNS FROM notifications");
            foreach ($colsStmt->fetchAll(PDO::FETCH_ASSOC) as $col) {
                if (!empty($col['Field'])) {
                    $columns[$col['Field']] = true;
                }
            }

            $fields = ['user_id', 'title', 'message', 'is_read'];
            $values = [$userId, $title, $message, 0];
            $placeholders = ['?', '?', '?', '?'];

            if (isset($columns['type'])) {
                $fields[] = 'type';
                $values[] = $type;
                $placeholders[] = '?';
            }

            if (isset($columns['target_url'])) {
                $fields[] = 'target_url';
                $values[] = $targetUrl;
                $placeholders[] = '?';
            }

            if (isset($columns['created_at'])) {
                $fields[] = 'created_at';
                $placeholders[] = 'NOW()';
            }

            $sql = "
                INSERT INTO notifications (" . implode(', ', $fields) . ")
                VALUES (" . implode(', ', $placeholders) . ")
            ";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($values);

        } catch (\Throwable $e) {
            // لا نوقف العملية الأساسية إذا فشل إنشاء الإشعار.
        }
    }


    public function settings() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $userId = (int) ($_SESSION['user_id'] ?? 0);
        $supervisor = [];

        try {
            if ($userId <= 0) {
                throw new \RuntimeException('تعذر تحديد حساب المستخدم الحالي.');
            }

            $stmt = $this->pdo->prepare("
                SELECT
                    user_id,
                    full_name,
                    email,
                    phone,
                    department,
                    college,
                    profile_image
                FROM users
                WHERE user_id = ?
                LIMIT 1
            ");
            $stmt->execute([$userId]);
            $supervisor = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

            if (!$supervisor) {
                throw new \RuntimeException('لم يتم العثور على بيانات المشرف.');
            }

            $_SESSION['supervisor_name']       = $supervisor['full_name'] ?? '';
            $_SESSION['supervisor_email']      = $supervisor['email'] ?? '';
            $_SESSION['supervisor_phone']      = $supervisor['phone'] ?? '';
            $_SESSION['supervisor_department'] = $supervisor['department'] ?? '';
            $_SESSION['supervisor_college']    = $supervisor['college'] ?? '';
            $_SESSION['profile_image']         = $supervisor['profile_image'] ?? '';

        } catch (\Throwable $e) {
            $_SESSION['error_message'] = 'تعذر تحميل بيانات الحساب: ' . $e->getMessage();
        }

        require_once __DIR__ . '/../Views/supervisor/settings.php';
    }

public function updateProfile() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // جلب معرف المستخدم والتأكد منه
        $userId = $_SESSION['user_id'] ?? $_SESSION['supervisor_id'] ?? null;
        if (!$userId) {
            $_SESSION['error_message'] = "خطأ: جلسة المستخدم انتهت أو لم يتم التعرف على الحساب.";
            header('Location: /field-training-system/public/supervisor/settings');
            exit;
        }

        $name       = trim($_POST['name'] ?? '');
        $email      = trim($_POST['email'] ?? '');
        $phone      = trim($_POST['phone'] ?? '');
        $department = trim($_POST['department'] ?? '');
        $college    = trim($_POST['college'] ?? '');

        try {
            // جلب البريد الحالي المسجل في قاعدة البيانات لهذا المستخدم بالذات
            $stmtCurrent = $this->pdo->prepare("SELECT email FROM users WHERE user_id = ?");
            $stmtCurrent->execute([$userId]);
            $currentUser = $stmtCurrent->fetch();
            $currentEmail = $currentUser['email'] ?? '';

            // التحقق من تكرار البريد فقط إذا قام المستخدم بتغييره وأصبح مختلفاً عن بريده الحالي
            if (!empty($email) && $email !== $currentEmail) {
                $checkEmail = $this->pdo->prepare("SELECT user_id FROM users WHERE email = ? AND user_id != ?");
                $checkEmail->execute([$email, $userId]);
                
                if ($checkEmail->fetch()) {
                    $_SESSION['error_message'] = "خطأ في التحديث: البريد الإلكتروني مستخدم بالفعل من قبل حساب آخر.";
                    header('Location: /field-training-system/public/supervisor/settings');
                    exit;
                }
            } else {
                $email = $currentEmail;
            }

            $imageName = null;

            // معالجة رفع الصورة الشخصية
            if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
                $fileTmpPath = $_FILES['profile_image']['tmp_name'];
                $fileName = $_FILES['profile_image']['name'];
                $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                
                $allowedExtensions = ['jpg', 'jpeg', 'png'];
                if (in_array($fileExtension, $allowedExtensions)) {
                    $newFileName = 'sup_' . $userId . '_' . time() . '.' . $fileExtension;
                    $uploadFileDir = __DIR__ . '/../../public/uploads/supervisors/';
                    
                    if (!is_dir($uploadFileDir)) {
                        mkdir($uploadFileDir, 0755, true);
                    }
                    
                    $dest_path = $uploadFileDir . $newFileName;
                    if(move_uploaded_file($fileTmpPath, $dest_path)) {
                        $imageName = $newFileName;
                    }
                }
            }

            // تنفيذ التحديث في قاعدة البيانات
            if ($imageName) {
                $stmt = $this->pdo->prepare("UPDATE users SET full_name = ?, email = ?, phone = ?, department = ?, college = ?, profile_image = ? WHERE user_id = ?");
                $stmt->execute([$name, $email, $phone, $department, $college, $imageName, $userId]);
                $_SESSION['profile_image'] = $imageName;
            } else {
                $stmt = $this->pdo->prepare("UPDATE users SET full_name = ?, email = ?, phone = ?, department = ?, college = ? WHERE user_id = ?");
                $stmt->execute([$name, $email, $phone, $department, $college, $userId]);
            }
            
            // جلب البيانات المحدثة مباشرة من قاعدة البيانات لضمان دقتها في الجلسة
            $stmtRefresh = $this->pdo->prepare("SELECT * FROM users WHERE user_id = ?");
            $stmtRefresh->execute([$userId]);
            $updatedUser = $stmtRefresh->fetch();

            // تحديث بيانات الجلسة (Session) بالاسم الحقيقي المباشر من قاعدة البيانات
            $_SESSION['supervisor_name'] = $updatedUser['full_name'];
            $_SESSION['supervisor_email'] = $updatedUser['email'];
            $_SESSION['supervisor_phone'] = $updatedUser['phone'];
            $_SESSION['supervisor_department'] = $updatedUser['department'];
            $_SESSION['supervisor_college'] = $updatedUser['college'];

            $_SESSION['success_message'] = "تم تحديث البيانات الشخصية بنجاح";
        } catch (\Exception $e) {
            $_SESSION['error_message'] = "خطأ في التحديث: " . $e->getMessage();
        }

        header('Location: /field-training-system/public/supervisor/settings');
        exit;
    }

    public function updatePassword() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // منع استخدام رقم افتراضي خطير (مثل 1) وحماية الحسابات
        $userId = $_SESSION['user_id'] ?? $_SESSION['supervisor_id'] ?? null;
        if (!$userId) {
            $_SESSION['error_message'] = "خطأ: انتهت الجلسة، يرجى تسجيل الدخول مجدداً.";
            header('Location: /field-training-system/public/supervisor/settings');
            exit;
        }

        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword     = $_POST['new_password'] ?? '';

        try {
            $stmt = $this->pdo->prepare("SELECT password FROM users WHERE user_id = ?");
            $stmt->execute([$userId]);
            $user = $stmt->fetch();

            if ($user && password_verify($currentPassword, $user['password'])) {
                $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                $updateStmt = $this->pdo->prepare("UPDATE users SET password = ? WHERE user_id = ?");
                $updateStmt->execute([$hashedPassword, $userId]);
                
                $_SESSION['success_message'] = "تم تغيير كلمة المرور بنجاح";
            } else {
                $_SESSION['error_message'] = "كلمة المرور الحالية غير صحيحة";
            }
        } catch (\Exception $e) {
            $_SESSION['error_message'] = "خطأ في تغيير كلمة المرور: " . $e->getMessage();
        }

        header('Location: /field-training-system/public/supervisor/settings');
        exit;
    }

    public function updateNotificationSettings() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /field-training-system/public/supervisor/settings');
            exit;
        }

        $userId = (int) ($_SESSION['user_id'] ?? 0);

        if ($userId <= 0) {
            $_SESSION['error_message'] = 'تعذر تحديد حساب المستخدم الحالي.';
            header('Location: /field-training-system/public/supervisor/settings');
            exit;
        }

        $emailNotif   = isset($_POST['email_notif']) ? 1 : 0;
        $visitNotif   = isset($_POST['visit_notif']) ? 1 : 0;
        $requestNotif = isset($_POST['request_notif']) ? 1 : 0;

        try {
            // إنشاء جدول التفضيلات تلقائياً إن لم يكن موجوداً.
            $this->pdo->exec("
                CREATE TABLE IF NOT EXISTS supervisor_notification_settings (
                    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    user_id INT NOT NULL UNIQUE,
                    email_notif TINYINT(1) NOT NULL DEFAULT 1,
                    visit_notif TINYINT(1) NOT NULL DEFAULT 1,
                    request_notif TINYINT(1) NOT NULL DEFAULT 1,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    INDEX idx_supervisor_notification_user (user_id)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");

            $stmt = $this->pdo->prepare("
                INSERT INTO supervisor_notification_settings
                    (user_id, email_notif, visit_notif, request_notif)
                VALUES (?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE
                    email_notif = VALUES(email_notif),
                    visit_notif = VALUES(visit_notif),
                    request_notif = VALUES(request_notif)
            ");
            $stmt->execute([$userId, $emailNotif, $visitNotif, $requestNotif]);

            $_SESSION['success_message'] = 'تم حفظ تفضيلات الإشعارات بنجاح.';
        } catch (\Throwable $e) {
            $_SESSION['error_message'] = 'تعذر حفظ تفضيلات الإشعارات: ' . $e->getMessage();
        }

        header('Location: /field-training-system/public/supervisor/settings');
        exit;
    }


    public function handleRequestAction() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_request'])) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $supervisor_id = $this->resolveCurrentSupervisorId();

            $this->model->updateRequestStatus(
                intval($_POST['request_id']),
                $supervisor_id,
                $_POST['status'],
                $_POST['notes'] ?? ''
            );
            
            header("Location: /field-training-system/public/supervisor/pending-requests?success=1");
            exit;
        }
    }

    public function handleReportReview() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['review_report'])) {
            $this->model->updateReportStatus(
                intval($_POST['report_id']),
                $_POST['status'],
                $_POST['supervisor_comment'] ?? ''
            );

            header("Location: /field-training-system/public/supervisor/reports?success=1");
            exit;
        }
    }

    public function handleAddEvaluation() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_eval'])) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $supervisor_id = $this->resolveCurrentSupervisorId();

            $att = floatval($_POST['attendance_score']);
            $perf = floatval($_POST['performance_score']);
            $skills = floatval($_POST['skills_score']);
            $com = floatval($_POST['commitment_score']);
            $total = $att + $perf + $skills + $com;

            $data = [
                ':student_id' => intval($_POST['student_id']),
                ':supervisor_id' => $supervisor_id,
                ':institution_id' => intval($_POST['institution_id'] ?? 1),
                ':attendance_score' => $att,
                ':performance_score' => $perf,
                ':skills_score' => $skills,
                ':commitment_score' => $com,
                ':total_score' => $total,
                ':comments' => $_POST['comments'] ?? ''
            ];

            $this->model->saveEvaluation($data);
            
            header("Location: /field-training-system/public/supervisor/evaluations?success=1");
            exit;
        }
    }

    public function updateRequestStatus() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $supervisor_id = $this->resolveCurrentSupervisorId();

            $requestId = $_POST['request_id'] ?? null;
            $status = $_POST['status'] ?? null;

            if ($requestId && in_array($status, ['approved', 'rejected'])) {
                $this->model->updateRequestStatus(
                    intval($requestId),
                    $supervisor_id,
                    $status,
                    $_POST['notes'] ?? ''
                );
            }

            header('Location: /field-training-system/public/supervisor/dashboard');
            exit;
        }
    }

    /**
     * حفظ وجدولة زيارة ميدانية جديدة.
     */
    public function storeFieldVisit()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (
            !isset($_SESSION['user_id']) ||
            !Auth::isSupervisorRole($_SESSION['role'] ?? '')
        ) {
            header('Location: /field-training-system/public/login');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /field-training-system/public/supervisor/visits');
            exit();
        }

        $supervisorId = $this->resolveCurrentSupervisorId();
        $studentId = (int) ($_POST['student_id'] ?? 0);
        $visitDate = trim((string) ($_POST['visit_date'] ?? ''));
        $rawVisitTime = trim((string) ($_POST['visit_time'] ?? ''));
        $notes = trim((string) ($_POST['notes'] ?? ''));

        try {
            if ($supervisorId <= 0) {
                throw new \RuntimeException('تعذر تحديد هوية المشرف.');
            }

            if ($studentId <= 0 || $visitDate === '' || $rawVisitTime === '') {
                throw new \RuntimeException('يرجى تعبئة الطالب وتاريخ ووقت الزيارة.');
            }

            // توحيد الأرقام العربية/الفارسية إلى الإنجليزية
            $rawVisitTime = strtr($rawVisitTime, [
                '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
                '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
                '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
                '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
            ]);

            $rawVisitTime = preg_replace('/\s+/u', ' ', trim($rawVisitTime));

            // دعم القيم القياسية من input[type=time] مثل 12:30 أو 12:30:00
            if (preg_match('/^(\d{1,2}):(\d{2})(?::(\d{2}))?$/', $rawVisitTime, $m)) {
                $hour = (int) $m[1];
                $minute = (int) $m[2];
                $second = isset($m[3]) ? (int) $m[3] : 0;

                if ($hour > 23 || $minute > 59 || $second > 59) {
                    throw new \RuntimeException('وقت الزيارة غير صحيح.');
                }

                $visitTime = sprintf('%02d:%02d:%02d', $hour, $minute, $second);

            // دعم صيغة عربية/إنجليزية 12 ساعة إن وصل المتصفح بها
            } elseif (preg_match('/^(\d{1,2}):(\d{2})\s*(ص|م|AM|PM)$/iu', $rawVisitTime, $m)) {
                $hour = (int) $m[1];
                $minute = (int) $m[2];
                $period = mb_strtoupper($m[3], 'UTF-8');

                if ($hour < 1 || $hour > 12 || $minute > 59) {
                    throw new \RuntimeException('وقت الزيارة غير صحيح.');
                }

                $isPm = ($period === 'م' || $period === 'PM');

                if ($isPm && $hour < 12) {
                    $hour += 12;
                } elseif (!$isPm && $hour === 12) {
                    $hour = 0;
                }

                $visitTime = sprintf('%02d:%02d:00', $hour, $minute);
            } else {
                throw new \RuntimeException('صيغة وقت الزيارة غير صحيحة.');
            }

            // التحقق من ارتباط الطالب بالمشرف بنفس منطق بقية النظام
            $isLinked = false;

            try {
                $isLinked = $this->model->isStudentAssignedToSupervisor(
                    $studentId,
                    $supervisorId
                );
            } catch (\Throwable $e) {
                $isLinked = false;
            }

            // fallback للحالات التي يكون الربط فيها محفوظاً في جداول التدريب مباشرة
            if (!$isLinked) {
                $check = $this->pdo->prepare("
                    SELECT 1
                    FROM (
                        SELECT student_id, supervisor_id
                        FROM training_assignments

                        UNION ALL

                        SELECT student_id, supervisor_id
                        FROM training_requests

                        UNION ALL

                        SELECT student_id, supervisor_id
                        FROM training_student_company
                    ) x
                    WHERE x.student_id = ?
                      AND x.supervisor_id = ?
                    LIMIT 1
                ");
                $check->execute([$studentId, $supervisorId]);
                $isLinked = (bool) $check->fetchColumn();
            }

            if (!$isLinked) {
                throw new \RuntimeException('هذا الطالب غير مرتبط بالمشرف الحالي.');
            }

            // منع إنشاء نفس الزيارة مرتين لنفس الطالب والمشرف والتاريخ والوقت
            $duplicate = $this->pdo->prepare("
                SELECT visit_id
                FROM field_visits
                WHERE supervisor_id = ?
                  AND student_id = ?
                  AND visit_date = ?
                  AND visit_time = ?
                LIMIT 1
            ");
            $duplicate->execute([
                $supervisorId,
                $studentId,
                $visitDate,
                $visitTime
            ]);

            if ($duplicate->fetchColumn()) {
                throw new \RuntimeException('هذه الزيارة مسجلة مسبقاً بنفس التاريخ والوقت.');
            }

            $stmt = $this->pdo->prepare("
                INSERT INTO field_visits
                    (supervisor_id, student_id, visit_date, visit_time, status, notes)
                VALUES
                    (?, ?, ?, ?, 'upcoming', ?)
            ");

            $stmt->execute([
                $supervisorId,
                $studentId,
                $visitDate,
                $visitTime,
                $notes !== '' ? $notes : null
            ]);

            $_SESSION['success_message'] =
                'تمت جدولة الزيارة الميدانية بنجاح الساعة ' . substr($visitTime, 0, 5) . '.';

            $currentUserId = (int) ($_SESSION['user_id'] ?? 0);
            $this->createSupervisorNotification(
                $currentUserId,
                'زيارة ميدانية مجدولة',
                'تمت جدولة زيارة ميدانية بتاريخ ' . $visitDate . ' الساعة ' . substr($visitTime, 0, 5) . '.',
                'visit',
                '/field-training-system/public/supervisor/visits'
            );

        } catch (\Throwable $e) {
            $_SESSION['error_message'] = 'تعذر حفظ الزيارة: ' . $e->getMessage();
        }

        header('Location: /field-training-system/public/supervisor/visits');
        exit();
    }

    public function fieldVisits()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (
            !isset($_SESSION['user_id']) ||
            !Auth::isSupervisorRole($_SESSION['role'] ?? '')
        ) {
            header('Location: /field-training-system/public/login');
            exit();
        }

        $supervisorId = $this->resolveCurrentSupervisorId();

        $stats = [
            'total_visits'     => 0,
            'completed_visits' => 0,
            'upcoming_visits'  => 0
        ];

        $visits = [];
        $studentsList = [];

        try {
            $stmt = $this->pdo->prepare("
                SELECT COUNT(*)
                FROM field_visits
                WHERE supervisor_id = ?
            ");
            $stmt->execute([$supervisorId]);
            $stats['total_visits'] = (int) $stmt->fetchColumn();

            $stmt = $this->pdo->prepare("
                SELECT COUNT(*)
                FROM field_visits
                WHERE supervisor_id = ?
                  AND status = 'completed'
            ");
            $stmt->execute([$supervisorId]);
            $stats['completed_visits'] = (int) $stmt->fetchColumn();

            $stmt = $this->pdo->prepare("
                SELECT COUNT(*)
                FROM field_visits
                WHERE supervisor_id = ?
                  AND status = 'upcoming'
            ");
            $stmt->execute([$supervisorId]);
            $stats['upcoming_visits'] = (int) $stmt->fetchColumn();

            $query = "
                SELECT
                    fv.*,
                    COALESCE(
                        u.full_name,
                        tsc.student_name,
                        'طالب'
                    ) AS student_name,
                    COALESCE(
                        tsc.company_name,
                        c.company_name,
                        'تدريب ميداني'
                    ) AS company_name
                FROM field_visits fv
                INNER JOIN students s
                    ON fv.student_id = s.student_id
                LEFT JOIN users u
                    ON s.user_id = u.user_id
                LEFT JOIN training_student_company tsc
                    ON tsc.student_id = fv.student_id
                   AND tsc.supervisor_id = fv.supervisor_id
                   AND tsc.status IN ('pending', 'active')
                LEFT JOIN companies c
                    ON c.company_id = tsc.company_id
                WHERE fv.supervisor_id = ?
                ORDER BY fv.visit_date DESC, fv.visit_time DESC
            ";

            $stmt = $this->pdo->prepare($query);
            $stmt->execute([$supervisorId]);
            $visits = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $queryStudents = "
                SELECT DISTINCT
                    s.student_id,
                    COALESCE(
                        u.full_name,
                        tsc.student_name,
                        CONCAT('طالب رقم ', s.student_id)
                    ) AS student_name,
                    COALESCE(
                        NULLIF(tsc.company_name, ''),
                        c.company_name,
                        c2.company_name,
                        'تدريب ميداني'
                    ) AS company_name
                FROM students s
                LEFT JOIN users u
                    ON u.user_id = s.user_id

                /* تسجيل الطالب لدى المؤسسة إن وجد */
                LEFT JOIN training_student_company tsc
                    ON tsc.student_id = s.student_id
                   AND tsc.supervisor_id = :supervisor_id_tsc
                   AND tsc.status IN ('pending', 'active')

                LEFT JOIN companies c
                    ON c.company_id = tsc.company_id

                /* التكليف الفعلي للمشرف - وهو نفس المصدر المستخدم في صفحة الطلاب */
                LEFT JOIN training_assignments ta
                    ON ta.student_id = s.student_id
                   AND ta.supervisor_id = :supervisor_id_ta
                   AND ta.status IN ('pending', 'active', 'approved', 'completed')

                LEFT JOIN companies c2
                    ON c2.company_id = ta.company_id

                /* دعم الطلبات القديمة/المعتمدة أيضاً */
                LEFT JOIN training_requests tr
                    ON tr.student_id = s.student_id
                   AND tr.supervisor_id = :supervisor_id_tr
                   AND tr.status IN ('pending', 'approved', 'completed')

                WHERE
                    tsc.id IS NOT NULL
                    OR ta.assignment_id IS NOT NULL
                    OR tr.request_id IS NOT NULL

                ORDER BY student_name ASC
            ";

            $stmt = $this->pdo->prepare($queryStudents);
            $stmt->execute([
                ':supervisor_id_tsc' => $supervisorId,
                ':supervisor_id_ta'  => $supervisorId,
                ':supervisor_id_tr'  => $supervisorId
            ]);

            $studentsList = $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (\Throwable $e) {
            $visits = [];
            $studentsList = [];

            $_SESSION['error_message'] =
                'خطأ في تحميل الزيارات الميدانية: ' . $e->getMessage();
        }

        require_once __DIR__ . '/../Views/supervisor/field_visits.php';
    }


    /**
     * عرض تفاصيل الزيارة الميدانية والتقرير والملاحظات.
     */
    public function fieldVisitDetails()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (
            !isset($_SESSION['user_id']) ||
            !Auth::isSupervisorRole($_SESSION['role'] ?? '')
        ) {
            header('Location: /field-training-system/public/login');
            exit();
        }

        $supervisorId = $this->resolveCurrentSupervisorId();
        $visitId = (int) ($_GET['id'] ?? 0);

        if ($visitId <= 0) {
            $_SESSION['error_message'] = 'معرف الزيارة غير صحيح.';
            header('Location: /field-training-system/public/supervisor/visits');
            exit();
        }

        try {
            $stmt = $this->pdo->prepare("
                SELECT
                    fv.visit_id,
                    fv.supervisor_id,
                    fv.student_id,
                    fv.visit_date,
                    fv.visit_time,
                    fv.status,
                    fv.notes,
                    fv.created_at,
                    COALESCE(u.full_name, tsc.student_name, CONCAT('طالب رقم ', fv.student_id)) AS student_name,
                    COALESCE(NULLIF(s.student_number, ''), tsc.student_number, '-') AS academic_id,
                    COALESCE(NULLIF(s.academic_major, ''), tsc.specialization, 'غير محدد') AS academic_major,
                    COALESCE(tsc.company_name, c.company_name, 'جهة تدريب غير محددة') AS company_name
                FROM field_visits fv
                INNER JOIN students s
                    ON s.student_id = fv.student_id
                LEFT JOIN users u
                    ON u.user_id = s.user_id
                LEFT JOIN training_student_company tsc
                    ON tsc.student_id = fv.student_id
                   AND tsc.supervisor_id = fv.supervisor_id
                   AND tsc.status IN ('pending', 'active')
                LEFT JOIN companies c
                    ON c.company_id = tsc.company_id
                WHERE fv.visit_id = ?
                  AND fv.supervisor_id = ?
                ORDER BY tsc.id DESC
                LIMIT 1
            ");
            $stmt->execute([$visitId, $supervisorId]);
            $visit = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$visit) {
                $_SESSION['error_message'] = 'الزيارة غير موجودة أو لا تخص هذا المشرف.';
                header('Location: /field-training-system/public/supervisor/visits');
                exit();
            }

        } catch (\Throwable $e) {
            $_SESSION['error_message'] = 'تعذر تحميل تفاصيل الزيارة: ' . $e->getMessage();
            header('Location: /field-training-system/public/supervisor/visits');
            exit();
        }

        require_once __DIR__ . '/../Views/supervisor/field_visit_details.php';
    }

    /**
     * حفظ تقرير وملاحظات الزيارة الميدانية.
     */
    public function updateFieldVisitDetails()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (
            !isset($_SESSION['user_id']) ||
            !Auth::isSupervisorRole($_SESSION['role'] ?? '')
        ) {
            header('Location: /field-training-system/public/login');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /field-training-system/public/supervisor/visits');
            exit();
        }

        $supervisorId = $this->resolveCurrentSupervisorId();
        $visitId = (int) ($_POST['visit_id'] ?? 0);
        $notes = trim($_POST['notes'] ?? '');
        $status = $_POST['status'] ?? 'upcoming';

        // جدول field_visits عندك يسمح فقط upcoming أو completed.
        if (!in_array($status, ['upcoming', 'completed'], true)) {
            $status = 'upcoming';
        }

        try {
            if ($visitId <= 0) {
                throw new \RuntimeException('معرف الزيارة غير صحيح.');
            }

            $check = $this->pdo->prepare("
                SELECT visit_id
                FROM field_visits
                WHERE visit_id = ? AND supervisor_id = ?
                LIMIT 1
            ");
            $check->execute([$visitId, $supervisorId]);

            if (!$check->fetchColumn()) {
                throw new \RuntimeException('الزيارة غير موجودة أو لا تخص هذا المشرف.');
            }

            $stmt = $this->pdo->prepare("
                UPDATE field_visits
                SET notes = ?, status = ?
                WHERE visit_id = ? AND supervisor_id = ?
            ");
            $stmt->execute([
                $notes !== '' ? $notes : null,
                $status,
                $visitId,
                $supervisorId
            ]);

            $_SESSION['success_message'] = 'تم حفظ تقرير وملاحظات الزيارة بنجاح.';
        } catch (\Throwable $e) {
            $_SESSION['error_message'] = 'تعذر حفظ تقرير الزيارة: ' . $e->getMessage();
        }

        header('Location: /field-training-system/public/supervisor/field-visits/details?id=' . $visitId);
        exit();
    }


}