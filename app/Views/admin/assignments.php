<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<style>
    :root {
        --primary-color: #800020;
        --primary-hover: #600018;
        --bg-light: #f4f6f9;
    }
    body { background-color: var(--bg-light); }
    .dashboard-wrapper { display: flex; min-height: calc(100vh - 80px); }
    .main-content { flex: 1; padding: 2rem; overflow-y: auto; }
    .card { border-radius: 1rem; border: none; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.04); }
    .btn-maroon { background-color: var(--primary-color); color: #fff; border: none; }
    .btn-maroon:hover { background-color: var(--primary-hover); color: #fff; }
</style>

<div class="dashboard-wrapper">
    <?php 
        $currentPage = 'assignments';
        require_once __DIR__ . '/sidebar.php'; 
    ?>

    <main class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <span class="badge bg-opacity-10 text-dark mb-1 px-3 py-1 fw-bold" style="background-color: rgba(128, 0, 32, 0.1); color: var(--primary-color) !important;">
                    <i class="fa-solid fa-users-gear me-1"></i> الإشراف الأكاديمي
                </span>
                <h3 class="fw-bold text-dark mb-0">تعيين المشرف الأكاديمي للطلاب</h3>
            </div>
            <button type="button" class="btn btn-maroon rounded-pill px-4 py-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#assignModal">
                <i class="fa-solid fa-plus me-1"></i> تعيين مشرف أكاديمي لطالب
            </button>
        </div>

        <!-- رسائل التنبيه -->
        <?php $successMsg = \App\Core\Session::getFlash('success'); ?>
        <?php if (!empty($successMsg)): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm mb-4" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i><?= htmlspecialchars($successMsg) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php $errorMsg = \App\Core\Session::getFlash('error'); ?>
        <?php if (!empty($errorMsg)): ?>
            <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm mb-4" role="alert">
                <i class="fa-solid fa-circle-exclamation me-2"></i><?= htmlspecialchars($errorMsg) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- جدول العرض -->
        <div class="card p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-secondary small text-uppercase">
                        <tr>
                            <th>#</th>
                            <th>اسم الطالب</th>
                            <th>جهة التدريب (الشركة)</th>
                            <th>المشرف الأكاديمي المعين</th>
                            <th class="text-center">الإجراء</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($assignments)): ?>
                            <?php foreach ($assignments as $index => $row): ?>
                                <tr>
                                    <td class="fw-bold text-muted"><?= $index + 1 ?></td>
                                    <td><div class="fw-bold text-dark"><?= htmlspecialchars($row['student_name'] ?? '') ?></div></td>
                                    <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($row['company_name'] ?? 'غير محدد') ?></span></td>
                                    <td>
                                        <?php if (!empty($row['supervisor_name'])): ?>
                                            <span class="text-success fw-semibold"><i class="fa-solid fa-user-tie me-1"></i><?= htmlspecialchars($row['supervisor_name']) ?></span>
                                        <?php else: ?>
                                            <span class="text-danger small">لم يتم التعيين بعد</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <form action="<?= rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') ?>/admin/deleteAssignment" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من إلغاء هذا التكليف؟');">
                                            <input type="hidden" name="assignment_id" value="<?= $row['assignment_id'] ?? 0 ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-3 px-3">
                                                إلغاء التكليف
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">لا توجد بيانات توزيع حتى الآن.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<!-- Modal التعيين -->
<div class="modal fade" id="assignModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-users-gear me-2" style="color: var(--primary-color);"></i>تعيين مشرف أكاديمي لطالب</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="<?= rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') ?>/admin/storeAssignment" method="POST">
                <div class="modal-body py-4 text-start">
                    <p class="text-muted small mb-3">اختر الطالب والمشرف الأكاديمي فقط — تُستخرج جهة التدريب تلقائياً من طلب التدريب إن وُجد.</p>
                    
                    <!-- 1. اختيار الطالب -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">اختر الطالب <span class="text-danger">*</span></label>
                        <select name="student_id" class="form-select rounded-3" required>
                            <option value="">اختر الطالب...</option>
                            <?php if (!empty($students)): ?>
                                <?php foreach ($students as $stu): ?>
                                    <?php 
                                        $sId = $stu['student_id'] ?? $stu['id'] ?? $stu['user_id'] ?? 0;
                                    ?>
                                    <option value="<?= $sId ?>"><?= htmlspecialchars($stu['full_name'] ?? $stu['name'] ?? '') ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <!-- 2. اختيار المشرف الأكاديمي -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">اختر المشرف الأكاديمي <span class="text-danger">*</span></label>
                        <select name="supervisor_id" class="form-select rounded-3" required>
                            <option value="">اختر المشرف...</option>
                            <?php if (!empty($supervisors)): ?>
                                <?php foreach ($supervisors as $sup): ?>
                                    <?php 
                                        $supId = $sup['supervisor_id'] ?? $sup['id'] ?? $sup['user_id'] ?? 0;
                                    ?>
                                    <option value="<?= $supId ?>"><?= htmlspecialchars($sup['full_name'] ?? $sup['name'] ?? '') ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-maroon rounded-pill px-4">حفظ التعيين</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>