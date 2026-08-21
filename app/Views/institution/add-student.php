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
    }

    body {
        background-color: #f8f9fa;
    }

    /* السايدبار الجانبي */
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

    /* تحسين البطاقات والنماذج */
    .content-card {
        background: #ffffff;
        border-radius: 12px;
        border: 1px solid #e9ecef;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
    }

    .form-label {
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 6px;
    }

    .form-control, .form-select {
        border-radius: 8px;
        padding: 10px 14px;
        border: 1px solid #ced4da;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--primary-green);
        box-shadow: 0 0 0 0.2rem rgba(45, 90, 39, 0.15);
    }

    .btn-submit {
        background-color: var(--primary-green);
        color: #ffffff;
        font-weight: 600;
        border-radius: 8px;
        padding: 10px 24px;
        transition: background-color 0.2s;
    }

    .btn-submit:hover {
        background-color: var(--hover-green);
        color: #ffffff;
    }
</style>

<div class="container-fluid py-4 px-4" dir="rtl">
    <div class="row g-4">
        
        <!-- ==================== 1. السايدبار الجانبي (على اليمين) ==================== -->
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
                            <i class="fas fa-user-plus ms-2"></i> اختيار طالب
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

        <!-- ==================== 2. المحتوى الرئيسي (نموذج الإضافة) ==================== -->
        <div class="col-lg-9 col-xl-10">

            <!-- الهيدر العلوي للصفحة -->
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-user-plus fa-lg text-success"></i>
                    <h4 class="fw-bold mb-0 text-dark">اختيار طالب متدرب</h4>
                </div>

                <a href="<?= url('institution/students') ?>" class="btn btn-outline-secondary rounded-3 d-flex align-items-center gap-2">
                    <i class="fas fa-arrow-right"></i>
                    <span>العودة للقائمة</span>
                </a>
            </div>

            <!-- بطاقة النموذج -->
            <div class="content-card p-4">
                <?php if (!empty($_SESSION['error_message'])): ?>
                    <div class="alert alert-danger rounded-3 mb-3">
                        <?= htmlspecialchars($_SESSION['error_message']) ?>
                    </div>
                    <?php unset($_SESSION['error_message']); ?>
                <?php endif; ?>
                <?php if (!empty($_SESSION['success_message'])): ?>
                    <div class="alert alert-success rounded-3 mb-3">
                        <?= htmlspecialchars($_SESSION['success_message']) ?>
                    </div>
                    <?php unset($_SESSION['success_message']); ?>
                <?php endif; ?>

                <form action="<?= url('institution/store-student') ?>" method="POST">

                    <div class="alert alert-info border-0 rounded-3 mb-4">
                        <i class="fas fa-info-circle ms-2"></i>
                        اختر الطالب من الطلاب المسجلين مسبقاً في النظام. لن يتم إنشاء حساب أو سجل طالب جديد، وسيتم فقط ربط الطالب بالمؤسسة.
                    </div>

                    <div class="row g-3">

                        <div class="col-12">
                            <label for="student_id" class="form-label">
                                الطالب <span class="text-danger">*</span>
                            </label>

                            <select class="form-select" id="student_id" name="student_id" required>
                                <option value="" selected disabled>اختر الطالب...</option>

                                <?php foreach (($students ?? []) as $student): ?>
                                    <?php
                                        $number = trim((string)($student['student_number'] ?? ''));
                                        if ($number === '') {
                                            $number = trim((string)($student['university_number'] ?? ''));
                                        }

                                        $major = trim((string)($student['academic_major'] ?? ''));
                                        $label = (string)($student['full_name'] ?? ('طالب #' . ($student['student_id'] ?? '')));

                                        if ($number !== '') {
                                            $label .= ' — ' . $number;
                                        }

                                        if ($major !== '') {
                                            $label .= ' — ' . $major;
                                        }
                                    ?>
                                    <option value="<?= (int)($student['student_id'] ?? 0) ?>">
                                        <?= htmlspecialchars($label) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <?php if (empty($students)): ?>
                                <div class="form-text text-warning mt-2">
                                    لا يوجد حالياً طلاب متاحون للإضافة إلى هذه المؤسسة.
                                </div>
                            <?php else: ?>
                                <div class="form-text mt-2">
                                    الطلاب المرتبطون بهذه المؤسسة مسبقاً لا يظهرون في هذه القائمة لمنع التكرار.
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6">
                            <label for="start_date" class="form-label">تاريخ بدء التدريب</label>
                            <input type="date"
                                   class="form-control"
                                   id="start_date"
                                   name="start_date"
                                   value="<?= htmlspecialchars(date('Y-m-d')) ?>">
                        </div>

                        <div class="col-md-6">
                            <label for="end_date" class="form-label">تاريخ انتهاء التدريب المتوقع</label>
                            <input type="date"
                                   class="form-control"
                                   id="end_date"
                                   name="end_date">
                        </div>

                        <div class="col-12">
                            <label for="notes" class="form-label">ملاحظات إضافية</label>
                            <textarea class="form-control"
                                      id="notes"
                                      name="notes"
                                      rows="3"
                                      placeholder="أي ملاحظات خاصة بتدريب الطالب داخل المؤسسة..."></textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="<?= url('institution/students') ?>"
                           class="btn btn-light border px-4 rounded-3">
                            إلغاء
                        </a>

                        <button type="submit"
                                class="btn btn-submit shadow-sm d-flex align-items-center gap-2"
                                <?= empty($students) ? 'disabled' : '' ?>>
                            <i class="fas fa-user-check"></i>
                            <span>إضافة الطالب للمؤسسة</span>
                        </button>
                    </div>

                </form>
            </div>

        </div>

    </div>
</div>

<?php 
$footerPath = __DIR__ . '/../layouts/footer.php';
if (file_exists($footerPath)) include_once $footerPath;
?>