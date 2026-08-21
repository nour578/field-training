<?php
// تفعيل الأخطاء أثناء التطوير
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (!function_exists('url')) {
    function url($path) {
        return '/field-training-system/public' . $path;
    }
}

$reports = $reports ?? [];

// التقاط رسائل النجاح أو الخطأ من الـ Session
$successMessage = $_SESSION['success'] ?? '';
$errorMessage = $_SESSION['error'] ?? '';
unset($_SESSION['success'], $_SESSION['error']); // مسحها حتى لا تظهر مرة أخرى عند التحديث
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>التقارير الأسبوعية - نظام التدريب الميداني</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root { --burgundy-main: #800020; --burgundy-dark: #580016; --burgundy-soft: #fbf2f4; --bg-color: #f8f9fa; }
        body { background-color: var(--bg-color); font-family: 'Cairo', sans-serif; color: #2c3e50; }
        .dashboard-container { display: flex; min-height: 100vh; }
        .main-content { flex-grow: 1; padding: 30px; }
        .custom-card { background: #ffffff; border-radius: 20px; padding: 25px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04); margin-bottom: 25px; }
        .btn-burgundy { background-color: var(--burgundy-main); color: #ffffff; padding: 10px 25px; border-radius: 10px; font-weight: 700; transition: 0.3s; }
        .btn-burgundy:hover { background-color: var(--burgundy-dark); color: #ffffff; }
        .text-burgundy { color: var(--burgundy-main) !important; }
        .badge-status { padding: 6px 12px; border-radius: 8px; font-size: 0.85rem; font-weight: 600; }
    </style>
</head>
<body>

<div class="dashboard-container">
    <?php if (file_exists(__DIR__ . '/sidebar.php')) include __DIR__ . '/sidebar.php'; ?>

    <main class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-dark mb-1"><i class="fa-solid fa-file-lines text-burgundy me-2"></i> التقارير الأسبوعية</h3>
                <p class="text-muted small mb-0">متابعة حالة اعتماد تقاريرك وتوثيق المهام والصعوبات من قبل المشرف الأكاديمي.</p>
            </div>
            <a href="<?= url('/student/dashboard') ?>" class="btn btn-outline-secondary rounded-pill px-3">العودة للرئيسية</a>
        </div>

        <!-- رسالة النجاح -->
        <?php if (!empty($successMessage)): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm mb-4" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i> <?= $successMessage ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- رسالة الخطأ -->
        <?php if (!empty($errorMessage)): ?>
            <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm mb-4" role="alert">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> <?= $errorMessage ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- نموذج رفع التقرير -->
        <div class="custom-card">
            <h5 class="fw-bold text-burgundy mb-3"><i class="fa-solid fa-cloud-arrow-up me-2"></i> تقديم تقرير أسبوعي جديد</h5>
            <form action="<?= url('/student/reports/store') ?>" method="POST" enctype="multipart/form-data" id="reportForm">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">رقم الأسبوع <span class="text-danger">*</span></label>
                        <select name="week_number" class="form-select" required>
                            <option value="" selected disabled>اختر الأسبوع</option>
                            <?php for ($i = 1; $i <= 12; $i++): ?> <option value="<?= $i ?>">الأسبوع <?= $i ?></option> <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">ملف التقرير (PDF) <span class="text-danger">*</span></label>
                        <input type="file" name="report_file" class="form-control" accept=".pdf" required onchange="validateFile(this)">
                    </div>
                    
                    <!-- حقل المهام المنجزة -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold"><i class="fa-solid fa-list-check text-burgundy me-1"></i> المهام التي أنجزها</label>
                        <textarea name="completed_tasks" class="form-control" rows="3" placeholder="اكتب المهام والأنشطة التي قمت بإنجازها خلال هذا الأسبوع..." required></textarea>
                    </div>

                    <!-- حقل الصعوبات التي واجهته -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold"><i class="fa-solid fa-triangle-exclamation text-burgundy me-1"></i> الصعوبات التي واجهته</label>
                        <textarea name="difficulties" class="form-control" rows="3" placeholder="اكتب أي تحديات أو صعوبات واجهتك أثناء العمل..." required></textarea>
                    </div>
                </div>

                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-burgundy" id="submitBtn">تسليم التقرير</button>
                </div>
            </form>
        </div>

        <!-- جدول التقارير -->
        <div class="custom-card">
            <h5 class="fw-bold text-burgundy mb-3"><i class="fa-solid fa-clock-rotate-left me-2"></i> سجل التقارير الأسبوعية</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>الأسبوع</th>
                            <th>المهام المنجزة</th>
                            <th>الصعوبات</th>
                            <th>التاريخ</th>
                            <th>الحالة</th>
                            <th>الملف</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($reports)): foreach ($reports as $report): ?>
                        <tr>
                            <td class="fw-bold text-burgundy">الأسبوع <?= $report['week_number'] ?></td>
                            <td><small><?= !empty($report['completed_tasks']) ? htmlspecialchars($report['completed_tasks']) : '---' ?></small></td>
                            <td><small><?= !empty($report['difficulties']) ? htmlspecialchars($report['difficulties']) : '---' ?></small></td>
                            <td class="small text-muted"><?= date('Y-m-d', strtotime($report['created_at'] ?? 'now')) ?></td>
                            <td>
                                <?php 
                                $status = $report['status'] ?? 'submitted';
                                if ($status === 'approved'): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success badge-status"><i class="fa-solid fa-check-double me-1"></i> معتمد</span>
                                <?php elseif ($status === 'rejected'): ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger badge-status"><i class="fa-solid fa-xmark me-1"></i> مرفوض</span>
                                <?php elseif ($status === 'reviewed'): ?>
                                    <span class="badge bg-info bg-opacity-10 text-info badge-status"><i class="fa-solid fa-eye me-1"></i> تمت المراجعة</span>
                                <?php else: ?>
                                    <span class="badge bg-warning bg-opacity-10 text-warning badge-status"><i class="fa-solid fa-hourglass-half me-1"></i> قيد المراجعة</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($report['file_path'])): ?>
                                    <a href="<?= url('/' . $report['file_path']) ?>" target="_blank" class="btn btn-sm btn-outline-danger rounded-pill"><i class="fa-solid fa-file-pdf"></i> عرض</a>
                                <?php else: ?>
                                    <span class="text-muted small">---</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; else: ?>
                        <tr><td colspan="6" class="text-center py-4 text-muted">لا توجد تقارير مرفوعة.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<script>
function validateFile(input) {
    if (input.files[0].size > 5 * 1024 * 1024) {
        alert('حجم الملف يجب أن يكون أقل من 5 ميجابايت');
        input.value = '';
    }
}
document.getElementById('reportForm').addEventListener('submit', function() {
    document.getElementById('submitBtn').disabled = true;
    document.getElementById('submitBtn').innerHTML = 'جاري الرفع...';
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>