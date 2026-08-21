<?php
use App\Core\Auth;

// بدء الجلسة لجلب بيانات الدكتور المسجل إن لم تكن مبدوءة
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user = Auth::user();
$currentSupervisorId = Auth::supervisorId();

/* 
 📌 جلب اسم الدكتور من الجلسة (Session) أو من متغير قاعدة البيانات إن وجد.
*/
$supervisorName = $_SESSION['supervisor_name']
    ?? $_SESSION['user_name']
    ?? ($user['full_name'] ?? null)
    ?? ($supervisor['name'] ?? 'المشرف الأكاديمي');

// تحديد التحية الزمنية بناءً على الوقت الحالي (الصباح أو المساء)
$currentHour = (int) date('H');
$timeGreeting = ($currentHour >= 4 && $currentHour < 12) ? 'صباح الخير' : 'مساء الخير';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الرئيسية - المشرف الأكاديمي</title>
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

        /* صندوق الترحيب الكامل بلون أخضر زيتي أنيق */
        .welcome-banner {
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

        <!-- Div الترحيب الكامل (بالأخضر الزيتي للجامعة) مع التحية الزمنية -->
        <div class="welcome-banner p-4 p-md-5 mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h2 class="fw-bold mb-2">
                    <?= $timeGreeting ?>، دكتور <span style="color: #d4edda;"><?= htmlspecialchars($supervisorName) ?></span> 👋
                </h2>
                <p class="mb-0 opacity-90 fs-6">أهلاً بك في لوحة تحكم المشرف الأكاديمي. إليك نظرة عامة على نشاط التدريب الميداني والطلبات اليوم.</p>
            </div>
            <div>
                <span class="badge bg-white text-dark shadow-sm p-3 rounded-pill fs-6 fw-semibold">
                    <i class="fa-regular fa-calendar-days text-aqsa-olive me-2"></i>
                    <?= date('Y-m-d') ?>
                </span>
            </div>
        </div>

        <!-- بطاقات الإحصائيات -->
        <div class="row g-3 mb-4">
            <!-- إجمالي الطلاب -->
            <div class="col-12 col-sm-6 col-xl-4">
                <div class="card stat-card shadow-sm p-3">
                    <div class="d-flex align-items-center">
                        <div class="icon-shape text-aqsa-olive me-3" style="background-color: var(--aqsa-olive-light);">
                            <i class="fa-solid fa-user-graduate"></i>
                        </div>
                        <div>
                            <span class="text-muted d-block fs-7 mb-1">إجمالي الطلاب المتابعين</span>
                            <h3 class="fw-bold mb-0 text-dark"><?= isset($stats['total_students']) ? $stats['total_students'] : 0 ?></h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- الطلبات المعلقة -->
            <div class="col-12 col-sm-6 col-xl-4">
                <div class="card stat-card shadow-sm p-3">
                    <div class="d-flex align-items-center">
                        <div class="icon-shape bg-warning bg-opacity-10 text-warning me-3">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                        </div>
                        <div>
                            <span class="text-muted d-block fs-7 mb-1">طلبات بانتظار التأكيد</span>
                            <h3 class="fw-bold mb-0 text-dark"><?= isset($stats['pending_requests']) ? $stats['pending_requests'] : 0 ?></h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- تقارير يومية -->
            <div class="col-12 col-sm-6 col-xl-4">
                <div class="card stat-card shadow-sm p-3">
                    <div class="d-flex align-items-center">
                        <div class="icon-shape bg-info bg-opacity-10 text-info me-3">
                            <i class="fa-solid fa-file-signature"></i>
                        </div>
                        <div>
                            <span class="text-muted d-block fs-7 mb-1">تقارير بانتظار التقييم</span>
                            <h3 class="fw-bold mb-0 text-dark"><?= isset($stats['pending_reports']) ? $stats['pending_reports'] : 0 ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- جدول أحدث طلبات التدريب المعلقة -->
        <div class="card card-custom mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom border-light">
                <h5 class="fw-bold mb-0 text-dark">
                    <i class="fa-solid fa-list-check text-aqsa-olive me-2"></i>أحدث طلبات التدريب المعلقة
                </h5>
                <a href="<?= url('/supervisor/requests') ?>" class="btn btn-sm btn-outline-success rounded-pill px-3">عرض كافة الطلبات</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">رقم الطلب</th>
                                <th>الطالب</th>
                                <th>الشركة / المؤسسة</th>
                                <th>تاريخ التقديم</th>
                                <th>الحالة</th>
                                <th class="text-center">القرار السريع</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $pendingList = isset($pendingRequests) && is_array($pendingRequests) ? $pendingRequests : [];
                            $recentPending = array_slice($pendingList, 0, 5);
                            
                            if(!empty($recentPending)): 
                                foreach($recentPending as $req): 
                            ?>
                            <tr>
                                <td class="ps-4 fw-bold text-aqsa-olive">#<?= isset($req['request_id']) ? $req['request_id'] : '' ?></td>
                                <td class="fw-medium text-dark"><?= htmlspecialchars(isset($req['student_name']) ? $req['student_name'] : '') ?></td>
                                <td><?= htmlspecialchars(isset($req['company_name']) ? $req['company_name'] : '') ?></td>
                                <td class="text-muted fs-7"><?= isset($req['application_date']) ? $req['application_date'] : date('Y-m-d') ?></td>
                                <td><span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill fw-semibold">معلق</span></td>
                                <td class="text-center">
                                    <form action="<?= url('/supervisor/requests/update') ?>" method="POST" class="d-inline-flex gap-2 justify-content-center">
                                        <input type="hidden" name="request_id" value="<?= isset($req['request_id']) ? $req['request_id'] : '' ?>">
                                        <input type="hidden" name="update_request" value="1">
                                        <button type="submit" name="status" value="approved" class="btn btn-sm btn-success rounded-pill px-3 shadow-sm">
                                            <i class="fa-solid fa-check me-1"></i> قبول
                                        </button>
                                        <button type="submit" name="status" value="rejected" class="btn btn-sm btn-danger rounded-pill px-3 shadow-sm">
                                            <i class="fa-solid fa-xmark me-1"></i> رفض
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php 
                                endforeach; 
                            else: 
                            ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fa-regular fa-circle-check fs-2 d-block mb-2 text-success"></i>
                                    لا توجد طلبات معلقة حالياً، كل الطلبات مكتملة!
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

<!-- تذييل الصفحة (Footer) الموحد -->
<footer class="footer-custom">
    <div class="container">
        <span>جميع الحقوق محفوظة &copy; <?= date('Y') ?> - نظام إدارة التدريب الميداني</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>