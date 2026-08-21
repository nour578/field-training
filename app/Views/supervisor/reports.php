<?php
$supervisorName = $_SESSION['supervisor_name'] ?? $_SESSION['user_name'] ?? 'المشرف الأكاديمي';
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$baseUrl = $protocol . "://" . $_SERVER['HTTP_HOST'] . "/field-training-system/public/";
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>متابعة التقارير - المشرف الأكاديمي</title>
    <!-- Bootstrap 5 RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --aqsa-green: #0a6b3d;
            --aqsa-green-light: #e8f5e9;
            --bg-color: #f4f6f9;
        }

        body { 
            background-color: var(--bg-color); 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            overflow-x: hidden;
        }

        .dashboard-container { 
            display: flex; 
            min-height: 100vh; 
            width: 100%;
        }

        .main-content { 
            flex-grow: 1; 
            padding: 30px; 
            min-width: 0; 
        }

        .card-custom {
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            background: #ffffff;
            overflow: hidden;
        }

        .table > :not(caption) > * > * {
            padding: 1rem 0.8rem;
        }

        .avatar-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--aqsa-green-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: var(--aqsa-green);
        }

        .text-aqsa {
            color: var(--aqsa-green) !important;
        }

        .btn-aqsa {
            background-color: var(--aqsa-green);
            color: #ffffff;
        }

        .btn-aqsa:hover {
            background-color: #08532f;
            color: #ffffff;
        }
    </style>
</head>
<body>

<div class="dashboard-container">
    
    <?php 
    if (file_exists(__DIR__ . '/sidebar.php')) {
        include __DIR__ . '/sidebar.php'; 
    }
    ?>

    <main class="main-content">
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success shadow-sm mb-4 alert-dismissible fade show" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i> <?= htmlspecialchars($_SESSION['success']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger shadow-sm mb-4 alert-dismissible fade show" role="alert">
                <i class="fa-solid fa-circle-exclamation me-2"></i> <?= htmlspecialchars($_SESSION['error']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1 text-dark">
                    تقارير التدريب الميداني - د. <span class="text-aqsa"><?= htmlspecialchars($supervisorName) ?></span>
                </h3>
                <p class="text-muted mb-0">تدقيق ومراجعة التقارير الأسبوعية المقدمة من الطلاب.</p>
            </div>
            <div>
                <span class="badge bg-white text-dark shadow-sm p-2 px-3 rounded-pill border">
                    <i class="fa-regular fa-file-lines text-aqsa me-2"></i>
                    تقارير بانتظار المراجعة: <?= $pendingReportsCount ?? 0 ?>
                </span>
            </div>
        </div>

        <div class="card card-custom mb-4 p-3">
            <form method="GET" action="" class="row g-3 align-items-center">
                <div class="col-12 col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                        <input type="text" name="search" class="form-control bg-light border-0" placeholder="ابحث باسم الطالب أو رقم الأسبوع..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <select name="status" class="form-select bg-light border-0">
                        <option value="">جميع الحالات</option>
                        <option value="submitted" <?= ($_GET['status'] ?? '') === 'submitted' ? 'selected' : '' ?>>بانتظار التقييم (submitted)</option>
                        <option value="reviewed" <?= ($_GET['status'] ?? '') === 'reviewed' ? 'selected' : '' ?>>تمت المراجعة</option>
                        <option value="approved" <?= ($_GET['status'] ?? '') === 'approved' ? 'selected' : '' ?>>معتمد نهائياً</option>
                        <option value="rejected" <?= ($_GET['status'] ?? '') === 'rejected' ? 'selected' : '' ?>>مرفوض / يتطلب تعديل</option>
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <button type="submit" class="btn btn-aqsa w-100 rounded-pill fw-semibold">تصفية</button>
                </div>
            </form>
        </div>

        <div class="card card-custom mb-4">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">عنوان التقرير</th>
                                <th>الطالب</th>
                                <th>تاريخ التسليم</th>
                                <th>الملف المرفق</th>
                                <th>الحالة</th>
                                <th class="text-center">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($reports)): ?>
                                <?php foreach($reports as $report): 
                                    $filePath = $report['file_path'] ?? '';
                                    $cleanPath = ltrim($filePath, '/');
                                    if (strpos($cleanPath, 'public/') === 0) {
                                        $fullFileUrl = $protocol . "://" . $_SERVER['HTTP_HOST'] . "/field-training-system/" . $cleanPath;
                                    } else {
                                        $fullFileUrl = $baseUrl . $cleanPath;
                                    }
                                    
                                    // تحديد المعرف بدقة سواء كان id أو report_id
                                    $reportId = $report['report_id'] ?? $report['id'] ?? '';
                                ?>
                                <tr>
                                    <td class="ps-4 fw-bold text-dark">
                                        <?= htmlspecialchars($report['title'] ?? 'تقرير التدريب') ?>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="avatar-circle">
                                                <?= mb_substr($report['student_name'] ?? 'ط', 0, 1, 'UTF-8') ?>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-bold text-dark"><?= htmlspecialchars($report['student_name'] ?? 'غير متوفر') ?></h6>
                                                <small class="text-muted"><?= htmlspecialchars($report['academic_id'] ?? $report['student_number'] ?? '') ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-secondary"><?= htmlspecialchars($report['submitted_at'] ?? $report['created_at'] ?? '') ?></td>
                                    <td>
                                        <?php if(!empty($filePath)): ?>
                                            <a href="<?= htmlspecialchars($fullFileUrl) ?>" target="_blank" class="btn btn-sm btn-outline-success rounded-pill">
                                                <i class="fa-solid fa-file-pdf me-1"></i> تحميل / عرض
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted small">لا يوجد مرفق</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php 
                                        $currentStatus = $report['status'] ?? 'submitted';
                                        if ($currentStatus === 'approved'): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill fw-semibold">
                                                <i class="fa-solid fa-circle-check me-1"></i> معتمد نهائياً
                                            </span>
                                        <?php elseif ($currentStatus === 'reviewed'): ?>
                                            <span class="badge bg-info bg-opacity-10 text-info px-3 py-2 rounded-pill fw-semibold">
                                                <i class="fa-solid fa-eye me-1"></i> تمت المراجعة
                                            </span>
                                        <?php elseif ($currentStatus === 'rejected'): ?>
                                            <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill fw-semibold">مرفوض</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill fw-semibold">بانتظار التقييم</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-aqsa rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#reportModal<?= $reportId ?>">
                                            <i class="fa-regular fa-eye me-1"></i> فحص التقرير
                                        </button>
                                    </td>
                                </tr>

                                <!-- نافذة الفحص المنبثقة -->
                                <div class="modal fade" id="reportModal<?= $reportId ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                                            <form method="POST" action="/field-training-system/public/supervisor/reports/update">
                                                <input type="hidden" name="update_report_status" value="1">
                                                <input type="hidden" name="report_id" value="<?= $reportId ?>">
                                                <input type="hidden" name="id" value="<?= $reportId ?>">

                                                <div class="modal-header bg-light">
                                                    <h5 class="modal-title fw-bold text-dark">
                                                        <i class="fa-solid fa-file-lines text-aqsa me-2"></i> فحص <?= htmlspecialchars($report['title'] ?? 'التقرير') ?>
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body p-4 text-start" dir="rtl">
                                                    <div class="mb-3">
                                                        <label class="text-muted small d-block mb-1">اسم الطالب:</label>
                                                        <h6 class="fw-bold text-dark"><?= htmlspecialchars($report['student_name'] ?? '') ?> (<?= htmlspecialchars($report['academic_id'] ?? $report['student_number'] ?? '') ?>)</h6>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="text-muted small d-block mb-1">تاريخ التسليم:</label>
                                                        <span class="text-secondary"><?= htmlspecialchars($report['submitted_at'] ?? $report['created_at'] ?? '') ?></span>
                                                    </div>
                                                    <div class="mb-4">
                                                        <label class="text-muted small d-block mb-1">ملف التقرير:</label>
                                                        <?php if(!empty($filePath)): ?>
                                                            <a href="<?= htmlspecialchars($fullFileUrl) ?>" target="_blank" class="btn btn-outline-success w-100 rounded-pill">
                                                                <i class="fa-solid fa-file-pdf me-2"></i> فتح الملف في تبويب جديد
                                                            </a>
                                                        <?php else: ?>
                                                            <span class="text-muted">لا يوجد ملف مرفق لهذا التقرير.</span>
                                                        <?php endif; ?>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold text-dark">اختر حالة التقرير:</label>
                                                        <select name="status" class="form-select bg-light border-0">
                                                            <option value="approved" <?= ($currentStatus === 'approved') ? 'selected' : '' ?>>اعتماد نهائي</option>
                                                            <option value="reviewed" <?= ($currentStatus === 'reviewed') ? 'selected' : '' ?>>تمت المراجعة</option>
                                                            <option value="rejected" <?= ($currentStatus === 'rejected') ? 'selected' : '' ?>>مرفوض / يتطلب تعديل</option>
                                                            <option value="submitted" <?= ($currentStatus === 'submitted') ? 'selected' : '' ?>>بانتظار التقييم</option>
                                                        </select>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold text-dark">ملاحظات للمشرف:</label>
                                                        <textarea name="notes" class="form-control bg-light border-0" rows="3" placeholder="اكتب ملاحظاتك للطالب هنا..."><?= htmlspecialchars($report['supervisor_comment'] ?? '') ?></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer bg-light border-0">
                                                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">إغلاق</button>
                                                    <button type="submit" class="btn btn-success rounded-pill px-4">
                                                        <i class="fa-solid fa-check-double me-1"></i> حفظ الحالة
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="fa-regular fa-folder-open fs-2 d-block mb-2 text-secondary"></i>
                                        لا توجد تقارير مسجلة للعرض حالياً.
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>