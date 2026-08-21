<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$supervisorName = $_SESSION['supervisor_name'] ?? $_SESSION['user_name'] ?? $_SESSION['name'] ?? 'المشرف الأكاديمي';
$evaluationsList = $evaluations ?? [];
$completedEvaluationsCount = $completedEvaluationsCount ?? 0;

if (!function_exists('url')) {
    function url($path) {
        return '/field-training-system/public' . (str_starts_with($path, '/') ? $path : '/' . $path);
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقييمات الطلاب - المشرف الأكاديمي</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --aqsa-green: #0a6b3d;
            --aqsa-green-light: #e8f5e9;
            --bg-color: #f4f6f9;
        }
        body { background-color: var(--bg-color); font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; overflow-x: hidden; }
        .dashboard-container { display: flex; min-height: 100vh; width: 100%; }
        .main-content { flex-grow: 1; padding: 30px; min-width: 0; }
        .card-custom { border: none; border-radius: 14px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); background: #ffffff; overflow: hidden; }
        .table > :not(caption) > * > * { padding: 1rem 0.8rem; }
        .avatar-circle { width: 40px; height: 40px; border-radius: 50%; background-color: var(--aqsa-green-light); display: flex; align-items: center; justify-content: center; font-weight: bold; color: var(--aqsa-green); }
        .text-aqsa { color: var(--aqsa-green) !important; }
        .btn-aqsa { background-color: var(--aqsa-green); color: #ffffff; }
        .btn-aqsa:hover { background-color: #08532f; color: #ffffff; }
    </style>
</head>
<body>

<div class="dashboard-container">
    <?php include __DIR__ . '/sidebar.php'; ?>

    <main class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1 text-dark">
                    تقييمات التدريب الميداني - د. <span class="text-aqsa"><?= htmlspecialchars($supervisorName) ?></span>
                </h3>
                <p class="text-muted mb-0">عرض تقييمات المؤسسة المرسلة لطلابك، وإدخال تقييمك ثم إرساله للقبول والتسجيل.</p>
            </div>
            <div>
                <span class="badge bg-white text-dark shadow-sm p-2 px-3 rounded-pill border">
                    <i class="fa-regular fa-star text-aqsa me-2"></i>
                    تقييماتك المكتملة: <?= (int) $completedEvaluationsCount ?>
                </span>
            </div>
        </div>

        <?php if (!empty($_SESSION['success_message'])): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($_SESSION['success_message']); unset($_SESSION['success_message']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (!empty($_SESSION['error_message'])): ?>
            <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i><?= htmlspecialchars($_SESSION['error_message']); unset($_SESSION['error_message']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card card-custom mb-4 p-3">
            <form method="GET" action="<?= url('/supervisor/evaluations') ?>" class="row g-3 align-items-center">
                <div class="col-12 col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                        <input type="text" name="search" class="form-control bg-light border-0" placeholder="ابحث باسم الطالب أو الرقم الجامعي..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <select name="status" class="form-select bg-light border-0">
                        <option value="">جميع الحالات</option>
                        <option value="evaluated" <?= ($_GET['status'] ?? '') === 'evaluated' ? 'selected' : '' ?>>تم تقييم المشرف</option>
                        <option value="pending" <?= ($_GET['status'] ?? '') === 'pending' ? 'selected' : '' ?>>بانتظار تقييم المشرف</option>
                        <option value="from_institution" <?= ($_GET['status'] ?? '') === 'from_institution' ? 'selected' : '' ?>>وصل تقييم من المؤسسة</option>
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <button type="submit" class="btn btn-aqsa w-100 rounded-pill fw-semibold">بحث وتصفية</button>
                </div>
            </form>
        </div>

        <div class="card card-custom mb-4">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">الطالب</th>
                                <th>الرقم الجامعي</th>
                                <th>جهة التدريب</th>
                                <th>درجة المشرف</th>
                                <th>تقييم المؤسسة</th>
                                <th>الحالة</th>
                                <th class="text-center">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($evaluationsList)): ?>
                                <?php foreach ($evaluationsList as $eval):
                                    $status = $eval['status'] ?? 'pending';
                                    $supWf = $eval['supervisor_workflow_status'] ?? 'draft';
                                    $sentToAdmission = ($supWf === 'sent_to_admission');
                                    $hasCompany = isset($eval['company_score']) && $eval['company_score'] !== null && $eval['company_score'] !== '';
                                    $hasSupervisor = isset($eval['supervisor_score']) && $eval['supervisor_score'] !== null && $eval['supervisor_score'] !== '';
                                ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="avatar-circle">
                                                <?= mb_substr($eval['student_name'] ?? 'ط', 0, 1, 'UTF-8') ?>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-bold text-dark"><?= htmlspecialchars($eval['student_name'] ?? '') ?></h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="fw-medium text-secondary"><?= htmlspecialchars($eval['academic_id'] ?? '-') ?></td>
                                    <td><span class="badge bg-light text-dark border px-2 py-1"><?= htmlspecialchars($eval['company_name'] ?? 'غير محدد') ?></span></td>
                                    <td>
                                        <?php if ($hasSupervisor): ?>
                                            <span class="fw-bold text-aqsa fs-6"><?= htmlspecialchars((string) $eval['supervisor_score']) ?> / 100</span>
                                            <?php if ($sentToAdmission): ?>
                                                <div class="small text-success mt-1">أُرسل للقبول</div>
                                            <?php else: ?>
                                                <div class="small text-muted mt-1">مسودة</div>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-muted small">لم تُحدد بعد</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($hasCompany): ?>
                                            <span class="fw-bold text-dark fs-6"><?= htmlspecialchars((string) $eval['company_score']) ?> / 100</span>
                                            <div class="small text-success mt-1">واصل من المؤسسة</div>
                                        <?php else: ?>
                                            <span class="text-muted small">لم يُرسل بعد</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($sentToAdmission): ?>
                                            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-semibold">لدى القبول والتسجيل</span>
                                        <?php elseif ($status === 'evaluated'): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill fw-semibold">تم التقييم</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill fw-semibold">بانتظار التقييم</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex flex-wrap gap-2 justify-content-center">
                                            <button type="button" class="btn btn-sm btn-aqsa rounded-pill px-3"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#evaluationModal"
                                                    data-student-id="<?= (int) ($eval['student_id'] ?? 0) ?>"
                                                    data-student-name="<?= htmlspecialchars($eval['student_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                                    data-score="<?= htmlspecialchars((string) ($eval['supervisor_score'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                                                    data-comments="<?= htmlspecialchars((string) ($eval['supervisor_comments'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                                                    data-status="<?= htmlspecialchars($status) ?>">
                                                <i class="fa-regular <?= ($status === 'evaluated') ? 'fa-pen-to-square' : 'fa-plus' ?> me-1"></i>
                                                <?= ($status === 'evaluated') ? 'تعديل' : 'إدخال التقييم' ?>
                                            </button>

                                            <?php if ($hasSupervisor && !$sentToAdmission): ?>
                                                <form method="POST" action="<?= url('/supervisor/evaluations/send-to-admission') ?>" class="d-inline"
                                                      onsubmit="return confirm('إرسال تقييم هذا الطالب للقبول والتسجيل؟');">
                                                    <input type="hidden" name="evaluation_id" value="<?= (int) ($eval['supervisor_evaluation_id'] ?? 0) ?>">
                                                    <input type="hidden" name="student_id" value="<?= (int) ($eval['student_id'] ?? 0) ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                                        <i class="fa-solid fa-paper-plane me-1"></i> إرسال للقبول والتسجيل
                                                    </button>
                                                </form>
                                            <?php elseif ($sentToAdmission): ?>
                                                <span class="text-muted small align-self-center">تم الإرسال</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="fa-regular fa-star-half-stroke fs-2 d-block mb-2 text-secondary"></i>
                                        لا توجد سجلات تقييم لطلابك المعيّنين حالياً.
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

<div class="modal fade" id="evaluationModal" tabindex="-1" aria-labelledby="evaluationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form action="<?= url('/supervisor/evaluations/save') ?>" method="POST">
                <div class="modal-header bg-light border-0">
                    <h5 class="modal-title fw-bold text-dark" id="evaluationModalLabel">
                        <i class="fa-solid fa-star text-aqsa me-2"></i> <span id="modalTitleText">إدخال تقييم الطالب</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="student_id" id="modalStudentId">
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-muted">اسم الطالب:</label>
                        <input type="text" id="modalStudentName" class="form-control bg-light border-0 fw-bold" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="modalScore" class="form-label fw-semibold">درجة المشرف الأكاديمي (من 100):</label>
                        <input type="number" name="total_score" id="modalScore" class="form-control" min="0" max="100" step="0.5" required placeholder="أدخل الدرجة هنا...">
                    </div>
                    <div class="mb-3">
                        <label for="modalComments" class="form-label fw-semibold">ملاحظات وتقييم أداء الطالب:</label>
                        <textarea name="comments" id="modalComments" rows="3" class="form-control" placeholder="اكتب ملاحظاتك هنا..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light p-3">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-aqsa rounded-pill px-4">حفظ التقييم</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const evaluationModal = document.getElementById('evaluationModal');
    evaluationModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const studentId = button.getAttribute('data-student-id');
        const studentName = button.getAttribute('data-student-name');
        const score = button.getAttribute('data-score');
        const comments = button.getAttribute('data-comments') || '';
        const status = button.getAttribute('data-status');

        document.getElementById('modalStudentId').value = studentId;
        document.getElementById('modalStudentName').value = studentName;
        document.getElementById('modalScore').value = (score !== 'null' && score !== '') ? score : '';
        document.getElementById('modalComments').value = comments;

        const titleText = document.getElementById('modalTitleText');
        titleText.textContent = (status === 'evaluated' ? 'تعديل تقييم الطالب: ' : 'إدخال تقييم الطالب: ') + studentName;
    });
});
</script>
</body>
</html>
