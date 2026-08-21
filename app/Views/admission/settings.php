<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'إعدادات النظام' ?></title>
    <!-- استدعاء Bootstrap 5 RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; }
        .dashboard-container { display: flex; min-height: 100vh; }
        .main-content { flex: 1; padding: 2.5rem; overflow-y: auto; }
        
        /* تنسيق السايدبار الاحترافي */
        .sidebar { width: 260px; background: #ffffff; box-shadow: -2px 0 15px rgba(0,0,0,0.05); display: flex; flex-direction: column; min-height: 100vh; flex-shrink: 0; }
        .sidebar-header { padding: 1.5rem 1rem; background: linear-gradient(135deg, #800020 0%, #4a0013 100%); color: #fff; text-align: center; }
        .sidebar-menu { list-style: none; padding: 1rem 0; margin: 0; }
        .sidebar-menu .menu-header { font-size: 0.75rem; text-transform: uppercase; color: #adb5bd; font-weight: 700; padding: 0.75rem 1.5rem 0.25rem; }
        .sidebar-menu li a { display: flex; align-items: center; padding: 0.85rem 1.5rem; color: #495057; text-decoration: none; font-weight: 600; font-size: 0.92rem; border-left: 4px solid transparent; transition: all 0.2s ease; }
        .sidebar-menu li a i { width: 25px; font-size: 1.1rem; margin-left: 10px; color: #6c757d; }
        .sidebar-menu li.active a, .sidebar-menu li a:hover { color: #800020; background-color: rgba(128, 0, 32, 0.05); border-left-color: #800020; }
        .sidebar-menu li.active a i, .sidebar-menu li a:hover i { color: #800020; }
    </style>
</head>
<body>

<div class="dashboard-container">
    
    <!-- السايدبار -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <h6 class="fw-bold mb-0"><i class="fa-solid fa-graduation-cap me-1 text-warning"></i> القبول والتسجيل</h6>
            <small class="text-white-50">النظام الأكاديمي</small>
        </div>
        <ul class="sidebar-menu">
            <li class="menu-header">الرئيسية</li>
            <li class="<?= ($currentPage ?? '') === 'dashboard' ? 'active' : '' ?>">
                <a href="http://localhost/field-training-system/public/admission/dashboard"><i class="fa-solid fa-chart-pie"></i> لوحة التحكم</a>
            </li>
            
            <li class="menu-header">الأقسام الأكاديمية</li>
            <li class="<?= ($currentPage ?? '') === 'students' ? 'active' : '' ?>">
                <a href="http://localhost/field-training-system/public/admission/students"><i class="fa-solid fa-users-gear"></i> إدارة الطلاب</a>
            </li>
            <li class="<?= ($currentPage ?? '') === 'registration' ? 'active' : '' ?>">
                <a href="http://localhost/field-training-system/public/admission/registration"><i class="fa-solid fa-file-pen"></i> عمليات التسجيل</a>
            </li>
            <li class="<?= ($currentPage ?? '') === 'academic_records' ? 'active' : '' ?>">
                <a href="http://localhost/field-training-system/public/admission/records"><i class="fa-solid fa-book-open"></i> السجلات الأكاديمية</a>
            </li>
            <li class="<?= ($currentPage ?? '') === 'grades' ? 'active' : '' ?>">
                <a href="http://localhost/field-training-system/public/admission/grades"><i class="fa-solid fa-square-poll-vertical"></i> رصد الدرجات</a>
            </li>
            <li class="<?= ($currentPage ?? '') === 'evaluations' ? 'active' : '' ?>">
                <a href="http://localhost/field-training-system/public/admission/evaluations"><i class="fa-solid fa-star"></i> تقييمات التدريب</a>
            </li>
            
            <li class="menu-header">النظام</li>
            <li class="<?= ($currentPage ?? '') === 'settings' ? 'active' : '' ?>">
                <a href="http://localhost/field-training-system/public/admission/settings"><i class="fa-solid fa-sliders"></i> الإعدادات</a>
            </li>
            <li class="<?= ($currentPage ?? '') === 'help' ? 'active' : '' ?>">
                <a href="http://localhost/field-training-system/public/admission/help"><i class="fa-solid fa-circle-question"></i> المساعدة</a>
            </li>
            
            <li class="menu-header">الحساب</li>
            <li>
                <a href="http://localhost/field-training-system/public/logout" class="text-danger"><i class="fa-solid fa-right-from-bracket text-danger"></i> تسجيل الخروج</a>
            </li>
        </ul>
    </aside>

    <!-- المحتوى الرئيسي -->
    <main class="main-content">
        
        <!-- رسائل الفلاش -->
        <?php
        $successMsg = \App\Core\Session::getFlash('success');
        $errorMsg = \App\Core\Session::getFlash('error');
        ?>
        <?php if (!empty($successMsg)): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <?= htmlspecialchars((string) $successMsg) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($errorMsg)): ?>
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <?= htmlspecialchars((string) $errorMsg) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php
        $hour = (int)date('H');
        $greeting = ($hour >= 4 && $hour < 12) ? 'صباح الخير' : 'مساء الخير';
        $userName = $_SESSION['user']['full_name'] ?? 'موظف القبول والتسجيل';
        ?>

        <!-- الهيدر والترحيب -->
        <div class="d-flex justify-content-between align-items-center pt-2 pb-3 mb-4 border-bottom">
            <h1 class="h3 fw-bold text-dark"><i class="fa-solid fa-sliders ms-2 text-secondary"></i><?= $pageTitle ?? 'إعدادات النظام' ?></h1>
            <span class="text-muted">
                <i class="fa-solid fa-user-circle ms-1 text-danger"></i> 
                <?= $greeting ?>، <span class="fw-bold text-dark"><?= htmlspecialchars($userName) ?></span>
            </span>
        </div>

        <!-- نموذج إعدادات النظام -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="mb-0 fw-bold text-dark"><i class="fa-solid fa-gears me-2 text-primary"></i> إعدادات الفصل الدراسي العام</h5>
            </div>
            <div class="card-body p-4">
                <form action="http://localhost/field-training-system/public/admission/settings/update" method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">الفصل الدراسي الحالي</label>
                            <input type="text" class="form-control" name="current_semester" value="<?= htmlspecialchars($settings['current_semester'] ?? 'الفصل الثاني 2025/2026') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">حالة استقبال طلبات التسجيل</label>
                            <select class="form-select" name="registration_status">
                                <option value="open" <?= (isset($settings['registration_status']) && $settings['registration_status'] == 'open') ? 'selected' : 'selected' ?>>مفتوح ومتاحة للطلاب</option>
                                <option value="closed" <?= (isset($settings['registration_status']) && $settings['registration_status'] == 'closed') ? 'selected' : '' ?>>مغلق مؤقتاً</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">رسالة النظام العامة (تظهر بالواجهة الرئيسية)</label>
                            <textarea class="form-control" name="system_announcement" rows="3"><?= htmlspecialchars($settings['system_announcement'] ?? 'مرحباً بكم في نظام القبول والتسجيل والتدريب الميداني.') ?></textarea>
                        </div>
                        <div class="col-12 text-end mt-4">
                            <button type="submit" class="btn btn-success px-4 py-2 fw-bold"><i class="fa-solid fa-save me-1"></i> حفظ التغييرات</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>