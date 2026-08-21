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

    .btn-add-student {
        background-color: var(--primary-green);
        color: #ffffff;
        font-weight: 600;
        border-radius: 8px;
        padding: 8px 20px;
        transition: background-color 0.2s;
    }

    .btn-add-student:hover {
        background-color: var(--hover-green);
        color: #ffffff;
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

        <!-- ==================== 2. المحتوى الرئيسي ==================== -->
        <div class="col-lg-9 col-xl-10">

            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-user-graduate fa-lg text-success"></i>
                    <h4 class="fw-bold mb-0 text-dark">قائمة الطلاب المتدربين</h4>
                </div>

                <a href="<?= url('institution/add-student') ?>" class="btn btn-add-student shadow-sm d-flex align-items-center gap-2">
                    <i class="fas fa-user-plus"></i>
                    <span>إضافة متدرب جديد</span>
                </a>
            </div>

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

            <!-- جدول الطلاب -->
            <div class="content-card overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover table-custom mb-0 text-center">
                        <thead>
                            <tr>
                                <th class="py-3" style="width: 50px;">#</th>
                                <th class="py-3">الرقم الجامعي</th>
                                <th class="py-3 text-start">اسم الطالب</th>
                                <th class="py-3">التخصص</th>
                                <th class="py-3">رقم الهاتف</th>
                                <th class="py-3">حالة التدريب</th>
                                <th class="py-3">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($students) && is_array($students)): ?>
                                <?php foreach ($students as $index => $student): ?>
                                    <?php 
                                        $studentId = $student['student_id'] ?? $student['id'] ?? '';
                                        $studentName = $student['full_name'] ?? $student['name'] ?? 'غير محدد';
                                        $majorName = $student['academic_major'] ?? $student['major'] ?? '-';
                                        $studentNum = $student['student_number'] ?? $studentId;
                                        $email = $student['email'] ?? '-';
                                        $phone = $student['phone'] ?? '-';
                                        $status = $student['request_status'] ?? $student['training_status'] ?? 'approved';
                                    ?>
                                    <tr>
                                        <td class="fw-bold text-muted"><?= $index + 1 ?></td>
                                        <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($studentNum) ?></span></td>
                                        <td class="text-start fw-bold text-dark">
                                            <?= htmlspecialchars($studentName) ?>
                                            <div class="small text-muted fw-normal"><?= htmlspecialchars($email) ?></div>
                                        </td>
                                        <td><?= htmlspecialchars($majorName) ?></td>
                                        <td><span dir="ltr"><?= htmlspecialchars($phone) ?></span></td>
                                        <td>
                                            <?php if ($status == 'approved' || $status == 'active' || $status == 'مقبول' || $status == 'training'): ?>
                                                <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">مستمر</span>
                                            <?php elseif ($status == 'pending' || $status == 'قيد الانتظار'): ?>
                                                <span class="badge bg-warning-subtle text-warning px-3 py-2 rounded-pill">قيد الانتظار</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary-subtle text-secondary px-3 py-2 rounded-pill">منتهي</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group gap-1">
                                                <!-- بطاقة التفاصيل -->
                                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-2" 
                                                        onclick="openDetailsModal('<?= htmlspecialchars($studentName) ?>', '<?= htmlspecialchars($studentNum) ?>', '<?= htmlspecialchars($majorName) ?>', '<?= htmlspecialchars($email) ?>', '<?= htmlspecialchars($phone) ?>')" 
                                                        title="عرض التفاصيل">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <!-- بطاقة المهام -->
                                                <button type="button" class="btn btn-sm btn-outline-primary rounded-2" 
                                                        onclick="openTaskModal('<?= $studentId ?>', '<?= htmlspecialchars($studentName) ?>')" 
                                                        title="إضافة/عرض المهام">
                                                    <i class="fas fa-tasks"></i>
                                                </button>
                                                <!-- بطاقة التقييم -->
                                                <button type="button" class="btn btn-sm btn-outline-warning rounded-2" 
                                                        onclick="openEvaluationModal('<?= $studentId ?>', '<?= htmlspecialchars($studentName) ?>')" 
                                                        title="تقييم">
                                                    <i class="fas fa-star"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="py-5">
                                        <div class="text-center my-4">
                                            <i class="fas fa-user-slash fa-3x text-muted mb-3 opacity-50"></i>
                                            <p class="text-muted fs-6 mb-0">لا يوجد طلاب متدربون مسجلون حالياً.</p>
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

<!-- ==================== Modals (بطاقات الجافاسكريبت المنبثقة) ==================== -->

<!-- 1. بطاقة تفاصيل الطالب -->
<div class="modal fade" id="studentDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-success text-white rounded-top-4">
                <h5 class="modal-title fw-bold"><i class="fas fa-id-card ms-2"></i>تفاصيل المتدرب</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="text-center mb-4">
                    <i class="fas fa-user-circle fa-4x text-success opacity-75"></i>
                    <h5 class="fw-bold mt-2 mb-0" id="modalStudentName">-</h5>
                    <span class="badge bg-light text-dark border mt-1" id="modalStudentNum">-</span>
                </div>
                <ul class="list-group list-group-flush border-top">
                    <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                        <span class="text-muted"><i class="fas fa-graduation-cap text-success ms-2"></i>التخصص:</span>
                        <strong id="modalStudentMajor">-</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                        <span class="text-muted"><i class="fas fa-envelope text-success ms-2"></i>البريد الإلكتروني:</span>
                        <strong id="modalStudentEmail">-</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                        <span class="text-muted"><i class="fas fa-phone text-success ms-2"></i>رقم الهاتف:</span>
                        <strong id="modalStudentPhone" dir="ltr">-</strong>
                    </li>
                </ul>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary rounded-3 px-4" data-bs-dismiss="modal">إغلاق</button>
            </div>
        </div>
    </div>
</div>

<!-- 2. بطاقة إضافة مهمة -->
<div class="modal fade" id="studentTaskModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-primary text-white rounded-top-4">
                <h5 class="modal-title fw-bold"><i class="fas fa-tasks ms-2"></i>إسناد مهمة جديدة</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="taskForm" action="<?= url('institution/store-task') ?>" method="POST">
                <div class="modal-body p-4">
                    <p class="text-muted mb-3">الطالب: <strong id="taskStudentName" class="text-dark"></strong></p>
                    <input type="hidden" name="student_id" id="taskStudentId" value="">
                    <div class="mb-3 text-start">
                        <label class="form-label fw-bold">عنوان المهمة</label>
                        <input type="text" class="form-control rounded-3" name="title" id="taskTitle" required placeholder="مثال: إعداد تقرير الأداء الأسبوعي">
                    </div>
                    <div class="mb-3 text-start">
                        <label class="form-label fw-bold">تفاصيل المهمة</label>
                        <textarea class="form-control rounded-3" name="description" id="taskDesc" rows="3" required placeholder="اكتب تفاصيل واشتراطات المهمة هنا..."></textarea>
                    </div>
                    <div class="mb-3 text-start">
                        <label class="form-label fw-bold">تاريخ التسليم</label>
                        <input type="date" class="form-control rounded-3" name="due_date" id="taskDueDate" required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary rounded-3 px-4">حفظ المهمة</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- 3. بطاقة تقييم الطالب -->
<div class="modal fade" id="studentEvalModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-warning text-dark rounded-top-4">
                <h5 class="modal-title fw-bold"><i class="fas fa-star ms-2"></i>تقييم أداء المتدرب</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="evalForm" action="<?= url('institution/evaluations/store') ?>" method="POST">
                <div class="modal-body p-4">
                    <p class="text-muted mb-3">تقييم الطالب: <strong id="evalStudentName" class="text-dark"></strong></p>

                    <input type="hidden" name="student_id" id="evalStudentId">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">الحضور والانضباط (من 25)</label>
                            <input type="number" name="attendance_score" min="0" max="25" step="0.01"
                                   class="form-control rounded-3" required placeholder="مثال: 22">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">الأداء العملي (من 25)</label>
                            <input type="number" name="performance_score" min="0" max="25" step="0.01"
                                   class="form-control rounded-3" required placeholder="مثال: 23">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">المهارات التقنية (من 25)</label>
                            <input type="number" name="skills_score" min="0" max="25" step="0.01"
                                   class="form-control rounded-3" required placeholder="مثال: 20">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">الالتزام والتعاون (من 25)</label>
                            <input type="number" name="commitment_score" min="0" max="25" step="0.01"
                                   class="form-control rounded-3" required placeholder="مثال: 20">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">تاريخ التقييم</label>
                            <input type="date" name="evaluation_date" class="form-control rounded-3"
                                   value="<?= date('Y-m-d') ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">المجموع الكلي</label>
                            <input type="text" id="evalTotalScore" class="form-control rounded-3 bg-light"
                                   value="0 / 100" readonly>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">ملاحظات التقييم</label>
                            <textarea name="comments" class="form-control rounded-3" rows="3"
                                      placeholder="أضف ملاحظاتك حول التزام وأداء المتدرب..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-warning rounded-3 px-4">حفظ التقييم</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // فتح بطاقة تفاصيل الطالب
    function openDetailsModal(name, studentNum, major, email, phone) {
        document.getElementById('modalStudentName').textContent = name;
        document.getElementById('modalStudentNum').textContent = studentNum;
        document.getElementById('modalStudentMajor').textContent = major;
        document.getElementById('modalStudentEmail').textContent = email;
        document.getElementById('modalStudentPhone').textContent = phone;

        var modal = new bootstrap.Modal(document.getElementById('studentDetailsModal'));
        modal.show();
    }

    // فتح بطاقة إضافة مهمة
    function openTaskModal(studentId, name) {
        document.getElementById('taskStudentId').value = studentId;
        document.getElementById('taskStudentName').textContent = name;

        var modal = new bootstrap.Modal(document.getElementById('studentTaskModal'));
        modal.show();
    }

    // فتح بطاقة التقييم وربط الطالب بالنموذج الحقيقي
    function openEvaluationModal(studentId, name) {
        var form = document.getElementById('evalForm');
        form.reset();

        document.getElementById('evalStudentId').value = studentId;
        document.getElementById('evalStudentName').textContent = name;

        var totalBox = document.getElementById('evalTotalScore');
        if (totalBox) totalBox.value = '0 / 100';

        var modal = new bootstrap.Modal(document.getElementById('studentEvalModal'));
        modal.show();
    }

    // حساب مجموع البنود الأربعة تلقائياً
    document.addEventListener('DOMContentLoaded', function () {
        var evalForm = document.getElementById('evalForm');
        var totalBox = document.getElementById('evalTotalScore');

        if (!evalForm || !totalBox) return;

        var scoreInputs = evalForm.querySelectorAll(
            'input[name="attendance_score"], ' +
            'input[name="performance_score"], ' +
            'input[name="skills_score"], ' +
            'input[name="commitment_score"]'
        );

        function updateTotal() {
            var total = 0;

            scoreInputs.forEach(function (input) {
                var value = parseFloat(input.value || '0');
                if (!isNaN(value)) {
                    total += value;
                }
            });

            totalBox.value = total.toFixed(2).replace(/\.00$/, '') + ' / 100';
        }

        scoreInputs.forEach(function (input) {
            input.addEventListener('input', updateTotal);
        });
    });

    // حفظ المهمة يتم عبر POST إلى institution/store-task

</script>

<?php 
$footerPath = __DIR__ . '/../layouts/footer.php';
if (file_exists($footerPath)) include_once $footerPath;
?>