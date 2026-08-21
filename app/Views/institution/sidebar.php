<?php
// تحديد المسار الحالي للتأكد من تفعيل العنصر النشط
$currentUri = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);

// دالة توليد المسار المباشر والمضبوط للمشروع
if (!function_exists('url')) {
    function url($path) {
        $cleanPath = ltrim($path, '/');
        return '/field-training-system/public/' . $cleanPath;
    }
}
?>

<style>
    :root {
        --olive-primary: #2D5A27;
        --olive-hover: #23471F;
        --olive-light: #EBF2EC;
    }

    .text-olive {
        color: var(--olive-primary) !important;
    }

    .sidebar-link {
        color: #333333;
        font-weight: 600;
        padding: 9px 12px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        transition: all 0.2s ease-in-out;
        text-decoration: none;
        font-size: 0.95rem;
        white-space: nowrap; /* منع التداخل والالتفاف الخاطئ */
    }

    .sidebar-link:hover {
        background-color: var(--olive-light);
        color: var(--olive-primary);
    }

    .sidebar-link.active {
        background-color: var(--olive-primary) !important;
        color: #ffffff !important;
        box-shadow: 0 4px 10px rgba(45, 90, 39, 0.25);
    }

    .sidebar-link i {
        width: 24px;
        text-align: center;
    }

    .logout-link:hover {
        background-color: #fee2e2;
    }
</style>

<!-- تم تعديل العرض هنا ليكون w-100 متجاوب بدلاً من width: 280px الثابت -->
<div class="w-100 p-3 bg-white shadow-sm rounded-4 border sticky-top" style="top: 20px; z-index: 100;" dir="rtl">
    
    <!-- شعار النظام / اسم المؤسسة -->
    <a href="<?= url('institution/dashboard') ?>" class="d-flex align-items-center mb-3 text-decoration-none text-olive">
        <i class="fas fa-building fa-2x ms-2"></i>
        <span class="fs-5 fw-bold">لوحة المؤسسة</span>
    </a>

    <hr class="my-2 opacity-25">

    <!-- قائمة المسارات العشرة -->
    <ul class="nav nav-pills flex-column mb-auto gap-1 pe-0">
        <li class="nav-item">
            <a href="<?= url('institution/dashboard') ?>" class="sidebar-link <?= str_contains($currentUri, 'institution/dashboard') ? 'active' : '' ?>">
                <i class="fas fa-chart-line ms-2"></i> لوحة التحكم
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= url('institution/students') ?>" class="sidebar-link <?= str_contains($currentUri, 'institution/students') ? 'active' : '' ?>">
                <i class="fas fa-user-graduate ms-2"></i> الطلاب المتدربون
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= url('institution/add-student') ?>" class="sidebar-link <?= str_contains($currentUri, 'institution/add-student') ? 'active' : '' ?>">
                <i class="fas fa-user-plus ms-2"></i> إضافة متدرب جديد
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= url('institution/attendance') ?>" class="sidebar-link <?= str_contains($currentUri, 'institution/attendance') ? 'active' : '' ?>">
                <i class="fas fa-calendar-check ms-2"></i> الحضور والغياب
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= url('institution/tasks') ?>" class="sidebar-link <?= str_contains($currentUri, 'institution/tasks') ? 'active' : '' ?>">
                <i class="fas fa-tasks ms-2"></i> المهام الميدانية
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= url('institution/evaluations') ?>" class="sidebar-link <?= str_contains($currentUri, 'institution/evaluations') ? 'active' : '' ?>">
                <i class="fas fa-star ms-2"></i> التقييمات
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= url('institution/reports') ?>" class="sidebar-link <?= str_contains($currentUri, 'institution/reports') ? 'active' : '' ?>">
                <i class="fas fa-file-alt ms-2"></i> التقارير
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= url('institution/notifications') ?>" class="sidebar-link <?= str_contains($currentUri, 'institution/notifications') ? 'active' : '' ?>">
                <i class="fas fa-bell ms-2"></i> التنبيهات
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= url('institution/messages') ?>" class="sidebar-link <?= str_contains($currentUri, 'institution/messages') ? 'active' : '' ?>">
                <i class="fas fa-comments ms-2"></i> المراسلات
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= url('institution/settings') ?>" class="sidebar-link <?= str_contains($currentUri, 'institution/settings') ? 'active' : '' ?>">
                <i class="fas fa-cog ms-2"></i> الإعدادات
            </a>
        </li>
    </ul>

    <hr class="my-3 opacity-25">

    <!-- تسجيل الخروج -->
    <div>
        <a href="<?= url('logout') ?>" class="d-flex align-items-center text-danger text-decoration-none fw-bold p-2 rounded-3 logout-link">
            <i class="fas fa-sign-out-alt ms-2"></i> تسجيل الخروج
        </a>
    </div>

</div>