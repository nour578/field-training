<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<style>
    .dashboard-wrapper { display: flex; min-height: calc(100vh - 80px); }
    .main-content { flex: 1; padding: 2rem; background-color: #f4f6f9; }
</style>

<div class="dashboard-wrapper">
    <?php $currentPage = 'semesters'; require_once __DIR__ . '/sidebar.php'; ?>

    <main class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h4 class="fw-bold text-dark mb-1"><i class="fa-solid fa-calendar-days me-2 text-danger"></i>إدارة الفصول الدراسية</h4>
                <p class="text-muted small mb-0">تحديد الفصل الدراسي النشط وتعديل مواعيد التسجيل والتدريب الميداني.</p>
            </div>
            <button class="btn text-white rounded-3 px-4" data-bs-toggle="modal" data-bs-target="#addSemesterModal" style="background-color: #800020;">
                <i class="fa-solid fa-calendar-plus me-1"></i> إضافة فصل جديد
            </button>
        </div>

        <!-- إشعارات النظام -->
        <?php if (isset($_SESSION['flash_success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i><?= $_SESSION['flash_success'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['flash_success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['flash_error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fa-solid fa-circle-exclamation me-2"></i><?= $_SESSION['flash_error'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['flash_error']); ?>
        <?php endif; ?>

        <!-- شريط البحث والاستعلام -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 p-3">
            <div class="row g-2">
                <div class="col-md-9">
                    <input type="text" id="semesterSearchInput" class="form-control" placeholder="ابحث باسم الفصل أو العام الدراسي (مثال: الفصل الثاني 2025/2026)...">
                </div>
                <div class="col-md-3">
                    <button type="button" onclick="filterSemesters()" class="btn w-100 text-white fw-bold" style="background-color: #800020;">
                        <i class="fa-solid fa-magnifying-glass me-1"></i> استعلام وبحث
                    </button>
                </div>
            </div>
        </div>

        <!-- عرض الفصول الدراسية -->
        <div class="row g-3" id="semestersContainer">
            <?php if (empty($semesters)): ?>
                <div class="col-12 text-center text-muted py-5">لا توجد فصول دراسية مسجلة حالياً.</div>
            <?php else: ?>
                <?php foreach ($semesters as $sem): ?>
                    <div class="col-md-6 semester-card-item" data-text="<?= htmlspecialchars($sem['semester_name'] . ' ' . $sem['academic_year']) ?>">
                        <div class="card border-0 shadow-sm rounded-4 p-4 border-start border-4 <?= ($sem['is_current'] ?? 0) ? 'border-success' : 'border-secondary opacity-75' ?>">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h5 class="fw-bold mb-0"><?= htmlspecialchars($sem['semester_name']) ?> (<?= htmlspecialchars($sem['academic_year']) ?>)</h5>
                                <?php if ($sem['is_current'] ?? 0): ?>
                                    <span class="badge bg-success px-3 py-2">الفصل الحالي (نشط)</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary px-3 py-2">غير نشط</span>
                                <?php endif; ?>
                            </div>
                            <p class="text-muted small mb-3">
                                <i class="fa-solid fa-clock me-1"></i> بداية الفصل: <strong><?= $sem['start_date'] ?></strong> | نهاية الفصل: <strong><?= $sem['end_date'] ?></strong>
                            </p>
                            <hr class="my-2">
                            <div class="d-flex gap-2 justify-content-end mt-3">
                                <button class="btn btn-sm btn-outline-primary px-3 edit-sem-btn"
                                        data-id="<?= $sem['semester_id'] ?? $sem['id'] ?>"
                                        data-name="<?= htmlspecialchars($sem['semester_name']) ?>"
                                        data-year="<?= htmlspecialchars($sem['academic_year']) ?>"
                                        data-start="<?= $sem['start_date'] ?>"
                                        data-end="<?= $sem['end_date'] ?>"
                                        data-current="<?= $sem['is_current'] ?? 0 ?>">
                                    <i class="fa-solid fa-pen-to-square me-1"></i> تعديل المواعيد
                                </button>
                                <button class="btn btn-sm btn-outline-danger px-3 delete-sem-btn"
                                        data-id="<?= $sem['semester_id'] ?? $sem['id'] ?>"
                                        data-name="<?= htmlspecialchars($sem['semester_name'] . ' ' . $sem['academic_year']) ?>">
                                    <i class="fa-solid fa-trash me-1"></i> حذف
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>
</div>

<!-- 1. مودال إضافة فصل دراسي جديد -->
<div class="modal fade" id="addSemesterModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="http://localhost/field-training-system/public/admin/semesters/create" method="POST" class="modal-content rounded-4 border-0">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-calendar-plus me-2 text-warning"></i>إضافة فصل دراسي جديد</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold">اسم الفصل الدراسي</label>
                    <select name="semester_name" class="form-select" required>
                        <option value="الفصل الأول">الفصل الأول</option>
                        <option value="الفصل الثاني">الفصل الثاني</option>
                        <option value="الفصل الصيفي">الفصل الصيفي</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">العام الدراسي</label>
                    <input type="text" name="academic_year" class="form-control" placeholder="مثال: 2025/2026" required>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">تاريخ البداية</label>
                        <input type="date" name="start_date" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">تاريخ النهاية</label>
                        <input type="date" name="end_date" class="form-control" required>
                    </div>
                </div>
                <div class="form-check form-switch mt-3">
                    <input class="form-check-input" type="checkbox" name="is_current" value="1" id="add_is_current">
                    <label class="form-check-label fw-semibold" for="add_is_current">تعيين كـ فصل دراسي حالي (نشط)</label>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="submit" class="btn text-white" style="background-color: #800020;">حفظ الفصل</button>
            </div>
        </form>
    </div>
</div>

<!-- 2. مودال تعديل مواعيد الفصل الدراسي -->
<div class="modal fade" id="editSemesterModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="http://localhost/field-training-system/public/admin/semesters/update" method="POST" class="modal-content rounded-4 border-0">
            <input type="hidden" name="semester_id" id="edit_sem_id">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-pen-to-square me-2"></i>تعديل مواعيد الفصل الدراسي</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold">اسم الفصل الدراسي</label>
                    <select name="semester_name" id="edit_sem_name" class="form-select" required>
                        <option value="الفصل الأول">الفصل الأول</option>
                        <option value="الفصل الثاني">الفصل الثاني</option>
                        <option value="الفصل الصيفي">الفصل الصيفي</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">العام الدراسي</label>
                    <input type="text" name="academic_year" id="edit_sem_year" class="form-control" required>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">تاريخ البداية</label>
                        <input type="date" name="start_date" id="edit_sem_start" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">تاريخ النهاية</label>
                        <input type="date" name="end_date" id="edit_sem_end" class="form-control" required>
                    </div>
                </div>
                <div class="form-check form-switch mt-3">
                    <input class="form-check-input" type="checkbox" name="is_current" value="1" id="edit_is_current">
                    <label class="form-check-label fw-semibold" for="edit_is_current">تعيين كـ فصل دراسي حالي (نشط)</label>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
            </div>
        </form>
    </div>
</div>

<!-- 3. مودال حذف فصل دراسي -->
<div class="modal fade" id="deleteSemesterModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="http://localhost/field-training-system/public/admin/semesters/delete" method="POST" class="modal-content rounded-4 border-0">
            <input type="hidden" name="semester_id" id="delete_sem_id">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-trash me-2"></i>حذف الفصل الدراسي</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <p class="fs-5 mb-1">هل أنتِ متأكدة من حذف هذا الفصل الدراسي؟</p>
                <strong id="delete_sem_name" class="text-danger fs-6"></strong>
            </div>
            <div class="modal-footer bg-light justify-content-center">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">إلغاء</button>
                <button type="submit" class="btn btn-danger px-4">تأكيد الحذف</button>
            </div>
        </form>
    </div>
</div>

<script>
// بحث واستعلام عن الفصول
function filterSemesters() {
    let query = document.getElementById('semesterSearchInput').value.toLowerCase().trim();
    document.querySelectorAll('.semester-card-item').forEach(card => {
        let text = card.getAttribute('data-text').toLowerCase();
        card.style.display = text.includes(query) ? 'block' : 'none';
    });
}
document.getElementById('semesterSearchInput').addEventListener('keyup', filterSemesters);

// ربط قيم التعديل والحذف بالـ Modals
document.addEventListener('DOMContentLoaded', function () {
    // زر التعديل
    document.querySelectorAll('.edit-sem-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('edit_sem_id').value = this.dataset.id;
            document.getElementById('edit_sem_name').value = this.dataset.name;
            document.getElementById('edit_sem_year').value = this.dataset.year;
            document.getElementById('edit_sem_start').value = this.dataset.start;
            document.getElementById('edit_sem_end').value = this.dataset.end;
            document.getElementById('edit_is_current').checked = (this.dataset.current == '1');

            new bootstrap.Modal(document.getElementById('editSemesterModal')).show();
        });
    });

    // زر الحذف
    document.querySelectorAll('.delete-sem-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('delete_sem_id').value = this.dataset.id;
            document.getElementById('delete_sem_name').textContent = this.dataset.name;

            new bootstrap.Modal(document.getElementById('deleteSemesterModal')).show();
        });
    });
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>