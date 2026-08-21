<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars((string) ($pageTitle ?? 'السجلات الأكاديمية')) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; }
        .dashboard-container { display: flex; min-height: 100vh; }
        .main-content { flex: 1; padding: 2.5rem; overflow-y: auto; }
        .sidebar { width: 260px; background: #ffffff; box-shadow: -2px 0 15px rgba(0,0,0,0.05); display: flex; flex-direction: column; min-height: 100vh; flex-shrink: 0; }
        .sidebar-header { padding: 1.5rem 1rem; background: linear-gradient(135deg, #800020 0%, #4a0013 100%); color: #fff; text-align: center; }
        .sidebar-menu { list-style: none; padding: 1rem 0; margin: 0; }
        .sidebar-menu .menu-header { font-size: 0.75rem; text-transform: uppercase; color: #adb5bd; font-weight: 700; padding: 0.75rem 1.5rem 0.25rem; }
        .sidebar-menu li a { display: flex; align-items: center; padding: 0.85rem 1.5rem; color: #495057; text-decoration: none; font-weight: 600; font-size: 0.92rem; border-left: 4px solid transparent; transition: all 0.2s ease; }
        .sidebar-menu li a i { width: 25px; font-size: 1.1rem; margin-left: 10px; color: #6c757d; }
        .sidebar-menu li.active a, .sidebar-menu li a:hover { color: #800020; background-color: rgba(128, 0, 32, 0.05); border-left-color: #800020; }
        .sidebar-menu li.active a i, .sidebar-menu li a:hover i { color: #800020; }
        .stat-box { background: #fff; border-right: 4px solid #800020; border-radius: 10px; padding: 1rem 1.25rem; }
    </style>
</head>
<body>

<?php
$successMsg = \App\Core\Session::getFlash('success');
$errorMsg = \App\Core\Session::getFlash('error');
$selectedStudentId = (int) ($selectedStudentId ?? 0);
$selectedStudent = $selectedStudent ?? null;
$summary = $summary ?? [
    'total_courses' => 0,
    'graded_courses' => 0,
    'total_hours' => 0,
    'graded_hours' => 0,
    'average_grade' => null,
];

$hour = (int) date('H');
$greeting = ($hour >= 4 && $hour < 12) ? 'صباح الخير' : 'مساء الخير';
$userName = $_SESSION['user']['full_name'] ?? 'موظف القبول والتسجيل';

if (!function_exists('admissionGradeBadgeClass')) {
    function admissionGradeBadgeClass(?string $letter): string
    {
        return match (strtoupper(trim((string) $letter))) {
            'A' => 'bg-success',
            'B' => 'bg-primary',
            'C' => 'bg-info text-dark',
            'D' => 'bg-warning text-dark',
            'F' => 'bg-danger',
            default => 'bg-secondary',
        };
    }
}
?>

<div class="dashboard-container">
    <aside class="sidebar">
        <div class="sidebar-header">
            <h6 class="fw-bold mb-0"><i class="fa-solid fa-graduation-cap me-1 text-warning"></i> القبول والتسجيل</h6>
            <small class="text-white-50">النظام الأكاديمي</small>
        </div>
        <ul class="sidebar-menu">
            <li class="menu-header">الرئيسية</li>
            <li class="<?= ($currentPage ?? '') === 'dashboard' ? 'active' : '' ?>">
                <a href="http://localhost/field-training-system/public/admission/dashboard"><i class="fa-solid fa-chart-pie"></i> لوحة التحكم</a>
            </li>
            <li class="menu-header">الأقسام الأكاديمية</li>
            <li class="<?= ($currentPage ?? '') === 'students' ? 'active' : '' ?>">
                <a href="http://localhost/field-training-system/public/admission/students"><i class="fa-solid fa-users-gear"></i> إدارة الطلاب</a>
            </li>
            <li class="<?= ($currentPage ?? '') === 'registration' ? 'active' : '' ?>">
                <a href="http://localhost/field-training-system/public/admission/registration"><i class="fa-solid fa-file-pen"></i> عمليات التسجيل</a>
            </li>
            <li class="<?= ($currentPage ?? '') === 'academic_records' ? 'active' : '' ?>">
                <a href="http://localhost/field-training-system/public/admission/records"><i class="fa-solid fa-book-open"></i> السجلات الأكاديمية</a>
            </li>
            <li class="<?= ($currentPage ?? '') === 'grades' ? 'active' : '' ?>">
                <a href="http://localhost/field-training-system/public/admission/grades"><i class="fa-solid fa-square-poll-vertical"></i> رصد الدرجات</a>
            </li>
            <li class="<?= ($currentPage ?? '') === 'evaluations' ? 'active' : '' ?>">
                <a href="http://localhost/field-training-system/public/admission/evaluations"><i class="fa-solid fa-star"></i> تقييمات التدريب</a>
            </li>
            <li class="menu-header">النظام</li>
            <li class="<?= ($currentPage ?? '') === 'settings' ? 'active' : '' ?>">
                <a href="http://localhost/field-training-system/public/admission/settings"><i class="fa-solid fa-sliders"></i> الإعدادات</a>
            </li>
            <li class="<?= ($currentPage ?? '') === 'help' ? 'active' : '' ?>">
                <a href="http://localhost/field-training-system/public/admission/help"><i class="fa-solid fa-circle-question"></i> المساعدة</a>
            </li>
            <li class="menu-header">الحساب</li>
            <li>
                <a href="http://localhost/field-training-system/public/logout" class="text-danger"><i class="fa-solid fa-right-from-bracket text-danger"></i> تسجيل الخروج</a>
            </li>
        </ul>
    </aside>

    <main class="main-content">
        <?php if ($successMsg): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <?= htmlspecialchars((string) $successMsg) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if ($errorMsg): ?>
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <?= htmlspecialchars((string) $errorMsg) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="d-flex justify-content-between align-items-center pt-2 pb-3 mb-4 border-bottom">
            <h1 class="h3 fw-bold text-dark">
                <i class="fa-solid fa-book-open ms-2 text-secondary"></i>
                <?= htmlspecialchars((string) ($pageTitle ?? 'السجلات الأكاديمية')) ?>
            </h1>
            <span class="text-muted">
                <i class="fa-solid fa-user-circle ms-1 text-danger"></i>
                <?= $greeting ?>، <span class="fw-bold text-dark"><?= htmlspecialchars((string) $userName) ?></span>
            </span>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body p-4">
                <form method="GET" action="http://localhost/field-training-system/public/admission/records" class="row g-3 align-items-end">
                    <div class="col-md-9">
                        <label class="form-label fw-semibold">اختر الطالب لعرض سجله الأكاديمي</label>
                        <select class="form-select" name="student_id" required>
                            <option value="">-- اختر طالباً من القائمة --</option>
                            <?php if (!empty($students)): ?>
                                <?php foreach ($students as $stu): ?>
                                    <?php $sid = (int) ($stu['student_id'] ?? 0); ?>
                                    <option value="<?= $sid ?>" <?= $selectedStudentId === $sid ? 'selected' : '' ?>>
                                        <?= htmlspecialchars((string) ($stu['full_name'] ?? '')) ?>
                                        (الرقم الجامعي: <?= htmlspecialchars((string) ($stu['university_number'] ?? '-')) ?>)
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                            <i class="fa-solid fa-search me-1"></i> عرض السجل
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <?php if ($selectedStudent): ?>
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
                        <div>
                            <h5 class="fw-bold mb-1"><?= htmlspecialchars((string) ($selectedStudent['full_name'] ?? '-')) ?></h5>
                            <div class="text-muted small">
                                الرقم الجامعي:
                                <span class="fw-semibold text-dark"><?= htmlspecialchars((string) ($selectedStudent['university_number'] ?? '-')) ?></span>
                                <?php if (!empty($selectedStudent['academic_major'])): ?>
                                    · التخصص: <?= htmlspecialchars((string) $selectedStudent['academic_major']) ?>
                                <?php endif; ?>
                                <?php if (!empty($selectedStudent['academic_level'])): ?>
                                    · المستوى: <?= htmlspecialchars((string) $selectedStudent['academic_level']) ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <span class="badge bg-light text-dark border">
                            إجمالي المساقات: <?= (int) ($summary['total_courses'] ?? 0) ?>
                        </span>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="stat-box h-100">
                                <div class="text-muted small">المساقات المسجلة</div>
                                <div class="fs-4 fw-bold"><?= (int) ($summary['total_courses'] ?? 0) ?></div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-box h-100" style="border-right-color:#0d6efd;">
                                <div class="text-muted small">المساقات المرصودة</div>
                                <div class="fs-4 fw-bold"><?= (int) ($summary['graded_courses'] ?? 0) ?></div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-box h-100" style="border-right-color:#198754;">
                                <div class="text-muted small">إجمالي الساعات</div>
                                <div class="fs-4 fw-bold"><?= (int) ($summary['total_hours'] ?? 0) ?></div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-box h-100" style="border-right-color:#ffc107;">
                                <div class="text-muted small">متوسط الدرجات</div>
                                <div class="fs-4 fw-bold">
                                    <?= $summary['average_grade'] !== null ? htmlspecialchars((string) $summary['average_grade']) : '-' ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="fa-solid fa-file-lines me-2 text-primary"></i>
                    تفاصيل السجل الدراسي والمساقات
                </h5>
                <?php if ($selectedStudentId > 0): ?>
                    <span class="badge bg-secondary"><?= count($records ?? []) ?> سجل</span>
                <?php endif; ?>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="py-3 px-3 text-end">#</th>
                                <th class="py-3 text-end">رمز المساق</th>
                                <th class="py-3 text-end">اسم المساق</th>
                                <th class="py-3 text-end">الساعات</th>
                                <th class="py-3 text-end">الدرجة</th>
                                <th class="py-3 text-end">التقدير</th>
                                <th class="py-3 text-end">الفصل الدراسي</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($selectedStudentId <= 0): ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-5">
                                        <i class="fa-solid fa-user-graduate fa-2x mb-2 text-black-50"></i>
                                        <p class="mb-0">الرجاء اختيار طالب لعرض تفاصيل سجله الأكاديمي.</p>
                                    </td>
                                </tr>
                            <?php elseif (!empty($records)): ?>
                                <?php $i = 1; foreach ($records as $record): ?>
                                    <?php
                                    $letter = (string) ($record['grade_letter'] ?? $record['grade'] ?? '-');
                                    $hasGrade = $record['final_grade'] !== null && $record['final_grade'] !== '';
                                    ?>
                                    <tr>
                                        <td class="px-3 text-end"><?= $i++ ?></td>
                                        <td class="text-end"><?= htmlspecialchars((string) ($record['course_code'] ?? '-')) ?></td>
                                        <td class="fw-semibold text-end"><?= htmlspecialchars((string) ($record['course_name'] ?? '-')) ?></td>
                                        <td class="text-end"><?= htmlspecialchars((string) ($record['hours'] ?? '-')) ?></td>
                                        <td class="text-end">
                                            <?php if ($hasGrade): ?>
                                                <span class="fw-bold"><?= htmlspecialchars((string) $record['final_grade']) ?></span>
                                            <?php else: ?>
                                                <span class="badge bg-light text-muted border">لم ترصد</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <span class="badge <?= admissionGradeBadgeClass($letter) ?>">
                                                <?= htmlspecialchars($letter === '' ? '-' : $letter) ?>
                                            </span>
                                        </td>
                                        <td class="text-end"><?= htmlspecialchars((string) ($record['semester'] ?? '-')) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-5">
                                        <i class="fa-solid fa-folder-open fa-2x mb-2 text-black-50"></i>
                                        <p class="mb-0">لا توجد مساقات مسجلة لهذا الطالب في قاعدة البيانات.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
