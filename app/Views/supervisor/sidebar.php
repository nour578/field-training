<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 🟢 دالة url الذكية لمعالجة مسار public وتجنب خطأ 404
if (!function_exists('url')) {
    function url($path = '') {
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        
        // التقاط مسار المشروع مع مجلد public ديناميكياً
        if (strpos($scriptName, '/public') !== false) {
            $baseDir = explode('/public', $scriptName)[0] . '/public';
        } else if (strpos($scriptName, '/supervisor') !== false) {
            $baseDir = explode('/supervisor', $scriptName)[0];
        } else {
            $baseDir = dirname($scriptName);
        }

        $baseDir = rtrim(str_replace('\\', '/', $baseDir), '/');
        
        return $baseDir . $path;
    }
}

// 🟢 دالة فحص الصفحة النشطة لتحديد الزر المفعّل
if (!function_exists('isActive')) {
    function isActive($path = '') {
        $currentUri = $_SERVER['REQUEST_URI'] ?? '';
        return (strpos($currentUri, $path) !== false) ? 'active' : '';
    }
}
?>

<style>
    :root {
        /* الدرجة الرسمية للأخضر الخاص بجامعة الأقصى */
        --aqsa-green: #0a6b3d;
        --aqsa-green-light: #e8f5e9;
        --aqsa-green-hover: #08532f;
    }

    .custom-sidebar {
        width: 260px;
        min-width: 260px;
        background: #ffffff;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
        display: flex;
        flex-direction: column;
        padding: 20px 15px;
        z-index: 1000;
        border-left: 1px solid #e1e6eb;
    }

    .sidebar-brand {
        text-align: center;
        padding-bottom: 20px;
        margin-bottom: 20px;
        border-bottom: 2px solid var(--aqsa-green-light);
    }

    .sidebar-brand h4 {
        font-size: 1.2rem;
        font-weight: 800;
        color: var(--aqsa-green);
        margin: 0;
    }

    .sidebar-brand span {
        font-size: 0.8rem;
        color: #6c757d;
        font-weight: 500;
    }

    .sidebar-menu {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .sidebar-menu .nav-item {
        margin-bottom: 6px;
    }

    .sidebar-menu a {
        display: flex;
        align-items: center;
        padding: 12px 16px;
        color: #495057;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.95rem;
        border-radius: 10px;
        transition: all 0.2s ease-in-out;
    }

    .sidebar-menu a i {
        width: 25px;
        font-size: 1.15rem;
        margin-left: 10px;
        text-align: center;
        color: #6c757d;
        transition: color 0.2s ease;
    }

    .sidebar-menu a:hover {
        background-color: var(--aqsa-green-light);
        color: var(--aqsa-green);
    }

    .sidebar-menu a:hover i {
        color: var(--aqsa-green);
    }

    /* 🟢 التنسيق للرابط النشط */
    .sidebar-menu .nav-item.active a {
        background-color: var(--aqsa-green);
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(10, 107, 61, 0.3);
    }

    .sidebar-menu .nav-item.active a i {
        color: #ffffff !important;
    }
</style>

<aside class="custom-sidebar">
    <div class="sidebar-brand">
        <h4>جامعة الأقصى</h4>
        <span>نظام إدارة التدريب الميداني</span>
    </div>
    
    <ul class="sidebar-menu">
        <li class="nav-item <?= isActive('/supervisor/dashboard') ?>">
            <a href="<?= url('/supervisor/dashboard') ?>"><i class="fa-solid fa-border-all"></i> الرئيسية </a>
        </li>
        <li class="nav-item <?= isActive('/supervisor/students') ?>">
            <a href="<?= url('/supervisor/students') ?>"><i class="fa-solid fa-user-group"></i> الطلاب</a>
        </li>
        <li class="nav-item <?= isActive('/supervisor/attendance') ?>">
            <a href="<?= url('/supervisor/attendance') ?>"><i class="fa-solid fa-user-check"></i> الحضور والغياب</a>
        </li>
        <li class="nav-item <?= isActive('/supervisor/requests') ?>">
            <a href="<?= url('/supervisor/requests') ?>"><i class="fa-solid fa-user-plus"></i> تسجيل التدريب</a>
        </li>
        <li class="nav-item <?= isActive('/supervisor/reports') ?>">
            <a href="<?= url('/supervisor/reports') ?>"><i class="fa-regular fa-file-lines"></i> التقارير</a>
        </li>
        <li class="nav-item <?= isActive('/supervisor/evaluations') ?>">
            <a href="<?= url('/supervisor/evaluations') ?>"><i class="fa-regular fa-star"></i> التقييمات</a>
        </li>
        <li class="nav-item <?= isActive('/supervisor/visits') ?>">
            <a href="<?= url('/supervisor/visits') ?>"><i class="fa-regular fa-calendar-check"></i> الزيارات الميدانية</a>
        </li>
        <li class="nav-item <?= isActive('/supervisor/notifications') ?>">
            <a href="<?= url('/supervisor/notifications') ?>"><i class="fa-regular fa-bell"></i> الإشعارات</a>
        </li>
        <li class="nav-item <?= isActive('/supervisor/settings') ?>">
            <a href="<?= url('/supervisor/settings') ?>"><i class="fa-solid fa-gear"></i> الإعدادات</a>
        </li>
        <li class="nav-item mt-4">
            <a href="<?= url('/logout') ?>" class="text-danger"><i class="fa-solid fa-right-from-bracket text-danger"></i> تسجيل الخروج</a>
        </li>
    </ul>
</aside>