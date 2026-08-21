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
    }

    body { background-color: #f8f9fa; }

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

    .btn-add-task {
        background-color: var(--primary-green);
        color: #ffffff;
        font-weight: 600;
        border-radius: 8px;
        padding: 8px 20px;
        border: none;
    }

    .btn-add-task:hover {
        background-color: var(--hover-green);
        color: #ffffff;
    }
</style>

<div class="container-fluid py-4 px-4" dir="rtl">
    <div class="row g-4">
        
        <!-- السايدبار -->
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
            </div>
        </div>

        <!-- المحتوى الرئيسي -->
        <div class="col-lg-9 col-xl-10">

            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-tasks fa-lg text-success"></i>
                    <h4 class="fw-bold mb-0 text-dark">إدارة المهام الميدانية</h4>
                </div>

                <button type="button" class="btn btn-add-task shadow-sm d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#addTaskModal">
                    <i class="fas fa-plus"></i>
                    <span>إضافة مهمة جديدة</span>
                </button>
            </div>

            <div class="content-card overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-center">
                        <thead class="table-light fw-bold">
                            <tr>
                                <th class="py-3" style="width: 50px;">#</th>
                                <th class="py-3 text-start">عنوان المهمة</th>
                                <th class="py-3 text-start">اسم الطالب</th>
                                <th class="py-3">تاريخ التسليم</th>
                                <th class="py-3">حالة المهمة</th>
                                <th class="py-3">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($tasks) && is_array($tasks)): ?>
                                <?php foreach ($tasks as $index => $task): ?>
                                    <?php 
                                        $status = $task['status'] ?? 'pending'; 
                                        $taskTitle = htmlspecialchars($task['title'] ?? '', ENT_QUOTES, 'UTF-8');
                                        $taskDesc = htmlspecialchars($task['description'] ?? '', ENT_QUOTES, 'UTF-8');
                                        $studentName = htmlspecialchars($task['student_name'] ?? 'طالب غير محدد', ENT_QUOTES, 'UTF-8');
                                        $dueDate = htmlspecialchars($task['due_date'] ?? '-', ENT_QUOTES, 'UTF-8');
                                    ?>
                                    <tr>
                                        <td class="fw-bold text-muted"><?= $index + 1 ?></td>
                                        <td class="text-start">
                                            <div class="fw-bold text-dark"><?= $taskTitle ?></div>
                                            <small class="text-muted d-block text-truncate" style="max-width: 250px;">
                                                <?= $taskDesc ?>
                                            </small>
                                        </td>
                                        <td class="text-start fw-bold text-success">
                                            <?= $studentName ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border">
                                                <?= $dueDate ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($status == 'completed' || $status == 'مكتملة'): ?>
                                                <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">مكتملة</span>
                                            <?php elseif ($status == 'in_progress' || $status == 'قيد التنفيذ'): ?>
                                                <span class="badge bg-info-subtle text-info px-3 py-2 rounded-pill">قيد التنفيذ</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning-subtle text-warning px-3 py-2 rounded-pill">قيد الانتظار</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-2" 
                                                    data-title="<?= $taskTitle ?>"
                                                    data-desc="<?= $taskDesc ?>"
                                                    data-student="<?= $studentName ?>"
                                                    data-duedate="<?= $dueDate ?>"
                                                    onclick="handleViewClick(this)">
                                                <i class="fas fa-eye"></i> عرض
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="py-5">
                                        <div class="text-center my-4">
                                            <i class="fas fa-clipboard-list fa-3x text-muted mb-3 opacity-50"></i>
                                            <p class="text-muted fs-6 mb-0">لا توجد مهام ميدانية مُسندة حالياً.</p>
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

<!-- Modal إضافة مهمة جديدة مع قائمة الطلاب -->
<div class="modal fade" id="addTaskModal" tabindex="-1" aria-labelledby="addTaskModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-success text-white rounded-top-4">
                <h5 class="modal-title fw-bold" id="addTaskModalLabel"><i class="fas fa-plus-circle ms-2"></i>إسناد مهمة جديدة</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= url('institution/store-task') ?>" method="POST">
                <div class="modal-body p-4">
                    <div class="mb-3 text-start">
                        <label class="form-label fw-bold">اختر الطالب المتدرب <span class="text-danger">*</span></label>
                        <select name="student_id" class="form-select rounded-3" required>
                            <option value="">-- اختر الطالب --</option>
                            <?php if (!empty($students) && is_array($students)): ?>
                                <?php foreach ($students as $st): ?>
                                    <?php 
                                        $valId = $st['student_id'] ?? $st['user_id'] ?? '';
                                        $studentName = !empty($st['full_name']) ? $st['full_name'] : 'طالب ' . $valId;
                                        $studentNum = !empty($st['student_number']) ? ' (' . $st['student_number'] . ')' : '';
                                    ?>
                                    <?php if(!empty($valId)): ?>
                                        <option value="<?= $valId ?>">
                                            <?= htmlspecialchars($studentName . $studentNum, ENT_QUOTES, 'UTF-8') ?>
                                        </option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="mb-3 text-start">
                        <label class="form-label fw-bold">عنوان المهمة <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control rounded-3" placeholder="مثال: تحليل متطلبات النظام" required>
                    </div>
                    <div class="mb-3 text-start">
                        <label class="form-label fw-bold">وصف وتفاصيل المهمة</label>
                        <textarea name="description" class="form-control rounded-3" rows="3" placeholder="اكتب تفاصيل واشتراطات المهمة..."></textarea>
                    </div>
                    <div class="mb-3 text-start">
                        <label class="form-label fw-bold">تاريخ التسليم المتوقع <span class="text-danger">*</span></label>
                        <input type="date" name="due_date" class="form-control rounded-3" required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-success rounded-3 px-4">حفظ وإسناد المهمة</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal عرض التفاصيل -->
<div class="modal fade" id="taskDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-light text-dark border-bottom">
                <h5 class="modal-title fw-bold" id="viewTaskTitle">تفاصيل المهمة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-start">
                <p class="text-muted mb-2">المتدرب: <strong id="viewTaskStudent" class="text-dark"></strong></p>
                <p class="text-muted mb-3">تاريخ التسليم: <strong id="viewTaskDueDate" class="text-dark"></strong></p>
                <hr>
                <h6 class="fw-bold mb-2">الوصف:</h6>
                <div class="p-3 bg-light rounded-3 text-secondary" id="viewTaskDesc"></div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary rounded-3 px-4" data-bs-dismiss="modal">إغلاق</button>
            </div>
        </div>
    </div>
</div>

<script>
    function handleViewClick(btnElement) {
        var title = btnElement.getAttribute('data-title');
        var desc = btnElement.getAttribute('data-desc');
        var student = btnElement.getAttribute('data-student');
        var dueDate = btnElement.getAttribute('data-duedate');

        document.getElementById('viewTaskTitle').textContent = title;
        document.getElementById('viewTaskStudent').textContent = student;
        document.getElementById('viewTaskDueDate').textContent = dueDate;
        document.getElementById('viewTaskDesc').textContent = desc || 'لا يوجد وصف تفصيلي.';

        var modalElement = document.getElementById('taskDetailsModal');
        if (modalElement) {
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                var modal = bootstrap.Modal.getOrCreateInstance(modalElement);
                modal.show();
            } else {
                modalElement.classList.add('show');
                modalElement.style.display = 'block';
            }
        }
    }
</script>

<?php 
$footerPath = __DIR__ . '/../layouts/footer.php';
if (file_exists($footerPath)) include_once $footerPath;
?>