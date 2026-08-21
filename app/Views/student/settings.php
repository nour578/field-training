<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (!function_exists('url')) {
    function url($path) {
        return '/field-training-system/public' . $path;
    }
}

$student = $student ?? [];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الإعدادات والوضع الليلي - نظام التدريب الميداني</title>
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
            --card-bg: #ffffff;
            --text-dark: #2c3e50;
            --border-color: rgba(128, 0, 32, 0.08);
        }

        /* تنسيقات الوضع الليلي */
        body.dark-mode {
            --bg-color: #121212;
            --card-bg: #1e1e1e;
            --text-dark: #e0e0e0;
            --border-color: #333333;
            --burgundy-soft: #2d151c;
            color: var(--text-dark);
        }

        body.dark-mode .custom-card, 
        body.dark-mode .form-control, 
        body.dark-mode .form-select {
            background-color: var(--card-bg);
            color: #e0e0e0;
            border-color: #333333;
        }

        body.dark-mode .text-dark { color: #ffffff !important; }
        body.dark-mode .text-muted { color: #a0a0a0 !important; }

        body { 
            background-color: var(--bg-color); 
            font-family: 'Cairo', sans-serif;
            margin: 0;
            color: var(--text-dark);
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .dashboard-container { display: flex; min-height: 100vh; }
        .main-content { flex-grow: 1; padding: 30px; }

        .custom-card {
            background: var(--card-bg);
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
            border: 1px solid var(--border-color);
            margin-bottom: 25px;
        }

        .btn-burgundy {
            background-color: var(--burgundy-main);
            color: #ffffff;
            padding: 10px 25px;
            border-radius: 10px;
            font-weight: 700;
        }

        .btn-burgundy:hover { background-color: var(--burgundy-dark); color: #ffffff; }
        .text-burgundy { color: var(--burgundy-main) !important; }
        
        .form-check-input:checked {
            background-color: var(--burgundy-main);
            border-color: var(--burgundy-main);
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
                    <i class="fa-solid fa-gear text-burgundy me-2"></i> الإعدادات
                </h3>
                <p class="text-muted small mb-0">تخصيص المظهر وتغيير الحساب وتحديث كلمة المرور.</p>
            </div>
            <a href="<?= url('/student/dashboard') ?>" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="fa-solid fa-arrow-right me-1"></i> العودة للرئيسية
            </a>
        </div>

        <!-- أشرطة التنبيه -->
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

        <!-- 1. تخصيص المظهر والوضع الليلي -->
        <div class="custom-card">
            <h5 class="fw-bold text-burgundy mb-3 pb-2 border-bottom">
                <i class="fa-solid fa-moon me-2"></i> المظهر الشكلي (Dark Mode)
            </h5>
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="fw-bold text-dark mb-1">الوضع الليلي (Dark Theme)</h6>
                    <p class="text-muted small mb-0">تفعيل المظهر الداكن لراحة العين أثناء الاستخدام الليلي.</p>
                </div>
                <div class="form-check form-switch fs-4">
                    <input class="form-check-input" type="checkbox" id="darkModeToggle" style="cursor: pointer;">
                </div>
            </div>
        </div>

        <!-- 2. تغيير كلمة المرور -->
        <div class="custom-card">
            <h5 class="fw-bold text-burgundy mb-3 pb-2 border-bottom">
                <i class="fa-solid fa-lock me-2"></i> تغيير كلمة المرور
            </h5>

            <form action="<?= url('/student/settings/change-password') ?>" method="POST">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">كلمة المرور الحالية</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">كلمة المرور الجديدة</label>
                        <input type="password" name="new_password" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">تأكيد كلمة المرور الجديدة</label>
                        <input type="password" name="confirm_password" class="form-control" required>
                    </div>
                </div>

                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-burgundy">
                        <i class="fa-solid fa-key me-2"></i> تحديث كلمة المرور
                    </button>
                </div>
            </form>
        </div>

    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- سكريبت تفعيل وحفظ الوضع الليلي -->
<script>
    const darkModeToggle = document.getElementById('darkModeToggle');

    // 1. فحص الحالة المحفوظة سابقاً
    if (localStorage.getItem('theme') === 'dark') {
        document.body.classList.add('dark-mode');
        darkModeToggle.checked = true;
    }

    // 2. عند تغيير المفتاح
    darkModeToggle.addEventListener('change', () => {
        if (darkModeToggle.checked) {
            document.body.classList.add('dark-mode');
            localStorage.setItem('theme', 'dark');
        } else {
            document.body.classList.remove('dark-mode');
            localStorage.setItem('theme', 'light');
        }
    });
</script>
</body>
</html>