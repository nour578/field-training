<?php
// بدء الجلسة لجلب بيانات الدكتور المسجل
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// إظهار كافة الأخطاء للتشخيص
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

/* 
 📌 جلب اسم الدكتور من الجلسة (Session) أو قاعدة البيانات
*/
$supervisorName = $_SESSION['supervisor_name'] ?? $supervisor['name'] ?? $_SESSION['user_name'] ?? 'المشرف الأكاديمي';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الإشعارات والتنبيهات - المشرف الأكاديمي</title>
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

        /* 🖥️ المحتوى الرئيسي */
        .main-content { 
            flex-grow: 1; 
            padding: 30px; 
            min-width: 0; 
        }

        /* 📋 الكروت والقائمة */
        .card-custom {
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            background: #ffffff;
            overflow: hidden;
        }

        .notification-item {
            padding: 18px 24px;
            border-bottom: 1px solid #f0f0f0;
            transition: background-color 0.2s ease;
        }

        .notification-item:last-child {
            border-bottom: none;
        }

        .notification-item:hover {
            background-color: #fdfdfd;
        }

        .notification-item.unread {
            background-color: #f4fbf7;
        }

        .icon-circle {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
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
    
    <!-- 🟢 استدعاء السايدبار الموحد بالأخضر -->
    <?php include __DIR__ . '/sidebar.php'; ?>

    <!-- 🟢 المحتوى الرئيسي -->
    <main class="main-content">
        
        <!-- الترويسة والترحيب بالدكتور -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h3 class="fw-bold mb-1 text-dark">
                    الإشعارات والتنبيهات - د. <span class="text-aqsa"><?= htmlspecialchars($supervisorName) ?></span>
                </h3>
                <p class="text-muted mb-0">سجل التحديثات والإشعارات الأخيرة المتعلقة بالطلاب والتقارير والزيارات.</p>
            </div>
            <div>
                <form action="<?= url('/supervisor/notifications/mark-all-read') ?>" method="POST" class="d-inline">
                    <button type="submit" class="btn btn-outline-success rounded-pill px-3 shadow-sm fw-semibold">
                        <i class="fa-solid fa-check-double me-2"></i> تحديد الكل كمقروء
                    </button>
                </form>
            </div>
        </div>

        <!-- أداة البحث والتصفية -->
        <div class="card card-custom mb-4 p-3">
            <form method="GET" action="<?= url('/supervisor/notifications') ?>" class="row g-3 align-items-center">
                <div class="col-12 col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                        <input type="text" name="search" class="form-control bg-light border-0" placeholder="ابحث في نص الإشعار..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <select name="type" class="form-select bg-light border-0">
                        <option value="">جميع الأنواع</option>
                        <option value="report" <?= ($_GET['type'] ?? '') === 'report' ? 'selected' : '' ?>>تقارير</option>
                        <option value="request" <?= ($_GET['type'] ?? '') === 'request' ? 'selected' : '' ?>>طلبات تدريب</option>
                        <option value="visit" <?= ($_GET['type'] ?? '') === 'visit' ? 'selected' : '' ?>>زيارات ميدانية</option>
                        <option value="evaluation" <?= ($_GET['type'] ?? '') === 'evaluation' ? 'selected' : '' ?>>تقييمات</option>
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <button type="submit" class="btn btn-aqsa w-100 rounded-pill fw-semibold">تصفية</button>
                </div>
            </form>
        </div>

        <!-- قائمة الإشعارات -->
        <div class="card card-custom mb-4">
            <div class="card-body p-0">
                <?php 
                $notificationsList = isset($notifications) && is_array($notifications) ? $notifications : [];
                
                if(!empty($notificationsList)): 
                    foreach($notificationsList as $notification): 
                        $isUnread = empty($notification['is_read']);
                        $type = $notification['type'] ?? 'info';
                ?>
                <div class="notification-item d-flex align-items-center justify-content-between <?= $isUnread ? 'unread' : '' ?>">
                    <div class="d-flex align-items-center gap-3">
                        <!-- أيقونة تتغير حسب نوع الإشعار -->
                        <div class="icon-circle 
                            <?php 
                                if($type === 'report') echo 'bg-primary bg-opacity-10 text-primary';
                                elseif($type === 'request') echo 'bg-warning bg-opacity-10 text-warning';
                                elseif($type === 'visit') echo 'bg-success bg-opacity-10 text-success';
                                else echo 'bg-secondary bg-opacity-10 text-secondary';
                            ?>">
                            <i class="fa-solid 
                                <?php 
                                    if($type === 'report') echo 'fa-file-lines';
                                    elseif($type === 'request') echo 'fa-user-plus';
                                    elseif($type === 'visit') echo 'fa-calendar-check';
                                    else echo 'fa-bell';
                                ?>"></i>
                        </div>
                        
                        <div>
                            <h6 class="mb-1 fw-bold text-dark">
                                <?= htmlspecialchars($notification['title'] ?? 'تنبيه جديد') ?>
                                <?php if($isUnread): ?>
                                    <span class="badge bg-danger rounded-circle p-1 me-1" style="width: 8px; height: 8px; display: inline-block;"></span>
                                <?php endif; ?>
                            </h6>
                            <p class="text-muted small mb-0"><?= htmlspecialchars($notification['message'] ?? '') ?></p>
                        </div>
                    </div>

                    <div class="text-end ms-3">
                        <small class="text-muted d-block mb-2"><?= htmlspecialchars($notification['created_at'] ?? 'منذ قليل') ?></small>
                        <?php if(!empty($notification['target_url'])): ?>
                            <a href="<?= htmlspecialchars($notification['target_url']) ?>" class="btn btn-sm btn-outline-success rounded-pill px-3">
                                عرض التفاصيل
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php 
                    endforeach; 
                else: 
                ?>
                <div class="text-center py-5 text-muted">
                    <i class="fa-regular fa-bell-slash fs-2 d-block mb-2 text-secondary"></i>
                    لا توجد إشعارات حالياً.
                </div>
                <?php endif; ?>
            </div>
        </div>

    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>