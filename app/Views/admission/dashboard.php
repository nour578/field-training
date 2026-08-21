<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'لوحة التحكم الأكاديمية' ?></title>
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

        .card-stat { border-right: 4px solid #800020; transition: transform 0.2s; }
        .card-stat:hover { transform: translateY(-3px); }
        
        .welcome-banner { background: linear-gradient(135deg, #800020 0%, #5c0017 100%); color: white; border-radius: 12px; padding: 2rem; position: relative; overflow: hidden; }
        .welcome-banner::after { content: "\f19d"; font-family: "Font Awesome 6 Free"; font-weight: 900; position: absolute; left: -20px; bottom: -30px; font-size: 10rem; color: rgba(255, 255, 255, 0.05); }
        .quick-action-btn { transition: all 0.2s; border: 1px solid #dee2e6; }
        .quick-action-btn:hover { background-color: rgba(128, 0, 32, 0.03); border-color: #800020; color: #800020; transform: translateY(-2px); }
    </style>
</head>
<body>

<div class="dashboard-container">
    
    <!-- السايدبار -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <h6 class="fw-bold mb-0"><i class="fa-solid fa-graduation-cap me-1 text-warning"></i> القبول والتسجيل</h6>
            <small class="text-white-50">جامعة الأقصى</small>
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
        
        <!-- الرسائل -->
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
        ?>

        <div class="d-flex justify-content-between align-items-center pt-2 pb-3 mb-4 border-bottom">
            <h1 class="h3 fw-bold text-dark"><?= $pageTitle ?? 'لوحة التحكم' ?></h1>
            <span class="text-muted">
                <i class="fa-solid fa-user-circle ms-1 text-danger"></i> 
                <?= $greeting ?>، <span class="fw-bold text-dark"><?= htmlspecialchars($user_name ?? 'موظف القبول والتسجيل') ?></span>
            </span>
        </div>

        <!-- لافتة الترحيب -->
        <div class="welcome-banner shadow-sm mb-4">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h2 class="fw-bold mb-2">أهلاً بك في نظام القبول والتسجيل</h2>
                    <p class="text-white-50 mb-0">جامعة الأقصى - إدارة بيانات الطلاب، عمليات التسجيل الأكاديمي، ومتابعة السجلات والدرجات بكفاءة وسهولة.</p>
                </div>
                <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                    <span class="badge bg-light text-dark px-3 py-2 fw-bold shadow-sm">
                        <i class="fa-solid fa-calendar-days text-danger ms-1"></i>
                        <?= htmlspecialchars((string) ($current_semester_label ?? 'غير محدد')) ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- بطاقات الإحصائيات المرتبطة بأقسام السايدبار -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card card-stat shadow-sm p-3 bg-white rounded border-0 h-100">
                    <div class="card-body">
                        <h6 class="card-title text-muted">إجمالي الطلاب المسجلين</h6>
                        <h3 class="fw-bold text-dark mt-2"><?= number_format((int) ($total_students_count ?? 0)) ?></h3>
                        <a href="http://localhost/field-training-system/public/admission/students" class="small text-decoration-none text-danger mt-2 d-inline-block">إدارة الطلاب <i class="fa-solid fa-arrow-left ms-1"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card card-stat shadow-sm p-3 bg-white rounded border-0 h-100" style="border-right-color: #0d6efd;">
                    <div class="card-body">
                        <h6 class="card-title text-muted">عمليات التسجيل النشطة</h6>
                        <h3 class="fw-bold text-dark mt-2"><?= number_format((int) ($active_registrations_count ?? 0)) ?></h3>
                        <a href="http://localhost/field-training-system/public/admission/registration" class="small text-decoration-none text-primary mt-2 d-inline-block">عمليات التسجيل <i class="fa-solid fa-arrow-left ms-1"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card card-stat shadow-sm p-3 bg-white rounded border-0 h-100" style="border-right-color: #198754;">
                    <div class="card-body">
                        <h6 class="card-title text-muted">السجلات الأكاديمية</h6>
                        <h3 class="fw-bold text-dark mt-2"><?= number_format((int) ($academic_records_count ?? 0)) ?></h3>
                        <a href="http://localhost/field-training-system/public/admission/records" class="small text-decoration-none text-success mt-2 d-inline-block">السجلات الأكاديمية <i class="fa-solid fa-arrow-left ms-1"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card card-stat shadow-sm p-3 bg-white rounded border-0 h-100" style="border-right-color: #ffc107;">
                    <div class="card-body">
                        <h6 class="card-title text-muted">المساقات المرصودة درجاتها</h6>
                        <h3 class="fw-bold text-dark mt-2"><?= number_format((int) ($graded_courses_count ?? 0)) ?></h3>
                        <a href="http://localhost/field-training-system/public/admission/grades" class="small text-decoration-none text-warning mt-2 d-inline-block">رصد الدرجات <i class="fa-solid fa-arrow-left ms-1"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <!-- طلبات التدريب المعلقة -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="fa-solid fa-inbox me-2 text-danger"></i>
                    طلبات التدريب المعلقة
                </h5>
                <span class="badge bg-warning text-dark">
                    <?= number_format((int) ($pending_requests_count ?? count($pending_students ?? []))) ?> طلب
                </span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-end">#</th>
                                <th class="text-end">اسم الطالب</th>
                                <th class="text-end">الرقم الجامعي</th>
                                <th class="text-end">البريد الإلكتروني</th>
                                <th class="text-end">تاريخ الطلب</th>
                                <th class="text-end">الإجراء</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($pending_students)): ?>
                                <?php foreach ($pending_students as $index => $request): ?>
                                    <tr>
                                        <td class="text-end"><?= $index + 1 ?></td>
                                        <td class="text-end fw-semibold">
                                            <?= htmlspecialchars((string) ($request['full_name'] ?? $request['student_name'] ?? '-')) ?>
                                        </td>
                                        <td class="text-end">
                                            <?= htmlspecialchars((string) ($request['university_number'] ?? '-')) ?>
                                        </td>
                                        <td class="text-end">
                                            <?= htmlspecialchars((string) ($request['email'] ?? '-')) ?>
                                        </td>
                                        <td class="text-end">
                                            <?= htmlspecialchars((string) ($request['application_date'] ?? $request['created_at'] ?? '-')) ?>
                                        </td>
                                        <td class="text-end text-nowrap">
                                            <form action="http://localhost/field-training-system/public/admission/updateStudentStatus"
                                                  method="POST"
                                                  class="d-inline">
                                                <input type="hidden" name="request_id" value="<?= (int) ($request['request_id'] ?? 0) ?>">
                                                <input type="hidden" name="student_id" value="<?= (int) ($request['student_id'] ?? 0) ?>">
                                                <input type="hidden" name="status" value="approved">
                                                <button type="submit" class="btn btn-sm btn-success" title="قبول">
                                                    <i class="fa-solid fa-check"></i> قبول
                                                </button>
                                            </form>
                                            <form action="http://localhost/field-training-system/public/admission/updateStudentStatus"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('هل أنت متأكد من رفض هذا الطلب؟');">
                                                <input type="hidden" name="request_id" value="<?= (int) ($request['request_id'] ?? 0) ?>">
                                                <input type="hidden" name="student_id" value="<?= (int) ($request['student_id'] ?? 0) ?>">
                                                <input type="hidden" name="status" value="rejected">
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="رفض">
                                                    <i class="fa-solid fa-xmark"></i> رفض
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        لا توجد طلبات معلقة حالياً.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- اختصارات التنقل السريع للخدمات الأكاديمية -->
        <div class="row">
            <div class="col-lg-8 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="mb-0 fw-bold text-dark"><i class="fa-solid fa-compass me-2 text-secondary"></i> الوصول السريع لأقسام النظام</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <a href="http://localhost/field-training-system/public/admission/students" class="quick-action-btn p-3 rounded d-flex align-items-center text-decoration-none text-dark bg-white shadow-sm">
                                    <div class="bg-light p-3 rounded text-danger ms-3">
                                        <i class="fa-solid fa-users-gear fa-lg"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-1">إدارة الطلاب</h6>
                                        <small class="text-muted">عرض وتحديث بيانات وبيانات الطلاب</small>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-6">
                                <a href="http://localhost/field-training-system/public/admission/registration" class="quick-action-btn p-3 rounded d-flex align-items-center text-decoration-none text-dark bg-white shadow-sm">
                                    <div class="bg-light p-3 rounded text-primary ms-3">
                                        <i class="fa-solid fa-file-pen fa-lg"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-1">عمليات التسجيل</h6>
                                        <small class="text-muted">متابعة السحب والإضافة والطلبات</small>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-6">
                                <a href="http://localhost/field-training-system/public/admission/records" class="quick-action-btn p-3 rounded d-flex align-items-center text-decoration-none text-dark bg-white shadow-sm">
                                    <div class="bg-light p-3 rounded text-success ms-3">
                                        <i class="fa-solid fa-book-open fa-lg"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-1">السجلات الأكاديمية</h6>
                                        <small class="text-muted">الخطط والخطوط البيانية للطلبة</small>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-6">
                                <a href="http://localhost/field-training-system/public/admission/grades" class="quick-action-btn p-3 rounded d-flex align-items-center text-decoration-none text-dark bg-white shadow-sm">
                                    <div class="bg-light p-3 rounded text-warning ms-3">
                                        <i class="fa-solid fa-square-poll-vertical fa-lg"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-1">رصد الدرجات</h6>
                                        <small class="text-muted">إدخال واعتماد درجات الفصول</small>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- إرشادات نظام القبول والتسجيل -->
            <div class="col-lg-4 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="mb-0 fw-bold text-dark"><i class="fa-solid fa-circle-info me-2 text-danger"></i> إرشادات النظام</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3 pb-3 border-bottom">
                            <h6 class="fw-bold text-dark small mb-1"><i class="fa-solid fa-check text-success ms-1"></i> اعتماد التسجيل</h6>
                            <p class="text-muted small mb-0">تأكد من مراجعة الشروط الأكاديمية قبل اعتماد جداول الطلاب عبر صفحة عمليات التسجيل.</p>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark small mb-1"><i class="fa-solid fa-headset text-primary ms-1"></i> الدعم الفني</h6>
                            <p class="text-muted small mb-0">لأي استفسار تقني أو إداري، يمكنك زيارة صفحة <a href="http://localhost/field-training-system/public/admission/help" class="text-decoration-none fw-bold text-danger">المساعدة</a>.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>