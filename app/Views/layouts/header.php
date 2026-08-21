<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'نظام إدارة التدريب الميداني' ?></title>
    <!-- Bootstrap 5 RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Google Tajawal Font -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Tajawal', sans-serif;
            background-color: #f4f6f9;
        }

        /* الهيدر المعدل مع مسافة فصل حقيقية */
        .navbar-custom {
            background-color: #800020; /* اللون العنابي */
            padding: 0.8rem 2rem;
            border-bottom: 3px solid #d4af37; /* الخط الذهبي */
            margin-bottom: 1.5rem; /* مسافة فاصلة تمنع التلبيط والالتصاق بالسايدبار */
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08); /* ظل ناعم يعطي عمق */
        }

        /* كادر الشعار الدائري الممتاز */
        .logo-circle-container {
            width: 52px;
            height: 52px;
            background-color: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
            border: 2px solid #d4af37;
            flex-shrink: 0;
        }

        .logo-circle-container img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 50%;
        }

        .user-badge {
            background-color: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 30px;
            padding: 0.4rem 1.2rem;
            color: #fff;
        }
    </style>
</head>
<body>

<?php
// التحقق الصحيح مما إذا كانت الصفحة الحالية هي صفحة تسجيل الدخول
$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$isLoginPage = (stripos($currentPath, 'login') !== false);
?>

<nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <!-- جهة اليمين: الشعار واسم الجامعة والنظام -->
        <a class="navbar-brand d-flex align-items-center gap-3 text-white m-0" href="http://localhost/field-training-system/public/admin/dashboard">
            <div class="logo-circle-container">
                <img src="http://localhost/field-training-system/public/images/logo.jpg" alt="شعار جامعة الأقصى">
            </div>
            <div class="d-flex flex-column">
                <span class="fw-bold fs-5 leading-tight">جامعة الأقصى</span>
                <span class="small text-warning fw-semibold" style="font-size: 0.85rem;">
                    <i class="fa-solid fa-graduation-cap me-1"></i>نظام إدارة التدريب الميداني
                </span>
            </div>
        </a>

        <!-- جهة اليسار: تُعرض فقط إذا كان المستخدم مسجلاً لدخوله ولسنا في صفحة الـ login -->
        <?php if (!$isLoginPage && isset($_SESSION['user'])): ?>
            <div class="d-flex align-items-center gap-3">
                <div class="user-badge d-flex align-items-center gap-2">
                    <div class="text-end">
                        <div class="fw-bold small"><?= $_SESSION['user']['full_name'] ?? 'المدير الرئيسي' ?></div>
                        <span class="badge bg-warning text-dark px-2 py-0" style="font-size: 0.7rem;">
                            <?= $_SESSION['user']['role_name'] ?? 'مدير النظام' ?>
                        </span>
                    </div>
                    <i class="fa-solid fa-circle-user fs-3 text-warning"></i>
                </div>

                <a href="http://localhost/field-training-system/public/logout" class="btn btn-outline-light rounded-pill px-3 btn-sm fw-bold">
                    <i class="fa-solid fa-arrow-right-from-bracket me-1"></i> خروج
                </a>
            </div>
        <?php endif; ?>
    </div>
</nav>