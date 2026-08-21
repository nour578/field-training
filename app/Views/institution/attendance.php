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

    .btn-custom-green {
        background-color: var(--primary-green);
        color: #ffffff;
        font-weight: 600;
        border-radius: 8px;
        padding: 8px 20px;
        transition: background-color 0.2s;
        border: none;
    }

    .btn-custom-green:hover {
        background-color: var(--hover-green);
        color: #ffffff;
    }

    .card-header-burgundy {
        background-color: var(--burgundy);
        color: white;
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

        <!-- ==================== 2. المحتوى الرئيسي (الحضور والغياب) ==================== -->
        <div class="col-lg-9 col-xl-10">

            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-calendar-check fa-lg text-success"></i>
                    <h4 class="fw-bold mb-0 text-dark">متابعة الحضور والغياب</h4>
                </div>
                <a href="<?= url('institution/attendance/print?date=' . urlencode($_GET['date'] ?? date('Y-m-d'))) ?>"
                   target="_blank"
                   class="btn btn-outline-success btn-sm rounded-3 fw-bold px-3">
                    <i class="fas fa-print me-1"></i> طباعة السجل
                </a>
            </div>

            <!-- رسائل النجاح والتنبيهات -->
            <?php if (isset($_SESSION['success_message'])): ?>
                <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?= $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error_message'])): ?>
                <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i><?= $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- فلتر التاريخ -->
            <div class="content-card p-3 mb-4">
                <form method="GET" action="<?= url('institution/attendance') ?>" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-muted">اختر تاريخ الحضور:</label>
                        <input type="date" name="date" class="form-control rounded-3" value="<?= htmlspecialchars($_GET['date'] ?? date('Y-m-d')) ?>" onchange="this.form.submit()">
                    </div>
                </form>
                <hr class="my-3 opacity-25">
                <form method="GET" action="<?= url('institution/attendance/print') ?>" target="_blank" class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-muted">طباعة من تاريخ:</label>
                        <input type="date" name="from" class="form-control rounded-3" value="<?= htmlspecialchars($_GET['date'] ?? date('Y-m-d')) ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-muted">إلى تاريخ:</label>
                        <input type="date" name="to" class="form-control rounded-3" value="<?= htmlspecialchars($_GET['date'] ?? date('Y-m-d')) ?>" required>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-outline-success rounded-3 fw-bold w-100">
                            <i class="fas fa-print me-1"></i> طباعة الفترة
                        </button>
                    </div>
                </form>
            </div>

            <!-- جدول الحضور والغياب -->
            <div class="content-card overflow-hidden">
                <div class="card-header card-header-burgundy py-3 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-list-alt me-2"></i>سجل الحضور لليوم</h5>
                    <a href="<?= url('institution/attendance/print?date=' . urlencode($_GET['date'] ?? date('Y-m-d'))) ?>"
                       target="_blank"
                       class="btn btn-sm btn-light fw-bold rounded-3">
                        <i class="fas fa-print me-1"></i> طباعة
                    </a>
                </div>
                
                <form action="<?= url('institution/attendance') ?>" method="POST">
                    <input type="hidden" name="attendance_date" value="<?= htmlspecialchars($_GET['date'] ?? date('Y-m-d')) ?>">
                    
                    <div class="table-responsive">
                        <table class="table table-hover table-custom mb-0 text-center">
                            <thead>
                                <tr>
                                    <th class="py-3" style="width: 50px;">#</th>
                                    <th class="py-3 text-start">اسم المتدرب</th>
                                    <th class="py-3">الرقم الجامعي</th>
                                    <th class="py-3">حالة الحضور</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($attendances) && is_array($attendances)): ?>
                                    <?php foreach ($attendances as $index => $row): ?>
                                        <tr>
                                            <td class="fw-bold text-muted"><?= $index + 1 ?></td>
                                            <td class="text-start fw-bold text-dark"><?= htmlspecialchars($row['student_name'] ?? 'غير محدد') ?></td>
                                            <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($row['university_id']) ?></span></td>
                                            <td>
                                                <div class="d-flex justify-content-center gap-3">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="attendance[<?= $row['student_id'] ?>]" value="present" id="present_<?= $row['student_id'] ?>" <?= ($row['status'] === 'present') ? 'checked' : '' ?>>
                                                        <label class="form-check-label text-success fw-bold" for="present_<?= $row['student_id'] ?>">حاضر</label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="attendance[<?= $row['student_id'] ?>]" value="absent" id="absent_<?= $row['student_id'] ?>" <?= ($row['status'] === 'absent' || $row['status'] === '') ? 'checked' : '' ?>>
                                                        <label class="form-check-label text-danger fw-bold" for="absent_<?= $row['student_id'] ?>">غائب</label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="attendance[<?= $row['student_id'] ?>]" value="excused" id="excused_<?= $row['student_id'] ?>" <?= ($row['status'] === 'excused') ? 'checked' : '' ?>>
                                                        <label class="form-check-label text-warning fw-bold" for="excused_<?= $row['student_id'] ?>">إجازة / عذر</label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="py-5">
                                            <div class="text-center my-4">
                                                <i class="fas fa-user-slash fa-3x text-muted mb-3 opacity-50"></i>
                                                <p class="text-muted fs-6 mb-0">لا يوجد طلاب متدربون مسجلون لعرض الحضور.</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if (!empty($attendances)): ?>
                        <div class="card-footer bg-light p-3 text-end">
                            <button type="submit" class="btn btn-custom-green px-4 shadow-sm">
                                <i class="fas fa-save me-1"></i> حفظ سجل الحضور
                            </button>
                        </div>
                    <?php endif; ?>
                </form>
            </div>

        </div>

    </div>
</div>

<?php 
$footerPath = __DIR__ . '/../layouts/footer.php';
if (file_exists($footerPath)) include_once $footerPath;
?>