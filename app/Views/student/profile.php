<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (!function_exists('url')) {
    function url($path) {
        return '/field-training-system/public' . $path;
    }
}

$student = $student ?? [];
$avatar = !empty($student['avatar']) ? url('/' . $student['avatar']) : null;

$specialization = trim((string) ($student['specialization'] ?? $student['academic_major'] ?? ''));
$supervisorName = trim((string) ($student['supervisor_name'] ?? ''));
$companyName    = trim((string) ($student['company_name'] ?? ''));

$specializationDisplay = $specialization !== '' ? $specialization : 'غير محدد';
$supervisorDisplay     = $supervisorName !== '' ? $supervisorName : 'لم يُعيَّن بعد';
$companyDisplay        = $companyName !== '' ? $companyName : 'لم يُعيَّن بعد';
$studentNumberDisplay  = trim((string) ($student['student_number'] ?? $student['university_number'] ?? ''));
if ($studentNumberDisplay === '') {
    $studentNumberDisplay = '---';
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الملف الشخصي - نظام التدريب الميداني</title>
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

        .dashboard-container { display: flex; min-height: 100vh; }
        .main-content { flex-grow: 1; padding: 30px; }

        .custom-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
            border: 1px solid rgba(128, 0, 32, 0.08);
            margin-bottom: 25px;
        }

        .avatar-wrapper {
            position: relative;
            width: 120px;
            height: 120px;
            margin: 0 auto 15px auto;
        }

        .profile-avatar-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--burgundy-main);
        }

        .profile-avatar-placeholder {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background-color: var(--burgundy-soft);
            color: var(--burgundy-main);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3.5rem;
            border: 3px solid var(--burgundy-main);
        }

        .upload-btn-badge {
            position: absolute;
            bottom: 2px;
            left: 2px;
            background: var(--burgundy-main);
            color: #fff;
            border-radius: 50%;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            transition: all 0.2s;
        }

        .upload-btn-badge:hover {
            background: var(--burgundy-dark);
            transform: scale(1.1);
        }

        .info-label {
            font-size: 0.85rem;
            color: #6c757d;
            font-weight: 600;
            margin-bottom: 3px;
        }

        .info-value {
            font-size: 1rem;
            font-weight: 700;
            color: var(--text-dark);
        }

        .btn-burgundy {
            background-color: var(--burgundy-main);
            color: #ffffff;
            padding: 8px 20px;
            border-radius: 10px;
            font-weight: 700;
        }

        .btn-burgundy:hover { background-color: var(--burgundy-dark); color: #ffffff; }
        .text-burgundy { color: var(--burgundy-main) !important; }
        .bg-burgundy-soft { background-color: var(--burgundy-soft) !important; }
    </style>
</head>
<body>

<div class="dashboard-container">
    
    <!-- السايدبار -->
    <?php 
    if (file_exists(__DIR__ . '/sidebar.php')) {
        include __DIR__ . '/sidebar.php';
    }
    ?>

    <main class="main-content">
        
        <!-- الهيدر -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-dark mb-1">
                    <i class="fa-solid fa-id-card text-burgundy me-2"></i> الملف الشخصي
                </h3>
                <p class="text-muted small mb-0">عرض كافة البيانات الأكاديمية والشخصية وتفاصيل جهة التدريب.</p>
            </div>
            <a href="<?= url('/student/settings') ?>" class="btn btn-burgundy">
                <i class="fa-solid fa-user-gear me-1"></i> تعديل البيانات
            </a>
        </div>

        <!-- أشرطة الرسائل والتنبيهات -->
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

        <div class="row g-4">
            <!-- الكارت الجانبي للصورة والشخصية -->
            <div class="col-lg-4">
                <div class="custom-card text-center">
                    
                    <!-- نموذج رفع الصورة -->
                    <form action="<?= url('/student/profile/upload-avatar') ?>" method="POST" enctype="multipart/form-data" id="avatarForm">
                        <div class="avatar-wrapper">
                            <?php if (!empty($student['avatar'])): ?>
                                <img src="<?= url('/' . $student['avatar']) ?>" alt="Avatar" class="profile-avatar-img">
                            <?php else: ?>
                                <div class="profile-avatar-placeholder">
                                    <i class="fa-solid fa-user"></i>
                                </div>
                            <?php endif; ?>

                            <label for="avatarInput" class="upload-btn-badge" title="تغيير الصورة الشخصية">
                                <i class="fa-solid fa-camera"></i>
                            </label>
                            <input type="file" name="avatar" id="avatarInput" accept="image/*" class="d-none" onchange="document.getElementById('avatarForm').submit();">
                        </div>
                    </form>

                    <h5 class="fw-bold mb-1 text-dark"><?= htmlspecialchars($student['full_name'] ?? $student['name'] ?? 'اسم الطالب') ?></h5>
                    <p class="text-muted small mb-2"><?= htmlspecialchars($studentNumberDisplay) ?></p>
                    
                    <span class="badge bg-burgundy-soft text-burgundy px-3 py-2 rounded-pill fw-bold">
                        <?= htmlspecialchars($specializationDisplay) ?>
                    </span>

                    <hr class="my-4">

                    <div class="text-start">
                        <div class="mb-3">
                            <div class="info-label"><i class="fa-solid fa-envelope me-1 text-burgundy"></i> البريد الإلكتروني</div>
                            <div class="info-value"><?= htmlspecialchars($student['email'] ?? '---') ?></div>
                        </div>
                        <div class="mb-3">
                            <div class="info-label"><i class="fa-solid fa-phone me-1 text-burgundy"></i> رقم الهاتف</div>
                            <div class="info-value" dir="ltr"><?= htmlspecialchars($student['phone'] ?? '---') ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- الكارت الأيمن للبيانات الأكاديمية وجهة التدريب -->
            <div class="col-lg-8">
                <!-- البيانات الأكاديمية -->
                <div class="custom-card">
                    <h5 class="fw-bold text-burgundy mb-3 pb-2 border-bottom">
                        <i class="fa-solid fa-graduation-cap me-2"></i> البيانات الأكاديمية
                    </h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="info-label"><i class="fa-solid fa-book me-1 text-burgundy"></i> التخصص</div>
                            <div class="info-value"><?= htmlspecialchars($specializationDisplay) ?></div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-label"><i class="fa-solid fa-user-tie me-1 text-burgundy"></i> المشرف الأكاديمي</div>
                            <div class="info-value"><?= htmlspecialchars($supervisorDisplay) ?></div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-label"><i class="fa-solid fa-building me-1 text-burgundy"></i> المؤسسة</div>
                            <div class="info-value"><?= htmlspecialchars($companyDisplay) ?></div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-label">الجامعة / الكلية</div>
                            <div class="info-value"><?= htmlspecialchars($student['university'] ?? 'جامعة الأقصى - كلية الادارة والتمويل') ?></div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-label">المعدل التراكمي</div>
                            <div class="info-value"><?= htmlspecialchars($student['gpa'] ?? '---') ?></div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-label">حالة التدريب</div>
                            <div class="info-value text-success">
                                <i class="fa-solid fa-circle-check me-1"></i> <?= htmlspecialchars($student['status'] ?? 'مستمر') ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- بيانات جهة التدريب -->
                <div class="custom-card">
                    <h5 class="fw-bold text-burgundy mb-3 pb-2 border-bottom">
                        <i class="fa-solid fa-building me-2"></i> بيانات جهة التدريب الميداني
                    </h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="info-label">تاريخ بدء التدريب</div>
                            <div class="info-value"><?= htmlspecialchars($student['start_date'] ?? '---') ?></div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-label">الساعات المطلوبة</div>
                            <div class="info-value"><?= htmlspecialchars($student['required_hours'] ?? '120') ?> ساعة تدريبية</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>