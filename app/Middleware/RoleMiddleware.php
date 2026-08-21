<?php

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Session;

class RoleMiddleware
{
    /**
     * التحقق من صلاحية المستخدم بناءً على الأدوار المسموح بها
     * @param array $allowedRoles قائمة الأدوار المسموح لها بالدخول
     */
    public static function handle(array $allowedRoles): void
    {
        AuthMiddleware::handle();

        $user = Auth::user();
        $userRole = Auth::normalizeRole($user['role'] ?? null);

        $normalizedAllowed = array_map(
            static fn($role) => Auth::normalizeRole((string) $role),
            $allowedRoles
        );

        $isAllowed = in_array($userRole, $normalizedAllowed, true);
        if (!$isAllowed && (mb_strpos($userRole, 'قبول') !== false || mb_strpos($userRole, 'تسجيل') !== false)) {
            $isAllowed = in_array('admission', $normalizedAllowed, true)
                || in_array('موظف القبول والتسجيل', $normalizedAllowed, true);
        }

        if (!$isAllowed) {
            http_response_code(403);
            Session::setFlash('error', 'عذراً، ليس لديك الصلاحية للوصول إلى هذه الصفحة.');

            $base = '/field-training-system/public';
            $roleLower = mb_strtolower($userRole);

            if ($roleLower === 'admin' || mb_strpos($userRole, 'مدير') !== false) {
                header("Location: {$base}/admin/dashboard");
            } elseif (
                $roleLower === 'admission'
                || $roleLower === 'registrar'
                || $roleLower === 'training_officer'
                || mb_strpos($userRole, 'قبول') !== false
                || mb_strpos($userRole, 'تسجيل') !== false
            ) {
                header("Location: {$base}/admission/dashboard");
            } elseif ($roleLower === 'supervisor' || mb_strpos($userRole, 'مشرف') !== false) {
                header("Location: {$base}/supervisor/dashboard");
            } elseif ($roleLower === 'institution' || $roleLower === 'company' || mb_strpos($userRole, 'مؤسسة') !== false) {
                header("Location: {$base}/institution/dashboard");
            } else {
                header("Location: {$base}/student/dashboard");
            }
            exit;
        }
    }
}
