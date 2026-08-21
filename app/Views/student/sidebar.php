<div class="d-flex flex-column flex-shrink-0 p-3 bg-white shadow-sm" style="width: 260px; min-height: 100vh;">
    <a href="<?= url('/student/dashboard') ?>" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto link-dark text-decoration-none px-2">
        <i class="fa-solid fa-graduation-cap fa-2x text-burgundy me-2"></i>
        <span class="fs-5 fw-bold text-burgundy">تدريب الطالب</span>
    </a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto gap-1">
        <!-- الرئيسية -->
        <li class="nav-item">
            <a href="<?= url('/student/dashboard') ?>" class="nav-link text-dark fw-semibold <?= (strpos($_SERVER['REQUEST_URI'], '/student/dashboard') !== false) ? 'active-burgundy' : '' ?>">
                <i class="fa-solid fa-house me-2"></i> الرئيسية
            </a>
        </li>

        <!-- الشركات والفرص التدريبية -->
        <li class="nav-item">
            <a href="<?= url('/student/company-request') ?>" class="nav-link text-dark fw-semibold <?= (strpos($_SERVER['REQUEST_URI'], '/student/company-request') !== false) ? 'active-burgundy' : '' ?>">
                <i class="fa-solid fa-building me-2"></i> الشركات والفرص التدريبية
            </a>
        </li>

        <!-- المهام الميدانية من المؤسسة -->
        <li class="nav-item">
            <a href="<?= url('/student/tasks') ?>" class="nav-link text-dark fw-semibold <?= (strpos($_SERVER['REQUEST_URI'], '/student/tasks') !== false) ? 'active-burgundy' : '' ?>">
                <i class="fa-solid fa-clipboard-list me-2"></i> المهام الميدانية
            </a>
        </li>

        <!-- ورش العمل التدريبية -->
        <li class="nav-item">
            <a href="<?= url('/student/workshops') ?>" class="nav-link text-dark fw-semibold <?= (strpos($_SERVER['REQUEST_URI'], '/student/workshops') !== false) ? 'active-burgundy' : '' ?>">
                <i class="fa-solid fa-chalkboard-user me-2"></i> الورش التدريبية
            </a>
        </li>

        <!-- سجل الحضور والغياب -->
        <li class="nav-item">
            <a href="<?= url('/student/attendance') ?>" class="nav-link text-dark fw-semibold <?= (strpos($_SERVER['REQUEST_URI'], '/student/attendance') !== false) ? 'active-burgundy' : '' ?>">
                <i class="fa-solid fa-calendar-check me-2"></i> سجل الحضور والغياب
            </a>
        </li>

        <!-- التقارير الأسبوعية -->
        <li class="nav-item">
            <a href="<?= url('/student/reports') ?>" class="nav-link text-dark fw-semibold <?= (strpos($_SERVER['REQUEST_URI'], '/student/reports') !== false) ? 'active-burgundy' : '' ?>">
                <i class="fa-solid fa-file-lines me-2"></i> التقارير الأسبوعية
            </a>
        </li>

        <!-- التقييمات -->
        <li class="nav-item">
            <a href="<?= url('/student/evaluations') ?>" class="nav-link text-dark fw-semibold <?= (strpos($_SERVER['REQUEST_URI'], '/student/evaluations') !== false) ? 'active-burgundy' : '' ?>">
                <i class="fa-solid fa-star me-2"></i> التقييمات
            </a>
        </li>

        <!-- رسائل المؤسسة -->
        <li class="nav-item">
            <a href="<?= url('/student/messages') ?>" class="nav-link text-dark fw-semibold <?= (strpos($_SERVER['REQUEST_URI'], '/student/messages') !== false) ? 'active-burgundy' : '' ?>">
                <i class="fa-solid fa-comments me-2"></i> رسائل المؤسسة
            </a>
        </li>

        <!-- الإشعارات -->
        <li class="nav-item">
            <a href="<?= url('/student/notifications') ?>" class="nav-link text-dark fw-semibold <?= (strpos($_SERVER['REQUEST_URI'], '/student/notifications') !== false) ? 'active-burgundy' : '' ?>">
                <i class="fa-solid fa-bell me-2"></i> الإشعارات
            </a>
        </li>

        <!-- الصفحة الشخصية -->
        <li class="nav-item">
            <a href="<?= url('/student/profile') ?>" class="nav-link text-dark fw-semibold <?= (strpos($_SERVER['REQUEST_URI'], '/student/profile') !== false) ? 'active-burgundy' : '' ?>">
                <i class="fa-solid fa-user me-2"></i> الصفحة الشخصية
            </a>
        </li>

        <!-- الإعدادات -->
        <li class="nav-item">
            <a href="<?= url('/student/settings') ?>" class="nav-link text-dark fw-semibold <?= (strpos($_SERVER['REQUEST_URI'], '/student/settings') !== false) ? 'active-burgundy' : '' ?>">
                <i class="fa-solid fa-gear me-2"></i> الإعدادات
            </a>
        </li>
    </ul>
    <hr>
    <div>
        <a href="<?= url('/logout') ?>" class="nav-link text-danger fw-semibold">
            <i class="fa-solid fa-right-from-bracket me-2"></i> تسجيل الخروج
        </a>
    </div>
</div>

<style>
    .text-burgundy {
        color: #800020 !important;
    }
    .active-burgundy {
        background-color: #800020 !important;
        color: #ffffff !important;
    }
    .nav-link {
        transition: all 0.2s ease-in-out;
    }
    .nav-link:hover:not(.active-burgundy) {
        background-color: #fbf2f4;
        color: #800020 !important;
    }
</style>