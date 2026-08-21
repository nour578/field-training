<?php
// بدء الجلسة لجلب بيانات الدكتور المسجل
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/*
 * بيانات المشرف تأتي من SupervisorController::settings()
 * مباشرة من قاعدة البيانات للمستخدم المسجل حالياً.
 * لا نضع أسماء/بريد/كلية افتراضية حتى لا تظهر بيانات وهمية.
 */
$supervisor = (isset($supervisor) && is_array($supervisor)) ? $supervisor : [];

$supervisorName       = $supervisor['full_name'] ?? $_SESSION['supervisor_name'] ?? $_SESSION['user_name'] ?? '';
$supervisorEmail      = $supervisor['email'] ?? $_SESSION['supervisor_email'] ?? '';
$supervisorPhone      = $supervisor['phone'] ?? $_SESSION['supervisor_phone'] ?? '';
$supervisorDepartment = $supervisor['department'] ?? $_SESSION['supervisor_department'] ?? '';
$supervisorCollege    = $supervisor['college'] ?? $_SESSION['supervisor_college'] ?? '';
$supervisorImage      = $supervisor['profile_image'] ?? $_SESSION['profile_image'] ?? '';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إعدادات الحساب - المشرف الأكاديمي</title>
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

        .main-content { 
            flex-grow: 1; 
            padding: 30px; 
            min-width: 0; 
        }

        .card-custom {
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            background: #ffffff;
            overflow: hidden;
        }

        .nav-pills-custom .nav-link {
            color: #555;
            font-weight: 600;
            padding: 12px 20px;
            border-radius: 10px;
            margin-bottom: 8px;
            transition: all 0.3s ease;
        }

        .nav-pills-custom .nav-link.active {
            background-color: var(--aqsa-green);
            color: #ffffff;
        }

        .nav-pills-custom .nav-link:hover:not(.active) {
            background-color: var(--aqsa-green-light);
            color: var(--aqsa-green);
        }

        .avatar-upload {
            position: relative;
            max-width: 130px;
            margin: 0 auto;
        }

        .avatar-preview {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            background-color: var(--aqsa-green-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: var(--aqsa-green);
            font-weight: bold;
            border: 3px solid var(--aqsa-green);
            overflow: hidden;
            background-size: cover;
            background-position: center;
        }

        .avatar-edit {
            position: absolute;
            right: 5px;
            bottom: 5px;
            z-index: 1;
        }

        .avatar-edit input {
            display: none;
        }

        .avatar-edit label {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: 100%;
            background: var(--aqsa-green);
            color: #fff;
            cursor: pointer;
            box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.2);
            transition: all .3s ease;
        }

        .avatar-edit label:hover {
            background: #08532f;
            transform: scale(1.05);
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

        .form-control:focus, .form-select:focus {
            border-color: var(--aqsa-green);
            box-shadow: 0 0 0 0.25rem rgba(10, 107, 61, 0.15);
        }
    </style>
</head>
<body>

<div class="dashboard-container">
    
    <!-- 🟢 استدعاء السايدبار الموحد بالأخضر -->
    <?php include __DIR__ . '/sidebar.php'; ?>

    <!-- 🟢 المحتوى الرئيسي -->
    <main class="main-content">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1 text-dark">
                    إعدادات الحساب - د. <span class="text-aqsa"><?= htmlspecialchars($supervisorName) ?></span>
                </h3>
                <p class="text-muted mb-0">إدارة الملف الشخصي، تغيير كلمة المرور، وتفضيلات النظام.</p>
            </div>
        </div>

        <?php if(isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i> <?= $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if(isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                <i class="fa-solid fa-circle-exclamation me-2"></i> <?= $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- تبويبات الإعدادات -->
            <div class="col-12 col-md-4 col-lg-3">
                <div class="card card-custom p-3">
                    <div class="nav flex-column nav-pills nav-pills-custom" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                        <button class="nav-link active text-start" id="profile-tab" data-bs-toggle="pill" data-bs-target="#profile" type="button" role="tab">
                            <i class="fa-regular fa-user me-2"></i> الملف الشخصي
                        </button>
                        <button class="nav-link text-start" id="security-tab" data-bs-toggle="pill" data-bs-target="#security" type="button" role="tab">
                            <i class="fa-solid fa-lock me-2"></i> الأمان وكلمة المرور
                        </button>
                        <button class="nav-link text-start" id="notifications-settings-tab" data-bs-toggle="pill" data-bs-target="#notifications-settings" type="button" role="tab">
                            <i class="fa-regular fa-bell me-2"></i> تفضيلات الإشعارات
                        </button>
                    </div>
                </div>
            </div>

            <!-- محتوى التبويبات -->
            <div class="col-12 col-md-8 col-lg-9">
                <div class="tab-content" id="v-pills-tabContent">
                    
                    <!-- 1. الملف الشخصي (يدعم رفع الصورة + تعديل القسم والكلية) -->
                    <div class="tab-pane fade show active" id="profile" role="tabpanel">
                        <div class="card card-custom p-4">
                            <h5 class="fw-bold text-dark mb-4 border-bottom pb-3">
                                <i class="fa-regular fa-id-card text-aqsa me-2"></i> تعديل البيانات الشخصية
                            </h5>
                            
                            <!-- أضفنا enctype لدعم رفع الملفات (Images) -->
                            <form action="/field-training-system/public/supervisor/settings/update-profile" method="POST" enctype="multipart/form-data">
                                <div class="mb-4 text-center">
                                    <div class="avatar-upload mb-2">
                                        <div class="avatar-preview" id="imagePreview" style="<?= !empty($supervisorImage) ? 'background-image: url(/field-training-system/public/uploads/supervisors/' . htmlspecialchars($supervisorImage) . ');' : '' ?>">
                                            <?php if(empty($supervisorImage)): ?>
                                                <?= mb_substr($supervisorName, 0, 1, 'UTF-8') ?>
                                            <?php endif; ?>
                                        </div>
                                        <div class="avatar-edit">
                                            <input type="file" id="imageUpload" name="profile_image" accept=".png, .jpg, .jpeg">
                                            <label for="imageUpload" title="اختر صورة جديدة"><i class="fa-solid fa-camera"></i></label>
                                        </div>
                                    </div>
                                    <small class="text-muted">المشرف الأكاديمي - جامعة الأقصى</small>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-dark">الاسم الكامل</label>
                                        <input type="text" name="name" class="form-control bg-light" value="<?= htmlspecialchars($supervisorName) ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-dark">البريد الإلكتروني الجامعي</label>
                                        <input type="email" name="email" class="form-control bg-light" value="<?= htmlspecialchars($supervisorEmail) ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-dark">رقم الهاتف / الجوال</label>
                                        <input type="text" name="phone" class="form-control bg-light" value="<?= htmlspecialchars($supervisorPhone) ?>" placeholder="059xxxxxxx">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-dark">الكلية</label>
                                        <select name="college" class="form-select bg-light">
                                            <?php if($supervisorCollege !== '' && !in_array($supervisorCollege, ['كلية الإدارة والتمويل','كلية تكنولوجيا المعلومات','كلية الهندسة والعلوم التطبيقية','كلية التربية'], true)): ?>
                                                <option value="<?= htmlspecialchars($supervisorCollege) ?>" selected><?= htmlspecialchars($supervisorCollege) ?></option>
                                            <?php endif; ?>
                                            <option value="كلية الإدارة والتمويل" <?= ($supervisorCollege == 'كلية الإدارة والتمويل') ? 'selected' : '' ?>>كلية الإدارة والتمويل</option>
                                            <option value="كلية تكنولوجيا المعلومات" <?= ($supervisorCollege == 'كلية تكنولوجيا المعلومات') ? 'selected' : '' ?>>كلية تكنولوجيا المعلومات</option>
                                            <option value="كلية الهندسة والعلوم التطبيقية" <?= ($supervisorCollege == 'كلية الهندسة والعلوم التطبيقية') ? 'selected' : '' ?>>كلية الهندسة والعلوم التطبيقية</option>
                                            <option value="كلية التربية" <?= ($supervisorCollege == 'كلية التربية') ? 'selected' : '' ?>>كلية التربية</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label fw-semibold text-dark">القسم الأكاديمي</label>
                                        <select name="department" class="form-select bg-light">
                                            <?php if($supervisorDepartment !== '' && !in_array($supervisorDepartment, ['نظم المعلومات الإدارية (MIS)','إدارة الأعمال','المحاسبة والتمويل'], true)): ?>
                                                <option value="<?= htmlspecialchars($supervisorDepartment) ?>" selected><?= htmlspecialchars($supervisorDepartment) ?></option>
                                            <?php endif; ?>
                                            <option value="نظم المعلومات الإدارية (MIS)" <?= ($supervisorDepartment == 'نظم المعلومات الإدارية (MIS)') ? 'selected' : '' ?>>نظم المعلومات الإدارية (MIS)</option>
                                            <option value="إدارة الأعمال" <?= ($supervisorDepartment == 'إدارة الأعمال') ? 'selected' : '' ?>>إدارة الأعمال</option>
                                            <option value="المحاسبة والتمويل" <?= ($supervisorDepartment == 'المحاسبة والتمويل') ? 'selected' : '' ?>>المحاسبة والتمويل</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mt-4 text-end">
                                    <button type="submit" class="btn btn-aqsa rounded-pill px-4 fw-semibold">
                                        <i class="fa-solid fa-floppy-disk me-2"></i> حفظ التغييرات
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- 2. الأمان وكلمة المرور -->
                    <div class="tab-pane fade" id="security" role="tabpanel">
                        <div class="card card-custom p-4">
                            <h5 class="fw-bold text-dark mb-4 border-bottom pb-3">
                                <i class="fa-solid fa-shield-halved text-aqsa me-2"></i> تغيير كلمة المرور
                            </h5>

                            <form action="/field-training-system/public/supervisor/settings/update-password" method="POST">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold text-dark">كلمة المرور الحالية</label>
                                    <input type="password" name="current_password" class="form-control bg-light" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold text-dark">كلمة المرور الجديدة</label>
                                    <input type="password" name="new_password" class="form-control bg-light" required>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label fw-semibold text-dark">تأكيد كلمة المرور الجديدة</label>
                                    <input type="password" name="confirm_password" class="form-control bg-light" required>
                                </div>

                                <div class="text-end">
                                    <button type="submit" class="btn btn-aqsa rounded-pill px-4 fw-semibold">
                                        <i class="fa-solid fa-key me-2"></i> تحديث كلمة المرور
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- 3. تفضيلات الإشعارات -->
                    <div class="tab-pane fade" id="notifications-settings" role="tabpanel">
                        <div class="card card-custom p-4">
                            <h5 class="fw-bold text-dark mb-4 border-bottom pb-3">
                                <i class="fa-solid fa-sliders text-aqsa me-2"></i> إعدادات التنبيهات
                            </h5>

                            <form action="/field-training-system/public/supervisor/settings/update-notifications" method="POST">
                                <div class="form-check form-switch mb-3 dir-rtl">
                                    <input class="form-check-input ms-0 me-3" type="checkbox" id="email_notif" name="email_notif" checked>
                                    <label class="form-check-label fw-semibold text-dark" for="email_notif">
                                        استلام تنبيهات البريد الإلكتروني عند تسليم تقرير جديد
                                    </label>
                                </div>
                                <div class="form-check form-switch mb-3 dir-rtl">
                                    <input class="form-check-input ms-0 me-3" type="checkbox" id="visit_notif" name="visit_notif" checked>
                                    <label class="form-check-label fw-semibold text-dark" for="visit_notif">
                                        تذكير بمواعيد الزيارات الميدانية المجدولة
                                    </label>
                                </div>
                                <div class="form-check form-switch mb-4 dir-rtl">
                                    <input class="form-check-input ms-0 me-3" type="checkbox" id="request_notif" name="request_notif" checked>
                                    <label class="form-check-label fw-semibold text-dark" for="request_notif">
                                        إشعار فور تقديم طالب لطلب تدريب جديد
                                    </label>
                                </div>

                                <div class="text-end">
                                    <button type="submit" class="btn btn-aqsa rounded-pill px-4 fw-semibold">
                                        <i class="fa-solid fa-check me-2"></i> حفظ التفضيلات
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </main>
</div>

<!-- JavaScript لمعاينة الصورة فور اختيارها -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById("imageUpload").addEventListener("change", function(event) {
        if (event.target.files && event.target.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                var preview = document.getElementById('imagePreview');
                preview.style.backgroundImage = 'url(' + e.target.result + ')';
                preview.innerHTML = ''; // إزالة الحرف الأول والاكتفاء بعرض الصورة
            }
            reader.readAsDataURL(event.target.files[0]);
        }
    });
</script>
</body>
</html>