<?php

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Session;

class AuthMiddleware
{
    public static function handle(): void
    {
        if (!Auth::check()) {
            Session::setFlash('error', 'يجب عليك تسجيل الدخول أولاً للوصول إلى هذه الصفحة.');
            header("Location: http://localhost/field-training-system/public/login");
            exit;
        }
    }
}