<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (!function_exists('url')) {
    function url($path) {
        return '/field-training-system/public' . $path;
    }
}

$warnings     = $warnings ?? [];
$notifications = $notifications ?? [];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الإشعارات وخطر التدريب - نظام التدريب الميداني</title>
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

        .danger-card {
            background: #fff5f5;
            border: 1px solid #feb2b2;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 15px;
        }

        .warning-card {
            background: #fffaf0;
            border: 1px solid #fbd38d;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 15px;
        }

        .notification-item {
            padding: 15px 20px;
            border-radius: 12px;
            background: #ffffff;
            border: 1px solid #f0f0f0;
            margin-bottom: 12px;
            transition: all 0.2s ease;
        }

        .notification-item:hover {
            transform: translateX(-3px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        }

        .text-burgundy { color: var(--burgundy-main) !important; }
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
                    <i class="fa-solid fa-bell text-burgundy me-2"></i> الإشعارات وخطر التدريب
                </h3>
                <p class="text-muted small mb-0">متابعة تنبيهات التأخير وخطر إلغاء التدريب والإشعارات الأكاديمية.</p>
            </div>
            <a href="<?= url('/student/dashboard') ?>" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="fa-solid fa-arrow-right me-1"></i> العودة للرئيسية
            </a>
        </div>

        <!-- قسم تحذيرات وخطر التدريب -->
        <div class="custom-card">
            <h5 class="fw-bold text-danger mb-3 pb-2 border-bottom">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> مؤشر خطر التدريب والتأخير
            </h5>

            <?php if (!empty($warnings)): ?>
                <?php foreach ($warnings as $warn): ?>
                    <div class="<?= $warn['level'] === 'high' ? 'danger-card' : 'warning-card' ?> d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="me-3 fs-2 <?= $warn['level'] === 'high' ? 'text-danger' : 'text-warning' ?>">
                                <i class="fa-solid <?= $warn['level'] === 'high' ? 'fa-circle-radiation' : 'fa-triangle-exclamation' ?>"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1 <?= $warn['level'] === 'high' ? 'text-danger' : 'text-dark' ?>">
                                    <?= htmlspecialchars($warn['title']) ?>
                                </h6>
                                <p class="mb-0 small text-muted"><?= htmlspecialchars($warn['message']) ?></p>
                            </div>
                        </div>
                        <a href="<?= url($warn['action_link']) ?>" class="btn btn-sm <?= $warn['level'] === 'high' ? 'btn-danger' : 'btn-warning' ?> rounded-pill px-3 fw-bold">
                            <?= htmlspecialchars($warn['action_text']) ?>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="alert alert-success rounded-3 mb-0">
                    <i class="fa-solid fa-shield-check me-2"></i> لا يوجد أي خطر على تدريبك حالياً! وضعك الأكاديمي وسجل الحضور والتقارير في حالة منتظمة.
                </div>
            <?php endif; ?>
        </div>

        <!-- قسم الإشعارات العامة -->
        <div class="custom-card">
            <h5 class="fw-bold text-burgundy mb-3 pb-2 border-bottom">
                <i class="fa-solid fa-inbox me-2"></i> سجل الإشعارات
            </h5>

            <?php if (!empty($notifications)): ?>
                <?php foreach ($notifications as $note): ?>
                    <div class="notification-item d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <div class="bg-burgundy-soft text-burgundy p-2 rounded-circle me-3">
                                <i class="fa-solid <?= $note['icon'] ?? 'fa-envelope' ?>"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1 text-dark"><?= htmlspecialchars($note['title']) ?></h6>
                                <span class="small text-muted"><?= htmlspecialchars($note['message']) ?></span>
                            </div>
                        </div>
                        <span class="small text-muted"><?= date('Y-m-d', strtotime($note['created_at'] ?? 'now')) ?></span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-4 text-muted">
                    <i class="fa-solid fa-bell-slash fa-2x mb-2 opacity-50 d-block"></i>
                    لا توجد إشعارات جديدة.
                </div>
            <?php endif; ?>
        </div>

    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>