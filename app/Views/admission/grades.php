<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars((string) ($pageTitle ?? 'رصد الدرجات')) ?></title>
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
        .grade-input { max-width: 120px; }
    </style>
</head>
<body>

<?php
$successMsg = \App\Core\Session::getFlash('success');
$errorMsg = \App\Core\Session::getFlash('error');
$selectedCourseId = (int) ($selectedCourseId ?? 0);
$selectedSemesterId = (int) ($selectedSemesterId ?? 0);
$selectedCourse = $selectedCourse ?? null;
$selectedSemester = $selectedSemester ?? null;
$gradesList = $gradesList ?? [];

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

if (!function_exists('admissionLetterFromGrade')) {
    function admissionLetterFromGrade($grade): string
    {
        if ($grade === null || $grade === '' || !is_numeric($grade)) {
            return '-';
        }
        $g = (float) $grade;
        if ($g >= 90) return 'A';
        if ($g >= 80) return 'B';
        if ($g >= 70) return 'C';
        if ($g >= 60) return 'D';
        return 'F';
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
                <i class="fa-solid fa-square-poll-vertical ms-2 text-secondary"></i>
                <?= htmlspecialchars((string) ($pageTitle ?? 'رصد الدرجات')) ?>
            </h1>
            <span class="text-muted">
                <i class="fa-solid fa-user-circle ms-1 text-danger"></i>
                <?= $greeting ?>، <span class="fw-bold text-dark"><?= htmlspecialchars((string) $userName) ?></span>
            </span>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="fa-solid fa-filter me-2 text-primary"></i>
                    اختيار المساق والفصل الدراسي
                </h5>
            </div>
            <div class="card-body p-4">
                <form method="GET" action="http://localhost/field-training-system/public/admission/grades" class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label fw-semibold">المساق الدراسي</label>
                        <select name="course_id" class="form-select" required>
                            <option value="">-- اختر المساق --</option>
                            <?php if (!empty($courses)): ?>
                                <?php foreach ($courses as $course): ?>
                                    <?php $cid = (int) ($course['course_id'] ?? 0); ?>
                                    <option value="<?= $cid ?>" <?= $selectedCourseId === $cid ? 'selected' : '' ?>>
                                        <?= htmlspecialchars((string) (($course['course_code'] ?? '') . ' - ' . ($course['course_name'] ?? ''))) ?>
                                        (<?= (int) ($course['registered_students_count'] ?? 0) ?> طالب)
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="col-md-5">
                        <label class="form-label fw-semibold">الفصل الدراسي</label>
                        <select name="semester_id" class="form-select" required>
                            <option value="">-- اختر الفصل الدراسي --</option>
                            <?php if (!empty($semesters)): ?>
                                <?php foreach ($semesters as $semester): ?>
                                    <?php $sid = (int) ($semester['semester_id'] ?? 0); ?>
                                    <option value="<?= $sid ?>" <?= $selectedSemesterId === $sid ? 'selected' : '' ?>>
                                        <?= htmlspecialchars((string) (($semester['semester_name'] ?? '') . ' - ' . ($semester['academic_year'] ?? ''))) ?>
                                        <?= !empty($semester['is_current']) ? ' (الحالي)' : '' ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                            <i class="fa-solid fa-search me-1"></i> عرض
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <?php if ($selectedCourse && $selectedSemester): ?>
            <div class="alert alert-light border shadow-sm mb-4">
                <div class="d-flex flex-wrap justify-content-between gap-2">
                    <div>
                        <strong>المساق:</strong>
                        <?= htmlspecialchars((string) (($selectedCourse['course_code'] ?? '') . ' - ' . ($selectedCourse['course_name'] ?? ''))) ?>
                    </div>
                    <div>
                        <strong>الفصل:</strong>
                        <?= htmlspecialchars((string) (($selectedSemester['semester_name'] ?? '') . ' - ' . ($selectedSemester['academic_year'] ?? ''))) ?>
                        <?= !empty($selectedSemester['is_current']) ? '<span class="badge bg-success ms-1">الحالي</span>' : '' ?>
                    </div>
                    <div>
                        <strong>عدد الطلاب:</strong>
                        <?= count($gradesList) ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <form method="POST" action="http://localhost/field-training-system/public/admission/storeGrades">
            <input type="hidden" name="course_id" value="<?= $selectedCourseId ?>">
            <input type="hidden" name="semester_id" value="<?= $selectedSemesterId ?>">

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-clipboard-list me-2 text-primary"></i>
                        كشف رصد درجات الطلاب
                    </h5>
                    <?php if (!empty($gradesList)): ?>
                        <span class="badge bg-secondary"><?= count($gradesList) ?> طالب</span>
                    <?php endif; ?>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="py-3 px-3 text-end">#</th>
                                    <th class="py-3 text-end">الرقم الجامعي</th>
                                    <th class="py-3 text-end">اسم الطالب</th>
                                    <th class="py-3 text-end">التخصص</th>
                                    <th class="py-3 text-end">الدرجة النهائية (من 100)</th>
                                    <th class="py-3 text-end">التقدير</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($selectedCourseId <= 0 || $selectedSemesterId <= 0): ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-5">
                                            <i class="fa-solid fa-filter fa-2x mb-2 text-black-50"></i>
                                            <p class="mb-0">اختر المساق والفصل الدراسي لعرض الطلاب المسجلين ورصد درجاتهم.</p>
                                        </td>
                                    </tr>
                                <?php elseif (!empty($gradesList)): ?>
                                    <?php $i = 1; foreach ($gradesList as $row): ?>
                                        <?php
                                        $letter = admissionLetterFromGrade($row['final_grade'] ?? null);
                                        if (!empty($row['grade_letter'])) {
                                            $letter = (string) $row['grade_letter'];
                                        }
                                        ?>
                                        <tr>
                                            <td class="px-3 text-end"><?= $i++ ?></td>
                                            <td class="text-end"><?= htmlspecialchars((string) ($row['university_number'] ?? '-')) ?></td>
                                            <td class="fw-semibold text-end"><?= htmlspecialchars((string) ($row['full_name'] ?? '-')) ?></td>
                                            <td class="text-end"><?= htmlspecialchars((string) ($row['academic_major'] ?? '-')) ?></td>
                                            <td class="text-end">
                                                <input
                                                    type="number"
                                                    name="grades[<?= (int) ($row['student_id'] ?? 0) ?>]"
                                                    value="<?= htmlspecialchars((string) ($row['final_grade'] ?? '')) ?>"
                                                    class="form-control form-control-sm grade-input grade-input-js"
                                                    min="0"
                                                    max="100"
                                                    step="0.01"
                                                    data-letter-target="letter-<?= (int) ($row['student_id'] ?? 0) ?>"
                                                    placeholder="0-100"
                                                >
                                            </td>
                                            <td class="text-end">
                                                <span
                                                    id="letter-<?= (int) ($row['student_id'] ?? 0) ?>"
                                                    class="badge letter-badge <?= admissionGradeBadgeClass($letter) ?>"
                                                >
                                                    <?= htmlspecialchars($letter) ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-5">
                                            <i class="fa-solid fa-circle-exclamation fa-2x mb-2 text-black-50"></i>
                                            <p class="mb-0">لا يوجد طلاب مسجلون في هذا المساق لهذا الفصل الدراسي.</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <?php if (!empty($gradesList)): ?>
                    <div class="card-footer bg-white text-end py-3">
                        <button type="submit" class="btn btn-success px-4 fw-bold">
                            <i class="fa-solid fa-floppy-disk me-1"></i>
                            حفظ الدرجات
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </form>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    function letterFromGrade(value) {
        if (value === '' || value === null || isNaN(value)) return '-';
        var g = parseFloat(value);
        if (g >= 90) return 'A';
        if (g >= 80) return 'B';
        if (g >= 70) return 'C';
        if (g >= 60) return 'D';
        return 'F';
    }

    function badgeClass(letter) {
        switch (String(letter).toUpperCase()) {
            case 'A': return 'badge letter-badge bg-success';
            case 'B': return 'badge letter-badge bg-primary';
            case 'C': return 'badge letter-badge bg-info text-dark';
            case 'D': return 'badge letter-badge bg-warning text-dark';
            case 'F': return 'badge letter-badge bg-danger';
            default: return 'badge letter-badge bg-secondary';
        }
    }

    document.querySelectorAll('.grade-input-js').forEach(function (input) {
        input.addEventListener('input', function () {
            var targetId = input.getAttribute('data-letter-target');
            var badge = document.getElementById(targetId);
            if (!badge) return;
            var letter = letterFromGrade(input.value);
            badge.textContent = letter;
            badge.className = badgeClass(letter);
        });
    });
})();
</script>
</body>
</html>
