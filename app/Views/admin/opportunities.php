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
        $currentPage = 'opportunities';
        require_once __DIR__ . '/sidebar.php'; 
    ?>

    <!-- المحتوى الرئيسي -->
    <main class="main-content">

        <!-- ترويسة الصفحة -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <span class="badge bg-opacity-10 text-dark mb-1 px-3 py-1 fw-bold" style="background-color: rgba(128, 0, 32, 0.1); color: var(--primary-color) !important;">
                    <i class="fa-solid fa-briefcase me-1"></i> سوق التدريب
                </span>
                <h3 class="fw-bold text-dark mb-0">إدارة الفرص التدريبية</h3>
            </div>
            <!-- زر إضافة فرصة جديدة -->
            <button type="button" class="btn btn-maroon rounded-pill px-4 py-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#addOpportunityModal">
                <i class="fa-solid fa-plus me-1"></i> إضافة فرصة تدريبية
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

        <!-- جدول عرض الفرص التدريبية -->
        <div class="card p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-secondary small text-uppercase">
                        <tr>
                            <th>#</th>
                            <th>عنوان الفرصة</th>
                            <th>المؤسسة الشريكة</th>
                            <th>التخصص المطلوب</th>
                            <th>العدد المطلُوب</th>
                            <th>الحالة</th>
                            <th class="text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($opportunities)): ?>
                            <?php foreach ($opportunities as $index => $opp): ?>
                                <?php 
                                    $oppId = $opp['opportunity_id'] ?? 0;
                                    $compName = $opp['company_name'] ?? 'غير مرتبطة';
                                    $spec = $opp['specialization'] ?? 'عام';
                                    $slots = $opp['slots'] ?? 1;
                                    $status = $opp['status'] ?? 'open';
                                ?>
                                <tr>
                                    <td class="fw-bold text-muted"><?= $index + 1 ?></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($opp['title'] ?? '') ?></div>
                                    </td>
                                    <td><span class="text-muted"><i class="fa-solid fa-building me-1 text-secondary"></i><?= htmlspecialchars($compName) ?></span></td>
                                    <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($spec) ?></span></td>
                                    <td class="fw-semibold"><?= htmlspecialchars($slots) ?> طلاب</td>
                                    <td>
                                        <?php if ($status === 'open'): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success px-2 py-1">متاحة للتقديم</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary px-2 py-1">مغلقة</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            <!-- زر تعديل -->
                                            <button type="button" class="btn btn-sm btn-outline-primary rounded-3 px-2 py-1" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#editOpportunityModal<?= $oppId ?>">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </button>

                                            <!-- زر حذف -->
                                            <form action="http://localhost/field-training-system/public/admin/deleteOpportunity" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذه الفرصة التدريبية؟');" class="d-inline">
                                                <input type="hidden" name="opportunity_id" value="<?= $oppId ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-3 px-2 py-1">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Modal تعديل الفرصة -->
                                <div class="modal fade" id="editOpportunityModal<?= $oppId ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 rounded-4 shadow">
                                            <div class="modal-header border-0 pb-0">
                                                <h5 class="fw-bold text-dark"><i class="fa-solid fa-pen-to-square me-2" style="color: var(--primary-color);"></i>تعديل الفرصة التدريبية</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form action="http://localhost/field-training-system/public/admin/updateOpportunity" method="POST">
                                                <div class="modal-body py-4 text-start">
                                                    <input type="hidden" name="opportunity_id" value="<?= $oppId ?>">
                                                    
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold small">عنوان الفرصة التدريبية</label>
                                                        <input type="text" name="title" class="form-control rounded-3" value="<?= htmlspecialchars($opp['title'] ?? '') ?>" required>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold small">المؤسسة الشريكة</label>
                                                        <select name="company_id" class="form-select rounded-3">
                                                            <option value="">اختر المؤسسة المستضيفة</option>
                                                            <?php if (!empty($companies)): ?>
                                                                <?php foreach ($companies as $comp): ?>
                                                                    <?php $compId = $comp['company_id'] ?? $comp['id'] ?? 0; ?>
                                                                    <option value="<?= $compId ?>" <?= (($opp['company_id'] ?? '') == $compId) ? 'selected' : '' ?>>
                                                                        <?= htmlspecialchars($comp['company_name'] ?? '') ?>
                                                                    </option>
                                                                <?php endforeach; ?>
                                                            <?php endif; ?>
                                                        </select>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold small">التخصص المطلوب</label>
                                                        <input type="text" name="specialization" class="form-control rounded-3" value="<?= htmlspecialchars($spec) ?>">
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold small">عدد المقاعد المتاحة</label>
                                                        <input type="number" name="slots" class="form-control rounded-3" value="<?= htmlspecialchars($slots) ?>" min="1">
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold small">حالة الفرصة</label>
                                                        <select name="status" class="form-select rounded-3">
                                                            <option value="open" <?= ($status === 'open') ? 'selected' : '' ?>>متاحة للتقديم (open)</option>
                                                            <option value="closed" <?= ($status === 'closed') ? 'selected' : '' ?>>مغلقة (closed)</option>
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
                                <td colspan="7" class="text-center py-4 text-muted">لا توجد أي فرص تدريبية مضافة حتى الآن.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</div>

<!-- Modal إضافة فرصة تدريبية جديدة -->
<div class="modal fade" id="addOpportunityModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-bold text-dark"><i class="fa-solid fa-briefcase me-2" style="color: var(--primary-color);"></i>إضافة فرصة تدريبية جديدة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="http://localhost/field-training-system/public/admin/createOpportunity" method="POST">
                <div class="modal-body py-4 text-start">
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">عنوان الفرصة <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control rounded-3" placeholder="مثال: متدرب تطوير واجهات أمامية (Frontend)" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">المؤسسة المستضيفة <span class="text-danger">*</span></label>
                        <select name="company_id" class="form-select rounded-3" required>
                            <option value="">اختر المؤسسة الشريكة</option>
                            <?php if (!empty($companies)): ?>
                                <?php foreach ($companies as $comp): ?>
                                    <?php $compId = $comp['company_id'] ?? $comp['id'] ?? 0; ?>
                                    <option value="<?= $compId ?>">
                                        <?= htmlspecialchars($comp['company_name'] ?? '') ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">التخصص أو المجال المطلوب</label>
                        <input type="text" name="specialization" class="form-control rounded-3" placeholder="مثال: تقنية معلومات / هندسة برمجيات">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">عدد الشواغر (المقاعد)</label>
                        <input type="number" name="slots" class="form-control rounded-3" value="1" min="1">
                    </div>

                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-maroon rounded-pill px-4">نشر الفرصة التدريبية</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>