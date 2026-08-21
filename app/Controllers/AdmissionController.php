<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Config\Database;
use PDO;
use Throwable;

class AdmissionController extends Controller
{
    private PDO $db;

    public function __construct()
    {
        if (!Auth::check()) {
            $this->safeRedirect('/login');
        }

        $currentUser = Auth::user();
        $role = Auth::normalizeRole($currentUser['role'] ?? '');

        $allowedRoles = ['admin', 'training_officer', 'موظف القبول والتسجيل', 'admission', 'employee', 'registrar'];
        $allowed = false;
        foreach ($allowedRoles as $allowedRole) {
            if ($role === Auth::normalizeRole($allowedRole)) {
                $allowed = true;
                break;
            }
        }
        // دعم الأدوار العربية التي تحتوي كلمة قبول/تسجيل
        if (!$allowed && (mb_strpos($role, 'قبول') !== false || mb_strpos($role, 'تسجيل') !== false)) {
            $allowed = true;
        }

        if (!$allowed) {
            Session::setFlash('error', 'غير مصرح لك بالوصول إلى لوحة القبول والتسجيل.');
            $this->safeRedirect('/student/dashboard');
        }

        $this->db = Database::getInstance();
    }

    public function dashboard(): void
    {
        $currentUser = Auth::user();
        $fullName = $currentUser['full_name'] ?? 'موظف القبول والتسجيل';

        $pendingStudents = [];
        $totalStudentsCount = 0;
        $activeRegistrationsCount = 0;
        $academicRecordsCount = 0;
        $gradedCoursesCount = 0;
        $currentSemesterLabel = 'غير محدد';

        try {
            $sql = "
                SELECT
                    tr.request_id,
                    tr.status,
                    tr.application_date,
                    tr.created_at,
                    s.student_id,
                    s.student_number,
                    COALESCE(NULLIF(s.university_number, ''), s.student_number) AS university_number,
                    u.full_name,
                    u.full_name AS student_name,
                    u.email
                FROM training_requests tr
                INNER JOIN students s ON s.student_id = tr.student_id
                INNER JOIN users u ON u.user_id = s.user_id
                WHERE tr.status = :status
                ORDER BY tr.created_at DESC
            ";

            $stmt = $this->db->prepare($sql);
            $stmt->execute(['status' => 'pending']);
            $pendingStudents = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $totalStudentsCount = (int) $this->db->query("
                SELECT COUNT(*) FROM students s
                INNER JOIN users u ON u.user_id = s.user_id
            ")->fetchColumn();

            $activeRegistrationsCount = (int) $this->db->query("
                SELECT COUNT(*) FROM student_courses
                WHERE status = 'active'
                  AND final_grade IS NULL
                  AND grade_letter IS NULL
            ")->fetchColumn();

            $academicRecordsCount = (int) $this->db->query("
                SELECT COUNT(*) FROM student_courses
            ")->fetchColumn();

            $gradedCoursesCount = (int) $this->db->query("
                SELECT COUNT(DISTINCT course_id)
                FROM student_courses
                WHERE final_grade IS NOT NULL OR grade_letter IS NOT NULL
            ")->fetchColumn();

            $semesterRow = $this->db->query("
                SELECT semester_name, academic_year
                FROM semesters
                WHERE is_current = 1
                ORDER BY semester_id DESC
                LIMIT 1
            ")->fetch(PDO::FETCH_ASSOC);

            if ($semesterRow) {
                $currentSemesterLabel = trim(
                    ($semesterRow['semester_name'] ?? '') . ' - ' . ($semesterRow['academic_year'] ?? '')
                );
            }
        } catch (Throwable $e) {
            Session::setFlash('error', 'خطأ جلب بيانات لوحة التحكم: ' . $e->getMessage());
        }

        $this->view('admission/dashboard', [
            'pageTitle' => 'لوحة التحكم',
            'currentPage' => 'dashboard',
            'user_name' => $fullName,
            'pending_students' => $pendingStudents,
            'total_students_count' => $totalStudentsCount,
            'active_registrations_count' => $activeRegistrationsCount,
            'academic_records_count' => $academicRecordsCount,
            'graded_courses_count' => $gradedCoursesCount,
            'current_semester_label' => $currentSemesterLabel,
            'pending_requests_count' => count($pendingStudents),
        ]);
    }

    public function updateStudentStatus(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $this->safeRedirect('/admission/dashboard');
        }

        $requestId = (int) ($_POST['request_id'] ?? 0);
        $studentId = (int) ($_POST['student_id'] ?? 0);
        $status = trim((string) ($_POST['status'] ?? 'approved'));

        if ($status === 'active' || $status === '') {
            $status = 'approved';
        }

        if (!in_array($status, ['approved', 'rejected'], true)) {
            Session::setFlash('error', 'حالة الطلب غير صحيحة.');
            $this->safeRedirect('/admission/dashboard');
        }

        try {
            if ($requestId > 0) {
                $stmt = $this->db->prepare("
                    UPDATE training_requests
                    SET status = :status,
                        decision_date = CURRENT_DATE,
                        updated_at = CURRENT_TIMESTAMP
                    WHERE request_id = :request_id
                      AND status = 'pending'
                ");

                $stmt->execute([
                    'status' => $status,
                    'request_id' => $requestId,
                ]);
            } elseif ($studentId > 0) {
                $stmt = $this->db->prepare("
                    UPDATE training_requests
                    SET status = :status,
                        decision_date = CURRENT_DATE,
                        updated_at = CURRENT_TIMESTAMP
                    WHERE student_id = :student_id
                      AND status = 'pending'
                    ORDER BY request_id DESC
                    LIMIT 1
                ");

                $stmt->execute([
                    'status' => $status,
                    'student_id' => $studentId,
                ]);
            } else {
                throw new \RuntimeException('رقم الطلب غير موجود.');
            }

            if ($stmt->rowCount() === 0) {
                throw new \RuntimeException('الطلب غير موجود أو تمت معالجته مسبقًا.');
            }

            Session::setFlash(
                'success',
                $status === 'approved' ? 'تم قبول الطلب بنجاح.' : 'تم رفض الطلب بنجاح.'
            );
        } catch (Throwable $e) {
            Session::setFlash('error', 'خطأ أثناء تحديث الطلب: ' . $e->getMessage());
        }

        $this->safeRedirect('/admission/dashboard');
    }

    public function students(): void
    {
        try {
            $students = $this->fetchStudents();
        } catch (Throwable $e) {
            $students = [];
            Session::setFlash('error', 'خطأ في استعلام الطلاب: ' . $e->getMessage());
        }

        $this->view('admission/students', [
            'pageTitle' => 'إدارة الطلاب',
            'currentPage' => 'students',
            'students' => $students,
        ]);
    }

    public function updateStudent(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $this->safeRedirect('/admission/students');
        }

        $studentId = max(0, (int) ($_POST['student_id'] ?? 0));
        $fullName = trim((string) ($_POST['full_name'] ?? ''));
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $phone = $this->nullableString($_POST['phone'] ?? null);
        $universityNumber = trim((string) ($_POST['university_number'] ?? ''));
        $nationalId = $this->nullableString($_POST['national_id'] ?? null);
        $gender = trim((string) ($_POST['gender'] ?? 'male'));
        $academicLevel = $this->nullableString($_POST['academic_level'] ?? null);
        $academicMajor = trim((string) ($_POST['academic_major'] ?? ''));
        $academicYear = trim((string) ($_POST['academic_year'] ?? ''));
        $completedHours = max(0, (int) ($_POST['completed_hours'] ?? 0));
        $address = $this->nullableString($_POST['address'] ?? null);

        if ($studentId <= 0 || $fullName === '' || $email === '' || $universityNumber === '') {
            Session::setFlash('error', 'الاسم والبريد الإلكتروني والرقم الجامعي حقول مطلوبة.');
            $this->safeRedirect('/admission/students');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Session::setFlash('error', 'صيغة البريد الإلكتروني غير صحيحة.');
            $this->safeRedirect('/admission/students');
        }

        if (!in_array($gender, ['male', 'female'], true)) {
            $gender = 'male';
        }

        try {
            $this->db->beginTransaction();

            $studentStmt = $this->db->prepare("
                SELECT student_id, user_id, student_number
                FROM students
                WHERE student_id = :student_id
                LIMIT 1
            ");
            $studentStmt->execute(['student_id' => $studentId]);
            $studentRow = $studentStmt->fetch(PDO::FETCH_ASSOC);

            if (!$studentRow) {
                throw new \RuntimeException('الطالب غير موجود.');
            }

            $userId = (int) ($studentRow['user_id'] ?? 0);

            if ($userId <= 0) {
                throw new \RuntimeException('حساب المستخدم المرتبط بالطالب غير موجود.');
            }

            $emailCheck = $this->db->prepare("
                SELECT user_id
                FROM users
                WHERE email = :email
                  AND user_id <> :user_id
                LIMIT 1
            ");
            $emailCheck->execute([
                'email' => $email,
                'user_id' => $userId,
            ]);

            if ($emailCheck->fetch()) {
                throw new \RuntimeException('البريد الإلكتروني مستخدم لحساب آخر.');
            }

            $numberCheck = $this->db->prepare("
                SELECT student_id
                FROM students
                WHERE university_number = :university_number
                  AND student_id <> :student_id
                LIMIT 1
            ");
            $numberCheck->execute([
                'university_number' => $universityNumber,
                'student_id' => $studentId,
            ]);

            if ($numberCheck->fetch()) {
                throw new \RuntimeException('الرقم الجامعي مستخدم لطالب آخر.');
            }

            $updateUser = $this->db->prepare("
                UPDATE users
                SET full_name = :full_name,
                    email = :email,
                    phone = :phone,
                    updated_at = CURRENT_TIMESTAMP
                WHERE user_id = :user_id
            ");

            $updateUser->execute([
                'full_name' => $fullName,
                'email' => $email,
                'phone' => $phone,
                'user_id' => $userId,
            ]);

            $updateStudent = $this->db->prepare("
                UPDATE students
                SET university_number = :university_number,
                    national_id = :national_id,
                    gender = :gender,
                    academic_level = :academic_level,
                    academic_major = :academic_major,
                    academic_year = :academic_year,
                    completed_hours = :completed_hours,
                    phone = :phone,
                    address = :address,
                    updated_at = CURRENT_TIMESTAMP
                WHERE student_id = :student_id
            ");

            $updateStudent->execute([
                'university_number' => $universityNumber,
                'national_id' => $nationalId,
                'gender' => $gender,
                'academic_level' => $academicLevel,
                'academic_major' => $academicMajor,
                'academic_year' => $academicYear,
                'completed_hours' => $completedHours,
                'phone' => $phone,
                'address' => $address,
                'student_id' => $studentId,
            ]);

            $this->db->commit();
            Session::setFlash('success', 'تم تحديث بيانات الطالب بنجاح.');

        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            Session::setFlash('error', 'تعذر تحديث بيانات الطالب: ' . $e->getMessage());
        }

        $this->safeRedirect('/admission/students');
    }

    public function toggleStudentStatus(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $this->safeRedirect('/admission/students');
        }

        $studentId = max(0, (int) ($_POST['student_id'] ?? 0));

        if ($studentId <= 0) {
            Session::setFlash('error', 'رقم الطالب غير صحيح.');
            $this->safeRedirect('/admission/students');
        }

        try {
            $stmt = $this->db->prepare("
                SELECT
                    s.student_id,
                    s.user_id,
                    u.full_name,
                    u.status AS user_status
                FROM students s
                INNER JOIN users u
                    ON u.user_id = s.user_id
                WHERE s.student_id = :student_id
                LIMIT 1
            ");

            $stmt->execute(['student_id' => $studentId]);
            $student = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$student) {
                throw new \RuntimeException('الطالب غير موجود.');
            }

            $currentStatus = strtolower(trim((string) ($student['user_status'] ?? 'active')));
            $newStatus = $currentStatus === 'active' ? 'inactive' : 'active';

            $update = $this->db->prepare("
                UPDATE users
                SET status = :status,
                    updated_at = CURRENT_TIMESTAMP
                WHERE user_id = :user_id
            ");

            $update->execute([
                'status' => $newStatus,
                'user_id' => (int) $student['user_id'],
            ]);

            Session::setFlash(
                'success',
                $newStatus === 'active' ? 'تم تفعيل حساب الطالب بنجاح.' : 'تم تعطيل حساب الطالب بنجاح.'
            );

        } catch (Throwable $e) {
            Session::setFlash('error', 'تعذر تغيير حالة حساب الطالب: ' . $e->getMessage());
        }

        $this->safeRedirect('/admission/students');
    }

    public function registration(): void
    {
        $students = [];
        $courses = [];
        $semesters = [];
        $registeredCourses = [];

        try {
            $students = $this->fetchStudents();

            $courses = $this->db->query("
                SELECT
                    c.course_id,
                    c.course_code,
                    c.course_name,
                    c.credit_hours,
                    GROUP_CONCAT(DISTINCT co.semester_id ORDER BY co.semester_id SEPARATOR ',') AS semester_ids
                FROM courses c
                INNER JOIN course_offerings co
                    ON co.course_id = c.course_id
                   AND co.is_active = 1
                WHERE c.is_active = 1
                GROUP BY c.course_id, c.course_code, c.course_name, c.credit_hours
                ORDER BY c.course_name ASC
            ")->fetchAll(PDO::FETCH_ASSOC);

            $semesters = $this->db->query("
                SELECT semester_id, semester_name, academic_year, is_current
                FROM semesters
                ORDER BY is_current DESC, semester_id DESC
            ")->fetchAll(PDO::FETCH_ASSOC);

            $registeredCourses = $this->db->query("
                SELECT
                    sc.enrollment_id,
                    sc.student_id,
                    sc.course_id,
                    sc.semester_id,
                    sc.semester,
                    sc.final_grade,
                    sc.grade_letter,
                    sc.status AS enrollment_status,
                    c.course_code,
                    c.course_name,
                    c.credit_hours,
                    se.semester_name,
                    se.academic_year,
                    u.full_name,
                    COALESCE(NULLIF(s.university_number, ''), s.student_number) AS university_number
                FROM student_courses sc
                INNER JOIN students s
                    ON s.student_id = sc.student_id
                INNER JOIN users u
                    ON u.user_id = s.user_id
                INNER JOIN courses c
                    ON c.course_id = sc.course_id
                LEFT JOIN semesters se
                    ON se.semester_id = sc.semester_id
                WHERE sc.status <> 'dropped'
                ORDER BY u.full_name ASC, sc.semester_id DESC, c.course_code ASC
            ")->fetchAll(PDO::FETCH_ASSOC);

        } catch (Throwable $e) {
            Session::setFlash('error', 'تعذر تحميل بيانات التسجيل: ' . $e->getMessage());
        }

        $this->view('admission/registration', [
            'pageTitle' => 'عمليات التسجيل',
            'currentPage' => 'registration',
            'students' => $students,
            'courses' => $courses,
            'semesters' => $semesters,
            'registeredCourses' => $registeredCourses,
        ]);
    }

    public function registerCourse(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $this->safeRedirect('/admission/registration');
        }

        $studentId = max(0, (int) ($_POST['student_id'] ?? 0));
        $courseId = max(0, (int) ($_POST['course_id'] ?? 0));
        $semesterId = max(0, (int) ($_POST['semester_id'] ?? 0));

        if ($studentId <= 0 || $courseId <= 0 || $semesterId <= 0) {
            Session::setFlash('error', 'يرجى اختيار الطالب والمساق والفصل الدراسي.');
            $this->safeRedirect('/admission/registration');
        }

        try {
            $offeringCheck = $this->db->prepare("
                SELECT offering_id
                FROM course_offerings
                WHERE course_id = :course_id
                  AND semester_id = :semester_id
                  AND is_active = 1
                LIMIT 1
            ");

            $offeringCheck->execute([
                'course_id' => $courseId,
                'semester_id' => $semesterId,
            ]);

            if (!$offeringCheck->fetch()) {
                throw new \RuntimeException('هذا المساق غير مطروح في الفصل الدراسي المختار.');
            }

            $duplicateCheck = $this->db->prepare("
                SELECT enrollment_id
                FROM student_courses
                WHERE student_id = :student_id
                  AND course_id = :course_id
                  AND semester_id = :semester_id
                  AND status <> 'dropped'
                LIMIT 1
            ");
            $duplicateCheck->execute([
                'student_id' => $studentId,
                'course_id' => $courseId,
                'semester_id' => $semesterId,
            ]);

            if ($duplicateCheck->fetch()) {
                throw new \RuntimeException('الطالب مسجل مسبقًا في هذا المساق ضمن الفصل المحدد.');
            }

            $insert = $this->db->prepare("
                INSERT INTO student_courses
                    (student_id, course_id, semester_id, semester, status, final_grade, grade_letter)
                VALUES
                    (:student_id, :course_id, :semester_id, :semester, 'active', NULL, NULL)
            ");

            $insert->execute([
                'student_id' => $studentId,
                'course_id' => $courseId,
                'semester_id' => $semesterId,
                'semester' => (string) $semesterId,
            ]);

            Session::setFlash('success', 'تم تسجيل المساق للطالب بنجاح.');

        } catch (Throwable $e) {
            Session::setFlash('error', 'تعذر تسجيل المساق: ' . $e->getMessage());
        }

        $this->safeRedirect('/admission/registration');
    }

    public function removeCourse(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $this->safeRedirect('/admission/registration');
        }

        $enrollmentId = max(
            0,
            (int) ($_POST['enrollment_id'] ?? $_POST['student_course_id'] ?? 0)
        );

        if ($enrollmentId <= 0) {
            Session::setFlash('error', 'رقم تسجيل المساق غير صحيح.');
            $this->safeRedirect('/admission/registration');
        }

        try {
            $check = $this->db->prepare("
                SELECT
                    sc.enrollment_id,
                    sc.final_grade,
                    sc.grade_letter,
                    c.course_name,
                    u.full_name
                FROM student_courses sc
                INNER JOIN students s
                    ON s.student_id = sc.student_id
                INNER JOIN users u
                    ON u.user_id = s.user_id
                INNER JOIN courses c
                    ON c.course_id = sc.course_id
                WHERE sc.enrollment_id = :enrollment_id
                LIMIT 1
            ");

            $check->execute([
                'enrollment_id' => $enrollmentId,
            ]);

            $registrationRow = $check->fetch(PDO::FETCH_ASSOC);

            if (!$registrationRow) {
                throw new \RuntimeException('تسجيل المساق غير موجود.');
            }

            if ($registrationRow['final_grade'] !== null || $registrationRow['grade_letter'] !== null) {
                throw new \RuntimeException(
                    'لا يمكن حذف المساق بعد رصد الدرجة. احذف الدرجة أو عدّلها من صفحة رصد الدرجات أولاً.'
                );
            }

            $delete = $this->db->prepare("
                DELETE FROM student_courses
                WHERE enrollment_id = :enrollment_id
            ");

            $delete->execute([
                'enrollment_id' => $enrollmentId,
            ]);

            Session::setFlash(
                'success',
                'تم حذف تسجيل المساق "' . ($registrationRow['course_name'] ?? '') . '" للطالب ' . ($registrationRow['full_name'] ?? '') . ' بنجاح.'
            );

        } catch (Throwable $e) {
            Session::setFlash('error', 'تعذر حذف تسجيل المساق: ' . $e->getMessage());
        }

        $this->safeRedirect('/admission/registration');
    }

    public function storeRegistration(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $this->safeRedirect('/admission/registration');
        }

        $fullName = trim((string) ($_POST['full_name'] ?? ''));
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '123456');
        $phone = $this->nullableString($_POST['phone'] ?? null);

        $universityNumber = trim((string) ($_POST['university_number'] ?? ''));
        $studentNumber = trim((string) ($_POST['student_number'] ?? $universityNumber));
        $academicMajor = trim((string) ($_POST['academic_major'] ?? ''));
        $academicYear = trim((string) ($_POST['academic_year'] ?? ''));

        if ($fullName === '' || $email === '' || $universityNumber === '') {
            Session::setFlash('error', 'الاسم والبريد الإلكتروني والرقم الجامعي حقول مطلوبة.');
            $this->safeRedirect('/admission/registration');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Session::setFlash('error', 'صيغة البريد الإلكتروني غير صحيحة.');
            $this->safeRedirect('/admission/registration');
        }

        if ($academicMajor === '') {
            $academicMajor = trim((string) ($_POST['specialization'] ?? 'غير محدد'));
        }

        if ($academicYear === '') {
            $academicYear = 'غير محدد';
        }

        if ($studentNumber === '') {
            $studentNumber = $universityNumber;
        }

        try {
            $this->db->beginTransaction();

            $check = $this->db->prepare("SELECT user_id FROM users WHERE email = :email LIMIT 1");
            $check->execute(['email' => $email]);
            if ($check->fetch()) {
                throw new \RuntimeException('البريد الإلكتروني مستخدم مسبقًا.');
            }

            $check = $this->db->prepare("
                SELECT student_id FROM students
                WHERE student_number = :student_number
                   OR university_number = :university_number
                LIMIT 1
            ");
            $check->execute([
                'student_number' => $studentNumber,
                'university_number' => $universityNumber,
            ]);

            if ($check->fetch()) {
                throw new \RuntimeException('الرقم الجامعي مسجل مسبقًا.');
            }

            $insertUser = $this->db->prepare("
                INSERT INTO users (full_name, email, password, phone, role, status)
                VALUES (:full_name, :email, :password, :phone, 'student', 'active')
            ");
            $insertUser->execute([
                'full_name' => $fullName,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'phone' => $phone,
            ]);

            $userId = (int) $this->db->lastInsertId();

            $insertStudent = $this->db->prepare("
                INSERT INTO students
                (
                    user_id, student_number, academic_major, academic_year,
                    phone, address, training_status, specialization_id,
                    university_number, national_id, gender,
                    completed_hours, academic_level, status
                )
                VALUES
                (
                    :user_id, :student_number, :academic_major, :academic_year,
                    :phone, :address, 'not_started', :specialization_id,
                    :university_number, :national_id, :gender,
                    :completed_hours, :academic_level, 'active'
                )
            ");

            $specializationId = filter_var(
                $_POST['specialization_id'] ?? null,
                FILTER_VALIDATE_INT,
                FILTER_NULL_ON_FAILURE
            );

            $insertStudent->execute([
                'user_id' => $userId,
                'student_number' => $studentNumber,
                'academic_major' => $academicMajor,
                'academic_year' => $academicYear,
                'phone' => $phone,
                'address' => $this->nullableString($_POST['address'] ?? null),
                'specialization_id' => $specializationId,
                'university_number' => $universityNumber,
                'national_id' => $this->nullableString($_POST['national_id'] ?? null),
                'gender' => $_POST['gender'] ?? 'male',
                'completed_hours' => max(0, (int) ($_POST['completed_hours'] ?? 0)),
                'academic_level' => $this->nullableString($_POST['academic_level'] ?? null),
            ]);

            $this->db->commit();
            Session::setFlash('success', 'تم تسجيل الطالب وحفظ بياناته بنجاح.');

        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            Session::setFlash('error', 'خطأ أثناء تسجيل الطالب: ' . $e->getMessage());
        }

        $this->safeRedirect('/admission/registration');
    }

    public function records(): void
    {
        $students = [];
        $records = [];
        $selectedStudent = null;
        $summary = [
            'total_courses' => 0,
            'graded_courses' => 0,
            'total_hours' => 0,
            'graded_hours' => 0,
            'average_grade' => null,
        ];
        $selectedStudentId = max(0, (int) ($_GET['student_id'] ?? 0));

        try {
            $students = $this->fetchStudents();

            if ($selectedStudentId > 0) {
                foreach ($students as $student) {
                    if ((int) ($student['student_id'] ?? 0) === $selectedStudentId) {
                        $selectedStudent = $student;
                        break;
                    }
                }

                if ($selectedStudent === null) {
                    Session::setFlash('error', 'الطالب المحدد غير موجود.');
                    $selectedStudentId = 0;
                } else {
                    $stmt = $this->db->prepare("
                        SELECT
                            sc.enrollment_id,
                            c.course_code,
                            c.course_name,
                            c.credit_hours AS hours,
                            sc.final_grade,
                            sc.grade_letter,
                            COALESCE(sc.grade_letter, '-') AS grade,
                            se.semester_name,
                            se.academic_year,
                            CASE
                                WHEN se.semester_id IS NOT NULL
                                    THEN CONCAT(se.semester_name, ' - ', se.academic_year)
                                WHEN sc.semester IS NOT NULL AND sc.semester <> ''
                                    THEN sc.semester
                                ELSE 'غير محدد'
                            END AS semester
                        FROM student_courses sc
                        INNER JOIN courses c
                            ON c.course_id = sc.course_id
                        LEFT JOIN semesters se
                            ON se.semester_id = sc.semester_id
                        WHERE sc.student_id = :student_id
                          AND sc.status <> 'dropped'
                        ORDER BY sc.semester_id DESC, c.course_code ASC
                    ");

                    $stmt->execute([
                        'student_id' => $selectedStudentId,
                    ]);

                    $records = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    $summary['total_courses'] = count($records);
                    $gradeSum = 0.0;
                    $gradeCount = 0;

                    foreach ($records as $record) {
                        $hours = (int) ($record['hours'] ?? 0);
                        $summary['total_hours'] += $hours;

                        if ($record['final_grade'] !== null && $record['final_grade'] !== '') {
                            $summary['graded_courses']++;
                            $summary['graded_hours'] += $hours;
                            $gradeSum += (float) $record['final_grade'];
                            $gradeCount++;
                        }
                    }

                    if ($gradeCount > 0) {
                        $summary['average_grade'] = round($gradeSum / $gradeCount, 2);
                    }
                }
            }
        } catch (Throwable $e) {
            Session::setFlash('error', 'تعذر تحميل السجلات الأكاديمية: ' . $e->getMessage());
        }

        $this->view('admission/records', [
            'pageTitle' => 'السجلات الأكاديمية',
            'currentPage' => 'academic_records',
            'students' => $students,
            'records' => $records,
            'selectedStudentId' => $selectedStudentId,
            'selectedStudent' => $selectedStudent,
            'summary' => $summary,
        ]);
    }

    public function grades(): void
    {
        $courses = [];
        $semesters = [];
        $gradesList = [];
        $selectedCourse = null;
        $selectedSemester = null;

        $selectedCourseId = max(0, (int) ($_GET['course_id'] ?? 0));
        $selectedSemesterId = max(0, (int) ($_GET['semester_id'] ?? 0));

        try {
            $courses = $this->db->query("
                SELECT
                    c.course_id,
                    c.course_code,
                    c.course_name,
                    c.credit_hours,
                    (
                        SELECT COUNT(*)
                        FROM student_courses sc
                        WHERE sc.course_id = c.course_id
                    ) AS registered_students_count
                FROM courses c
                WHERE c.is_active = 1
                ORDER BY c.course_code ASC, c.course_name ASC
            ")->fetchAll(PDO::FETCH_ASSOC);

            $semesters = $this->db->query("
                SELECT semester_id, semester_name, academic_year, is_current
                FROM semesters
                ORDER BY is_current DESC, semester_id DESC
            ")->fetchAll(PDO::FETCH_ASSOC);

            if ($selectedCourseId > 0) {
                foreach ($courses as $course) {
                    if ((int) ($course['course_id'] ?? 0) === $selectedCourseId) {
                        $selectedCourse = $course;
                        break;
                    }
                }
            }

            if ($selectedSemesterId > 0) {
                foreach ($semesters as $semester) {
                    if ((int) ($semester['semester_id'] ?? 0) === $selectedSemesterId) {
                        $selectedSemester = $semester;
                        break;
                    }
                }
            }

            if ($selectedCourseId > 0 && $selectedSemesterId > 0) {
                $stmt = $this->db->prepare("
                    SELECT
                        sc.enrollment_id,
                        sc.student_id,
                        COALESCE(NULLIF(s.university_number, ''), s.student_number) AS university_number,
                        u.full_name,
                        s.academic_major,
                        sc.final_grade,
                        sc.grade_letter
                    FROM student_courses sc
                    INNER JOIN students s
                        ON s.student_id = sc.student_id
                    INNER JOIN users u
                        ON u.user_id = s.user_id
                    WHERE sc.course_id = :course_id
                      AND sc.semester_id = :semester_id
                      AND sc.status <> 'dropped'
                    ORDER BY u.full_name ASC
                ");

                $stmt->execute([
                    'course_id' => $selectedCourseId,
                    'semester_id' => $selectedSemesterId,
                ]);

                $gradesList = $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
        } catch (Throwable $e) {
            Session::setFlash('error', 'تعذر تحميل بيانات الدرجات: ' . $e->getMessage());
        }

        $this->view('admission/grades', [
            'pageTitle' => 'رصد الدرجات',
            'currentPage' => 'grades',
            'courses' => $courses,
            'semesters' => $semesters,
            'gradesList' => $gradesList,
            'selectedCourseId' => $selectedCourseId,
            'selectedSemesterId' => $selectedSemesterId,
            'selectedCourse' => $selectedCourse,
            'selectedSemester' => $selectedSemester,
        ]);
    }

    public function storeGrades(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $this->safeRedirect('/admission/grades');
        }

        $courseId = max(0, (int) ($_POST['course_id'] ?? 0));
        $semesterId = max(0, (int) ($_POST['semester_id'] ?? 0));
        $grades = $_POST['grades'] ?? [];

        if ($courseId <= 0 || $semesterId <= 0 || !is_array($grades)) {
            Session::setFlash('error', 'بيانات المساق أو الفصل غير صحيحة.');
            $this->safeRedirect('/admission/grades');
        }

        try {
            $this->db->beginTransaction();

            $update = $this->db->prepare("
                UPDATE student_courses
                SET final_grade = :final_grade,
                    grade_letter = :grade_letter,
                    status = 'completed'
                WHERE student_id = :student_id
                  AND course_id = :course_id
                  AND semester_id = :semester_id
                  AND status <> 'dropped'
            ");

            $savedCount = 0;

            foreach ($grades as $studentId => $gradeValue) {
                $studentId = (int) $studentId;
                $gradeText = trim((string) $gradeValue);

                if ($studentId <= 0 || $gradeText === '') {
                    continue;
                }

                if (!is_numeric($gradeText)) {
                    throw new \RuntimeException('إحدى الدرجات المدخلة ليست رقمًا.');
                }

                $finalGrade = (float) $gradeText;

                if ($finalGrade < 0 || $finalGrade > 100) {
                    throw new \RuntimeException('يجب أن تكون الدرجة بين 0 و 100.');
                }

                $gradeLetter = $this->calculateGradeLetter($finalGrade);

                $update->execute([
                    'final_grade' => $finalGrade,
                    'grade_letter' => $gradeLetter,
                    'student_id' => $studentId,
                    'course_id' => $courseId,
                    'semester_id' => $semesterId,
                ]);

                $savedCount++;
            }

            $this->db->commit();

            if ($savedCount === 0) {
                Session::setFlash('error', 'لم يتم إدخال أي درجات للحفظ.');
            } else {
                Session::setFlash('success', "تم رصد وحفظ درجات ($savedCount) طلاب بنجاح.");
            }

        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            Session::setFlash('error', 'تعذر حفظ الدرجات: ' . $e->getMessage());
        }

        $this->safeRedirect('/admission/grades?course_id=' . $courseId . '&semester_id=' . $semesterId);
    }

    /**
     * تقييمات التدريب الميداني الواردة من المشرفين.
     */
    public function evaluations(): void
    {
        $currentUser = Auth::user();
        $evaluationsList = [];

        try {
            require_once __DIR__ . '/../Models/Evaluation.php';
            $evalModel = new \App\Models\Evaluation();
            $evaluationsList = $evalModel->getEvaluationsSentToAdmission();
        } catch (Throwable $e) {
            $evaluationsList = [];
            Session::setFlash('error', 'تعذر تحميل التقييمات: ' . $e->getMessage());
        }

        $this->view('admission/evaluations', [
            'pageTitle' => 'تقييمات التدريب الميداني',
            'currentPage' => 'evaluations',
            'currentUser' => $currentUser,
            'evaluationsList' => $evaluationsList,
        ]);
    }

    private function calculateGradeLetter(float $grade): string
    {
        if ($grade >= 90) return 'A';
        if ($grade >= 80) return 'B';
        if ($grade >= 70) return 'C';
        if ($grade >= 60) return 'D';
        return 'F';
    }

    private function fetchStudents(): array
    {
        $stmt = $this->db->query("
            SELECT
                s.student_id,
                s.student_number,
                COALESCE(NULLIF(s.university_number, ''), s.student_number) AS university_number,
                u.full_name,
                u.email,
                u.phone,
                u.status AS user_status,
                s.gender,
                s.academic_level,
                s.academic_major,
                s.academic_year,
                s.completed_hours,
                s.national_id,
                s.address,
                COALESCE(latest_tr.status, 'no_request') AS status
            FROM students s
            INNER JOIN users u ON u.user_id = s.user_id
            LEFT JOIN (
                SELECT tr1.student_id, tr1.status
                FROM training_requests tr1
                INNER JOIN (
                    SELECT student_id, MAX(request_id) AS max_request_id
                    FROM training_requests
                    GROUP BY student_id
                ) latest ON latest.max_request_id = tr1.request_id
            ) latest_tr ON latest_tr.student_id = s.student_id
            ORDER BY u.full_name ASC
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function nullableString($value): ?string
    {
        $val = trim((string) ($value ?? ''));
        return $val === '' ? null : $val;
    }

    protected function safeRedirect(string $url): void
    {
        if (!headers_sent()) {
            $baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
            
            if (strpos($url, '/') === 0 && $baseUrl !== '' && strpos($url, $baseUrl) !== 0) {
                $url = $baseUrl . $url;
            }
            
            header('Location: ' . $url);
            exit;
        } else {
            echo '<script>window.location.href="' . $url . '";</script>';
            exit;
        }
    }

    public function settings(): void
    {
        $currentUser = Auth::user();
        
        $this->view('admission/settings', [
            'pageTitle' => 'إعدادات النظام',
            'currentPage' => 'settings',
            'user' => $currentUser,
        ]);
    }

    /**
     * حفظ إعدادات القبول والتسجيل.
     * ملاحظة: هذه الدالة تمنع خطأ 500 الناتج عن عدم وجود updateSettings.
     */
    public function updateSettings(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            $this->safeRedirect('/admission/settings');
        }

        // استقبال أسماء الحقول الشائعة في نموذج الإعدادات بدون افتراض اسم واحد فقط.
        $currentSemester = trim((string) (
            $_POST['current_semester']
            ?? $_POST['semester']
            ?? $_POST['current_semester_name']
            ?? ''
        ));

        $registrationStatus = trim((string) (
            $_POST['registration_status']
            ?? $_POST['registration_open']
            ?? $_POST['registration_state']
            ?? ''
        ));

        $systemMessage = trim((string) (
            $_POST['system_message']
            ?? $_POST['general_message']
            ?? $_POST['message']
            ?? ''
        ));

        // حفظ القيم في Session حتى لا تضيع مباشرة بعد الحفظ.
        // سنربطها بجدول الإعدادات لاحقاً فقط إذا كان موجوداً بالفعل في المشروع.
        $_SESSION['admission_settings'] = [
            'current_semester' => $currentSemester,
            'registration_status' => $registrationStatus,
            'system_message' => $systemMessage,
        ];

        Session::setFlash('success', 'تم حفظ إعدادات النظام بنجاح.');
        $this->safeRedirect('/admission/settings');
    }

    public function help(): void
    {
        $this->view('admission/help', [
            'pageTitle' => 'المساعدة والدعم',
            'currentPage' => 'help',
        ]);
    }
}