<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'عمليات التسجيل' ?></title>
    <!-- استدعاء Bootstrap 5 RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; }
        .dashboard-container { display: flex; min-height: 100vh; }
        .main-content { flex: 1; padding: 2.5rem; overflow-y: auto; }
        
        /* تنسيق السايدبار الاحترافي */
        .sidebar { width: 260px; background: #ffffff; box-shadow: -2px 0 15px rgba(0,0,0,0.05); display: flex; flex-direction: column; min-height: 100vh; flex-shrink: 0; }
        .sidebar-header { padding: 1.5rem 1rem; background: linear-gradient(135deg, #800020 0%, #4a0013 100%); color: #fff; text-align: center; }
        .sidebar-menu { list-style: none; padding: 1rem 0; margin: 0; }
        .sidebar-menu .menu-header { font-size: 0.75rem; text-transform: uppercase; color: #adb5bd; font-weight: 700; padding: 0.75rem 1.5rem 0.25rem; }
        .sidebar-menu li a { display: flex; align-items: center; padding: 0.85rem 1.5rem; color: #495057; text-decoration: none; font-weight: 600; font-size: 0.92rem; border-left: 4px solid transparent; transition: all 0.2s ease; }
        .sidebar-menu li a i { width: 25px; font-size: 1.1rem; margin-left: 10px; color: #6c757d; }
        .sidebar-menu li.active a, .sidebar-menu li a:hover { color: #800020; background-color: rgba(128, 0, 32, 0.05); border-left-color: #800020; }
        .sidebar-menu li.active a i, .sidebar-menu li a:hover i { color: #800020; }
    </style>
</head>
<body>

<div class="dashboard-container">
    
    <!-- السايدبار -->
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

    <!-- المحتوى الرئيسي -->
    <main class="main-content">
        
        <!-- الرسائل -->
        <?php
        $successMsg = \App\Core\Session::getFlash('success');
        $errorMsg = \App\Core\Session::getFlash('error');
        ?>
        <?php if (!empty($successMsg)): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <?= htmlspecialchars((string) $successMsg) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($errorMsg)): ?>
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <?= htmlspecialchars((string) $errorMsg) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php
        // تحديد الوقت تلقائياً لعرض صباح أو مساء الخير
        $hour = (int)date('H');
        $greeting = ($hour >= 4 && $hour < 12) ? 'صباح الخير' : 'مساء الخير';
        $userName = $_SESSION['user']['full_name'] ?? 'موظف القبول والتسجيل';
        ?>

        <!-- الهيدر والترحيب -->
        <div class="d-flex justify-content-between align-items-center pt-2 pb-3 mb-4 border-bottom">
            <h1 class="h3 fw-bold text-dark"><i class="fa-solid fa-file-pen ms-2 text-secondary"></i><?= $pageTitle ?? 'عمليات التسجيل' ?></h1>
            <span class="text-muted">
                <i class="fa-solid fa-user-circle ms-1 text-danger"></i> 
                <?= $greeting ?>، <span class="fw-bold text-dark"><?= htmlspecialchars($userName) ?></span>
            </span>
        </div>

        <!-- نموذج تسجيل طالب جديد -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="mb-0 fw-bold text-dark"><i class="fa-solid fa-user-plus me-2 text-primary"></i> بيانات طالب جديد للنظام الأكاديمي</h5>
            </div>
            <div class="card-body p-4">
                <form action="http://localhost/field-training-system/public/admission/store-registration" method="POST">
                    <div class="row g-3">
                        
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">الاسم الكامل</label>
                            <input type="text" name="full_name" class="form-control" placeholder="أدخل اسم الطالب الرباعي" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">البريد الإلكتروني</label>
                            <input type="email" name="email" class="form-control" placeholder="example@domain.com" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">كلمة المرور المؤقتة</label>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">رقم الهاتف</label>
                            <input type="text" name="phone" class="form-control" placeholder="059xxxxxxx">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">الرقم الجامعي</label>
                            <input type="text" name="university_number" class="form-control" placeholder="رقم الطالب الأكاديمي">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">رقم الهوية الوطنية</label>
                            <input type="text" name="national_id" class="form-control" placeholder="رقم الهوية الشخصية">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">الجنس</label>
                            <select name="gender" class="form-select">
                                <option value="male">ذكر</option>
                                <option value="female">أنثى</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">المستوى الأكاديمي</label>
                            <select name="academic_level" class="form-select">
                                <option value="الأول">الأول</option>
                                <option value="الثاني">الثاني</option>
                                <option value="الثالث">الثالث</option>
                                <option value="الرابع">الرابع</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">التخصص / التخصص الرئيسي</label>
                            <input type="text" name="academic_major" class="form-control" placeholder="مثال: تكنولوجيا المعلومات" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">السنة الدراسية</label>
                            <input type="text" name="academic_year" class="form-control" placeholder="مثال: 2025/2026">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">الساعات المجتازة</label>
                            <input type="number" name="completed_hours" class="form-control" value="0" min="0">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">العنوان السكني</label>
                            <textarea name="address" class="form-control" rows="2" placeholder="المدينة، الحي، الشارع..."></textarea>
                        </div>

                        <div class="col-12 mt-4 text-end">
                            <button type="submit" class="btn btn-success px-4 py-2 fw-bold">
                                <i class="fa-solid fa-save me-1"></i> حفظ وتسجيل الطالب
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>

        <!-- تسجيل مساق لطالب موجود -->
        <div class="card shadow-sm border-0 mt-4">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="fa-solid fa-book-open-reader me-2 text-primary"></i>
                    تسجيل مساق لطالب
                </h5>
            </div>

            <div class="card-body p-4">
                <form action="http://localhost/field-training-system/public/admission/register-course" method="POST">
                    <div class="row g-3">

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">الطالب</label>
                            <select name="student_id" id="courseStudentSelect" class="form-select" required>
                                <option value="">-- اختر الطالب --</option>
                                <?php if (!empty($students)): ?>
                                    <?php foreach ($students as $student): ?>
                                        <option value="<?= (int) ($student['student_id'] ?? 0) ?>">
                                            <?= htmlspecialchars(
                                                ($student['full_name'] ?? 'طالب') .
                                                ' - ' .
                                                ($student['university_number'] ?? $student['student_number'] ?? '-')
                                            ) ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">المساق الدراسي</label>
                            <select name="course_id" id="courseSelect" class="form-select" required>
                                <option value="">-- اختر المساق --</option>
                                <?php if (!empty($courses)): ?>
                                    <?php foreach ($courses as $course): ?>
                                        <option
                                            value="<?= (int) ($course['course_id'] ?? 0) ?>"
                                            data-semesters="<?= htmlspecialchars((string) ($course['semester_ids'] ?? '')) ?>">
                                            <?= htmlspecialchars(
                                                ($course['course_code'] ?? '') .
                                                ' - ' .
                                                ($course['course_name'] ?? '')
                                            ) ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">الفصل الدراسي</label>
                            <select name="semester_id" id="semesterSelect" class="form-select" required>
                                <option value="">-- اختر الفصل --</option>
                                <?php if (!empty($semesters)): ?>
                                    <?php foreach ($semesters as $semester): ?>
                                        <option value="<?= (int) ($semester['semester_id'] ?? 0) ?>">
                                            <?= htmlspecialchars(
                                                ($semester['semester_name'] ?? '') .
                                                ' - ' .
                                                ($semester['academic_year'] ?? '')
                                            ) ?>
                                            <?= !empty($semester['is_current']) ? ' (الحالي)' : '' ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="col-12 text-end mt-3">
                            <button type="submit" class="btn btn-primary px-4 py-2 fw-bold">
                                <i class="fa-solid fa-plus me-1"></i>
                                تسجيل المساق للطالب
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>

        <!-- المساقات المسجلة للطالب -->
        <div class="card shadow-sm border-0 mt-4">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="fa-solid fa-list-check me-2 text-primary"></i>
                    المساقات المسجلة للطالب
                </h5>
                <span id="registeredCoursesCount" class="badge bg-secondary">اختر طالباً</span>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-end">#</th>
                                <th class="text-end">اسم الطالب</th>
                                <th class="text-end">الرقم الجامعي</th>
                                <th class="text-end">رمز المساق</th>
                                <th class="text-end">اسم المساق</th>
                                <th class="text-end">الساعات</th>
                                <th class="text-end">الفصل الدراسي</th>
                                <th class="text-end">الدرجة</th>
                                <th class="text-end">الإجراء</th>
                            </tr>
                        </thead>
                        <tbody id="registeredCoursesBody">
                            <?php if (!empty($registeredCourses)): ?>
                                <?php foreach ($registeredCourses as $index => $row): ?>
                                    <tr class="registered-course-row"
                                        data-student-id="<?= (int) ($row['student_id'] ?? 0) ?>"
                                        style="display:none;">
                                        <td class="text-end row-number"><?= $index + 1 ?></td>
                                        <td class="text-end fw-semibold">
                                            <?= htmlspecialchars((string) ($row['full_name'] ?? '-')) ?>
                                        </td>
                                        <td class="text-end">
                                            <?= htmlspecialchars((string) ($row['university_number'] ?? '-')) ?>
                                        </td>
                                        <td class="text-end">
                                            <?= htmlspecialchars((string) ($row['course_code'] ?? '-')) ?>
                                        </td>
                                        <td class="text-end">
                                            <?= htmlspecialchars((string) ($row['course_name'] ?? '-')) ?>
                                        </td>
                                        <td class="text-end">
                                            <?= htmlspecialchars((string) ($row['credit_hours'] ?? '-')) ?>
                                        </td>
                                        <td class="text-end">
                                            <?= htmlspecialchars(
                                                (string) ($row['semester_name'] ?? '-') .
                                                ' - ' .
                                                (string) ($row['academic_year'] ?? '-')
                                            ) ?>
                                        </td>
                                        <td class="text-end">
                                            <?php if ($row['final_grade'] !== null): ?>
                                                <span class="badge bg-success">
                                                    <?= htmlspecialchars((string) $row['final_grade']) ?>
                                                    <?= !empty($row['grade_letter']) ? ' - ' . htmlspecialchars((string) $row['grade_letter']) : '' ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">لم ترصد</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <?php if ($row['final_grade'] === null && $row['grade_letter'] === null): ?>
                                                <form action="http://localhost/field-training-system/public/admission/remove-course"
                                                      method="POST"
                                                      class="d-inline"
                                                      onsubmit="return confirm('هل أنت متأكد من حذف تسجيل هذا المساق؟');">
                                                    <input type="hidden"
                                                           name="enrollment_id"
                                                           value="<?= (int) ($row['enrollment_id'] ?? 0) ?>">
                                                    <button type="submit"
                                                            class="btn btn-sm btn-outline-danger">
                                                        <i class="fa-solid fa-trash"></i>
                                                        حذف
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <span class="text-muted small">
                                                    <i class="fa-solid fa-lock"></i>
                                                    لا يمكن الحذف بعد الرصد
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>

                            <tr id="chooseStudentRow">
                                <td colspan="9" class="text-center text-muted py-4">
                                    <i class="fa-solid fa-user-check fs-4 d-block mb-2"></i>
                                    اختر طالباً من قائمة تسجيل المساق لعرض المساقات المسجلة له.
                                </td>
                            </tr>

                            <tr id="noCoursesRow" style="display:none;">
                                <td colspan="9" class="text-center text-muted py-4">
                                    <i class="fa-solid fa-folder-open fs-4 d-block mb-2"></i>
                                    لا توجد مساقات مسجلة لهذا الطالب حالياً.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </main>
</div>


<script>
document.addEventListener('DOMContentLoaded', function () {
    const studentSelect = document.getElementById('courseStudentSelect');
    const semesterSelect = document.getElementById('semesterSelect');
    const courseSelect = document.getElementById('courseSelect');

    function filterCoursesBySemester() {
        if (!semesterSelect || !courseSelect) return;

        const semesterId = semesterSelect.value;
        let visibleCourses = 0;

        Array.from(courseSelect.options).forEach(function (option, index) {
            if (index === 0) {
                option.hidden = false;
                option.disabled = false;
                return;
            }

            const semesters = (option.dataset.semesters || '')
                .split(',')
                .map(function (value) { return value.trim(); })
                .filter(Boolean);

            const show = semesterId !== '' && semesters.includes(semesterId);

            option.hidden = !show;
            option.disabled = !show;

            if (show) visibleCourses++;
        });

        if (courseSelect.selectedOptions.length && courseSelect.selectedOptions[0].disabled) {
            courseSelect.value = '';
        }

        if (!semesterId) {
            courseSelect.value = '';
            courseSelect.options[0].textContent = '-- اختر الفصل أولاً --';
        } else if (visibleCourses === 0) {
            courseSelect.value = '';
            courseSelect.options[0].textContent = '-- لا توجد مساقات مطروحة في هذا الفصل --';
        } else {
            courseSelect.options[0].textContent = '-- اختر المساق --';
        }
    }

    if (semesterSelect) {
        semesterSelect.addEventListener('change', filterCoursesBySemester);
        filterCoursesBySemester();
    }

    const rows = Array.from(document.querySelectorAll('.registered-course-row'));
    const chooseRow = document.getElementById('chooseStudentRow');
    const noCoursesRow = document.getElementById('noCoursesRow');
    const countBadge = document.getElementById('registeredCoursesCount');

    function filterRegisteredCourses() {
        const studentId = studentSelect ? studentSelect.value : '';
        let visibleCount = 0;

        rows.forEach(function (row) {
            const matches = studentId !== '' && row.dataset.studentId === studentId;
            row.style.display = matches ? '' : 'none';

            if (matches) {
                visibleCount++;
                const numberCell = row.querySelector('.row-number');
                if (numberCell) numberCell.textContent = visibleCount;
            }
        });

        if (!studentId) {
            chooseRow.style.display = '';
            noCoursesRow.style.display = 'none';
            countBadge.textContent = 'اختر طالباً';
            countBadge.className = 'badge bg-secondary';
            return;
        }

        chooseRow.style.display = 'none';

        if (visibleCount === 0) {
            noCoursesRow.style.display = '';
            countBadge.textContent = '0 مساق';
            countBadge.className = 'badge bg-secondary';
        } else {
            noCoursesRow.style.display = 'none';
            countBadge.textContent = visibleCount + ' مساق';
            countBadge.className = 'badge bg-primary';
        }
    }

    if (studentSelect) {
        studentSelect.addEventListener('change', filterRegisteredCourses);
        filterRegisteredCourses();
    }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>