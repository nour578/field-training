<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<style>
    :root {
        --primary-color: #800020;
        --primary-hover: #600018;
        --accent-gold: #d4af37;
        --bg-light: #f4f6f9;
    }

    body { background-color: var(--bg-light); }

    .dashboard-wrapper { display: flex; min-height: calc(100vh - 80px); }

    .main-content { flex: 1; padding: 2rem; overflow-y: auto; }

    .card {
        border-radius: 1rem;
        border: none;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.04);
    }

    /* تخصيص زر العنابي المخصص */
    .btn-maroon {
        background-color: var(--primary-color);
        color: #fff;
        border: none;
        transition: background-color 0.2s ease;
    }

    .btn-maroon:hover {
        background-color: var(--primary-hover);
        color: #fff;
    }

    .btn-outline-maroon {
        color: var(--primary-color);
        border-color: var(--primary-color);
        transition: all 0.2s ease;
    }

    .btn-outline-maroon:hover {
        background-color: var(--primary-color);
        color: #fff;
    }
</style>

<div class="dashboard-wrapper">

    <!-- القائمة الجانبية -->
    <?php 
        $currentPage = 'companies';
        require_once __DIR__ . '/sidebar.php'; 
    ?>

    <!-- المحتوى الرئيسي -->
    <main class="main-content">

        <!-- ترويسة الصفحة -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <span class="badge bg-opacity-10 text-dark mb-1 px-3 py-1 fw-bold" style="background-color: rgba(128, 0, 32, 0.1); color: var(--primary-color) !important;">
                    <i class="fa-solid fa-building me-1"></i> جهات التدريب
                </span>
                <h3 class="fw-bold text-dark mb-0">إدارة الشركات والمؤسسات الشريكة</h3>
            </div>
            <!-- زر فتح نافذة إضافة شركة جديدة بلون عنابي -->
            <button type="button" class="btn btn-maroon rounded-pill px-4 py-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#addCompanyModal">
                <i class="fa-solid fa-plus me-1"></i> إضافة مؤسسة جديدة
            </button>
        </div>

        <!-- رسائل التنبيه والنجاح/الخطأ -->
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
                <i class="fa-solid fa-triangle-exclamation me-2"></i><?= htmlspecialchars($errorMsg) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- جدول عرض الشركات -->
        <div class="card p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-secondary small text-uppercase">
                        <tr>
                            <th>#</th>
                            <th>اسم المؤسسة / الشركة</th>
                            <th>مجال العمل</th>
                            <th>العنوان</th>
                            <th>رقم الهاتف</th>
                            <th>الحالة</th>
                            <th class="text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($companies)): ?>
                            <?php foreach ($companies as $index => $company): ?>
                                <tr>
                                    <td class="fw-bold text-muted"><?= $index + 1 ?></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($company['company_name'] ?? '') ?></div>
                                    </td>
                                    <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($company['field'] ?? 'غير محدد') ?></span></td>
                                    <td class="text-muted"><?= htmlspecialchars($company['address'] ?? 'غير متوفر') ?></td>
                                    <td dir="ltr" class="text-end text-muted"><?= htmlspecialchars($company['phone'] ?? 'غير متوفر') ?></td>
                                    <td>
                                        <?php if (($company['status'] ?? 'active') === 'active'): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success px-2 py-1">نشطة معتمدة</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary px-2 py-1">موقوفة</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            <!-- زر تعديل -->
                                            <button type="button" class="btn btn-sm btn-outline-primary rounded-3 px-2 py-1" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#editCompanyModal<?= $company['company_id'] ?? $company['id'] ?? 0 ?>">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </button>

                                            <!-- زر حذف -->
                                            <form action="http://localhost/field-training-system/public/admin/deleteCompany" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذه المؤسسة؟');" class="d-inline">
                                                <input type="hidden" name="company_id" value="<?= $company['company_id'] ?? $company['id'] ?? 0 ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-3 px-2 py-1">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Modal تعديل شركة -->
                                <div class="modal fade" id="editCompanyModal<?= $company['company_id'] ?? $company['id'] ?? 0 ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 rounded-4 shadow">
                                            <div class="modal-header border-0 pb-0">
                                                <h5 class="fw-bold text-dark"><i class="fa-solid fa-pen-to-square me-2" style="color: var(--primary-color);"></i>تعديل بيانات المؤسسة</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form action="http://localhost/field-training-system/public/admin/updateCompany" method="POST">
                                                <div class="modal-body py-4">
                                                    <input type="hidden" name="company_id" value="<?= $company['company_id'] ?? $company['id'] ?? 0 ?>">
                                                    
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold small">اسم المؤسسة / الشركة</label>
                                                        <input type="text" name="company_name" class="form-control rounded-3" value="<?= htmlspecialchars($company['company_name'] ?? '') ?>" required>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold small">مجال العمل</label>
                                                        <input type="text" name="field" class="form-control rounded-3" value="<?= htmlspecialchars($company['field'] ?? '') ?>">
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold small">العنوان</label>
                                                        <input type="text" name="address" class="form-control rounded-3" value="<?= htmlspecialchars($company['address'] ?? '') ?>">
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold small">رقم الهاتف</label>
                                                        <input type="text" name="phone" class="form-control rounded-3" value="<?= htmlspecialchars($company['phone'] ?? '') ?>">
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold small">حالة المؤسسة</label>
                                                        <select name="status" class="form-select rounded-3">
                                                            <option value="active" <?= (($company['status'] ?? '') === 'active') ? 'selected' : '' ?>>نشطة ومكتملة الاعتماد</option>
                                                            <option value="inactive" <?= (($company['status'] ?? '') === 'inactive') ? 'selected' : '' ?>>موقوفة</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-0 pt-0">
                                                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">إلغاء</button>
                                                    <button type="submit" class="btn btn-maroon rounded-pill px-4">حفظ التعديلات</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">لا توجد أي مؤسسات أو شركات مسجلة حتى الآن.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</div>

<!-- Modal إضافة مؤسسة جديدة -->
<div class="modal fade" id="addCompanyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-bold text-dark"><i class="fa-solid fa-building-circle-check me-2" style="color: var(--primary-color);"></i>إضافة جهة تدريب جديدة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="http://localhost/field-training-system/public/admin/createCompany" method="POST">
                <div class="modal-body py-4">
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">اسم المؤسسة / الشركة <span class="text-danger">*</span></label>
                        <input type="text" name="company_name" class="form-control rounded-3" placeholder="أدخل اسم الشركة" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">مجال العمل</label>
                        <input type="text" name="field" class="form-control rounded-3" placeholder="مثال: تطوير برمجيات، تكنولوجيا معلومات، محاسبة...">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">العنوان</label>
                        <input type="text" name="address" class="form-control rounded-3" placeholder="المدينة، الشارع...">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">رقم الهاتف</label>
                        <input type="text" name="phone" class="form-control rounded-3" placeholder="رقم التواصل">
                    </div>

                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-maroon rounded-pill px-4">إضافة واعتماد المؤسسة</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>