<?php

namespace App\Controllers;

use Exception;
use PDO;

class InstitutionController
{
    /**
     * دالة مساعدة لعرض الـ Views بشكل آمن وموحد
     */
    protected function renderView($viewName, $data = []) {
        extract($data);
        $viewFile = __DIR__ . '/../Views/' . $viewName . '.php';
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            die("ملف العرض غير موجود: " . $viewName);
        }
    }

    private function getDbConnection()
    {
        $configDbPath = __DIR__ . '/../Config/Database.php';
        if (file_exists($configDbPath)) {
            require_once $configDbPath;
        }

        if (class_exists('\App\Config\Database')) {
            $dbInstance = \App\Config\Database::getInstance();
            return method_exists($dbInstance, 'getConnection') ? $dbInstance->getConnection() : $dbInstance;
        } elseif (class_exists('\App\Core\Database')) {
            $dbInstance = \App\Core\Database::getInstance();
            return method_exists($dbInstance, 'getConnection') ? $dbInstance->getConnection() : $dbInstance;
        } elseif (class_exists('\Database')) {
            $dbInstance = \Database::getInstance();
            return method_exists($dbInstance, 'getConnection') ? $dbInstance->getConnection() : $dbInstance;
        }
        
        if (isset($GLOBALS['db'])) {
            return $GLOBALS['db'];
        }

        throw new \Exception("لم يتم العثور على كلاس Database في المشروع.");
    }

    private function requireInstitutionUser(): int
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (class_exists('\\App\\Core\\Auth') && method_exists('\\App\\Core\\Auth', 'check')) {
            if (!\App\Core\Auth::check()) {
                header('Location: /field-training-system/public/login');
                exit;
            }
            $user = \App\Core\Auth::user();
            $role = method_exists('\\App\\Core\\Auth', 'normalizeRole')
                ? \App\Core\Auth::normalizeRole($user['role'] ?? '')
                : strtolower(trim((string) ($user['role'] ?? '')));

            $ok = in_array($role, ['institution', 'company', 'admin'], true)
                || mb_strpos((string) $role, 'مؤسسة') !== false
                || mb_strpos((string) $role, 'شركة') !== false;

            if (!$ok) {
                http_response_code(403);
                echo 'غير مصرح لك بالوصول إلى لوحة المؤسسة.';
                exit;
            }

            return (int) ($user['user_id'] ?? $_SESSION['user_id'] ?? 0);
        }

        $userId = (int) ($_SESSION['user_id'] ?? 0);
        if ($userId <= 0) {
            header('Location: /field-training-system/public/login');
            exit;
        }
        return $userId;
    }

    /**
     * يحل company_id الحقيقي للحساب الحالي (طلبات التدريب مربوطة بـ companies.company_id).
     */
    private function resolveCompanyId($db, ?int $sessionUserId = null): int
    {
        $userId = $sessionUserId ?: $this->requireInstitutionUser();
        if ($userId <= 0) {
            return 0;
        }

        // تفضيل company_id المخزّن في الجلسة إن وُجد (بعد تسجيل الدخول)
        if (!empty($_SESSION['company_id'])) {
            $cached = (int) $_SESSION['company_id'];
            if ($cached > 0) {
                return $cached;
            }
        }

        // مصدر موحّد: Auth يقرأ الجلسة أو يحل من DB ويربط companies.user_id
        if (class_exists('\\App\\Core\\Auth') && method_exists('\\App\\Core\\Auth', 'companyId')) {
            $companyId = (int) \App\Core\Auth::companyId($userId);
            if ($companyId > 0) {
                $_SESSION['company_id'] = $companyId;
                return $companyId;
            }
        }

        // احتياطي إن لم تتوفر دوال Auth الحديثة
        try {
            $stmt = $db->prepare("SELECT company_id FROM companies WHERE user_id = :uid LIMIT 1");
            $stmt->execute(['uid' => $userId]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($row && !empty($row['company_id'])) {
                return (int) $row['company_id'];
            }
        } catch (\Exception $e) {}

        try {
            $stmt = $db->prepare("
                SELECT c.company_id
                FROM companies c
                INNER JOIN users u ON LOWER(u.email) = LOWER(c.email)
                WHERE u.user_id = :uid
                LIMIT 1
            ");
            $stmt->execute(['uid' => $userId]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($row && !empty($row['company_id'])) {
                return (int) $row['company_id'];
            }
        } catch (\Exception $e) {}

        return 0;
    }

    private function tryBindCompanyUser($db, int $companyId, int $userId): void
    {
        try {
            $stmt = $db->prepare("UPDATE companies SET user_id = :uid WHERE company_id = :cid AND (user_id IS NULL OR user_id = 0)");
            $stmt->execute(['uid' => $userId, 'cid' => $companyId]);
        } catch (\Exception $e) {}
    }

    /**
     * يحل institutions.institution_id الحقيقي للحساب/الشركة الحالية.
     * لا تستخدم company_id كـ institution_id — جداول منفصلة وFK يفرض معرف مؤسسة صالح.
     */
    private function resolveInstitutionId($db, int $userId, int $companyId = 0): int
    {
        if ($userId <= 0 && $companyId <= 0) {
            return 0;
        }

        // 1) مؤسسة مربوطة مباشرة بـ user_id
        if ($userId > 0) {
            try {
                $stmt = $db->prepare("SELECT institution_id FROM institutions WHERE user_id = :uid LIMIT 1");
                $stmt->execute(['uid' => $userId]);
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($row && !empty($row['institution_id'])) {
                    return (int) $row['institution_id'];
                }
            } catch (\Exception $e) {}
        }

        // 2) عبر شركة الحساب: user_id الشركة أو مطابقة البريد/الاسم
        $company = null;
        if ($companyId > 0) {
            try {
                $stmt = $db->prepare("SELECT company_id, user_id, company_name, field, address, phone, email FROM companies WHERE company_id = :cid LIMIT 1");
                $stmt->execute(['cid' => $companyId]);
                $company = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
            } catch (\Exception $e) {}
        }

        if (!$company && $userId > 0) {
            try {
                $stmt = $db->prepare("SELECT company_id, user_id, company_name, field, address, phone, email FROM companies WHERE user_id = :uid LIMIT 1");
                $stmt->execute(['uid' => $userId]);
                $company = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
            } catch (\Exception $e) {}
        }

        if ($company) {
            $cUid = (int) ($company['user_id'] ?? 0);
            if ($cUid > 0) {
                try {
                    $stmt = $db->prepare("SELECT institution_id FROM institutions WHERE user_id = :uid LIMIT 1");
                    $stmt->execute(['uid' => $cUid]);
                    $row = $stmt->fetch(PDO::FETCH_ASSOC);
                    if ($row && !empty($row['institution_id'])) {
                        return (int) $row['institution_id'];
                    }
                } catch (\Exception $e) {}
            }

            try {
                $find = $db->prepare("
                    SELECT institution_id, user_id FROM institutions
                    WHERE (email IS NOT NULL AND email <> '' AND LOWER(email) = LOWER(:email))
                       OR institution_name = :name
                    LIMIT 1
                ");
                $find->execute([
                    'email' => $company['email'] ?? '',
                    'name'  => $company['company_name'] ?? '',
                ]);
                $row = $find->fetch(PDO::FETCH_ASSOC);
                if ($row && !empty($row['institution_id'])) {
                    $instId = (int) $row['institution_id'];
                    $instUid = (int) ($row['user_id'] ?? 0);
                    $bindUid = $userId > 0 ? $userId : $cUid;

                    // أعد استخدام الصف فقط إن كان بلا مالك أو يملكه نفس المستخدم
                    if ($instUid === 0 || ($bindUid > 0 && $instUid === $bindUid)) {
                        if ($bindUid > 0 && $instUid === 0) {
                            try {
                                $bind = $db->prepare("UPDATE institutions SET user_id = :uid WHERE institution_id = :iid AND (user_id IS NULL OR user_id = 0)");
                                $bind->execute(['uid' => $bindUid, 'iid' => $instId]);
                            } catch (\Exception $e) {}
                        }
                        return $instId;
                    }
                    // اسم/بريد مطابق لكن لمؤسسة مستخدم آخر → أنشئ صفاً جديداً أدناه
                }
            } catch (\Exception $e) {}

            // 3) إنشاء صف مؤسسة للشركة إن لم يوجد
            $bindUid = $userId > 0 ? $userId : $cUid;
            try {
                $ins = $db->prepare("
                    INSERT INTO institutions
                        (user_id, institution_name, institution_type, address, phone, email, description, status, created_at, updated_at)
                    VALUES
                        (:uid, :name, :type, :address, :phone, :email, :description, 'approved', NOW(), NOW())
                ");
                $ins->execute([
                    'uid'         => $bindUid > 0 ? $bindUid : null,
                    'name'        => $company['company_name'] ?: ('مؤسسة-' . ($bindUid ?: $companyId)),
                    'type'        => $company['field'] ?: 'قطاع خاص',
                    'address'     => $company['address'] ?: 'غير محدد',
                    'phone'       => $company['phone'] ?: '0000000000',
                    'email'       => $company['email'] ?: ('company' . $companyId . '@local'),
                    'description' => 'تم إنشاؤها تلقائياً لربط سجلات الحضور/التقييم بالمؤسسة',
                ]);
                $newId = (int) $db->lastInsertId();
                if ($newId > 0) {
                    return $newId;
                }
            } catch (\Exception $e) {}
        }

        return 0;
    }

    /** الطلاب المرتبطون بالشركة عبر طلبات أو تكليفات فقط */
    private function companyStudentsSql(string $extraSelect = ''): string
    {
        $extra = $extraSelect !== '' ? ",\n                        {$extraSelect}" : '';
        return "
            SELECT DISTINCT
                s.student_id,
                s.student_number,
                s.university_number,
                s.academic_major,
                s.academic_year,
                u.user_id,
                u.full_name,
                u.email,
                u.phone
                {$extra}
            FROM students s
            INNER JOIN users u ON u.user_id = s.user_id
            WHERE s.student_id IN (
                SELECT tr.student_id
                FROM training_requests tr
                WHERE tr.company_id = :company_id
                UNION
                SELECT ta.student_id
                FROM training_assignments ta
                WHERE ta.company_id = :company_id2
                  AND ta.status IN ('pending', 'active', 'completed')
            )
        ";
    }

    private function studentBelongsToCompany($db, int $studentId, int $companyId): bool
    {
        $stmt = $db->prepare("
            SELECT 1 AS ok FROM training_requests
            WHERE student_id = :sid AND company_id = :cid
            UNION
            SELECT 1 AS ok FROM training_assignments
            WHERE student_id = :sid2 AND company_id = :cid2
              AND status IN ('pending', 'active', 'completed')
            LIMIT 1
        ");
        $stmt->execute([
            'sid' => $studentId,
            'cid' => $companyId,
            'sid2' => $studentId,
            'cid2' => $companyId,
        ]);
        return (bool) $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /** توافق خلفي مع الاستدعاءات القديمة */
    private function getRealInstitutionId($db, $sessionUserId)
    {
        return $this->resolveCompanyId($db, $sessionUserId ? (int) $sessionUserId : null);
    }

    public function dashboard()
    {
        $userId = $this->requireInstitutionUser();

        $companyName = 'المؤسسة';
        $companyId = 0;

        $activeStudents = 0;
        $pendingRequests = 0;
        $pendingReports = 0;

        $inst = [
            'institution_name' => $companyName,
            'owner_name'       => $companyName,
        ];

        try {
            $db = $this->getDbConnection();
            $companyId = $this->resolveCompanyId($db, $userId);

            if ($companyId > 0) {
                $companyStmt = $db->prepare("
                    SELECT company_name
                    FROM companies
                    WHERE company_id = :cid
                    LIMIT 1
                ");
                $companyStmt->execute(['cid' => $companyId]);
                $companyName = (string) ($companyStmt->fetchColumn() ?: 'المؤسسة');

                $inst = [
                    'institution_name' => $companyName,
                    'owner_name'       => $companyName,
                ];

                $activeStmt = $db->prepare("
                    SELECT COUNT(DISTINCT student_id)
                    FROM (
                        SELECT student_id
                        FROM training_requests
                        WHERE company_id = :cid1

                        UNION

                        SELECT student_id
                        FROM training_assignments
                        WHERE company_id = :cid2
                          AND status IN ('pending', 'active', 'completed')
                    ) linked_students
                ");
                $activeStmt->execute([
                    'cid1' => $companyId,
                    'cid2' => $companyId,
                ]);
                $activeStudents = (int) $activeStmt->fetchColumn();

                $pendingStmt = $db->prepare("
                    SELECT COUNT(*)
                    FROM training_requests
                    WHERE company_id = :cid
                      AND status = 'pending'
                ");
                $pendingStmt->execute(['cid' => $companyId]);
                $pendingRequests = (int) $pendingStmt->fetchColumn();

                $pendingReportsStmt = $db->prepare("
                    SELECT COUNT(DISTINCT wr.id)
                    FROM weekly_reports wr
                    WHERE wr.student_id IN (
                        SELECT student_id
                        FROM training_requests
                        WHERE company_id = :cid1

                        UNION

                        SELECT student_id
                        FROM training_assignments
                        WHERE company_id = :cid2
                          AND status IN ('pending', 'active', 'completed')
                    )
                    AND (
                        wr.status IS NULL
                        OR wr.status IN ('pending', 'submitted')
                    )
                ");
                $pendingReportsStmt->execute([
                    'cid1' => $companyId,
                    'cid2' => $companyId,
                ]);
                $pendingReports = (int) $pendingReportsStmt->fetchColumn();
            }

        } catch (\Throwable $e) {
            $_SESSION['error_message'] = 'تعذر تحميل إحصائيات لوحة المؤسسة: ' . $e->getMessage();
        }

        $stats = [
            'active_students'  => $activeStudents,
            'pending_requests' => $pendingRequests,
            'pending_reports'  => $pendingReports,
        ];

        $data = [
            'title'                  => 'لوحة التحكم',
            'company_name'           => $companyName,
            'company_id'             => $companyId,
            'inst'                   => $inst,
            'stats'                  => $stats,
            'pending_count'          => $pendingRequests,
            'active_trainees_count'  => $activeStudents,
            'pending_reports_count'  => $pendingReports,
        ];

        return $this->renderView('institution/dashboard', $data);
    }

    public function addStudent()
    {
        $userId = $this->requireInstitutionUser();
        $students = [];

        try {
            $db = $this->getDbConnection();
            $companyId = $this->resolveCompanyId($db, $userId);

            if ($companyId <= 0) {
                throw new \RuntimeException('تعذر تحديد الشركة المرتبطة بحسابك.');
            }

            $stmt = $db->prepare("
                SELECT
                    s.student_id,
                    s.student_number,
                    s.university_number,
                    s.academic_major,
                    s.academic_year,
                    u.full_name,
                    u.email,
                    u.phone
                FROM students s
                INNER JOIN users u ON u.user_id = s.user_id
                WHERE COALESCE(u.status, 'active') = 'active'
                  AND NOT EXISTS (
                      SELECT 1 FROM training_assignments ta
                      WHERE ta.student_id = s.student_id
                        AND ta.company_id = :cid1
                        AND ta.status IN ('pending','active','completed')
                  )
                  AND NOT EXISTS (
                      SELECT 1 FROM training_requests tr
                      WHERE tr.student_id = s.student_id
                        AND tr.company_id = :cid2
                        AND tr.status IN ('approved','completed')
                  )
                ORDER BY u.full_name ASC
            ");
            $stmt->execute(['cid1' => $companyId, 'cid2' => $companyId]);
            $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (\Exception $e) {
            $_SESSION['error_message'] = 'تعذر تحميل قائمة الطلاب: ' . $e->getMessage();
        }

        return $this->renderView('institution/add-student', [
            'title' => 'اختيار طالب متدرب',
            'students' => $students,
        ]);
    }

    public function storeStudent()
    {
        $userId = $this->requireInstitutionUser();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: /field-training-system/public/institution/add-student");
            exit;
        }

        $studentId = (int) ($_POST['student_id'] ?? 0);
        $startDate = trim((string) ($_POST['start_date'] ?? ''));
        $endDate = trim((string) ($_POST['end_date'] ?? ''));
        $notes = trim((string) ($_POST['notes'] ?? ''));

        if ($studentId <= 0) {
            $_SESSION['error_message'] = 'يرجى اختيار طالب من القائمة.';
            header("Location: /field-training-system/public/institution/add-student");
            exit;
        }

        try {
            $db = $this->getDbConnection();
            $companyId = $this->resolveCompanyId($db, $userId);

            if ($companyId <= 0) {
                throw new \RuntimeException('تعذر تحديد الشركة المرتبطة بحسابك.');
            }

            $check = $db->prepare("
                SELECT s.student_id
                FROM students s
                INNER JOIN users u ON u.user_id = s.user_id
                WHERE s.student_id = :sid
                LIMIT 1
            ");
            $check->execute(['sid' => $studentId]);

            if (!$check->fetch(PDO::FETCH_ASSOC)) {
                throw new \RuntimeException('الطالب المختار غير موجود في النظام.');
            }

            if ($this->studentBelongsToCompany($db, $studentId, $companyId)) {
                throw new \RuntimeException('الطالب مرتبط بهذه المؤسسة مسبقاً.');
            }

            $db->beginTransaction();

            $reqCheck = $db->prepare("
                SELECT request_id FROM training_requests
                WHERE student_id = :sid AND company_id = :cid
                ORDER BY request_id DESC LIMIT 1
            ");
            $reqCheck->execute(['sid' => $studentId, 'cid' => $companyId]);
            $requestId = (int) ($reqCheck->fetchColumn() ?: 0);

            $linkNote = $notes !== '' ? $notes : 'تم اختيار الطالب من قائمة طلاب النظام بواسطة المؤسسة';

            if ($requestId > 0) {
                $req = $db->prepare("
                    UPDATE training_requests
                    SET status='approved', decision_date=CURDATE(), notes=:notes
                    WHERE request_id=:rid
                ");
                $req->execute(['notes' => $linkNote, 'rid' => $requestId]);
            } else {
                $req = $db->prepare("
                    INSERT INTO training_requests
                    (student_id, company_id, opportunity_id, status, application_date, decision_date, notes, created_at)
                    VALUES (:sid, :cid, NULL, 'approved', CURDATE(), CURDATE(), :notes, NOW())
                ");
                $req->execute(['sid' => $studentId, 'cid' => $companyId, 'notes' => $linkNote]);
            }

            $asgCheck = $db->prepare("
                SELECT assignment_id FROM training_assignments
                WHERE student_id = :sid AND company_id = :cid
                ORDER BY assignment_id DESC LIMIT 1
            ");
            $asgCheck->execute(['sid' => $studentId, 'cid' => $companyId]);
            $assignmentId = (int) ($asgCheck->fetchColumn() ?: 0);

            $startValue = $startDate !== '' ? $startDate : date('Y-m-d');
            $endValue = $endDate !== '' ? $endDate : null;

            if ($assignmentId > 0) {
                $asg = $db->prepare("
                    UPDATE training_assignments
                    SET status='active', start_date=:start_date, end_date=:end_date
                    WHERE assignment_id=:aid
                ");
                $asg->execute([
                    'start_date' => $startValue,
                    'end_date' => $endValue,
                    'aid' => $assignmentId
                ]);
            } else {
                $asg = $db->prepare("
                    INSERT INTO training_assignments
                    (student_id, company_id, status, start_date, end_date, created_at)
                    VALUES (:sid, :cid, 'active', :start_date, :end_date, NOW())
                ");
                $asg->execute([
                    'sid' => $studentId,
                    'cid' => $companyId,
                    'start_date' => $startValue,
                    'end_date' => $endValue
                ]);
            }

            $upd = $db->prepare("
                UPDATE students SET training_status='training'
                WHERE student_id=:sid
            ");
            $upd->execute(['sid' => $studentId]);

            $db->commit();

            $_SESSION['success_message'] = 'تم اختيار الطالب وإضافته إلى قائمة متدربي المؤسسة بنجاح.';
            header("Location: /field-training-system/public/institution/students");
            exit;

        } catch (\Exception $e) {
            if (isset($db) && $db->inTransaction()) {
                $db->rollBack();
            }

            $_SESSION['error_message'] = 'تعذر إضافة الطالب للمؤسسة: ' . $e->getMessage();
            header("Location: /field-training-system/public/institution/add-student");
            exit;
        }
    }

    public function students()
    {
        $userId = $this->requireInstitutionUser();
        $students = [];

        try {
            $db = $this->getDbConnection();
            $companyId = $this->resolveCompanyId($db, $userId);

            if ($companyId > 0) {
                $query = "
                    SELECT
                        s.student_id,
                        s.student_number,
                        s.academic_major,
                        s.academic_year,
                        u.full_name,
                        u.email,
                        u.phone,
                        COALESCE(tr.status, ta.status, 'linked') AS request_status,
                        tr.application_date
                    FROM students s
                    INNER JOIN users u ON s.user_id = u.user_id
                    LEFT JOIN (
                        SELECT tr1.*
                        FROM training_requests tr1
                        INNER JOIN (
                            SELECT student_id, MAX(request_id) AS max_id
                            FROM training_requests
                            WHERE company_id = :cid_sub
                            GROUP BY student_id
                        ) latest ON latest.max_id = tr1.request_id
                    ) tr ON tr.student_id = s.student_id
                    LEFT JOIN (
                        SELECT ta1.*
                        FROM training_assignments ta1
                        INNER JOIN (
                            SELECT student_id, MAX(assignment_id) AS max_id
                            FROM training_assignments
                            WHERE company_id = :cid_sub2
                            GROUP BY student_id
                        ) latest_a ON latest_a.max_id = ta1.assignment_id
                    ) ta ON ta.student_id = s.student_id
                    WHERE s.student_id IN (
                        SELECT student_id FROM training_requests WHERE company_id = :cid
                        UNION
                        SELECT student_id FROM training_assignments
                        WHERE company_id = :cid2 AND status IN ('pending','active','completed')
                    )
                    ORDER BY s.student_id DESC
                ";

                $stmt = $db->prepare($query);
                $stmt->execute([
                    'cid_sub' => $companyId,
                    'cid_sub2' => $companyId,
                    'cid' => $companyId,
                    'cid2' => $companyId,
                ]);
                $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
        } catch (\Exception $e) {
            $students = [];
            $_SESSION['error_message'] = 'تعذر جلب طلاب الشركة: ' . $e->getMessage();
        }

        $data = [
            'title'    => 'الطلاب المتدربون',
            'students' => $students
        ];

        return $this->renderView('institution/students', $data);
    }

    public function studentDetails($studentId = null)
    {
        $userId = $this->requireInstitutionUser();
        $studentId = (int) ($studentId ?? $_GET['student_id'] ?? 0);
        $studentData = null;

        if ($studentId > 0) {
            try {
                $db = $this->getDbConnection();
                $companyId = $this->resolveCompanyId($db, $userId);

                if ($companyId > 0 && $this->studentBelongsToCompany($db, $studentId, $companyId)) {
                    $stmt = $db->prepare("SELECT s.*, u.full_name, u.email, u.phone 
                                   FROM students s 
                                   JOIN users u ON s.user_id = u.user_id 
                                   WHERE s.student_id = :sid LIMIT 1");
                    $stmt->execute(['sid' => $studentId]);
                    $studentData = $stmt->fetch(PDO::FETCH_ASSOC);
                }
            } catch (\Exception $e) {}
        }

        $data = [
            'title'   => 'تفاصيل الطالب',
            'student' => $studentData
        ];

        return $this->renderView('institution/student-details', $data);
    }

    public function tasks()
    {
        $userId = $this->requireInstitutionUser();
        $filterStudentId = $_GET['student_id'] ?? null;
        $tasks = [];
        $students = [];

        try {
            $db = $this->getDbConnection();
            $companyId = $this->resolveCompanyId($db, $userId);

            if ($companyId > 0) {
                $studentsStmt = $db->prepare("
                    SELECT s.student_id, u.full_name, s.student_number
                    FROM students s
                    INNER JOIN users u ON s.user_id = u.user_id
                    WHERE s.student_id IN (
                        SELECT student_id FROM training_requests WHERE company_id = :cid
                        UNION
                        SELECT student_id FROM training_assignments
                        WHERE company_id = :cid2 AND status IN ('pending','active','completed')
                    )
                    ORDER BY u.full_name ASC
                ");
                $studentsStmt->execute(['cid' => $companyId, 'cid2' => $companyId]);
                $students = $studentsStmt->fetchAll(PDO::FETCH_ASSOC);

                $tasksQuery = "
                    SELECT
                        t.*,
                        COALESCE(u.full_name, 'طالب غير محدد') AS student_name,
                        s.student_number
                    FROM tasks t
                    INNER JOIN students s ON t.student_id = s.student_id
                    LEFT JOIN users u ON s.user_id = u.user_id
                    WHERE t.student_id IN (
                        SELECT student_id FROM training_requests WHERE company_id = :cid
                        UNION
                        SELECT student_id FROM training_assignments
                        WHERE company_id = :cid2 AND status IN ('pending','active','completed')
                    )
                ";

                $params = ['cid' => $companyId, 'cid2' => $companyId];
                if (!empty($filterStudentId)) {
                    $sid = (int) $filterStudentId;
                    if ($this->studentBelongsToCompany($db, $sid, $companyId)) {
                        $tasksQuery .= " AND t.student_id = :sid";
                        $params['sid'] = $sid;
                    }
                }

                $tasksQuery .= " ORDER BY t.created_at DESC";
                $stmtTasks = $db->prepare($tasksQuery);
                $stmtTasks->execute($params);
                $tasks = $stmtTasks->fetchAll(PDO::FETCH_ASSOC);
            }
        } catch (\Exception $e) {
            error_log("Tasks Error: " . $e->getMessage());
            $tasks = [];
        }

        $data = [
            'title'      => 'المهام الميدانية',
            'student_id' => $filterStudentId,
            'tasks'      => $tasks,
            'students'   => $students
        ];

        return $this->renderView('institution/tasks', $data);
    }

    public function storeTask()
    {
        $userId = $this->requireInstitutionUser();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $studentId   = (int) ($_POST['student_id'] ?? $_POST['student'] ?? $_POST['user_id'] ?? 0);
            $title       = trim($_POST['title'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $dueDate     = trim($_POST['due_date'] ?? '');

            if ($studentId > 0 && $title !== '') {
                try {
                    $db = $this->getDbConnection();
                    $companyId = $this->resolveCompanyId($db, $userId);

                    if ($companyId <= 0 || !$this->studentBelongsToCompany($db, $studentId, $companyId)) {
                        throw new \RuntimeException('لا يمكن تعيين مهمة لطالب غير مرتبط بشركتك.');
                    }

                    // institution_id اختياري في الجدول؛ الأهم حفظ student_id بشكل صحيح
                    $institutionId = $this->resolveInstitutionId($db, $userId, $companyId);
                    $institutionId = $institutionId > 0 ? $institutionId : null;

                    $stmt = $db->prepare("INSERT INTO tasks (institution_id, student_id, title, description, due_date, status, created_at) 
                                         VALUES (:inst_id, :student_id, :title, :description, :due_date, 'pending', NOW())");
                    
                    $stmt->execute([
                        'inst_id'    => $institutionId,
                        'student_id' => $studentId,
                        'title'      => $title,
                        'description'=> $description,
                        'due_date'   => !empty($dueDate) ? $dueDate : null
                    ]);

                    $_SESSION['success_message'] = 'تم إسناد المهمة للطالب بنجاح.';

                } catch (\Exception $e) {
                    $_SESSION['error_message'] = "خطأ في حفظ المهمة: " . $e->getMessage();
                }
            } else {
                $_SESSION['error_message'] = 'يرجى اختيار الطالب وإدخال عنوان المهمة.';
            }

            $redirectUrl = $_SERVER['HTTP_REFERER'] ?? '/field-training-system/public/institution/tasks';
            header("Location: " . $redirectUrl);
            exit;
        }
    }

    public function evaluations()
    {
        $userId = $this->requireInstitutionUser();
        $evaluations = [];
        $students = [];

        try {
            $db = $this->getDbConnection();
            $companyId = $this->resolveCompanyId($db, $userId);
            $institutionId = $this->resolveInstitutionId($db, $userId, $companyId);

            if ($companyId > 0) {
                $stmt = $db->prepare("
                    SELECT e.*, u.full_name AS student_name, s.student_number AS university_id 
                    FROM evaluations e
                    JOIN students s ON e.student_id = s.student_id
                    JOIN users u ON s.user_id = u.user_id
                    WHERE e.institution_id IS NOT NULL
                      AND e.institution_id > 0
                      AND (e.supervisor_id IS NULL OR e.supervisor_id = 0)
                      AND (
                            e.institution_id = ?
                         OR e.student_id IN (
                                SELECT student_id FROM training_requests WHERE company_id = ?
                                UNION
                                SELECT student_id FROM training_assignments
                                WHERE company_id = ? AND status IN ('pending','active','completed')
                            )
                      )
                    ORDER BY e.evaluation_id DESC
                ");
                $stmt->execute([$institutionId, $companyId, $companyId]);
                $evaluations = $stmt->fetchAll(\PDO::FETCH_ASSOC);

                $studentsStmt = $db->prepare("
                    SELECT s.student_id, 
                           COALESCE(u.full_name, 'طالب بدون اسم') AS full_name, 
                           s.student_number 
                    FROM students s
                    LEFT JOIN users u ON s.user_id = u.user_id
                    WHERE s.student_id IN (
                        SELECT student_id FROM training_requests WHERE company_id = :cid
                        UNION
                        SELECT student_id FROM training_assignments
                        WHERE company_id = :cid2 AND status IN ('pending','active','completed')
                    )
                    ORDER BY u.full_name ASC
                ");
                $studentsStmt->execute(['cid' => $companyId, 'cid2' => $companyId]);
                $students = $studentsStmt->fetchAll(\PDO::FETCH_ASSOC);
            }
        } catch (\Exception $e) {
            $evaluations = [];
            $students = [];
        }

        $data = [
            'title'       => 'التقييمات',
            'evaluations' => $evaluations,
            'students'    => $students
        ];

        return $this->renderView('institution/evaluations', $data);
    }

    public function storeEvaluation()
    {
        $userId = $this->requireInstitutionUser();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $studentId         = (int) ($_POST['student_id'] ?? 0);
            $attendanceScore   = floatval($_POST['attendance_score'] ?? 0);
            $performanceScore  = floatval($_POST['performance_score'] ?? 0);
            $skillsScore       = floatval($_POST['skills_score'] ?? 0);
            $commitmentScore   = floatval($_POST['commitment_score'] ?? 0);
            $comments          = trim($_POST['comments'] ?? '');
            $evaluationDate    = $_POST['evaluation_date'] ?? date('Y-m-d');

            $totalScore = $attendanceScore + $performanceScore + $skillsScore + $commitmentScore;

            if ($studentId > 0) {
                try {
                    $db = $this->getDbConnection();
                    $companyId = $this->resolveCompanyId($db, $userId);

                    if ($companyId <= 0 || !$this->studentBelongsToCompany($db, $studentId, $companyId)) {
                        throw new \RuntimeException('لا يمكن تقييم طالب غير مرتبط بشركتك.');
                    }

                    $institutionId = $this->resolveInstitutionId($db, $userId, $companyId);
                    if ($institutionId <= 0) {
                        throw new \RuntimeException('تعذر تحديد المؤسسة المرتبطة بحساب الشركة.');
                    }

                    $hasWorkflow = false;
                    try {
                        $col = $db->query("SHOW COLUMNS FROM evaluations LIKE 'workflow_status'");
                        $hasWorkflow = (bool) $col->fetch();
                    } catch (\Throwable $e) {
                        $hasWorkflow = false;
                    }

                    if ($hasWorkflow) {
                        $stmt = $db->prepare("
                            INSERT INTO evaluations 
                            (student_id, institution_id, attendance_score, performance_score, skills_score, commitment_score, total_score, comments, evaluation_date, created_at, workflow_status) 
                            VALUES (:student_id, :inst_id, :att_score, :perf_score, :skill_score, :com_score, :total_score, :comments, :eval_date, NOW(), 'draft')
                        ");
                    } else {
                        $stmt = $db->prepare("
                            INSERT INTO evaluations 
                            (student_id, institution_id, attendance_score, performance_score, skills_score, commitment_score, total_score, comments, evaluation_date, created_at) 
                            VALUES (:student_id, :inst_id, :att_score, :perf_score, :skill_score, :com_score, :total_score, :comments, :eval_date, NOW())
                        ");
                    }

                    $stmt->execute([
                        'student_id'   => $studentId,
                        'inst_id'      => $institutionId,
                        'att_score'    => $attendanceScore,
                        'perf_score'   => $performanceScore,
                        'skill_score'  => $skillsScore,
                        'com_score'    => $commitmentScore,
                        'total_score'  => $totalScore,
                        'comments'     => $comments,
                        'eval_date'    => $evaluationDate
                    ]);

                    $_SESSION['success_message'] = "تم حفظ تقييم المتدرب كمسودة. يمكنك إرساله للمشرف من الجدول أدناه.";

                } catch (\Exception $e) {
                    $_SESSION['error_message'] = "خطأ في حفظ التقييم: " . $e->getMessage();
                }
            } else {
                $_SESSION['error_message'] = "يرجى اختيار طالب صالح من القائمة.";
            }

            header("Location: /field-training-system/public/institution/evaluations");
            exit;
        }
    }

    /**
     * إرسال تقييم المؤسسة للمشرف الأكاديمي المعيّن للطالب.
     */
    public function sendEvaluationToSupervisor()
    {
        $userId = $this->requireInstitutionUser();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: /field-training-system/public/institution/evaluations");
            exit;
        }

        $evaluationId = (int) ($_POST['evaluation_id'] ?? 0);

        try {
            $db = $this->getDbConnection();
            $companyId = $this->resolveCompanyId($db, $userId);
            $institutionId = $this->resolveInstitutionId($db, $userId, $companyId);

            if ($evaluationId <= 0 || $institutionId <= 0 || $companyId <= 0) {
                throw new \RuntimeException('بيانات الإرسال غير صالحة.');
            }

            require_once __DIR__ . '/../Models/Evaluation.php';
            $evalModel = new \App\Models\Evaluation();

            /*
             * نتحقق أولاً أن التقييم يخص المؤسسة الحالية.
             */
            $check = $db->prepare("
                SELECT evaluation_id, student_id, workflow_status, institution_id
                FROM evaluations
                WHERE evaluation_id = ?
                  AND institution_id = ?
                  AND (supervisor_id IS NULL OR supervisor_id = 0)
                LIMIT 1
            ");
            $check->execute([$evaluationId, $institutionId]);
            $row = $check->fetch(\PDO::FETCH_ASSOC);

            if (!$row) {
                $check2 = $db->prepare("
                    SELECT e.evaluation_id,
                           e.student_id,
                           e.workflow_status,
                           e.institution_id
                    FROM evaluations e
                    WHERE e.evaluation_id = ?
                      AND e.institution_id IS NOT NULL
                      AND e.institution_id > 0
                      AND (e.supervisor_id IS NULL OR e.supervisor_id = 0)
                      AND e.student_id IN (
                            SELECT student_id
                            FROM training_requests
                            WHERE company_id = ?

                            UNION

                            SELECT student_id
                            FROM training_assignments
                            WHERE company_id = ?
                              AND status IN ('pending','active','approved','completed')
                      )
                    LIMIT 1
                ");
                $check2->execute([$evaluationId, $companyId, $companyId]);
                $row = $check2->fetch(\PDO::FETCH_ASSOC);

                if ($row) {
                    $institutionId = (int) $row['institution_id'];
                }
            }

            if (!$row) {
                throw new \RuntimeException('التقييم غير موجود أو لا يخص مؤسستك.');
            }

            $currentStatus = (string) ($row['workflow_status'] ?? 'draft');

            if ($currentStatus === 'sent_to_supervisor' || $currentStatus === 'sent_to_admission') {
                $_SESSION['success_message'] = 'هذا التقييم مُرسل مسبقاً للمشرف.';
                header("Location: /field-training-system/public/institution/evaluations");
                exit;
            }

            $studentId = (int) $row['student_id'];

            /*
             * مهم:
             * لا نغيّر حالة التقييم إلى "مرسل" قبل التأكد أن للطالب مشرفاً فعلياً.
             * بهذا لا تضيع المسودة بدون مستلم.
             */
            $supervisorUserId = $evalModel->resolveAssignedSupervisorUserId($studentId);

            if ($supervisorUserId <= 0) {
                throw new \RuntimeException(
                    'لا يمكن إرسال التقييم لأن الطالب لا يملك مشرفاً أكاديمياً مرتبطاً به حالياً. '
                    . 'يجب تعيين مشرف للطالب أولاً من إدارة المشرفين الأكاديميين.'
                );
            }

            /*
             * بعد العثور على المشرف فقط نغيّر حالة التقييم.
             */
            if (!$evalModel->sendInstitutionEvaluationToSupervisor($evaluationId, $institutionId)) {
                throw new \RuntimeException('تعذر تحديث حالة إرسال التقييم.');
            }

            $studentName = '';

            try {
                $n = $db->prepare("
                    SELECT COALESCE(u.full_name, CONCAT('طالب ', s.student_id)) AS student_name
                    FROM students s
                    LEFT JOIN users u ON u.user_id = s.user_id
                    WHERE s.student_id = ?
                    LIMIT 1
                ");
                $n->execute([$studentId]);
                $studentName = (string) ($n->fetchColumn() ?: '');
            } catch (\Throwable $e) {
                $studentName = '';
            }

            $evalModel->notifyUser(
                $supervisorUserId,
                'تقييم جديد من جهة التدريب',
                'وصلك تقييم مؤسسة التدريب للطالب: '
                    . ($studentName !== '' ? $studentName : ('#' . $studentId))
                    . '. يرجى مراجعته وإكمال تقييمك ثم إرساله للقبول والتسجيل.',
                'evaluation'
            );

            $_SESSION['success_message'] = 'تم إرسال التقييم للمشرف الأكاديمي وإرسال الإشعار بنجاح.';

        } catch (\Throwable $e) {
            $_SESSION['error_message'] = 'فشل إرسال التقييم للمشرف: ' . $e->getMessage();
        }

        header("Location: /field-training-system/public/institution/evaluations");
        exit;
    }

    public function attendance()
    {
        $userId = $this->requireInstitutionUser();
        $selectedDate = $_GET['date'] ?? date('Y-m-d');
        $attendances = [];

        try {
            $db = $this->getDbConnection();
            $companyId = $this->resolveCompanyId($db, $userId);

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $attendanceData = $_POST['attendance'] ?? [];
                $postDate = $_POST['attendance_date'] ?? date('Y-m-d');

                if ($companyId <= 0) {
                    throw new \RuntimeException('تعذر تحديد الشركة المرتبطة بالحساب.');
                }

                $institutionId = $this->resolveInstitutionId($db, $userId, $companyId);
                if ($institutionId <= 0) {
                    throw new \RuntimeException('تعذر تحديد المؤسسة المرتبطة بحساب الشركة لحفظ الحضور.');
                }

                foreach ($attendanceData as $studentId => $status) {
                    $studentId = (int) $studentId;
                    if (!$this->studentBelongsToCompany($db, $studentId, $companyId)) {
                        continue;
                    }

                    $checkStmt = $db->prepare("SELECT attendance_id FROM attendance WHERE student_id = ? AND attendance_date = ?");
                    $checkStmt->execute([$studentId, $postDate]);
                    $existing = $checkStmt->fetch();

                    if ($existing) {
                        $updateStmt = $db->prepare("UPDATE attendance SET status = ?, institution_id = ? WHERE student_id = ? AND attendance_date = ?");
                        $updateStmt->execute([$status, $institutionId, $studentId, $postDate]);
                    } else {
                        $insertStmt = $db->prepare("INSERT INTO attendance (student_id, institution_id, attendance_date, status, created_at) VALUES (?, ?, ?, ?, NOW())");
                        $insertStmt->execute([$studentId, $institutionId, $postDate, $status]);
                    }
                }

                $_SESSION['success_message'] = "تم حفظ سجل الحضور والغياب بنجاح لتاريخ: " . $postDate;
                header("Location: /field-training-system/public/institution/attendance?date=" . $postDate);
                exit;
            }

            if ($companyId > 0) {
                $stmt = $db->prepare("
                    SELECT s.student_id, 
                           COALESCE(NULLIF(s.university_number, ''), s.student_number, 'غير متوفر') AS university_id, 
                           u.full_name AS student_name,
                           COALESCE(a.status, 'absent') AS status
                    FROM students s
                    JOIN users u ON s.user_id = u.user_id
                    LEFT JOIN attendance a ON s.student_id = a.student_id 
                        AND a.attendance_date = ?
                    WHERE s.student_id IN (
                        SELECT student_id FROM training_requests WHERE company_id = ?
                        UNION
                        SELECT student_id FROM training_assignments
                        WHERE company_id = ? AND status IN ('pending','active','completed')
                    )
                    ORDER BY u.full_name ASC
                ");
                $stmt->execute([$selectedDate, $companyId, $companyId]);
                $attendances = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            }
        } catch (\Exception $e) {
            $attendances = [];
            $_SESSION['error_message'] = "خطأ في بيانات الحضور والغياب: " . $e->getMessage();
        }

        $data = [
            'title'        => 'الحضور والغياب',
            'attendances'  => $attendances,
            'selectedDate' => $selectedDate
        ];

        return $this->renderView('institution/attendance', $data);
    }

    /**
     * صفحة طباعة سجل الحضور والغياب (مقصورة على متدربي الشركة الحالية).
     * المعاملات: date (يوم واحد) أو from/to (نطاق تواريخ).
     */
    public function printAttendance()
    {
        $userId = $this->requireInstitutionUser();
        $selectedDate = trim($_GET['date'] ?? '');
        $dateFrom = trim($_GET['from'] ?? '');
        $dateTo = trim($_GET['to'] ?? '');

        if ($selectedDate === '' && $dateFrom === '' && $dateTo === '') {
            $selectedDate = date('Y-m-d');
        }

        $isRange = ($dateFrom !== '' || $dateTo !== '');
        if ($isRange) {
            if ($dateFrom === '') {
                $dateFrom = $dateTo;
            }
            if ($dateTo === '') {
                $dateTo = $dateFrom;
            }
            if ($dateFrom > $dateTo) {
                $tmp = $dateFrom;
                $dateFrom = $dateTo;
                $dateTo = $tmp;
            }
        } else {
            $dateFrom = $selectedDate;
            $dateTo = $selectedDate;
        }

        $attendances = [];
        $companyName = 'المؤسسة / الشركة';

        try {
            $db = $this->getDbConnection();
            $companyId = $this->resolveCompanyId($db, $userId);

            if ($companyId > 0) {
                try {
                    $c = $db->prepare("SELECT company_name FROM companies WHERE company_id = :cid LIMIT 1");
                    $c->execute(['cid' => $companyId]);
                    $name = $c->fetchColumn();
                    if ($name) {
                        $companyName = (string) $name;
                    }
                } catch (\Exception $e) {}

                if (!$isRange || $dateFrom === $dateTo) {
                    $day = $dateFrom;
                    $stmt = $db->prepare("
                        SELECT s.student_id,
                               COALESCE(NULLIF(s.university_number, ''), s.student_number, 'غير متوفر') AS university_id,
                               u.full_name AS student_name,
                               COALESCE(a.status, 'absent') AS status,
                               COALESCE(a.notes, '') AS notes,
                               COALESCE(a.attendance_date, ?) AS attendance_date
                        FROM students s
                        JOIN users u ON s.user_id = u.user_id
                        LEFT JOIN attendance a ON s.student_id = a.student_id
                            AND a.attendance_date = ?
                        WHERE s.student_id IN (
                            SELECT student_id FROM training_requests WHERE company_id = ?
                            UNION
                            SELECT student_id FROM training_assignments
                            WHERE company_id = ? AND status IN ('pending','active','completed')
                        )
                        ORDER BY u.full_name ASC
                    ");
                    $stmt->execute([$day, $day, $companyId, $companyId]);
                    $attendances = $stmt->fetchAll(\PDO::FETCH_ASSOC);
                } else {
                    $stmt = $db->prepare("
                        SELECT s.student_id,
                               COALESCE(NULLIF(s.university_number, ''), s.student_number, 'غير متوفر') AS university_id,
                               u.full_name AS student_name,
                               COALESCE(a.status, 'absent') AS status,
                               COALESCE(a.notes, '') AS notes,
                               a.attendance_date
                        FROM attendance a
                        JOIN students s ON s.student_id = a.student_id
                        JOIN users u ON s.user_id = u.user_id
                        WHERE a.attendance_date BETWEEN ? AND ?
                          AND s.student_id IN (
                              SELECT student_id FROM training_requests WHERE company_id = ?
                              UNION
                              SELECT student_id FROM training_assignments
                              WHERE company_id = ? AND status IN ('pending','active','completed')
                          )
                        ORDER BY a.attendance_date ASC, u.full_name ASC
                    ");
                    $stmt->execute([$dateFrom, $dateTo, $companyId, $companyId]);
                    $attendances = $stmt->fetchAll(\PDO::FETCH_ASSOC);
                }
            }
        } catch (\Exception $e) {
            $attendances = [];
            $_SESSION['error_message'] = "خطأ في تحميل سجل الطباعة: " . $e->getMessage();
        }

        $data = [
            'title'        => 'طباعة سجل الحضور والغياب',
            'companyName'  => $companyName,
            'attendances'  => $attendances,
            'dateFrom'     => $dateFrom,
            'dateTo'       => $dateTo,
            'isRange'      => $isRange && $dateFrom !== $dateTo,
            'selectedDate' => $selectedDate !== '' ? $selectedDate : $dateFrom,
        ];

        return $this->renderView('institution/attendance_print', $data);
    }

    public function reports()
    {
        $userId = $this->requireInstitutionUser();
        $totalStudents = 0;
        $avgScore = 0;
        $studentReports = [];
        $weeklyReports = [];

        try {
            $db = $this->getDbConnection();
            $companyId = $this->resolveCompanyId($db, $userId);

            if ($companyId > 0) {
                $studentsCountStmt = $db->prepare("
                    SELECT COUNT(DISTINCT student_id) AS total FROM (
                        SELECT student_id FROM training_requests WHERE company_id = :cid
                        UNION
                        SELECT student_id FROM training_assignments
                        WHERE company_id = :cid2 AND status IN ('pending','active','completed')
                    ) x
                ");
                $studentsCountStmt->execute(['cid' => $companyId, 'cid2' => $companyId]);
                $totalStudents = (int) ($studentsCountStmt->fetch(\PDO::FETCH_ASSOC)['total'] ?? 0);

                $avgScoreStmt = $db->prepare("
                    SELECT AVG(e.total_score) AS avg_score
                    FROM evaluations e
                    WHERE e.student_id IN (
                        SELECT student_id FROM training_requests WHERE company_id = :cid
                        UNION
                        SELECT student_id FROM training_assignments
                        WHERE company_id = :cid2 AND status IN ('pending','active','completed')
                    )
                ");
                $avgScoreStmt->execute(['cid' => $companyId, 'cid2' => $companyId]);
                $avgScore = $avgScoreStmt->fetch(\PDO::FETCH_ASSOC)['avg_score'] ?? 0;

                $reportStmt = $db->prepare("
                    SELECT s.student_id,
                           COALESCE(NULLIF(s.university_number, ''), s.student_number, 'غير متوفر') AS student_number,
                           u.full_name AS student_name,
                           s.academic_major,
                           COUNT(DISTINCT e.evaluation_id) AS evaluations_count,
                           AVG(e.total_score) AS average_score,
                           COUNT(DISTINCT wr.id) AS weekly_reports_count
                    FROM students s
                    JOIN users u ON s.user_id = u.user_id
                    LEFT JOIN evaluations e ON s.student_id = e.student_id
                    LEFT JOIN weekly_reports wr ON s.student_id = wr.student_id
                    WHERE s.student_id IN (
                        SELECT student_id FROM training_requests WHERE company_id = :cid
                        UNION
                        SELECT student_id FROM training_assignments
                        WHERE company_id = :cid2 AND status IN ('pending','active','completed')
                    )
                    GROUP BY s.student_id, s.student_number, s.university_number, u.full_name, s.academic_major
                    ORDER BY u.full_name ASC
                ");
                $reportStmt->execute(['cid' => $companyId, 'cid2' => $companyId]);
                $studentReports = $reportStmt->fetchAll(\PDO::FETCH_ASSOC);

                $weeklyStmt = $db->prepare("
                    SELECT wr.id, wr.student_id, wr.week_number, wr.status, wr.file_path, wr.created_at,
                           u.full_name AS student_name,
                           COALESCE(NULLIF(s.university_number, ''), s.student_number) AS student_number
                    FROM weekly_reports wr
                    INNER JOIN students s ON s.student_id = wr.student_id
                    INNER JOIN users u ON u.user_id = s.user_id
                    WHERE wr.student_id IN (
                        SELECT student_id FROM training_requests WHERE company_id = :cid
                        UNION
                        SELECT student_id FROM training_assignments
                        WHERE company_id = :cid2 AND status IN ('pending','active','completed')
                    )
                    ORDER BY wr.created_at DESC
                ");
                $weeklyStmt->execute(['cid' => $companyId, 'cid2' => $companyId]);
                $weeklyReports = $weeklyStmt->fetchAll(\PDO::FETCH_ASSOC);
            }

        } catch (\Exception $e) {
            $totalStudents = 0;
            $avgScore = 0;
            $studentReports = [];
            $weeklyReports = [];
            $_SESSION['error_message'] = "خطأ في جلب بيانات التقارير: " . $e->getMessage();
        }

        $data = [
            'title'          => 'التقارير',
            'totalStudents'  => $totalStudents,
            'avgScore'       => $avgScore,
            'studentReports' => $studentReports,
            'weeklyReports'  => $weeklyReports,
        ];

        return $this->renderView('institution/reports', $data);
    }

    public function notifications()
    {
        $userId = $this->requireInstitutionUser();
        $notifications = [];

        try {
            $db = $this->getDbConnection();
            $companyId = $this->resolveCompanyId($db, $userId);

            if ($companyId > 0) {
                $stmt = $db->prepare("
                    SELECT u.full_name AS title,
                           CONCAT('طلب تدريب بحالة: ', COALESCE(tr.status, 'جديد')) AS message,
                           COALESCE(tr.created_at, s.created_at) AS created_at
                    FROM training_requests tr
                    INNER JOIN students s ON s.student_id = tr.student_id
                    INNER JOIN users u ON u.user_id = s.user_id
                    WHERE tr.company_id = :cid
                    ORDER BY tr.created_at DESC
                    LIMIT 20
                ");
                $stmt->execute(['cid' => $companyId]);
                $notifications = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            }
        } catch (\Exception $e) {
            $notifications = [];
            $_SESSION['error_message'] = "خطأ في جلب التنبيهات: " . $e->getMessage();
        }

        $data = [
            'title'         => 'التنبيهات',
            'notifications' => $notifications
        ];

        return $this->renderView('institution/notifications', $data);
    }

    public function messages()
    {
        $userId = $this->requireInstitutionUser();
        $students = [];
        $thread = [];
        $trainingLetters = [];

        try {
            $db = $this->getDbConnection();
            $companyId = $this->resolveCompanyId($db, $userId);
            $messageModel = new \App\Models\Message();
            $messageModel->ensureSchema();

            if ($companyId <= 0) {
                throw new \RuntimeException('تعذر تحديد المؤسسة المرتبطة بحسابك.');
            }

            /*
             * اعتماد كتاب التدريب وتسجيل الطالب رسمياً في المؤسسة.
             */
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['approve_training_letter'])) {
                $registrationId = (int) ($_POST['registration_id'] ?? 0);

                if ($registrationId <= 0) {
                    throw new \RuntimeException('رقم كتاب التدريب غير صالح.');
                }

                $db->beginTransaction();

                $letterStmt = $db->prepare("
                    SELECT *
                    FROM training_student_company
                    WHERE id = :id
                      AND company_id = :company_id
                    LIMIT 1
                    FOR UPDATE
                ");
                $letterStmt->execute([
                    'id' => $registrationId,
                    'company_id' => $companyId
                ]);
                $letter = $letterStmt->fetch(PDO::FETCH_ASSOC);

                if (!$letter) {
                    throw new \RuntimeException('كتاب التدريب غير موجود أو لا يخص مؤسستك.');
                }

                if (($letter['status'] ?? '') === 'active') {
                    $db->rollBack();
                    $_SESSION['success_message'] = 'تم اعتماد هذا الطالب مسبقاً.';
                    header("Location: /field-training-system/public/institution/messages");
                    exit;
                }

                if (($letter['status'] ?? '') !== 'pending') {
                    throw new \RuntimeException('لا يمكن اعتماد هذا الكتاب بحالته الحالية.');
                }

                $studentId = (int) $letter['student_id'];
                $supervisorId = (int) ($letter['supervisor_id'] ?? 0);
                $startDate = !empty($letter['training_start_date'])
                    ? $letter['training_start_date']
                    : date('Y-m-d');
                $opportunityId = !empty($letter['opportunity_id'])
                    ? (int) $letter['opportunity_id']
                    : null;

                $activateLetter = $db->prepare("
                    UPDATE training_student_company
                    SET status = 'active'
                    WHERE id = :id
                      AND company_id = :company_id
                ");
                $activateLetter->execute([
                    'id' => $registrationId,
                    'company_id' => $companyId
                ]);

                /*
                 * تحديث/إنشاء طلب التدريب المعتمد.
                 */
                $requestCheck = $db->prepare("
                    SELECT request_id
                    FROM training_requests
                    WHERE student_id = :student_id
                      AND company_id = :company_id
                    ORDER BY request_id DESC
                    LIMIT 1
                ");
                $requestCheck->execute([
                    'student_id' => $studentId,
                    'company_id' => $companyId
                ]);
                $requestId = (int) ($requestCheck->fetchColumn() ?: 0);

                $approvalNote = 'تم اعتماد كتاب التدريب وتسجيل الطالب بواسطة المؤسسة.';

                if ($requestId > 0) {
                    $updateRequest = $db->prepare("
                        UPDATE training_requests
                        SET opportunity_id = :opportunity_id,
                            status = 'approved',
                            decision_date = CURDATE(),
                            notes = :notes
                        WHERE request_id = :request_id
                    ");
                    $updateRequest->execute([
                        'opportunity_id' => $opportunityId,
                        'notes' => $approvalNote,
                        'request_id' => $requestId
                    ]);
                } else {
                    $insertRequest = $db->prepare("
                        INSERT INTO training_requests
                        (
                            student_id,
                            company_id,
                            opportunity_id,
                            status,
                            application_date,
                            decision_date,
                            notes,
                            created_at
                        )
                        VALUES
                        (
                            :student_id,
                            :company_id,
                            :opportunity_id,
                            'approved',
                            CURDATE(),
                            CURDATE(),
                            :notes,
                            NOW()
                        )
                    ");
                    $insertRequest->execute([
                        'student_id' => $studentId,
                        'company_id' => $companyId,
                        'opportunity_id' => $opportunityId,
                        'notes' => $approvalNote
                    ]);
                }

                /*
                 * تفعيل تكليف التدريب بعد موافقة المؤسسة فقط.
                 */
                $assignmentCheck = $db->prepare("
                    SELECT assignment_id
                    FROM training_assignments
                    WHERE student_id = :student_id
                      AND company_id = :company_id
                    ORDER BY assignment_id DESC
                    LIMIT 1
                ");
                $assignmentCheck->execute([
                    'student_id' => $studentId,
                    'company_id' => $companyId
                ]);
                $assignmentId = (int) ($assignmentCheck->fetchColumn() ?: 0);

                if ($assignmentId > 0) {
                    $updateAssignment = $db->prepare("
                        UPDATE training_assignments
                        SET supervisor_id = CASE
                                WHEN :supervisor_id > 0 THEN :supervisor_id2
                                ELSE supervisor_id
                            END,
                            status = 'active',
                            start_date = :start_date
                        WHERE assignment_id = :assignment_id
                    ");
                    $updateAssignment->execute([
                        'supervisor_id' => $supervisorId,
                        'supervisor_id2' => $supervisorId,
                        'start_date' => $startDate,
                        'assignment_id' => $assignmentId
                    ]);
                } else {
                    $insertAssignment = $db->prepare("
                        INSERT INTO training_assignments
                        (
                            student_id,
                            company_id,
                            supervisor_id,
                            status,
                            start_date,
                            created_at
                        )
                        VALUES
                        (
                            :student_id,
                            :company_id,
                            :supervisor_id,
                            'active',
                            :start_date,
                            NOW()
                        )
                    ");
                    $insertAssignment->execute([
                        'student_id' => $studentId,
                        'company_id' => $companyId,
                        'supervisor_id' => $supervisorId > 0 ? $supervisorId : null,
                        'start_date' => $startDate
                    ]);
                }

                /*
                 * الآن فقط يصبح الطالب في حالة تدريب.
                 */
                $updateStudent = $db->prepare("
                    UPDATE students
                    SET training_status = 'training'
                    WHERE student_id = :student_id
                ");
                $updateStudent->execute(['student_id' => $studentId]);

                $db->commit();

                $_SESSION['success_message'] =
                    'تم اعتماد كتاب التدريب وتسجيل الطالب في المؤسسة بنجاح.';

                header("Location: /field-training-system/public/institution/messages");
                exit;
            }

            /*
             * إرسال رسالة عادية من المؤسسة إلى أحد طلابها.
             */
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $receiverId = (int) ($_POST['receiver_id'] ?? 0);
                $messageContent = trim($_POST['message_content'] ?? '');

                if ($receiverId <= 0 || $messageContent === '') {
                    $_SESSION['error_message'] = "يرجى اختيار المستلم وكتابة نص الرسالة.";
                } else {
                    $check = $db->prepare("
                        SELECT s.student_id
                        FROM students s
                        WHERE s.user_id = :rid
                          AND s.student_id IN (
                            SELECT student_id
                            FROM training_requests
                            WHERE company_id = :cid
                              AND status IN ('approved','completed')
                            UNION
                            SELECT student_id
                            FROM training_assignments
                            WHERE company_id = :cid2
                              AND status IN ('active','completed')
                          )
                        LIMIT 1
                    ");
                    $check->execute([
                        'rid' => $receiverId,
                        'cid' => $companyId,
                        'cid2' => $companyId
                    ]);

                    if (!$check->fetch()) {
                        $_SESSION['error_message'] = "لا يمكن مراسلة طالب غير مسجل في مؤسستك.";
                    } else {
                        $newId = $messageModel->send($userId, $receiverId, $messageContent);
                        if ($newId > 0) {
                            $_SESSION['success_message'] = "تم إرسال الرسالة بنجاح.";
                        } else {
                            $_SESSION['error_message'] = "تعذر حفظ الرسالة. حاول مرة أخرى.";
                        }
                    }
                }

                header("Location: /field-training-system/public/institution/messages");
                exit;
            }

            /*
             * كتب التدريب الواردة من المشرف لهذه المؤسسة.
             */
            $lettersStmt = $db->prepare("
                SELECT
                    tsc.id,
                    tsc.student_id,
                    tsc.student_number,
                    tsc.student_name,
                    tsc.specialization,
                    tsc.training_start_date,
                    tsc.company_id,
                    tsc.company_name,
                    tsc.opportunity_id,
                    tsc.opportunity_title,
                    tsc.supervisor_id,
                    tsc.supervisor_message,
                    tsc.training_hours,
                    tsc.institution_letter_path,
                    tsc.status,
                    tsc.created_at,
                    COALESCE(su.full_name, 'المشرف الأكاديمي') AS supervisor_name
                FROM training_student_company tsc
                LEFT JOIN supervisors sp
                    ON sp.supervisor_id = tsc.supervisor_id
                LEFT JOIN users su
                    ON su.user_id = sp.user_id
                WHERE tsc.company_id = :company_id
                ORDER BY
                    CASE WHEN tsc.status = 'pending' THEN 0 ELSE 1 END,
                    tsc.created_at DESC,
                    tsc.id DESC
            ");
            $lettersStmt->execute(['company_id' => $companyId]);
            $trainingLetters = $lettersStmt->fetchAll(PDO::FETCH_ASSOC);

            /*
             * الطلاب الذين تم اعتمادهم فعلياً فقط.
             */
            $studentsStmt = $db->prepare("
                SELECT DISTINCT s.student_id, u.user_id, u.full_name
                FROM students s
                JOIN users u ON s.user_id = u.user_id
                WHERE s.student_id IN (
                    SELECT student_id
                    FROM training_requests
                    WHERE company_id = :cid
                      AND status IN ('approved','completed')
                    UNION
                    SELECT student_id
                    FROM training_assignments
                    WHERE company_id = :cid2
                      AND status IN ('active','completed')
                )
                ORDER BY u.full_name ASC
            ");
            $studentsStmt->execute([
                'cid' => $companyId,
                'cid2' => $companyId
            ]);
            $students = $studentsStmt->fetchAll(PDO::FETCH_ASSOC);

            $thread = $messageModel->getForInstitutionUser($userId);

        } catch (\Throwable $e) {
            if (isset($db) && $db instanceof PDO && $db->inTransaction()) {
                $db->rollBack();
            }

            $students = [];
            $thread = [];
            $trainingLetters = [];
            $_SESSION['error_message'] = "تعذر تحميل المراسلات: " . $e->getMessage();
        }

        $data = [
            'title' => 'البريد والكتب',
            'students' => $students,
            'thread' => $thread,
            'trainingLetters' => $trainingLetters,
        ];

        return $this->renderView('institution/messages', $data);
    }


    public function settings()
    {
        $userId = $this->requireInstitutionUser();
        $company = null;

        try {
            $db = $this->getDbConnection();
            $companyId = $this->resolveCompanyId($db, $userId);

            if ($_SERVER['REQUEST_METHOD'] === 'POST' && $companyId > 0) {
                $institutionName = trim($_POST['institution_name'] ?? $_POST['company_name'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $phone = trim($_POST['phone'] ?? '');
                $address = trim($_POST['address'] ?? '');

                $upd = $db->prepare("
                    UPDATE companies
                    SET company_name = COALESCE(NULLIF(:name, ''), company_name),
                        email = COALESCE(NULLIF(:email, ''), email),
                        phone = COALESCE(NULLIF(:phone, ''), phone),
                        address = COALESCE(NULLIF(:address, ''), address)
                    WHERE company_id = :cid
                ");
                $upd->execute([
                    'name' => $institutionName,
                    'email' => $email,
                    'phone' => $phone,
                    'address' => $address,
                    'cid' => $companyId,
                ]);

                $_SESSION['success_message'] = "تم تحديث إعدادات المؤسسة بنجاح.";
                header("Location: /field-training-system/public/institution/settings");
                exit;
            }

            if ($companyId > 0) {
                $stmt = $db->prepare("SELECT * FROM companies WHERE company_id = :cid LIMIT 1");
                $stmt->execute(['cid' => $companyId]);
                $company = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
            }
        } catch (\Exception $e) {
            $_SESSION['error_message'] = "خطأ في تحميل صفحة الإعدادات: " . $e->getMessage();
        }

        $data = [
            'title' => 'الإعدادات',
            'company' => $company,
            'institution' => $company,
        ];

        return $this->renderView('institution/settings', $data);
    }
}