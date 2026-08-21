<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Session;

class AuthController
{
    /**
     * عرض صفحة تسجيل الدخول
     */
    public function showLogin(): void
    {
        // إذا كان المستخدم مسجل دخوله بالفعل، يتم توجيهه تلقائياً للوحته المخصصة
        if (Auth::check()) {
            $this->redirectRoleUser();
            return;
        }

        // فحص المسار مع مراعاة حالة الأحرف في مجلد Views أو views
        $viewPath = __DIR__ . '/../Views/auth/login.php';
        if (!file_exists($viewPath)) {
            $viewPath = __DIR__ . '/../views/auth/login.php';
        }

        if (file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            echo "<h2 style='text-align:center; margin-top:50px; font-family:sans-serif;'>خطأ: تعذر العثور على ملف الواجهة (login.php) داخل مجلد Views</h2>";
        }
    }

    /**
     * معالجة نموذج تسجيل الدخول (POST)
     */
    public function login(): void
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $remember = isset($_POST['remember']);

        // 1. التحقق من صحة المدخلات
        if (empty($email) || empty($password)) {
            if (class_exists('App\Core\Session')) {
                Session::setFlash('error', 'يرجى إدخال البريد الإلكتروني وكلمة المرور.');
            }
            $this->redirect('/login');
            return;
        }

        // 2. محاولة تسجيل الدخول عبر كلاس Auth
        if (Auth::attempt($email, $password, $remember)) {
            // نجاح الدخول -> التوجيه حسب الدور
            $this->redirectRoleUser();
        } else {
            // فشل الدخول -> العودة لصفحة اللوجن
            if (class_exists('App\Core\Session')) {
                Session::setFlash('error', 'البريد الإلكتروني أو كلمة المرور غير صحيحة.');
            }
            $this->redirect('/login');
        }
    }

    /**
     * تسجيل الخروج
     */
    public function logout(): void
    {
        Auth::logout();
        $this->redirect('/login');
    }

    /**
     * توجيه المستخدم تلقائياً بناءً على الدور (Role) الخاص به (معدل لدعم العربية والانجليزية)
     */
    private function redirectRoleUser(): void
    {
        $user = Auth::user();
        $email = $user['email'] ?? '';

        if ($email === 'admission@alaqsa.edu.ps') {
            $this->redirect('/admission/dashboard');
            return;
        }

        $role = trim($user['role'] ?? '');
        $roleLower = mb_strtolower($role);

        // التوجيه بناءً على المطابقة الإنجليزية أو العربية لمنع أخطاء 403 Forbidden
        if ($roleLower === 'admin' || $roleLower === 'manager' || mb_strpos($role, 'مدير') !== false) {
            $this->redirect('/admin/dashboard');
        } elseif (
            $roleLower === 'admission'
            || $roleLower === 'registrar'
            || $roleLower === 'training_officer'
            || $roleLower === 'employee'
            || mb_strpos($role, 'قبول') !== false
            || mb_strpos($role, 'تسجيل') !== false
            || mb_strpos($role, 'ضابط') !== false
        ) {
            $this->redirect('/admission/dashboard');
        } elseif (Auth::isSupervisorRole($role)) {
            $this->redirect('/supervisor/dashboard');
        } elseif ($roleLower === 'trainer' || $roleLower === 'field_supervisor' || mb_strpos($role, 'مدرب') !== false) {
            $this->redirect('/supervisor/dashboard');
        } elseif ($roleLower === 'institution' || $roleLower === 'company' || mb_strpos($role, 'مؤسسة') !== false || mb_strpos($role, 'شركة') !== false) {
            $this->redirect('/institution/dashboard');
        } else {
            // الافتراضي للطالب
            $this->redirect('/student/dashboard');
        }
    }

    /**
     * دالة توجيه آمنة تتعامل مع المجلدات الفرعية ومجلد public بدقة
     */
    private function redirect(string $path): void
    {
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        
        if (strpos($scriptName, '/public/') !== false) {
            $baseDir = explode('/public/', $scriptName)[0] . '/public';
        } else {
            $baseDir = dirname($scriptName);
        }
        
        $baseDir = rtrim(str_replace('\\', '/', $baseDir), '/');
        $targetUrl = $baseDir . '/' . ltrim($path, '/');
        
        header("Location: {$targetUrl}");
        exit;
    }
}