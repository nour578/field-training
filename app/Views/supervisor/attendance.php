<?php
// بدء الجلسة لجلب بيانات الدكتور المسجل
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$supervisorName = $_SESSION['supervisor_name'] ?? $supervisor['name'] ?? $_SESSION['user_name'] ?? 'المشرف الأكاديمي';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>متابعة الحضور والغياب - المشرف الأكاديمي</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --aqsa-green: #0a6b3d;
            --aqsa-green-light: #e8f5e9;
            --bg-color: #f4f6f9;
        }
        body { background-color: var(--bg-color); font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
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
                    سجل الحضور والغياب - د. <span class="text-aqsa"><?= htmlspecialchars($supervisorName) ?></span>
                </h3>
                <p class="text-muted mb-0">متابعة ملفات الحضور والتقارير المرفوعة من الطلاب.</p>
            </div>
        </div>

        <div class="card card-custom mb-4 p-3">
            <form method="GET" action="" class="row g-3 align-items-center">
                <div class="col-12 col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                        <input type="text" name="search" class="form-control bg-light border-0" placeholder="ابحث باسم الطالب أو الرقم الجامعي..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <input type="date" name="date" class="form-control bg-light border-0" value="<?= htmlspecialchars($_GET['date'] ?? '') ?>">
                </div>
                <div class="col-12 col-md-3">
                    <button type="submit" class="btn btn-aqsa w-100 rounded-pill fw-semibold">بحث</button>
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
                                <th>رقم الأسبوع</th>
                                <th>التاريخ</th>
                                <th>الملف المرفق</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $attendanceList = $attendances ?? $attendanceRecords ?? $records ?? [];
                            
                            if(!empty($attendanceList)): 
                                foreach($attendanceList as $record): 
                            ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar-circle">
                                            <?= mb_substr($record['student_name'] ?? 'ط', 0, 1, 'UTF-8') ?>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 fw-bold text-dark"><?= htmlspecialchars($record['student_name'] ?? '') ?></h6>
                                        </div>
                                    </div>
                                </td>
                                <td class="fw-medium text-secondary"><?= htmlspecialchars($record['university_id'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($record['institution_name'] ?? 'غير محدد') ?></td>
                                <td><span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-2">الأسبوع <?= htmlspecialchars($record['week_number'] ?? '1') ?></span></td>
                                <td><?= htmlspecialchars($record['attendance_date'] ?? '-') ?></td>
                                <td>
                                    <?php if (!empty($record['file_path'])): ?>
                                        <!-- تم تصحيح مسار الرابط ليشمل مجلد المشروع الفرعي بداخل الـ htdocs -->
                                        <a href="/field-training-system/public/<?= htmlspecialchars(ltrim($record['file_path'], '/')) ?>" target="_blank" class="btn btn-sm btn-outline-success">
                                            <i class="fa-solid fa-file-arrow-down me-1"></i> عرض الملف
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted small">لا يوجد ملف</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php 
                                endforeach; 
                            else: 
                            ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fa-regular fa-calendar-xmark fs-2 d-block mb-2 text-secondary"></i>
                                    لا توجد سجلات حضور مسجلة في النظام حالياً.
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/browser/bootstrap.bundle.min.js"></script>
</body>
</html>