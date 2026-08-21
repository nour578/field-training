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

        <!-- ==================== 2. المحتوى الرئيسي (إدارة التقييمات) ==================== -->
        <div class="col-lg-9 col-xl-10">

            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-star fa-lg text-warning"></i>
                    <h4 class="fw-bold mb-0 text-dark">إدارة تقييمات المتدربين</h4>
                </div>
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

            <!-- نموذج إضافة تقييم جديد -->
            <div class="content-card mb-5 overflow-hidden">
                <div class="card-header card-header-burgundy py-3 px-4">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-plus-circle me-2"></i>إضافة تقييم جديد لمتدرب</h5>
                </div>
                <div class="card-body p-4">
                    <form action="<?= url('institution/evaluations/store') ?>" method="POST">
                        <div class="row g-3 text-start">
                            
                            <div class="col-md-6">
                                <label class="form-label fw-bold">اختر المتدرب:</label>
                                <select name="student_id" class="form-select rounded-3" required>
                                    <option value="">-- اختر المتدرب من القائمة --</option>
                                    <?php if (!empty($students) && is_array($students)): ?>
                                        <?php foreach ($students as $student): ?>
                                            <?php 
                                                $sId = $student['student_id'] ?? '';
                                                $sName = $student['full_name'] ?? 'بدون اسم';
                                                $sNum = $student['student_number'] ?? $sId;
                                            ?>
                                            <option value="<?= $sId ?>">
                                                <?= htmlspecialchars($sName) ?> (رقم: <?= htmlspecialchars($sNum) ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <option value="" disabled>لا يوجد طلاب متاحون حالياً</option>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">تاريخ التقييم:</label>
                                <input type="date" name="evaluation_date" class="form-control rounded-3" value="<?= date('Y-m-d') ?>" required>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-bold">الحضور والانضباط (من 25):</label>
                                <input type="number" step="0.5" min="0" max="25" name="attendance_score" class="form-control rounded-3" required placeholder="مثال: 23">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-bold">الأداء العملي (من 25):</label>
                                <input type="number" step="0.5" min="0" max="25" name="performance_score" class="form-control rounded-3" required placeholder="مثال: 24">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-bold">المهارات التقنية (من 25):</label>
                                <input type="number" step="0.5" min="0" max="25" name="skills_score" class="form-control rounded-3" required placeholder="مثال: 22">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-bold">الالتزام والتعاون (من 25):</label>
                                <input type="number" step="0.5" min="0" max="25" name="commitment_score" class="form-control rounded-3" required placeholder="مثال: 25">
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold">ملاحظات واقترحات المشرف:</label>
                                <textarea name="comments" class="form-control rounded-3" rows="3" placeholder="اكتب ملاحظاتك وانطباعك حول أداء المتدرب..."></textarea>
                            </div>

                            <div class="col-12 text-end mt-4">
                                <button type="submit" class="btn btn-custom-green px-4 shadow-sm">
                                    <i class="fas fa-save me-1"></i> حفظ التقييم (مسودة)
                                </button>
                            </div>

                        </div>
                    </form>
                </div>
            </div>

            <!-- جدول عرض التقييمات السابقة -->
            <div class="content-card overflow-hidden">
                <div class="card-header bg-dark text-white py-3 px-4">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-list me-2"></i>سجل التقييمات المسجلة مسبقاً</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover table-custom mb-0 text-center">
                        <thead>
                            <tr>
                                <th class="py-3" style="width: 50px;">#</th>
                                <th class="py-3 text-start">اسم المتدرب</th>
                                <th class="py-3">الرقم الجامعي</th>
                                <th class="py-3">الحضور</th>
                                <th class="py-3">الأداء</th>
                                <th class="py-3">المهارات</th>
                                <th class="py-3">الالتزام</th>
                                <th class="py-3">المجموع الكلي</th>
                                <th class="py-3">التاريخ</th>
                                <th class="py-3">الحالة</th>
                                <th class="py-3 text-start">الملاحظات</th>
                                <th class="py-3">إجراء</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($evaluations) && is_array($evaluations)): ?>
                                <?php foreach ($evaluations as $index => $eval): ?>
                                    <?php 
                                        $att  = $eval['attendance_score'] ?? 0;
                                        $perf = $eval['performance_score'] ?? 0;
                                        $skl  = $eval['skills_score'] ?? 0;
                                        $com  = $eval['commitment_score'] ?? 0;
                                        $total = $eval['total_score'] ?? ($att + $perf + $skl + $com);
                                        $wf = $eval['workflow_status'] ?? 'draft';
                                        $sentAlready = in_array($wf, ['sent_to_supervisor', 'sent_to_admission'], true);
                                    ?>
                                    <tr>
                                        <td class="fw-bold text-muted"><?= $index + 1 ?></td>
                                        <td class="text-start fw-bold text-dark"><?= htmlspecialchars($eval['student_name'] ?? 'غير محدد') ?></td>
                                        <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($eval['university_id'] ?? 'غير متوفر') ?></span></td>
                                        <td><?= $att ?></td>
                                        <td><?= $perf ?></td>
                                        <td><?= $skl ?></td>
                                        <td><?= $com ?></td>
                                        <td>
                                            <span class="badge px-3 py-2 rounded-pill" style="background-color: var(--primary-green); font-size: 0.85rem;">
                                                <?= $total ?> / 100
                                            </span>
                                        </td>
                                        <td><span class="text-muted small"><?= htmlspecialchars($eval['evaluation_date'] ?? '-') ?></span></td>
                                        <td>
                                            <?php if ($sentAlready): ?>
                                                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">أُرسل للمشرف</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-2 rounded-pill">مسودة</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-start text-muted small"><?= htmlspecialchars($eval['comments'] ?: 'لا توجد ملاحظات') ?></td>
                                        <td>
                                            <?php if (!$sentAlready): ?>
                                                <form method="POST" action="<?= url('institution/evaluations/send-to-supervisor') ?>" class="d-inline"
                                                      onsubmit="return confirm('إرسال هذا التقييم للمشرف الأكاديمي؟');">
                                                    <input type="hidden" name="evaluation_id" value="<?= (int) ($eval['evaluation_id'] ?? 0) ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold">
                                                        <i class="fas fa-paper-plane me-1"></i> إرسال للمشرف
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <span class="text-muted small">
                                                    <?= !empty($eval['sent_to_supervisor_at']) ? htmlspecialchars($eval['sent_to_supervisor_at']) : 'تم الإرسال' ?>
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="12" class="py-5">
                                        <div class="text-center my-4">
                                            <i class="fas fa-star-half-alt fa-3x text-muted mb-3 opacity-50"></i>
                                            <p class="text-muted fs-6 mb-0">لا توجد تقييمات مسجلة حتى الآن.</p>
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