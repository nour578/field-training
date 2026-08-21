<?php
date_default_timezone_set('Asia/Gaza');
$currentHour = (int) date('H');
$greeting = ($currentHour >= 5 && $currentHour < 12) ? 'صباح الخير' : 'مساء الخير';

$stats = isset($stats) && is_array($stats) ? $stats : [
    'active_students' => 0,
    'pending_requests' => 0,
    'pending_reports' => 0,
];

$inst = isset($inst) && is_array($inst) ? $inst : [];

$companyName = $inst['institution_name']
    ?? $company_name
    ?? $inst['owner_name']
    ?? 'المؤسسة';

$companyName = preg_replace('/^(شركة\s+)+/iu', '', trim((string) $companyName));

if (!function_exists('url')) {
    function url($path) {
        $cleanPath = ltrim($path, '/');
        return '/field-training-system/public/' . $cleanPath;
    }
}

$headerPath = __DIR__ . '/../layouts/header.php';
if (file_exists($headerPath)) {
    include_once $headerPath;
}
?>

<style>
    :root {
        --olive-primary: #2D5A27;
        --olive-hover: #23471F;
        --olive-light: #EBF2EC;
    }

    .bg-olive { background-color: var(--olive-primary) !important; }
    .text-olive { color: var(--olive-primary) !important; }
    .border-olive { border-color: var(--olive-primary) !important; }

    .dashboard-card {
        border-radius: 16px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .dashboard-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.08) !important;
    }
</style>

<div class="container-fluid py-4" dir="rtl">
    <div class="row g-4">

        <div class="col-lg-3 col-xl-2">
            <?php
            $sidebarPath = __DIR__ . '/sidebar.php';
            if (file_exists($sidebarPath)) {
                include $sidebarPath;
            } else {
                $altSidebar = __DIR__ . '/../layouts/sidebar.php';
                if (file_exists($altSidebar)) {
                    include $altSidebar;
                }
            }
            ?>
        </div>

        <div class="col-lg-9 col-xl-10">

            <?php if (!empty($_SESSION['error_message'])): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?= htmlspecialchars($_SESSION['error_message']) ?>
                    <?php unset($_SESSION['error_message']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card bg-olive text-white shadow-sm rounded-4 p-4 border-0 mb-4">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div>
                        <h2 class="fw-bold mb-1">
                            <?= htmlspecialchars($greeting) ?>، شركة <?= htmlspecialchars($companyName) ?> 👋
                        </h2>
                        <p class="mb-0 opacity-75">
                            مرحباً بك في لوحة التحكّم الخاصة بالنظام الميداني. متابعة ممتازة لنشاط المتدربين والطلبات اليوم.
                        </p>
                    </div>

                    <div class="d-flex gap-2 flex-wrap">
                        <a href="<?= url('institution/add-student') ?>" class="btn btn-light fw-bold text-olive rounded-pill px-4 shadow-sm">
                            <i class="fas fa-user-plus ms-1"></i> إضافة متدرب جديد
                        </a>
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 p-3 h-100 border-start border-olive border-4 dashboard-card">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <span class="text-muted d-block mb-1 font-weight-bold">الطلاب المتدربون حالياً</span>
                                <h3 class="fw-bold text-dark mb-0"><?= number_format((int)($stats['active_students'] ?? 0)) ?></h3>
                            </div>
                            <div class="icon-shape bg-olive text-white rounded-circle p-3 d-flex align-items-center justify-content-center" style="width:50px;height:50px;">
                                <i class="fas fa-user-graduate fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 p-3 h-100 border-start border-warning border-4 dashboard-card">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <span class="text-muted d-block mb-1 font-weight-bold">طلبات الانضمام المعلقة</span>
                                <h3 class="fw-bold text-dark mb-0"><?= number_format((int)($stats['pending_requests'] ?? 0)) ?></h3>
                            </div>
                            <div class="icon-shape bg-warning text-white rounded-circle p-3 d-flex align-items-center justify-content-center" style="width:50px;height:50px;">
                                <i class="fas fa-clock fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 p-3 h-100 border-start border-info border-4 dashboard-card">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <span class="text-muted d-block mb-1 font-weight-bold">تقارير بانتظار المراجعة</span>
                                <h3 class="fw-bold text-dark mb-0"><?= number_format((int)($stats['pending_reports'] ?? 0)) ?></h3>
                            </div>
                            <div class="icon-shape bg-info text-white rounded-circle p-3 d-flex align-items-center justify-content-center" style="width:50px;height:50px;">
                                <i class="fas fa-file-alt fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-12">
                    <h5 class="fw-bold mb-3 text-dark"><i class="fas fa-bolt text-warning ms-2"></i>العمليات السريعة</h5>
                </div>

                <div class="col-md-3">
                    <a href="<?= url('institution/attendance') ?>" class="text-decoration-none">
                        <div class="card border-0 shadow-sm rounded-4 p-3 text-center bg-white dashboard-card h-100">
                            <i class="fas fa-calendar-check fa-2x text-olive mb-2"></i>
                            <h6 class="fw-bold text-dark mb-1">الحضور والغياب</h6>
                            <small class="text-muted">تسجيل ومتابعة حضور الطلاب</small>
                        </div>
                    </a>
                </div>

                <div class="col-md-3">
                    <a href="<?= url('institution/tasks') ?>" class="text-decoration-none">
                        <div class="card border-0 shadow-sm rounded-4 p-3 text-center bg-white dashboard-card h-100">
                            <i class="fas fa-tasks fa-2x text-olive mb-2"></i>
                            <h6 class="fw-bold text-dark mb-1">المهام الميدانية</h6>
                            <small class="text-muted">إسناد وتقييم المهام</small>
                        </div>
                    </a>
                </div>

                <div class="col-md-3">
                    <a href="<?= url('institution/evaluations') ?>" class="text-decoration-none">
                        <div class="card border-0 shadow-sm rounded-4 p-3 text-center bg-white dashboard-card h-100">
                            <i class="fas fa-star fa-2x text-warning mb-2"></i>
                            <h6 class="fw-bold text-dark mb-1">التقييمات</h6>
                            <small class="text-muted">تقييم أداء متدربي المؤسسة</small>
                        </div>
                    </a>
                </div>

                <div class="col-md-3">
                    <a href="<?= url('institution/messages') ?>" class="text-decoration-none">
                        <div class="card border-0 shadow-sm rounded-4 p-3 text-center bg-white dashboard-card h-100">
                            <i class="fas fa-comments fa-2x text-danger mb-2"></i>
                            <h6 class="fw-bold text-dark mb-1">المراسلات</h6>
                            <small class="text-muted">التواصل المباشر مع الطلاب</small>
                        </div>
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>

<?php
$footerPath = __DIR__ . '/../layouts/footer.php';
if (file_exists($footerPath)) {
    include_once $footerPath;
}
?>