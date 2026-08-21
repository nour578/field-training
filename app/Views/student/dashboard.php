<?php
// 1. تفعيل إظهار الأخطاء للتشخيص أثناء التطوير
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 2. دالة مساعدة محليّة للرابط لتجنب أخطاء Fatal Error
if (!function_exists('url')) {
    function url($path) {
        return '/field-training-system/public' . $path;
    }
}

// 3. استخراج بيانات الطالب الحقيقية مع الاعتماد الأساسي على المتتمرر من الـ Controller
$studentName  = $studentName ?? $student['name'] ?? $student['full_name'] ?? $_SESSION['user_name'] ?? 'الطالب';
$studentEmail = $studentEmail ?? $student['email'] ?? $_SESSION['user_email'] ?? '';
$academicId   = $academicId ?? $student['academic_id'] ?? $student['student_number'] ?? '---';
$department   = $student['department'] ?? $student['specialization'] ?? 'تكنولوجيا المعلومات';

// 4. معالجة حالة طلب التدريب القادمة من جدول training_requests
$requestStatus = $trainingRequest['status'] ?? 'pending';
$isApproved = ($requestStatus === 'approved' || $requestStatus === 'مقبول');

// اسم الشركة أو جهة التدريب
$companyName = $trainingRequest['company_name'] ?? ($isApproved ? 'معتمدة من المشرف' : 'لم تحدد');

// 5. تحديد التحية التكيفية بناءً على التوقيت
$currentHour = (int)date('H');
if ($currentHour >= 5 && $currentHour < 12) {
    $greeting = 'صباح الخير والنشاط ☀️';
} elseif ($currentHour >= 12 && $currentHour < 17) {
    $greeting = 'مساء الخير والبركة 🌤️';
} else {
    $greeting = 'مساء الخير والهدوء 🌙';
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة تحكم الطالب - نظام التدريب الميداني</title>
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
            --burgundy-light: #a31c3f;
            --burgundy-soft: #fbf2f4;
            --accent-gold: #d4af37;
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

        /* كارت الترحيب الرئيسي */
        .welcome-card {
            background: linear-gradient(135deg, var(--burgundy-dark) 0%, var(--burgundy-light) 100%);
            color: #ffffff;
            border-radius: 20px;
            padding: 35px 30px;
            box-shadow: 0 10px 25px rgba(128, 0, 32, 0.2);
            position: relative;
            overflow: hidden;
        }

        /* كروت الإحصائيات */
        .stat-card {
            background: #ffffff;
            border: none;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(128, 0, 32, 0.1);
        }

        .stat-card .icon-box {
            width: 55px;
            height: 55px;
            border-radius: 14px;
            background: var(--burgundy-soft);
            color: var(--burgundy-main);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        /* كروت الإجراءات السريعة */
        .quick-action-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 20px;
            border: 1px solid rgba(128, 0, 32, 0.08);
            text-decoration: none;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.3s ease;
        }

        .quick-action-card:hover {
            background: var(--burgundy-soft);
            color: var(--burgundy-main);
            transform: translateX(-5px);
        }

        .quick-action-card .action-icon {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            background: var(--burgundy-main);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .text-burgundy { color: var(--burgundy-main) !important; }
    </style>
</head>
<body>

<div class="dashboard-container">
    
    <!-- تضمين السايدبار بحماية آمنة للخطأ -->
    <?php 
    if (file_exists(__DIR__ . '/sidebar.php')) {
        include __DIR__ . '/sidebar.php';
    }
    ?>

    <main class="main-content">
        
        <!-- 1. كارت الترحيب بالعنابي مع الاسم الحقيقي للطالب -->
        <div class="welcome-card mb-4">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="badge bg-white text-dark px-3 py-2 rounded-pill mb-3 fw-bold">
                        <i class="fa-solid fa-graduation-cap me-1 text-burgundy"></i> بوابة الطالب الجامعي
                    </span>
                    <h2 class="fw-bold mb-2">
                        <?= $greeting ?>, <span style="color: var(--accent-gold);"><?= htmlspecialchars($studentName) ?></span> ✨
                    </h2>
                    <p class="mb-0 opacity-75">
                        أهلاً بك في لوحة متابعة التدريب الميداني. يسعدنا متابعة إنجازاتك اليومية وتطورك الأكاديمي!
                    </p>
                    <div class="mt-3 d-flex flex-wrap gap-3 text-white-50 small">
                        <?php if (!empty($studentEmail)): ?>
                            <span><i class="fa-regular fa-envelope me-1"></i> <?= htmlspecialchars($studentEmail) ?></span>
                        <?php endif; ?>
                        <span><i class="fa-solid fa-hashtag me-1"></i> <?= htmlspecialchars($academicId) ?></span>
                        <span><i class="fa-solid fa-book-bookmark me-1"></i> <?= htmlspecialchars($department) ?></span>
                    </div>
                </div>
                <div class="col-lg-4 text-center text-lg-end mt-3 mt-lg-0">
                    <i class="fa-solid fa-user-graduate fa-6x opacity-25"></i>
                </div>
            </div>
        </div>

        <!-- 2. كروت الإحصائيات (تظهر حالة القبول الحقيقية من الجدول) -->
        <div class="row g-3 mb-4">
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted d-block small mb-1">حالة طلب التدريب</span>
                            <h5 class="fw-bold mb-0 text-burgundy">
                                <?= $isApproved ? 'مقبول ✅' : 'قيد النظر ⏳' ?>
                            </h5>
                        </div>
                        <div class="icon-box">
                            <i class="fa-solid fa-building-circle-check"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted d-block small mb-1">التقارير المرفوعة</span>
                            <h3 class="fw-bold mb-0 text-dark"><?= $reportsCount ?? 0 ?></h3>
                        </div>
                        <div class="icon-box">
                            <i class="fa-solid fa-file-lines"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted d-block small mb-1">التقارير المعتمدة</span>
                            <h3 class="fw-bold mb-0 text-dark"><?= $approvedReportsCount ?? 0 ?></h3>
                        </div>
                        <div class="icon-box">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted d-block small mb-1">جهة التدريب</span>
                            <h6 class="fw-bold mb-0 text-burgundy text-truncate" style="max-width: 130px;">
                                <?= htmlspecialchars($companyName) ?>
                            </h6>
                        </div>
                        <div class="icon-box">
                            <i class="fa-solid fa-briefcase"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. الإجراءات السريعة والإنذارات -->
        <div class="row g-4 mb-4">
            <div class="col-12 col-lg-8">
                <div class="card border-0 shadow-sm p-4 h-100">
                    <h5 class="fw-bold text-dark mb-3">
                        <i class="fa-solid fa-bolt text-burgundy me-2"></i> الإجراءات السريعة
                    </h5>
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <a href="<?= url('/student/company-request') ?>" class="quick-action-card">
                                <div class="action-icon"><i class="fa-solid fa-paper-plane"></i></div>
                                <div>
                                    <h6 class="fw-bold mb-1">طلب جهة تدريب</h6>
                                    <small class="text-muted">تقديم طلب مؤسسة جديدة</small>
                                </div>
                            </a>
                        </div>
                        <div class="col-12 col-md-6">
                            <a href="<?= url('/student/reports') ?>" class="quick-action-card">
                                <div class="action-icon"><i class="fa-solid fa-file-upload"></i></div>
                                <div>
                                    <h6 class="fw-bold mb-1">تسليم تقرير</h6>
                                    <small class="text-muted">رفع كشف الإنجاز الأسبوعي</small>
                                </div>
                            </a>
                        </div>
                        <div class="col-12 col-md-6">
                            <a href="<?= url('/student/tasks') ?>" class="quick-action-card">
                                <div class="action-icon"><i class="fa-solid fa-clipboard-list"></i></div>
                                <div>
                                    <h6 class="fw-bold mb-1">المهام الميدانية</h6>
                                    <small class="text-muted">عرض مهام جهة التدريب</small>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-4">
                <div class="card border-0 shadow-sm p-4 h-100">
                    <h5 class="fw-bold text-dark mb-3">
                        <i class="fa-solid fa-bullhorn text-burgundy me-2"></i> تنبيهات
                    </h5>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3 d-flex align-items-start gap-2">
                            <i class="fa-solid fa-circle-dot text-burgundy mt-1"></i>
                            <small class="text-muted">يرجى الالتزام بتسليم التقارير في الموعد المترتب.</small>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="fa-solid fa-circle-dot text-burgundy mt-1"></i>
                            <small class="text-muted">تأكد من اختيار اسم الشركة بشكل صحيح.</small>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>