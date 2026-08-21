<?php 
$currentUri = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);

if (!function_exists('url')) {
    function url($path) {
        $cleanPath = ltrim($path, '/');
        return '/field-training-system/public/' . $cleanPath;
    }
}

$headerPath = __DIR__ . '/../layouts/header.php';
if (file_exists($headerPath)) include_once $headerPath;
?>

<style>
    :root {
        --primary-green: #2D5A27;
        --hover-green: #23471F;
        --light-green: #EBF2EC;
        --text-dark: #2c3e50;
        --burgundy: #6c1b2e;
    }

    body {
        background-color: #f8f9fa;
    }

    .sidebar-card {
        border-radius: 12px;
        background: #ffffff;
        border: 1px solid #e9ecef;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }

    .sidebar-link {
        color: #555;
        font-weight: 600;
        padding: 10px 16px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        transition: all 0.2s ease-in-out;
        text-decoration: none;
        white-space: nowrap;
        font-size: 0.95rem;
    }

    .sidebar-link:hover {
        background-color: var(--light-green);
        color: var(--primary-green);
    }

    .sidebar-link.active {
        background-color: var(--primary-green) !important;
        color: #ffffff !important;
    }

    .content-card {
        background: #ffffff;
        border-radius: 12px;
        border: 1px solid #e9ecef;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
    }

    .table-custom {
        vertical-align: middle;
    }

    .table-custom thead {
        background-color: #f4f6f8;
        color: #495057;
        font-weight: 700;
    }

    .card-header-burgundy {
        background-color: var(--burgundy);
        color: white;
    }

    .stat-card {
        border-radius: 12px;
        border: none;
        box-shadow: 0 3px 10px rgba(0,0,0,0.04);
        transition: transform 0.2s;
    }

    .stat-card:hover {
        transform: translateY(-3px);
    }
</style>

<div class="container-fluid py-4 px-4" dir="rtl">
    <div class="row g-4">
        
        <!-- ==================== 1. السايدبار الجانبي ==================== -->
        <div class="col-lg-3 col-xl-2">
            <div class="sidebar-card p-3 sticky-top" style="top: 20px;">
                <div class="d-flex align-items-center gap-2 mb-3 px-2 text-success">
                    <i class="fas fa-building fa-lg"></i>
                    <span class="fs-6 fw-bold">لوحة المؤسسة</span>
                </div>

                <hr class="my-2 opacity-25">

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

                <div>
                    <a href="<?= url('logout') ?>" class="d-flex align-items-center text-danger text-decoration-none fw-bold p-2 rounded-3 hover-bg-light">
                        <i class="fas fa-sign-out-alt ms-2"></i> تسجيل الخروج
                    </a>
                </div>
            </div>
        </div>

        <!-- ==================== 2. المحتوى الرئيسي (التقارير) ==================== -->
        <div class="col-lg-9 col-xl-10">

            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-file-alt fa-lg text-success"></i>
                    <h4 class="fw-bold mb-0 text-dark">تقارير وأداء المتدربين</h4>
                </div>
                <button onclick="window.print()" class="btn btn-outline-success btn-sm rounded-3 fw-bold px-3">
                    <i class="fas fa-print me-1"></i> طباعة التقرير
                </button>
            </div>

            <!-- بطاقات الإحصائيات السريعة -->
            <div class="row g-3 mb-4 text-start">
                <div class="col-md-6">
                    <div class="card stat-card bg-white p-3 border-start border-4 border-success">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1 small fw-bold">إجمالي المتدربين المسجلين</p>
                                <h3 class="fw-bold mb-0 text-dark"><?= $totalStudents ?></h3>
                            </div>
                            <div class="p-3 rounded-circle bg-light text-success">
                                <i class="fas fa-user-graduate fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card stat-card bg-white p-3 border-start border-4 border-warning">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1 small fw-bold">متوسط معدل التقييم العام</p>
                                <h3 class="fw-bold mb-0 text-dark"><?= number_format($avgScore, 1) ?> / 100</h3>
                            </div>
                            <div class="p-3 rounded-circle bg-light text-warning">
                                <i class="fas fa-star fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- جدول تقارير أداء الطلاب -->
            <div class="content-card overflow-hidden">
                <div class="card-header card-header-burgundy py-3 px-4">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-chart-bar me-2"></i>تقرير تفصيلي لأداء المتدربين</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover table-custom mb-0 text-center">
                        <thead>
                            <tr>
                                <th class="py-3" style="width: 50px;">#</th>
                                <th class="py-3 text-start">اسم المتدرب</th>
                                <th class="py-3">الرقم الجامعي / الرقم</th>
                                <th class="py-3">التخصص الأكاديمي</th>
                                <th class="py-3">عدد التقييمات</th>
                                <th class="py-3">متوسط الأداء</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($studentReports) && is_array($studentReports)): ?>
                                <?php foreach ($studentReports as $index => $row): ?>
                                    <?php 
                                        $avg = $row['average_score'] !== null ? round($row['average_score'], 1) : null;
                                    ?>
                                    <tr>
                                        <td class="fw-bold text-muted"><?= $index + 1 ?></td>
                                        <td class="text-start fw-bold text-dark"><?= htmlspecialchars($row['student_name'] ?? 'غير محدد') ?></td>
                                        <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($row['student_number']) ?></span></td>
                                        <td><span class="text-muted"><?= htmlspecialchars($row['academic_major'] ?? 'غير متوفر') ?></span></td>
                                        <td>
                                            <span class="badge bg-secondary rounded-pill px-3">
                                                <?= $row['evaluations_count'] ?> تقييمات
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($avg !== null): ?>
                                                <span class="badge px-3 py-2 rounded-pill" style="background-color: var(--primary-green); font-size: 0.85rem;">
                                                    <?= $avg ?> / 100
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted small">لا يوجد تقييم بعد</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="py-5">
                                        <div class="text-center my-4">
                                            <i class="fas fa-folder-open fa-3x text-muted mb-3 opacity-50"></i>
                                            <p class="text-muted fs-6 mb-0">لا توجد بيانات تقارير متاحة حالياً.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </div>
</div>

<?php 
$footerPath = __DIR__ . '/../layouts/footer.php';
if (file_exists($footerPath)) include_once $footerPath;
?>