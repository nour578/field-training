<?php
/**
 * نظام إدارة التدريب الميداني - جامعة الأقصى
 * صفحة تسجيل الدخول (Login View)
 */

// 1. تحديد المسار المباشر لملفات الـ layouts بشكل متوافق ومتين
$layoutsDir = __DIR__ . '/../layouts';
if (!file_exists($layoutsDir . '/header.php')) {$layoutsDir = __DIR__ . '/../Layouts';
}

if (file_exists($layoutsDir . '/header.php')) {
    require_once $layoutsDir . '/header.php';
}

// 2. حساب المسار الأساسي (Base URL) ديناميكياً بدون تثبيت localhost
$scriptDir = dirname($_SERVER['SCRIPT_NAME'] ?? '');
$baseUrl = rtrim(str_replace('\\', '/',$scriptDir), '/');
?>

<!-- تنسيقات الصفحة العصرية والألوان -->
<style>
    :root {
        --primary-color: #800020; /* عنابي فاخر */
        --primary-hover: #600018;
        --accent-gold: #d4af37;   /* ذهبي */
    }

    body {
        background-color: #f4f6f9;
    }

    /* إخفاء شريط الهيدر العلوي لعدم التكرار بصفحة اللوجن */
    .main-navbar {
        display: none !important;
    }

    /* كارت تسجيل الدخول */
    .card-login {
        border-radius: 2rem !important;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08) !important;
        border: none !important;
        background: #ffffff;
    }

    /* الهيدر المنحني العنابي */
    .card-header-curved {
        background: linear-gradient(135deg, #800020 0%, #4a0013 100%);
        border-bottom-left-radius: 50% 30px !important;
        border-bottom-right-radius: 50% 30px !important;
        padding-top: 2.5rem;
        padding-bottom: 3.5rem;
        border: none !important;
    }

    /* حاوية الشعار الدائرية */
    .logo-container {
        width: 95px;
        height: 95px;
        background: #ffffff;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        border: 3px solid var(--accent-gold);
        margin-top: -50px;
        transition: transform 0.3s ease;
    }

    .logo-container:hover {
        transform: scale(1.05);
    }

    /* أزرار وحقول الإدخال */
    .btn-custom-primary {
        background-color: var(--primary-color);
        color: #fff;
        border: none;
        transition: all 0.3s ease;
    }

    .btn-custom-primary:hover {
        background-color: var(--primary-hover);
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(128, 0, 32, 0.3) !important;
    }

    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(128, 0, 32, 0.15);
    }

    .badge-user-type {
        background-color: #f8f9fa;
        color: #495057;
        font-weight: 600;
        border: 1px solid #e9ecef;
        padding: 5px 10px;
        border-radius: 50rem;
    }
</style>

<div class="row justify-content-center align-items-center min-vh-100 py-4">
    <div class="col-md-6 col-lg-5 col-xl-4">
        
        <!-- بطاقة تسجيل الدخول -->
        <div class="card card-login overflow-hidden">
            
            <!-- الهيدر العنابي المنحني -->
            <div class="card-header-curved text-center text-white position-relative">
                <h4 class="fw-bold mb-1" style="letter-spacing: 0.5px;">جامعة الأقصى</h4>
                <p class="small text-white-50 mb-0">Al-Aqsa University</p>
            </div>

            <!-- الشعار الدائري مع مسار ديناميكي للأسيتس -->
            <div class="text-center">
                <div class="logo-container">
                    <img src="<?= $baseUrl ?>/images/logo.jpg" 
                         alt="شعار جامعة الأقصى" 
                         class="img-fluid p-1" 
                         style="max-height: 75px; width: auto;"
                         onerror="this.onerror=null; this.src='https://upload.wikimedia.org/wikipedia/commons/thumb/c/c2/Al-Aqsa_University_logo.png/300px-Al-Aqsa_University_logo.png';">
                </div>
            </div>

            <div class="card-body px-4 pt-3 pb-4">
                
                <!-- العنوان الرئيسي -->
                <div class="text-center mb-4">
                    <h5 class="fw-bold text-dark mb-1">نظام إدارة التدريب الميداني</h5>
                    <span class="badge px-3 py-1 text-uppercase" style="background-color: rgba(128, 0, 32, 0.1); color: var(--primary-color); font-size: 0.75rem;">البوابة الموحدة</span>
                </div>

                <!-- رسائل الخطأ والنجاح -->
                <?php if (class_exists('App\Core\Session') && ($error = \App\Core\Session::getFlash('error'))): ?>
                    <div class="alert alert-danger alert-dismissible fade show small rounded-3" role="alert">
                        <i class="fa-solid fa-circle-exclamation me-1"></i> 
                        <?= class_exists('App\Core\Security') ? \App\Core\Security::sanitize($error) : htmlspecialchars($error) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (class_exists('App\Core\Session') && ($success = \App\Core\Session::getFlash('success'))): ?>
                    <div class="alert alert-success alert-dismissible fade show small rounded-3" role="alert">
                        <i class="fa-solid fa-circle-check me-1"></i> 
                        <?= class_exists('App\Core\Security') ? \App\Core\Security::sanitize($success) : htmlspecialchars($success) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- نموذج الدخول مع مسار إرسال ديناميكي (POST) -->
                <form action="<?= $baseUrl ?>/login" method="POST">
                    <?php if (class_exists('App\Core\CSRF') && method_exists('App\Core\CSRF', 'field')): ?>
                        <?= \App\Core\CSRF::field() ?>
                    <?php endif; ?>

                    <!-- حقل البريد الإلكتروني / اسم المستخدم -->
                    <div class="mb-3">
                        <label for="email" class="form-label fw-bold text-secondary small">البريد الإلكتروني / اسم المستخدم</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-envelope"></i></span>
                            <input type="text" name="email" id="email" class="form-control bg-light border-start-0" placeholder="user@alaqsa.edu.ps" required autofocus>
                        </div>
                    </div>

                    <!-- حقل كلمة المرور -->
                    <div class="mb-3">
                        <label for="password" class="form-label fw-bold text-secondary small">كلمة المرور</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-key"></i></span>
                            <input type="password" name="password" id="password" class="form-control bg-light border-start-0" placeholder="••••••••" required>
                        </div>
                    </div>

                    <!-- خيارات التذكر واسترجاع كلمة المرور -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label small text-muted" for="remember">تذكرني</label>
                        </div>
                        <a href="#" class="small text-decoration-none fw-semibold" style="color: var(--primary-color);">نسيت كلمة المرور؟</a>
                    </div>

                    <!-- زر التقديم -->
                    <button type="submit" class="btn btn-custom-primary w-100 py-2.5 fw-bold rounded-3 shadow-sm mb-3">
                        <i class="fa-solid fa-right-to-bracket me-1"></i> تسجيل الدخول
                    </button>
                </form>

                <!-- شارات توضح الفئات -->
                <div class="mt-4 pt-3 border-top text-center">
                    <p class="text-muted extra-small mb-2" style="font-size: 0.78rem;">متاح للدخول من قبل:</p>
                    <div class="d-flex justify-content-center gap-1 flex-wrap">
                        <span class="badge badge-user-type small"><i class="fa-solid fa-user-graduate me-1 text-warning"></i>الطلاب</span>
                        <span class="badge badge-user-type small"><i class="fa-solid fa-chalkboard-user me-1 text-info"></i>المشرفين</span>
                        <span class="badge badge-user-type small"><i class="fa-solid fa-building me-1 text-success"></i>المؤسسات</span>
                        <span class="badge badge-user-type small"><i class="fa-solid fa-user-shield me-1 text-danger"></i>الإدارة</span>
                    </div>
                </div>

            </div>

            <!-- أسفل الكارت -->
            <div class="card-footer bg-light text-center py-3 border-0">
                <span class="small text-muted">جميع الحقوق محفوظة &copy; <?= date('Y') ?> - جامعة الأقصى</span>
            </div>

        </div>

    </div>
</div>

<?php 
if (file_exists($layoutsDir . '/footer.php')) {
    require_once $layoutsDir . '/footer.php'; 
}
?>