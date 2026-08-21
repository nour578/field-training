<?php
// 1. تفعيل الأخطاء أثناء التطوير
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 2. دالة مساعدة للروابط
if (!function_exists('url')) {
    function url($path) {
        return '/field-training-system/public' . $path;
    }
}

$attendances = $attendances ?? [];

// حساب الإحصائيات
$totalRecords = count($attendances);
$presentDays  = 0;
$absentDays   = 0;

foreach ($attendances as $row) {
    $status = $row['status'] ?? '';
    if ($status === 'approved' || $status === 'present') {
        $presentDays++;
    } elseif ($status === 'absent') {
        $absentDays++;
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الحضور والغياب - نظام التدريب الميداني</title>
    <!-- Bootstrap 5 RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts (Cairo) -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --burgundy-main: #800020;
            --burgundy-dark: #580016;
            --burgundy-soft: #fbf2f4;
            --bg-color: #f8f9fa;
            --text-dark: #2c3e50;
        }

        body { 
            background-color: var(--bg-color); 
            font-family: 'Cairo', sans-serif;
            margin: 0;
            color: var(--text-dark);
        }

        .dashboard-container { 
            display: flex; 
            min-height: 100vh; 
        }

        .main-content { 
            flex-grow: 1; 
            padding: 30px; 
        }

        .custom-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
            border: 1px solid rgba(128, 0, 32, 0.08);
            margin-bottom: 25px;
        }

        .stat-card {
            border-radius: 16px;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #ffffff;
            border: 1px solid #f0f0f0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--burgundy-main);
            box-shadow: 0 0 0 0.25rem rgba(128, 0, 32, 0.15);
        }

        .btn-burgundy {
            background-color: var(--burgundy-main);
            color: #ffffff;
            padding: 10px 25px;
            border-radius: 10px;
            font-weight: 700;
            transition: all 0.3s ease;
        }

        .btn-burgundy:hover {
            background-color: var(--burgundy-dark);
            color: #ffffff;
            transform: translateY(-2px);
        }

        .text-burgundy { color: var(--burgundy-main) !important; }
        .bg-burgundy-soft { background-color: var(--burgundy-soft) !important; }

        .table thead {
            background-color: var(--burgundy-soft);
            color: var(--burgundy-dark);
        }

        .badge-status {
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="dashboard-container">
    
    <!-- تضمين السايدبار -->
    <?php 
    if (file_exists(__DIR__ . '/sidebar.php')) {
        include __DIR__ . '/sidebar.php';
    }
    ?>

    <main class="main-content">
        
        <!-- الهيدر العلوي -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-dark mb-1">
                    <i class="fa-solid fa-calendar-check text-burgundy me-2"></i> سجل الحضور والغياب
                </h3>
                <p class="text-muted small mb-0">قم بتسجيل حضورك اليومي/الأسبوعي ورفع كشف التوقيع المعتمد من المؤسسة.</p>
            </div>
            <a href="<?= url('/student/dashboard') ?>" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="fa-solid fa-arrow-right me-1"></i> العودة للرئيسية
            </a>
        </div>

        <!-- التنبيهات -->
        <?php if (!empty($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i> <?= $_SESSION['success']; unset($_SESSION['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4" role="alert">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- الإحصائيات -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="stat-card">
                    <div>
                        <span class="text-muted small d-block mb-1">إجمالي الكشوفات المرفوعة</span>
                        <h4 class="fw-bold mb-0 text-dark"><?= $totalRecords ?></h4>
                    </div>
                    <div class="stat-icon bg-burgundy-soft text-burgundy">
                        <i class="fa-solid fa-folder-open"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <div>
                        <span class="text-muted small d-block mb-1">السجلات المعتمدة</span>
                        <h4 class="fw-bold mb-0 text-success"><?= $presentDays ?></h4>
                    </div>
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <div>
                        <span class="text-muted small d-block mb-1">قيد المراجعة</span>
                        <h4 class="fw-bold mb-0 text-warning"><?= $totalRecords - $presentDays - $absentDays ?></h4>
                    </div>
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- نموذج رفع كشف الحضور -->
        <div class="custom-card">
            <h5 class="fw-bold text-burgundy mb-3 pb-2 border-bottom">
                <i class="fa-solid fa-file-arrow-up me-2"></i> رفع كشف الحضور والغياب
            </h5>

            <form action="<?= url('/student/attendance/store') ?>" method="POST" enctype="multipart/form-data">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">تاريخ التدريب <span class="text-danger">*</span></label>
                        <input type="date" name="attendance_date" class="form-control py-2" value="<?= date('Y-m-d') ?>" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">حالة الحضور <span class="text-danger">*</span></label>
                        <select name="status" class="form-select py-2" required>
                            <option value="present" selected>حاضر</option>
                            <option value="absent">غائب بعذر</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">كشف التوقيع المعتمد (PDF / صورة) <span class="text-danger">*</span></label>
                        <input type="file" name="attendance_file" class="form-control py-2" accept=".pdf,image/*" required>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold">ملاحظات / بيان المهام المنجزة</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="أدخل أي ملاحظات إضافية حول التوقيع أو الغياب إن وجد..."></textarea>
                    </div>
                </div>

                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-burgundy">
                        <i class="fa-solid fa-paper-plane me-2"></i> رفع الكشف والتسجيل
                    </button>
                </div>
            </form>
        </div>

        <!-- جدول السجلات المرفوعة -->
        <div class="custom-card">
            <h5 class="fw-bold text-burgundy mb-3 pb-2 border-bottom">
                <i class="fa-solid fa-list-check me-2"></i> سجل الكشوفات المرفوعة
            </h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>التاريخ</th>
                            <th>الحالة المعلنة</th>
                            <th>كشف التوقيع</th>
                            <th>الملاحظات</th>
                            <th>حالة الاعتماد</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($attendances)): ?>
                            <?php foreach ($attendances as $row): ?>
                                <tr>
                                    <td class="fw-bold text-dark">
                                        <?= date('Y-m-d', strtotime($row['date'] ?? $row['created_at'] ?? 'now')) ?>
                                    </td>
                                    <td>
                                        <?php if (($row['student_status'] ?? $row['status']) === 'absent'): ?>
                                            <span class="badge bg-danger bg-opacity-10 text-danger badge-status">غائب</span>
                                        <?php else: ?>
                                            <span class="badge bg-success bg-opacity-10 text-success badge-status">حاضر</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($row['file_path'])): ?>
                                            <a href="<?= url('/' . $row['file_path']) ?>" target="_blank" class="btn btn-sm btn-outline-danger rounded-pill">
                                                <i class="fa-solid fa-file-pdf me-1"></i> عرض الكشف
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted small">لا يوجد ملف</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="small text-muted">
                                        <?= !empty($row['notes']) ? htmlspecialchars($row['notes']) : '---' ?>
                                    </td>
                                    <td>
                                        <?php 
                                        $approval = $row['approval_status'] ?? $row['status'] ?? 'pending';
                                        if ($approval === 'approved'): ?>
                                            <span class="badge bg-success text-white badge-status"><i class="fa-solid fa-check me-1"></i> معتمد</span>
                                        <?php elseif ($approval === 'rejected'): ?>
                                            <span class="badge bg-danger text-white badge-status"><i class="fa-solid fa-xmark me-1"></i> مرفوض</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark badge-status"><i class="fa-solid fa-hourglass-half me-1"></i> قيد المراجعة</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="fa-solid fa-clipboard-user fa-2x mb-2 d-block opacity-50"></i>
                                    لم تقمي برفع أي كشف حضور حتى الآن.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>