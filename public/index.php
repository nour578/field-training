<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

use App\Core\Router;
use App\Core\Session;
use App\Core\Auth;

// 1. مسجل التحميل التلقائي للكلاسات (Custom Autoloader)
spl_autoload_register(function ($class) {
    // تحويل الـ Namespace (App\) إلى المسار الحقيقي داخل مجلد app/
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/../app/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);
    // تحويل الـ \ إلى / ليتوافق مع جميع أنظمة التشغيل
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

// تحميل ملف الـ Autoloader الخارجي إن وجد (مثل Composer)
if (file_exists(__DIR__ . '/../autoload.php')) {
    require_once __DIR__ . '/../autoload.php';
}

// 2. تشغيل الـ Session وإدارة الجلسات
if (class_exists('App\Core\Session')) {
    Session::start();
} else {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

// 3. فحص التذكر التلقائي والتحقق من انتهاء وقت الجلسة
if (class_exists('App\Core\Auth')) {
    Auth::verifyRememberToken();
    Auth::checkSessionTimeout();
}

// 4. إنشاء كائن الـ Router
$router = new Router();

// ==========================================
// 5. تعريف مسارات المصادقة (Auth Routes)
// ==========================================
$router->add('GET', '/login', 'AuthController@showLogin');
$router->add('POST', '/login', 'AuthController@login');
$router->add('GET', '/logout', 'AuthController@logout');
$router->add('GET', '/auth/logout', 'AuthController@logout');

// ==========================================
// 6. تعريف مسارات لوحات التحكم والمسؤول (Admin Routes)
// ==========================================
$router->add('GET', '/admin/dashboard', 'AdminController@dashboard');

// إدارة المستخدمين
$router->add('GET', '/admin/users', 'AdminController@users');
$router->add('POST', '/admin/users/create', 'AdminController@createUser');
$router->add('POST', '/admin/users/update', 'AdminController@updateUser');
$router->add('POST', '/admin/users/delete', 'AdminController@deleteUser');
$router->post('/admin/students/store', 'StudentController@store');
// مسارات المؤسسات الشريكة
$router->add('GET', '/admin/companies', 'AdminController@companies');
$router->post('/admin/createCompany', 'AdminController@createCompany');
$router->post('/admin/updateCompany', 'AdminController@updateCompany');
$router->post('/admin/deleteCompany', 'AdminController@deleteCompany');

// مسارات الفرص التدريبية
$router->add('GET', '/admin/opportunities', 'AdminController@opportunities');
$router->post('/admin/createOpportunity', 'AdminController@createOpportunity');
$router->post('/admin/updateOpportunity', 'AdminController@updateOpportunity');
$router->post('/admin/deleteOpportunity', 'AdminController@deleteOpportunity');
$router->get('/admin/assignments', 'AdminController@assignments');
$router->post('/admin/storeAssignment', 'AdminController@storeAssignment');
$router->post('/admin/deleteAssignment', 'AdminController@deleteAssignment');

// مسارات الفصول الدراسية
$router->add('GET', '/admin/semesters', 'AdminController@semesters');
$router->add('POST', '/admin/semesters/create', 'AdminController@createSemester');
$router->add('POST', '/admin/semesters/update', 'AdminController@updateSemester');
$router->add('POST', '/admin/semesters/delete', 'AdminController@deleteSemester');

// مسارات إعدادات النظام
$router->add('GET', '/admin/settings', 'AdminController@settings');
$router->add('POST', '/admin/settings/update', 'AdminController@updateSettings');
// ==========================================
// مسارات الطالب (Student Routes)
// ==========================================

// 1. الصفحة الرئيسية (الداشبورد)
$router->add('GET', '/student/dashboard', 'StudentController@dashboard');

// 2. طلب جهة التدريب (عرض الصفحة + حفظ الطلب)
$router->add('GET', '/student/company-request', 'StudentController@companyRequest');
$router->add('POST', '/student/company-request/store', 'StudentController@storeCompanyRequest');

// 3. سجل الحضور والغياب (تم تعديل ترتيب البرامترات)
$router->add('GET', '/student/attendance', 'StudentController@attendance');
$router->add('POST', '/student/attendance/store', 'StudentController@storeAttendance');
// 4. التقارير الأسبوعية (عرض التقارير + رفع تقرير جديد)
$router->add('GET', '/student/reports', 'StudentController@reports');
$router->add('POST', '/student/reports/store', 'StudentController@storeReport');

// 5. المهام الميدانية المسندة من المؤسسة
$router->add('GET', '/student/tasks', 'StudentController@tasks');
$router->add('POST', '/student/tasks/update-status', 'StudentController@updateTaskStatus');

// 6. التقييمات
$router->add('GET', '/student/evaluations', 'StudentController@evaluations');

// 7. الإشعارات
$router->add('GET', '/student/notifications', 'StudentController@notifications');

// 7ب. رسائل المؤسسة (المراسلات)
$router->add('GET', '/student/messages', 'StudentController@messages');

// 8. الصفحة الشخصية
$router->add('GET', '/student/profile', 'StudentController@profile');

// الورش التعليمية التفاعلية (كتالوج + تسجيل + حضور + إتمام)
$router->add('GET', '/student/workshops', 'StudentController@workshops');
$router->add('POST', '/student/workshops/register', 'StudentController@registerWorkshop');
$router->add('POST', '/student/workshops/cancel', 'StudentController@cancelWorkshopRegistration');
$router->add('POST', '/student/workshops/attend', 'StudentController@confirmWorkshopAttendance');
$router->add('POST', '/student/workshops/complete', 'StudentController@completeWorkshop');

// 9. الإعدادات وتحديث البيانات
$router->add('GET', '/student/settings', 'StudentController@settings');
$router->add('POST', '/student/settings/update-profile', 'StudentController@updateProfile');
$router->add('POST', '/student/settings/change-password', 'StudentController@changePassword');
// ==========================================
// 8. مسارات المشرف الأكاديمي (Supervisor Routes)
// ==========================================
$router->add('GET', '/supervisor/dashboard', 'SupervisorController@dashboard');
$router->add('GET', '/supervisor/students', 'SupervisorController@students');
$router->get('/supervisor/students/show', 'SupervisorController@showStudent');
$router->add('GET', '/supervisor/attendance', 'SupervisorController@attendance');
$router->add('POST', '/supervisor/attendance/update', 'SupervisorController@updateAttendanceStatus');

$router->add('GET', '/supervisor/requests', 'SupervisorController@requests');
$router->add('POST', '/supervisor/requests/store', 'SupervisorController@storeTrainingRegistration');
$router->add('POST', '/supervisor/requests/update', 'SupervisorController@updateRequestStatus');

$router->add('GET', '/supervisor/evaluations', 'SupervisorController@evaluations');
$router->add('POST', '/supervisor/evaluations/save', 'SupervisorController@saveEvaluation');
$router->add('POST', '/supervisor/evaluations/send-to-admission', 'SupervisorController@sendEvaluationToAdmission');
$router->add('GET', '/supervisor/reports', 'SupervisorController@reports');
$router->add('POST', '/supervisor/reports/feedback', 'SupervisorController@updateReportFeedback');
$router->add('GET', '/supervisor/notifications', 'SupervisorController@notifications');
$router->add('POST', '/supervisor/notifications/read', 'SupervisorController@markNotificationRead');
$router->add('POST', '/supervisor/notifications/mark-all-read', 'SupervisorController@markAllNotificationsRead');
$router->add('POST', '/supervisor/requests/update-status', 'SupervisorController@updateRequestStatus');
$router->get('/supervisor/evaluations/evaluate', 'SupervisorController@evaluate');
// 📍 الزيارات الميدانية (Field Visits)
$router->add('GET', '/supervisor/visits', 'SupervisorController@fieldVisits');
$router->add('POST', '/supervisor/visits/store', 'SupervisorController@storeFieldVisit');
$router->add('GET', '/supervisor/field-visits/details', 'SupervisorController@fieldVisitDetails');
$router->add('POST', '/supervisor/field-visits/details/update', 'SupervisorController@updateFieldVisitDetails');
$router->post('/supervisor/reports/update', 'SupervisorController@updateReport');



// ⚙️ الإعدادات (Settings)
$router->add('GET', '/supervisor/settings', 'SupervisorController@settings');
$router->add('POST', '/supervisor/settings/update-profile', 'SupervisorController@updateProfile');
$router->add('POST', '/supervisor/settings/update-password', 'SupervisorController@updatePassword');
$router->add('POST', '/supervisor/settings/update-notifications', 'SupervisorController@updateNotificationSettings');

// مسارات لوحة تحكم المؤسسة
$router->get('/institution/dashboard', 'InstitutionController@dashboard');
$router->get('/institution/students', 'InstitutionController@students');
$router->get('/institution/add-student', 'InstitutionController@addStudent');
$router->post('/institution/store-student', 'InstitutionController@storeStudent');

// مسارات الحضور والغياب
$router->get('/institution/attendance', 'InstitutionController@attendance');
$router->post('/institution/attendance/save', 'InstitutionController@saveAttendance');
$router->get('/institution/attendance', 'App\Controllers\InstitutionController@attendance');
$router->post('/institution/attendance', 'App\Controllers\InstitutionController@attendance');
$router->get('/institution/attendance/print', 'InstitutionController@printAttendance');
$router->get('/institution/attendance/print', 'App\Controllers\InstitutionController@printAttendance');
// مسار حفظ التقييم الجديد
$router->post('/institution/evaluations/store', 'App\Controllers\InstitutionController@storeEvaluation');
$router->post('/institution/evaluations/send-to-supervisor', 'App\Controllers\InstitutionController@sendEvaluationToSupervisor');
// --- مسارات المهام الميدانية ---
$router->get('/institution/tasks', 'InstitutionController@tasks');
$router->post('/institution/store-task', 'InstitutionController@storeTask');
// ---   مسارات التقارير  ---

$router->get('/institution/reports', 'App\Controllers\InstitutionController@reports');
$router->get('/institution/notifications', 'App\Controllers\InstitutionController@notifications');

$router->get('/institution/messages', 'App\Controllers\InstitutionController@messages');
$router->post('/institution/messages', 'App\Controllers\InstitutionController@messages');

$router->get('/institution/evaluations', 'InstitutionController@evaluations');
$router->get('/institution/reports', 'InstitutionController@reports');
$router->get('/institution/notifications', 'InstitutionController@notifications');
$router->get('/institution/messages', 'InstitutionController@messages');
$router->get('/institution/settings', 'InstitutionController@settings');
$router->post('/institution/settings', 'InstitutionController@settings');

// مسارات نظام القبول والتسجيل (Admission & Registration)
$router->get('/admission/dashboard', 'AdmissionController@dashboard');
$router->post(
    '/admission/update-status',
    'AdmissionController@updateStatus'
);
$router->get('/admission/students', 'AdmissionController@students');
$router->post('/admission/students/update', 'AdmissionController@updateStudent');
$router->post('/admission/students/toggle-status', 'AdmissionController@toggleStudentStatus');
$router->get('/admission/registration', 'AdmissionController@registration');
$router->post('/admission/register-course', 'AdmissionController@registerCourse'); // لتسجيل مساق لطالب
$router->post('/admission/remove-course', 'AdmissionController@removeCourse'); // حذف تسجيل مساق لطالب
$router->post('/admission/createStudent', 'AdmissionController@storeRegistration'); // لحفظ وتسجيل طالب جديد
$router->post('/admission/store-registration', 'AdmissionController@storeRegistration'); // مسار نموذج عمليات التسجيل
$router->post('/admission/updateStudentStatus', 'AdmissionController@updateStudentStatus'); // لتحديث حالة الطالب (قبول/تنشيط)
$router->get('/admission/records', 'AdmissionController@records');
$router->get('/admission/grades', 'AdmissionController@grades');
$router->post('/admission/storeGrades', 'AdmissionController@storeGrades'); // لرصد وتخزين الدرجات
$router->get('/admission/evaluations', 'AdmissionController@evaluations');
$router->get('/admission/settings', 'AdmissionController@settings');
$router->post('/admission/updateSettings', 'AdmissionController@updateSettings');
$router->post('/admission/settings/update', 'AdmissionController@updateSettings');
$router->get('/admission/help', 'AdmissionController@help');
// الصفحة الرئيسية (تحويل تلقائي لصفحة اللوجن)
$router->add('GET', '/', 'AuthController@showLogin');

// ==========================================
// 9. استخراج وتنظيف المسار والتشغيل (Dispatch Request)
// ==========================================
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// تجريد الـ URI من Parameters
$parsedPath = parse_url($requestUri, PHP_URL_PATH);

// استخراج مسار السكريبت الأساسي (Subfolder)
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$scriptDir = dirname($scriptName);
$scriptDir = rtrim(str_replace('\\', '/', $scriptDir), '/');

if ($scriptDir !== '' && $scriptDir !== '/' && strpos($parsedPath, $scriptDir) === 0) {
    $cleanUri = substr($parsedPath, strlen($scriptDir));
} else {
    $cleanUri = $parsedPath;
}

// 💡 إزالة امتداد .php تلقائياً لو قام المستخدم بكتابته في الرابط
if (str_ends_with(strtolower($cleanUri), '.php')) {
    $cleanUri = substr($cleanUri, 0, -4);
}

// التأكد من تنسيق المسار ببدء سلاش /
$cleanUri = '/' . trim($cleanUri, '/');
if ($cleanUri === '//') {
    $cleanUri = '/';
}

// توجيه الطلب عبر Router
$router->dispatch($cleanUri, $method);