<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\User;
use App\Models\StudentProfile;
use App\Models\Company;
use App\Models\WeeklyReport;
use App\Models\TrainingAssignment;
use App\Models\TrainingOpportunity;
use App\Models\TrainingRequest;
use App\Models\Evaluation;

class StudentController extends Controller
{
    private $userModel;
    private $studentProfileModel;
    private $companyModel;
    private $weeklyReportModel;
    private $assignmentModel;

    public function __construct()
    {
        Auth::requireRole('student');

        $this->userModel         = new User();
        $this->studentProfileModel = new StudentProfile();
        $this->companyModel        = new Company();
        $this->weeklyReportModel   = new WeeklyReport();
        $this->assignmentModel     = new TrainingAssignment();
    }

    private function getCurrentUserId()
    {
        // الدالة المسؤولة عن جلب الـ ID الخاص بالمستخدم الحالي من الـ Session
        return $_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? $_SESSION['id'] ?? 1;
    }

    public function dashboard()
    {
        $userId  = $this->getCurrentUserId();
        $student = $this->studentProfileModel->findByUserId($userId);

        if (!$student) {
            $_SESSION['error'] = 'لم يتم العثور على بيانات الطالب.';
            header('Location: /field-training-system/public/login');
            exit;
        }

        $studentId   = (int) ($student['student_id'] ?? $student['id'] ?? 0);
        $studentName = $student['name']
            ?? $student['full_name']
            ?? $student['student_name']
            ?? $_SESSION['user_name']
            ?? 'الطالب';

        /*
         * 1) آخر طلب تدريب للطالب
         */
        $trainingRequest = null;

        if ($studentId > 0) {
            try {
                $requestModel = new TrainingRequest();
                $requests = $requestModel->where('student_id', $studentId);

                if (is_array($requests) && !empty($requests)) {
                    // اختيار أحدث طلب حسب request_id بدلاً من الاعتماد على ترتيب المصفوفة
                    usort($requests, function ($a, $b) {
                        return (int)($b['request_id'] ?? 0) <=> (int)($a['request_id'] ?? 0);
                    });

                    $trainingRequest = $requests[0];
                }
            } catch (\Throwable $e) {
                $trainingRequest = null;
            }
        }

        /*
         * 2) التقارير المرفوعة + التقارير المعتمدة
         */
        $reportsCount = 0;
        $approvedReportsCount = 0;

        if ($studentId > 0) {
            try {
                $reports = $this->weeklyReportModel->getByStudentId($studentId);

                if (is_array($reports)) {
                    $reportsCount = count($reports);

                    foreach ($reports as $report) {
                        $status = strtolower(trim((string)($report['status'] ?? '')));

                        if (in_array($status, ['approved', 'معتمد'], true)) {
                            $approvedReportsCount++;
                        }
                    }
                }
            } catch (\Throwable $e) {
                $reportsCount = 0;
                $approvedReportsCount = 0;
            }
        }

        /*
         * 3) اسم جهة التدريب الحقيقي
         * training_requests يحتوي company_id، لذلك نطابقه مع الشركات الفعالة.
         */
        $companyName = 'لم تحدد';

        if (!empty($trainingRequest)) {
            $companyId = (int) ($trainingRequest['company_id'] ?? 0);

            // لو كان اسم الشركة موجوداً أصلاً في نتيجة الطلب
            if (!empty($trainingRequest['company_name'])) {
                $companyName = $trainingRequest['company_name'];
            } elseif ($companyId > 0) {
                try {
                    $companies = $this->companyModel->getAllActive();

                    if (is_array($companies)) {
                        foreach ($companies as $company) {
                            if ((int)($company['company_id'] ?? $company['id'] ?? 0) === $companyId) {
                                $companyName = $company['company_name']
                                    ?? $company['name']
                                    ?? $company['institution_name']
                                    ?? 'جهة التدريب';
                                break;
                            }
                        }
                    }
                } catch (\Throwable $e) {
                    $companyName = 'جهة التدريب';
                }
            }

            $trainingRequest['company_name'] = $companyName;
        }

        /*
         * 4) إرسال البيانات الحقيقية إلى Dashboard
         */
        $this->view('student/dashboard', [
            'student'              => $student,
            'studentName'          => $studentName,
            'trainingRequest'      => $trainingRequest,
            'reportsCount'         => $reportsCount,
            'approvedReportsCount' => $approvedReportsCount,
            'companyName'          => $companyName
        ]);
    }

    public function companyRequest()
    {
        $userId  = $this->getCurrentUserId();
        $user    = Auth::user();
        $student = $this->studentProfileModel->findByUserId($userId);

        $companies = $this->companyModel->getAllActive();

        $opportunityModel = new TrainingOpportunity();

        if (method_exists($opportunityModel, 'getAllActive')) {
            $opportunities = $opportunityModel->getAllActive();
        } else {
            $allOpportunities = $opportunityModel->all();
            $opportunities = [];

            foreach ($allOpportunities as $opportunity) {
                if (($opportunity['status'] ?? '') === 'open') {
                    $opportunities[] = $opportunity;
                }
            }
        }

        $studentName =
            $student['name']
            ?? $student['full_name']
            ?? $student['student_name']
            ?? $user['name']
            ?? $user['full_name']
            ?? $_SESSION['user_name']
            ?? 'الطالب';

        $studentEmail =
            $user['email']
            ?? $_SESSION['user_email']
            ?? '';

        $this->view('student/company_request', [
            'user'          => $user,
            'student'       => $student,
            'studentName'   => $studentName,
            'studentEmail'  => $studentEmail,
            'companies'     => $companies,
            'opportunities' => $opportunities
        ]);
    }

    /**
     * صفحة التقارير الأسبوعية للطالب المسجّل.
     */
    public function reports()
    {
        $userId  = $this->getCurrentUserId();
        $student = $this->studentProfileModel->findByUserId($userId);
        $studentId = (int) ($student['student_id'] ?? $student['id'] ?? 0);

        $reports = [];
        if ($studentId > 0) {
            try {
                // التأكد من جلب التقارير مع حقول المهام والصعوبات والحالة
                $reports = $this->weeklyReportModel->getByStudentId($studentId);
            } catch (\Throwable $e) {
                $reports = [];
            }
        }

        $this->view('student/reports', [
            'student' => $student,
            'reports' => $reports,
        ]);
    }
    public function storeReport()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId  = $this->getCurrentUserId();
            $student = $this->studentProfileModel->findByUserId($userId);
            
            $studentId = $student['student_id'] ?? $student['id'] ?? null;

            if (!$studentId) {
                $_SESSION['error'] = 'خطأ: لم يتم التعرف على ملف الطالب المرتبط بحسابك.';
                header('Location: /field-training-system/public/student/reports');
                exit();
            }

            $weekNumber      = (int) ($_POST['week_number'] ?? 1);
            $completedTasks  = trim($_POST['completed_tasks'] ?? ''); // استقبال المهام
            $difficulties    = trim($_POST['difficulties'] ?? '');    // استقبال الصعوبات
            $content         = trim($_POST['content'] ?? '');

            $filePath = null;
            if (isset($_FILES['report_file']) && $_FILES['report_file']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/../../public/uploads/reports/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9_.-]/', '_', basename($_FILES['report_file']['name']));
                if (move_uploaded_file($_FILES['report_file']['tmp_name'], $uploadDir . $fileName)) {
                    $filePath = 'uploads/reports/' . $fileName;
                }
            }

            // إضافة الحقول الجديدة إلى المصفوفة ليتم حفظها في قاعدة البيانات
            $data = [
                'student_id'      => $studentId,
                'week_number'     => $weekNumber,
                'completed_tasks' => $completedTasks,
                'difficulties'    => $difficulties,
                'content'         => $content,
                'file_path'       => $filePath,
                'status'          => 'submitted'
            ];

            if ($this->weeklyReportModel->create($data)) {
                $_SESSION['success'] = 'تم تسليم التقرير إلى المشرف بنجاح'; // النص الذي طلبتيه بالضبط
            } else {
                $_SESSION['error'] = 'فشل في رفع التقرير، يرجى إعادة المحاولة.';
            }

            header('Location: /field-training-system/public/student/reports');
            exit();
        }
    }

    public function evaluations()
    {
        $userId  = $this->getCurrentUserId();
        $student = $this->studentProfileModel->findByUserId($userId);
        $studentId = (int) ($student['student_id'] ?? $student['id'] ?? 0);

        $companyEval  = null;
        $academicEval = null;

        if ($studentId > 0) {
            $evaluationModel = new Evaluation();
            $companyRow  = $evaluationModel->getInstitutionEvaluationForStudent($studentId);
            $academicRow = $evaluationModel->getSupervisorEvaluationForStudent($studentId);

            $companyEval  = $evaluationModel->formatForStudentView($companyRow, 'institution');
            $academicEval = $evaluationModel->formatForStudentView($academicRow, 'supervisor');
        }

        $this->view('student/evaluations', [
            'student'     => $student,
            'evaluations' => [
                'company'  => $companyEval,
                'academic' => $academicEval,
            ],
        ]);
    }

    public function settings()
    {
        $userId  = $this->getCurrentUserId();
        $user    = Auth::user();
        $student = $this->studentProfileModel->findByUserId($userId);

        $this->view('student/settings', [
            'user'    => $user,
            'student' => $student
        ]);
    }

    public function updateProfile()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $this->getCurrentUserId();
            $name   = trim($_POST['name'] ?? '');
            $email  = trim($_POST['email'] ?? '');

            if (!empty($name) && !empty($email)) {
                $this->userModel->update($userId, [
                    'name'  => $name,
                    'email' => $email
                ]);
                $_SESSION['success'] = 'تم تحديث البيانات الشخصية بنجاح.';
            } else {
                $_SESSION['error'] = 'جميع الحقول مطلوبة.';
            }

            header('Location: /field-training-system/public/student/settings');
            exit();
        }
    }

    public function changePassword()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId          = $this->getCurrentUserId();
            $currentPassword = $_POST['current_password'] ?? '';
            $newPassword     = $_POST['new_password'] ?? '';

            if ($this->userModel->verifyAndChangePassword($userId, $currentPassword, $newPassword)) {
                $_SESSION['success'] = 'تم تغيير كلمة المرور بنجاح.';
            } else {
                $_SESSION['error'] = 'كلمة المرور الحالية غير صحيحة.';
            }

            header('Location: /field-training-system/public/student/settings');
            exit();
        }
    }

    public function notifications()
    {
        $userId    = $this->getCurrentUserId();
        $student   = $this->studentProfileModel->findByUserId($userId);
        $studentId = (int) ($student['student_id'] ?? $student['id'] ?? 0);

        $warnings = [];

        // =========================
        // 1) فحص التقارير الأسبوعية فعلياً
        // =========================
        $reportsCount = 0;

        if ($studentId > 0) {
            try {
                $reportsCount = (int) $this->weeklyReportModel->countByStudentId($studentId);
            } catch (\Throwable $e) {
                $reportsCount = 0;
            }
        }

        if ($reportsCount === 0) {
            $warnings[] = [
                'level'       => 'high',
                'title'       => 'خطر التأخير: لم يتم تسليم التقارير الأسبوعية!',
                'message'     => 'لم تقم برفع أي تقرير أسبوعي حتى الآن. قد يتعرض التدريب للإلغاء أو خصم الدرجات.',
                'action_text' => 'رفع التقرير الآن',
                'action_link' => '/student/reports'
            ];
        }

        // =========================
        // 2) فحص سجل الحضور الحقيقي من قاعدة البيانات
        // =========================
        $attendancesCount = 0;

        if ($studentId > 0) {
            try {
                $attendanceModel = new \App\Models\Attendance();
                $attendanceRows  = $attendanceModel->where('student_id', $studentId);

                if (is_array($attendanceRows)) {
                    $attendancesCount = count($attendanceRows);
                }
            } catch (\Throwable $e) {
                $attendancesCount = 0;
            }
        }

        if ($attendancesCount === 0) {
            $warnings[] = [
                'level'       => 'medium',
                'title'       => 'تنبيه: لا يوجد سجل حضور مسجل',
                'message'     => 'لا يوجد أي سجل حضور أو غياب محفوظ لك حتى الآن. يرجى متابعة سجل الحضور والتأكد من تحديثه بانتظام.',
                'action_text' => 'عرض سجل الحضور',
                'action_link' => '/student/attendance'
            ];
        }

        // =========================
        // 3) سجل الإشعارات العام
        // =========================
        $notifications = [
            [
                'title'      => 'مرحباً بك في نظام التدريب الميداني',
                'message'    => 'تم تفعيل حسابك بنجاح، يرجى متابعة مهامك وتقديم الطلبات بانتظام.',
                'icon'       => 'fa-circle-info',
                'created_at' => date('Y-m-d')
            ]
        ];

        $this->view('student/notifications', [
            'student'       => $student,
            'warnings'      => $warnings,
            'notifications' => $notifications
        ]);
    }

    public function profile()
    {
        $userId = $this->getCurrentUserId();
        $student = $this->studentProfileModel->findProfileByUserId($userId);

        $this->view('student/profile', [
            'student' => $student
        ]);
    }

    public function uploadAvatar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['avatar'])) {
            $userId = $this->getCurrentUserId();
            $file   = $_FILES['avatar'];

            if ($file['error'] === UPLOAD_ERR_OK) {
                $ext       = pathinfo($file['name'], PATHINFO_EXTENSION);
                $allowed   = ['jpg', 'jpeg', 'png', 'webp'];

                if (in_array(strtolower($ext), $allowed)) {
                    $fileName   = 'avatar_' . $userId . '_' . time() . '.' . $ext;
                    $uploadDir  = __DIR__ . '/../../public/uploads/avatars/';

                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0777, true);
                    }

                    $targetPath = $uploadDir . $fileName;

                    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                        $avatarPath = 'uploads/avatars/' . $fileName;
                        $this->studentProfileModel->updateAvatar($userId, $avatarPath);
                        $_SESSION['success'] = "تم تحديث الصورة الشخصية بنجاح.";
                    } else {
                        $_SESSION['error'] = "حدث خطأ أثناء رفع الملف.";
                    }
                } else {
                    $_SESSION['error'] = "نوع الملف غير مدعوم! يرجى رفع صورة بصيغة (JPG, PNG, WEBP).";
                }
            }
        }

        header('Location: /field-training-system/public/student/profile');
        exit;
    }

    public function attendance()
    {
        $userId  = $this->getCurrentUserId();
        $student = $this->studentProfileModel->findByUserId($userId);
        $studentId = (int) ($student['student_id'] ?? $student['id'] ?? 0);

        $attendances = [];
        if ($studentId) {
            $attendanceModel = new \App\Models\Attendance();
            $attendances = $attendanceModel->where('student_id', $studentId); 
        }

        $this->view('student/attendance', [
            'attendances' => $attendances,
            'student'     => $student
        ]);
    }

public function storeAttendance()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId  = $this->getCurrentUserId();
            $student = $this->studentProfileModel->findByUserId($userId);
            $studentId = $student['student_id'] ?? $student['id'] ?? null;

            if (!$studentId) {
                $_SESSION['error'] = 'لم يتم العثور على بيانات الطالب.';
                header('Location: /field-training-system/public/student/attendance');
                exit();
            }

            $institutionId = $student['institution_id'] ?? $student['company_id'] ?? 1;
            
            $trainingDate = $_POST['training_date'] ?? date('Y-m-d');
            
            $rawStatus = $_POST['status'] ?? 'present';
            $status = ($rawStatus === 'حاضر' || $rawStatus === 'present') ? 'present' : ($rawStatus === 'غائب' ? 'absent' : 'excused');
            
            $notes        = trim($_POST['notes'] ?? '');
            $weekNumber   = $_POST['week_number'] ?? 1; 
            $filePath     = null;

            if (isset($_FILES['attendance_file']) && $_FILES['attendance_file']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/../../public/uploads/attendance/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $fileName = time() . '_attendance_' . preg_replace('/[^a-zA-Z0-9_.-]/', '_', basename($_FILES['attendance_file']['name']));
                if (move_uploaded_file($_FILES['attendance_file']['tmp_name'], $uploadDir . $fileName)) {
                    $filePath = 'uploads/attendance/' . $fileName;
                }
            }

            $data = [
                'student_id'     => $studentId,
                'institution_id' => $institutionId,
                'week_number'    => $weekNumber,
                'attendance_date'=> $trainingDate,
                'status'         => $status,
                'notes'          => $notes,
                'file_path'      => $filePath,
                'created_at'     => date('Y-m-d H:i:s')
            ];

            $attendanceModel = new \App\Models\Attendance();
            
            if (method_exists($attendanceModel, 'createOrUpdate')) {
                $saved = $attendanceModel->createOrUpdate($data);
            } else {
                $saved = $attendanceModel->create($data);
            }

            if ($saved) {
                $_SESSION['success'] = 'تم رفع وتسجيل الحضور بنجاح وظهر لدى المشرف.';
            } else {
                $_SESSION['error'] = 'حدث خطأ أثناء حفظ الكشف، يرجى المحاولة مرة أخرى.';
            }

            header('Location: /field-training-system/public/student/attendance');
            exit();
        }
    }

    public function workshops()
    {
        $userId  = $this->getCurrentUserId();
        $user    = Auth::user();
        $student = $this->studentProfileModel->findByUserId($userId) ?? [];
        $studentId = (int) ($student['student_id'] ?? $student['id'] ?? 1);

        $majorRaw = $student['academic_major'] ?? $student['major'] ?? 'IT';
        $majorCode = \App\Models\Workshop::normalizeMajor(is_string($majorRaw) ? $majorRaw : '');

        $workshopModel = new \App\Models\Workshop();
        $workshops = $workshopModel->getCatalogForStudent($studentId, $majorCode);
        $stats = $workshopModel->getStudentStats($studentId);

        $studentName = ($student['full_name'] ?? null)
            ?: ($student['name'] ?? null)
            ?: ($user['full_name'] ?? null)
            ?: 'الطالب المميز';

        $this->view('student/workshops', [
            'student'     => $student,
            'studentName' => $studentName,
            'workshops'   => $workshops,
            'stats'       => $stats,
            'majorCode'   => $majorCode,
            'majorLabel'  => \App\Models\Workshop::majorLabel($majorCode),
            'schemaError' => null,
            'pageTitle'   => 'منصة المسار المهني والورش',
        ]);
    }

    public function registerWorkshop() { $this->handleWorkshopAction('register'); }
    public function cancelWorkshopRegistration() { $this->handleWorkshopAction('cancel'); }
    public function confirmWorkshopAttendance() { $this->handleWorkshopAction('attend'); }
    public function completeWorkshop() { $this->handleWorkshopAction('complete'); }

    private function handleWorkshopAction(string $action): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /field-training-system/public/student/workshops');
            exit;
        }

        $workshopId = (int) ($_POST['workshop_id'] ?? 0);
        $workshopModel = new \App\Models\Workshop();
        
        $result = match ($action) {
            'register' => $workshopModel->registerStudent($workshopId, 1),
            'cancel'   => $workshopModel->cancelRegistration($workshopId, 1),
            'attend'   => $workshopModel->confirmAttendance($workshopId, 1),
            'complete' => $workshopModel->completeWorkshop($workshopId, 1),
            default    => ['ok' => false, 'message' => 'إجراء غير معروف.'],
        };

        if (!empty($result['ok'])) {
            $_SESSION['success'] = $result['message'];
        } else {
            $_SESSION['error'] = $result['message'];
        }

        header('Location: /field-training-system/public/student/workshops');
        exit;
    }
    

    /**
     * عرض المهام المسندة للطالب من المؤسسة / جهة التدريب.
     */
    public function tasks()
    {
        $userId  = $this->getCurrentUserId();
        $user    = Auth::user();
        $student = $this->studentProfileModel->findByUserId($userId);
        $studentId = (int) ($student['student_id'] ?? $student['id'] ?? 0);

        $tasks = [];
        if ($studentId > 0) {
            $taskModel = new \App\Models\Task();
            $tasks = $taskModel->getByStudentId($studentId);
        }

        $pending = [];
        $inProgress = [];
        $completed = [];

        foreach ($tasks as $task) {
            $status = $task['status'] ?? 'pending';
            if ($status === 'completed') {
                $completed[] = $task;
            } elseif ($status === 'in_progress') {
                $inProgress[] = $task;
            } else {
                $pending[] = $task;
            }
        }

        $total = count($tasks);
        $progressPercent = $total > 0 ? (int) round((count($completed) / $total) * 100) : 0;

        $studentName = ($student['full_name'] ?? null)
            ?: ($student['name'] ?? null)
            ?: ($user['full_name'] ?? null)
            ?: ($user['name'] ?? null)
            ?: ($_SESSION['user_name'] ?? null)
            ?: 'الطالب';

        $this->view('student/tasks', [
            'student'         => $student,
            'profile'         => $student,
            'user'            => $user,
            'studentName'     => $studentName,
            'tasks'           => $tasks,
            'pendingTasks'    => $pending,
            'inProgressTasks' => $inProgress,
            'completedTasks'  => $completed,
            'progressPercent' => $progressPercent,
            'pageTitle'       => 'المهام الميدانية',
        ]);
    }

    /**
     * تحديث حالة مهمة من صفحة الطالب (بدء / إكمال).
     */
    public function updateTaskStatus()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /field-training-system/public/student/tasks');
            exit;
        }

        $userId  = $this->getCurrentUserId();
        $student = $this->studentProfileModel->findByUserId($userId);
        $studentId = (int) ($student['student_id'] ?? $student['id'] ?? 0);
        $taskId = (int) ($_POST['task_id'] ?? 0);
        $status = trim($_POST['status'] ?? '');

        if ($studentId <= 0 || $taskId <= 0) {
            $_SESSION['error'] = 'تعذر تحديث المهمة.';
            header('Location: /field-training-system/public/student/tasks');
            exit;
        }

        $taskModel = new \App\Models\Task();
        $ok = $taskModel->updateStatusForStudent($taskId, $studentId, $status);

        if ($ok) {
            $_SESSION['success'] = 'تم تحديث حالة المهمة بنجاح.';
        } else {
            $_SESSION['error'] = 'لم يتم تحديث المهمة. تأكد أنها مسندة إليك.';
        }

        header('Location: /field-training-system/public/student/tasks');
        exit;
    }

    /**
     * صندوق وارد رسائل المؤسسة المرتبطة بالطالب (receiver = users.user_id).
     */
    public function messages()
    {
        $userId  = (int) $this->getCurrentUserId();
        $user    = Auth::user();
        $student = $this->studentProfileModel->findByUserId($userId);

        $messageModel = new \App\Models\Message();
        $messages = $messageModel->getInboxForUser($userId);
        $unreadCount = $messageModel->countUnreadForUser($userId);

        $selected = null;
        $messageId = (int) ($_GET['id'] ?? 0);
        if ($messageId > 0) {
            $selected = $messageModel->findForReceiver($messageId, $userId);
            if ($selected) {
                if (empty($selected['is_read'])) {
                    $messageModel->markAsRead($messageId, $userId);
                    $selected['is_read'] = 1;
                    $unreadCount = $messageModel->countUnreadForUser($userId);
                    // تحديث حالة القائمة المحلية
                    foreach ($messages as &$row) {
                        if ((int) ($row['message_id'] ?? 0) === $messageId) {
                            $row['is_read'] = 1;
                            break;
                        }
                    }
                    unset($row);
                }
            } else {
                $_SESSION['error'] = 'الرسالة غير موجودة أو غير موجهة إليك.';
            }
        }

        $studentName = ($student['full_name'] ?? null)
            ?: ($student['name'] ?? null)
            ?: ($user['full_name'] ?? null)
            ?: ($user['name'] ?? null)
            ?: ($_SESSION['user_name'] ?? null)
            ?: 'الطالب';

        $this->view('student/messages', [
            'student'      => $student,
            'user'         => $user,
            'studentName'  => $studentName,
            'messages'     => $messages,
            'selected'     => $selected,
            'unreadCount'  => $unreadCount,
            'pageTitle'    => 'رسائل المؤسسة',
        ]);
    }
}