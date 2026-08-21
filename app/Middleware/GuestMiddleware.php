<?php

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Session;

class GuestMiddleware
{
    public static function handle(): void
    {
        if (Auth::check()) {
            $user = Auth::user();
            $role = $user['role'] ?? 'student';

            // توجيه المستخدم حسب دوره إذا كان مسجلاً بالفعلي
            switch ($role) {
                case 'admin':
                    header("Location: http://localhost/field-training-system/public/admin/dashboard");
                    break;
                case 'supervisor':
                    header("Location: http://localhost/field-training-system/public/supervisor/dashboard");
                    break;
                case 'company_supervisor':
                    header("Location: http://localhost/field-training-system/public/company/dashboard");
                    break;
                case 'student':
                default:
                    header("Location: http://localhost/field-training-system/public/student/dashboard");
                    break;
            }
            exit;
        }
    }
}