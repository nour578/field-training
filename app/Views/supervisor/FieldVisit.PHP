<?php
// بدء الجلسة لجلب بيانات الدكتور المسجل إن لم تكن مبدوءة
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* 
  📌 جلب اسم الدكتور من الجلسة (Session) أو من متغير قاعدة البيانات إن وجد.
*/
$supervisorName = $_SESSION['supervisor_name'] ?? $_SESSION['user_name'] ?? ($supervisor['name'] ?? 'المشرف الأكاديمي');
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الزيارات الميدانية - المشرف الأكاديمي</title>
    <!-- Bootstrap 5 RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --aqsa-olive-green: #0a6b3d; /* درجة الأخضر الزيتي المتناسقة مع شعار الجامعة */
            --aqsa-olive-light: #f1f8f4;
            --bg-color: #f4f6f9;
        }

        body { 
            background-color: var(--bg-color); 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* الحاوية الكبرى لتقسيم الشاشة بين السايدبار والمحتوى */
        .dashboard-wrapper {
            display: flex;
            flex: 1;
            width: 100%;
        }

        /* المحتوى الرئيسي بجانب السايدبار */
        .main-content { 
            flex-grow: 1; 
            padding: 30px; 
            min-width: 0; 
        }
        
        .text-aqsa-olive {
            color: var(--aqsa-olive-green) !important;
        }

        /* صندوق الترويسة بلون أخضر زيتي أنيق */
        .header-banner {
            background: linear-gradient(135deg, #0a6b3d 0%, #118149 100%);
            border-radius: 16px;
            color: #ffffff;
            box-shadow: 0 6px 20px rgba(10, 107, 61, 0.15);
        }

        .stat-card {
            border: none;
            border-radius: 14px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            background: #ffffff;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.06) !important;
        }

        .icon-shape {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
        }

        .card-custom {
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            background: #ffffff;
            overflow: hidden;
        }

        .btn-aqsa-olive {
            background-color: var(--aqsa-olive-green);
            color: #ffffff;
        }

        .btn-aqsa-olive:hover {
            background-color: #08532f;
            color: #ffffff;
        }

        /* تذييل الصفحة (Footer) */
        .footer-custom {
            background-color: #ffffff;
            border-top: 1px solid #dee2e6;
            text-align: center;
            padding: 15px 0;
            color: #6c757d;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

<div class="dashboard-wrapper">
    
    <!-- 🟢 استدعاء السايدبار المخصص للمشرف الأكاديمي -->
    <?php include __DIR__ . '/sidebar.php'; ?>

    <!-- 🟢 المحتوى الرئيسي للداشبورد -->
    <main class="main-content">
        
        <!-- الترويسة العلوية للزيارات الميدانية -->
        <div class="header-banner p-4 p-md-4 mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h2 class="fw-bold mb-2">
                    <i class="fa-solid fa-map-location-dot me-2"></i> إدارة الزيارات الميدانية
                </h2>
                <p class="mb-0 opacity-90 fs-6">جدولة وتوثيق ومتابعة زيارات الطلبة المتدربين في مقرات العمل والشركات.</p>
            </div>
            <div>
                <button type="button" class="btn btn-light text-aqsa-olive fw-bold rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#addVisitModal">
                    <i class="fa-solid fa-plus me-2"></i> إضافة زيارة جديدة
                </button>
            </div>
        </div>

        <!-- بطاقات الإحصائيات السريعة للزيارات -->
        <div class="row g-3 mb-4">
            <!-- إجمالي الزيارات المجدولة -->
            <div class="col-12 col-sm-6 col-xl-4">
                <div class="card stat-card shadow-sm p-3">
                    <div class="d-flex align-items-center">
                        <div class="icon-shape text-aqsa-olive me-3" style="background-color: var(--aqsa-olive-light);">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>
                        <div>
                            <span class="text-muted d-block fs-7 mb-1">إجمالي الزيارات</span>
                            <h3 class="fw-bold mb-0 text-dark"><?= isset($stats['total_visits']) ? $stats['total_visits'] : 0 ?></h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- الزيارات المكتملة -->
            <div class="col-12 col-sm-6 col-xl-4">
                <div class="card stat-card shadow-sm p-3">
                    <div class="d-flex align-items-center">
                        <div class="icon-shape bg-success bg-opacity-10 text-success me-3">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                        <div>
                            <span class="text-muted d-block fs-7 mb-1">زيارات مكتملة</span>
                            <h3 class="fw-bold mb-0 text-dark"><?= isset($stats['completed_visits']) ? $stats['completed_visits'] : 0 ?></h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- الزيارات القادمة / المجدولة -->
            <div class="col-12 col-sm-6 col-xl-4">
                <div class="card stat-card shadow-sm p-3">
                    <div class="d-flex align-items-center">
                        <div class="icon-shape bg-primary bg-opacity-10 text-primary me-3">
                            <i class="fa-solid fa-business-time"></i>
                        </div>
                        <div>
                            <span class="text-muted d-block fs-7 mb-1">زيارات قادمة</span>
                            <h3 class="fw-bold mb-0 text-dark"><?= isset($stats['upcoming_visits']) ? $stats['upcoming_visits'] : 0 ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- جدول استعراض الزيارات الميدانية -->
        <div class="card card-custom mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom border-light">
                <h5 class="fw-bold mb-0 text-dark">
                    <i class="fa-solid fa-clipboard-list text-aqsa-olive me-2"></i>قائمة الزيارات الميدانية المسجلة
                </h5>
                <span class="text-muted fs-7">سجل متابعة الميدان</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">#</th>
                                <th>الطالب المتدرب</th>
                                <th>جهة التدريب (الشركة)</th>
                                <th>تاريخ ووقت الزيارة</th>
                                <th>الحالة</th>
                                <th>ملاحظات المشرف</th>
                                <th class="text-center">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $visitsList = isset($visits) && is_array($visits) ? $visits : [];
                            
                            if(!empty($visitsList)): 
                                foreach($visitsList as $index => $visit): 
                            ?>
                            <tr>
                                <td class="ps-4 fw-bold text-aqsa-olive"><?= $index + 1 ?></td>
                                <td class="fw-medium text-dark"><?= htmlspecialchars(isset($visit['student_name']) ? $visit['student_name'] : 'اسم الطالب') ?></td>
                                <td><?= htmlspecialchars(isset($visit['company_name']) ? $visit['company_name'] : 'اسم الشركة') ?></td>
                                <td>
                                    <div class="fw-semibold text-dark"><?= isset($visit['visit_date']) ? $visit['visit_date'] : '------' ?></div>
                                    <small class="text-muted"><?= isset($visit['visit_time']) ? $visit['visit_time'] : '' ?></small>
                                </td>
                                <td>
                                    <?php 
                                        $status = $visit['status'] ?? 'upcoming';
                                        if($status == 'completed') {
                                            echo '<span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill fw-semibold">مكتملة</span>';
                                        } else {
                                            echo '<span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-semibold">مجدولة</span>';
                                        }
                                    ?>
                                </td>
                                <td><span class="text-muted text-truncate d-inline-block" style="max-width: 180px;"><?= htmlspecialchars($visit['notes'] ?? 'لا توجد ملاحظات') ?></span></td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-2 justify-content-center">
                                        <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3" title="تعديل الزيارة">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                        <form action="<?= url('/supervisor/visits/delete') ?>" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذه الزيارة؟');">
                                            <input type="hidden" name="visit_id" value="<?= $visit['visit_id'] ?? 0 ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3" title="حذف">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php 
                                endforeach; 
                            else: 
                            ?>
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fa-regular fa-calendar-xmark fs-2 d-block mb-2 text-warning"></i>
                                    لا توجد زيارات ميدانية مسجلة حتى الآن. انقر على "إضافة زيارة جديدة" للبدء!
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

<!-- Modal إضافة زيارة ميدانية جديدة -->
<div class="modal fade" id="addVisitModal" tabindex="-1" aria-labelledby="addVisitModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <div class="modal-header bg-light border-0 pb-0">
                <h5 class="modal-title fw-bold text-dark" id="addVisitModalLabel">
                    <i class="fa-solid fa-calendar-plus text-aqsa-olive me-2"></i> جدولة زيارة ميدانية جديدة
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= url('/supervisor/visits/store') ?>" method="POST">
                <div class="modal-body pt-3">
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark">اختر الطالب / جهة التدريب</label>
                        <select name="student_id" class="form-select bg-light" required>
                            <option value="">-- اختر الطالب --</option>
                            <?php if(isset($studentsList) && is_array($studentsList)): foreach($studentsList as $stu): ?>
                                <option value="<?= htmlspecialchars($stu['student_id'] ?? '') ?>">
                                    <?= htmlspecialchars($stu['student_name'] ?? 'طالب') ?> 
                                    <?php if (!empty($stu['company_name'])): ?>
                                        (<?= htmlspecialchars($stu['company_name']) ?>)
                                    <?php endif; ?>
                                </option>
                            <?php endforeach; endif; ?>
                        </select>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">تاريخ الزيارة</label>
                            <input type="date" name="visit_date" class="form-control bg-light" required value="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">وقت الزيارة</label>
                            <input type="time" name="visit_time" class="form-control bg-light" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark">حالة الزيارة</label>
                        <select name="status" class="form-select bg-light">
                            <option value="upcoming">مجدولة (قادمة)</option>
                            <option value="completed">مكتملة</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark">ملاحظات أو أهداف الزيارة</label>
                        <textarea name="notes" class="form-control bg-light" rows="3" placeholder="اكتب تفاصيل أو أهداف الزيارة الميدانية..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-aqsa-olive rounded-pill px-4 fw-semibold">حفظ الزيارة</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- تذييل الصفحة (Footer) الموحد -->
<footer class="footer-custom">
    <div class="container">
        <span>جميع الحقوق محفوظة &copy; <?= date('Y') ?> - نظام إدارة التدريب الميداني</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>