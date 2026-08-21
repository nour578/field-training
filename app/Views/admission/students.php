<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'إدارة الطلاب' ?></title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        .main-content {
            flex: 1;
            padding: 2.5rem;
            overflow-y: auto;
        }

        .sidebar {
            width: 260px;
            background: #ffffff;
            box-shadow: -2px 0 15px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            flex-shrink: 0;
        }

        .sidebar-header {
            padding: 1.5rem 1rem;
            background: linear-gradient(135deg, #800020 0%, #4a0013 100%);
            color: #fff;
            text-align: center;
        }

        .sidebar-menu {
            list-style: none;
            padding: 1rem 0;
            margin: 0;
        }

        .sidebar-menu .menu-header {
            font-size: 0.75rem;
            text-transform: uppercase;
            color: #adb5bd;
            font-weight: 700;
            padding: 0.75rem 1.5rem 0.25rem;
        }

        .sidebar-menu li a {
            display: flex;
            align-items: center;
            padding: 0.85rem 1.5rem;
            color: #495057;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.92rem;
            border-left: 4px solid transparent;
            transition: all 0.2s ease;
        }

        .sidebar-menu li a i {
            width: 25px;
            font-size: 1.1rem;
            margin-left: 10px;
            color: #6c757d;
        }

        .sidebar-menu li.active a,
        .sidebar-menu li a:hover {
            color: #800020;
            background-color: rgba(128, 0, 32, 0.05);
            border-left-color: #800020;
        }

        .sidebar-menu li.active a i,
        .sidebar-menu li a:hover i {
            color: #800020;
        }
    </style>
</head>
<body>

<div class="dashboard-container">

    <aside class="sidebar">
        <div class="sidebar-header">
            <h6 class="fw-bold mb-0">
                <i class="fa-solid fa-graduation-cap me-1 text-warning"></i>
                القبول والتسجيل
            </h6>
            <small class="text-white-50">النظام الأكاديمي</small>
        </div>

        <ul class="sidebar-menu">
            <li class="menu-header">الرئيسية</li>
            <li class="<?= ($currentPage ?? '') === 'dashboard' ? 'active' : '' ?>">
                <a href="http://localhost/field-training-system/public/admission/dashboard">
                    <i class="fa-solid fa-chart-pie"></i> لوحة التحكم
                </a>
            </li>

            <li class="menu-header">الأقسام الأكاديمية</li>
            <li class="<?= ($currentPage ?? '') === 'students' ? 'active' : '' ?>">
                <a href="http://localhost/field-training-system/public/admission/students">
                    <i class="fa-solid fa-users-gear"></i> إدارة الطلاب
                </a>
            </li>

            <li class="<?= ($currentPage ?? '') === 'registration' ? 'active' : '' ?>">
                <a href="http://localhost/field-training-system/public/admission/registration">
                    <i class="fa-solid fa-file-pen"></i> عمليات التسجيل
                </a>
            </li>

            <li class="<?= ($currentPage ?? '') === 'academic_records' ? 'active' : '' ?>">
                <a href="http://localhost/field-training-system/public/admission/records">
                    <i class="fa-solid fa-book-open"></i> السجلات الأكاديمية
                </a>
            </li>

            <li class="<?= ($currentPage ?? '') === 'grades' ? 'active' : '' ?>">
                <a href="http://localhost/field-training-system/public/admission/grades">
                    <i class="fa-solid fa-square-poll-vertical"></i> رصد الدرجات
                </a>
            </li>

            <li class="<?= ($currentPage ?? '') === 'evaluations' ? 'active' : '' ?>">
                <a href="http://localhost/field-training-system/public/admission/evaluations">
                    <i class="fa-solid fa-star"></i> تقييمات التدريب
                </a>
            </li>

            <li class="menu-header">النظام</li>
            <li class="<?= ($currentPage ?? '') === 'settings' ? 'active' : '' ?>">
                <a href="http://localhost/field-training-system/public/admission/settings">
                    <i class="fa-solid fa-sliders"></i> الإعدادات
                </a>
            </li>

            <li class="<?= ($currentPage ?? '') === 'help' ? 'active' : '' ?>">
                <a href="http://localhost/field-training-system/public/admission/help">
                    <i class="fa-solid fa-circle-question"></i> المساعدة
                </a>
            </li>

            <li class="menu-header">الحساب</li>
            <li>
                <a href="http://localhost/field-training-system/public/logout" class="text-danger">
                    <i class="fa-solid fa-right-from-bracket text-danger"></i> تسجيل الخروج
                </a>
            </li>
        </ul>
    </aside>

    <main class="main-content">

        <?php
        $successMsg = \App\Core\Session::getFlash('success');
        $errorMsg = \App\Core\Session::getFlash('error');
        ?>
        <?php if (!empty($successMsg)): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <?= htmlspecialchars((string) $successMsg) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($errorMsg)): ?>
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <?= htmlspecialchars((string) $errorMsg) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php
        $hour = (int) date('H');
        $greeting = ($hour >= 4 && $hour < 12) ? 'صباح الخير' : 'مساء الخير';
        $userName = $_SESSION['user']['full_name'] ?? 'موظف القبول والتسجيل';
        ?>

        <div class="d-flex justify-content-between align-items-center pt-2 pb-3 mb-4 border-bottom">
            <h1 class="h3 fw-bold text-dark">
                <i class="fa-solid fa-users-gear ms-2 text-secondary"></i>
                <?= htmlspecialchars((string) ($pageTitle ?? 'إدارة الطلاب')) ?>
            </h1>

            <span class="text-muted">
                <i class="fa-solid fa-user-circle ms-1 text-danger"></i>
                <?= $greeting ?>،
                <span class="fw-bold text-dark"><?= htmlspecialchars((string) $userName) ?></span>
            </span>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-dark">قائمة جميع الطلاب المسجلين</h5>
                <span class="badge bg-primary">
                    إجمالي الطلاب: <?= count($students ?? []) ?>
                </span>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle text-start">
                        <thead>
                        <tr>
                            <th class="text-end">#</th>
                            <th class="text-end">اسم الطالب</th>
                            <th class="text-end">الرقم الجامعي</th>
                            <th class="text-end">البريد الإلكتروني</th>
                            <th class="text-end">الهاتف</th>
                            <th class="text-end">المستوى</th>
                            <th class="text-end">حالة الطلب</th>
                            <th class="text-end">حالة الحساب</th>
                            <th class="text-end">الإجراءات</th>
                        </tr>
                        </thead>

                        <tbody>
                        <?php if (!empty($students)): ?>
                            <?php foreach ($students as $index => $student): ?>
                                <tr>
                                    <td class="text-end"><?= $index + 1 ?></td>
                                    <td class="text-end fw-semibold">
                                        <?= htmlspecialchars((string) ($student['full_name'] ?? 'غير متوفر')) ?>
                                    </td>
                                    <td class="text-end">
                                        <?= htmlspecialchars((string) ($student['university_number'] ?? '-')) ?>
                                    </td>
                                    <td class="text-end">
                                        <?= htmlspecialchars((string) ($student['email'] ?? '-')) ?>
                                    </td>
                                    <td class="text-end">
                                        <?= htmlspecialchars((string) ($student['phone'] ?? '-')) ?>
                                    </td>
                                    <td class="text-end">
                                        <?= htmlspecialchars((string) ($student['academic_level'] ?? '-')) ?>
                                    </td>

                                    <td class="text-end">
                                        <?php
                                        $status = strtolower(trim((string) ($student['status'] ?? 'no_request')));

                                        switch ($status) {
                                            case 'approved':
                                                echo '<span class="badge bg-success">مقبول</span>';
                                                break;
                                            case 'rejected':
                                                echo '<span class="badge bg-danger">مرفوض</span>';
                                                break;
                                            case 'pending':
                                                echo '<span class="badge bg-warning text-dark">معلق</span>';
                                                break;
                                            case 'completed':
                                                echo '<span class="badge bg-primary">مكتمل</span>';
                                                break;
                                            case 'no_request':
                                                echo '<span class="badge bg-secondary">لا يوجد طلب</span>';
                                                break;
                                            default:
                                                echo '<span class="badge bg-secondary">غير محدد</span>';
                                                break;
                                        }
                                        ?>
                                    </td>

                                    <td class="text-end">
                                        <?php $accountStatus = strtolower(trim((string) ($student['user_status'] ?? 'active'))); ?>
                                        <?php if ($accountStatus === 'active'): ?>
                                            <span class="badge bg-success">فعال</span>
                                        <?php elseif ($accountStatus === 'inactive'): ?>
                                            <span class="badge bg-dark">معطل</span>
                                        <?php elseif ($accountStatus === 'suspended'): ?>
                                            <span class="badge bg-danger">موقوف</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">
                                                <?= htmlspecialchars((string) ($student['user_status'] ?? 'غير محدد')) ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="text-end text-nowrap">
                                        <button type="button"
                                                class="btn btn-sm btn-outline-primary"
                                                data-bs-toggle="modal"
                                                data-bs-target="#detailsModal<?= (int) ($student['student_id'] ?? 0) ?>"
                                                title="عرض التفاصيل">
                                            <i class="fa-solid fa-eye"></i>
                                        </button>

                                        <button type="button"
                                                class="btn btn-sm btn-outline-warning"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editModal<?= (int) ($student['student_id'] ?? 0) ?>"
                                                title="تعديل بيانات الطالب">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>

                                        <form action="http://localhost/field-training-system/public/admission/students/toggle-status"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('هل أنت متأكد من تغيير حالة حساب هذا الطالب؟');">
                                            <input type="hidden"
                                                   name="student_id"
                                                   value="<?= (int) ($student['student_id'] ?? 0) ?>">

                                            <?php if ($accountStatus === 'active'): ?>
                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger"
                                                        title="تعطيل الحساب">
                                                    <i class="fa-solid fa-user-lock"></i>
                                                </button>
                                            <?php else: ?>
                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-success"
                                                        title="تفعيل الحساب">
                                                    <i class="fa-solid fa-user-check"></i>
                                                </button>
                                            <?php endif; ?>
                                        </form>

                                        <!-- Modal: تفاصيل الطالب -->
                                        <div class="modal fade"
                                             id="detailsModal<?= (int) ($student['student_id'] ?? 0) ?>"
                                             tabindex="-1"
                                             aria-hidden="true">
                                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                                <div class="modal-content text-end">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title fw-bold">
                                                            <i class="fa-solid fa-id-card ms-2 text-primary"></i>
                                                            تفاصيل الطالب
                                                        </h5>
                                                        <button type="button"
                                                                class="btn-close"
                                                                data-bs-dismiss="modal"
                                                                aria-label="إغلاق"></button>
                                                    </div>

                                                    <div class="modal-body">
                                                        <div class="row g-3">
                                                            <div class="col-md-6">
                                                                <span class="text-muted d-block">الاسم الكامل</span>
                                                                <strong><?= htmlspecialchars((string) ($student['full_name'] ?? '-')) ?></strong>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <span class="text-muted d-block">الرقم الجامعي</span>
                                                                <strong><?= htmlspecialchars((string) ($student['university_number'] ?? '-')) ?></strong>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <span class="text-muted d-block">البريد الإلكتروني</span>
                                                                <strong><?= htmlspecialchars((string) ($student['email'] ?? '-')) ?></strong>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <span class="text-muted d-block">الهاتف</span>
                                                                <strong><?= htmlspecialchars((string) ($student['phone'] ?? '-')) ?></strong>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <span class="text-muted d-block">رقم الهوية</span>
                                                                <strong><?= htmlspecialchars((string) ($student['national_id'] ?? '-')) ?></strong>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <span class="text-muted d-block">الجنس</span>
                                                                <strong><?= ($student['gender'] ?? '') === 'female' ? 'أنثى' : 'ذكر' ?></strong>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <span class="text-muted d-block">التخصص</span>
                                                                <strong><?= htmlspecialchars((string) ($student['academic_major'] ?? '-')) ?></strong>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <span class="text-muted d-block">السنة الأكاديمية</span>
                                                                <strong><?= htmlspecialchars((string) ($student['academic_year'] ?? '-')) ?></strong>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <span class="text-muted d-block">المستوى الأكاديمي</span>
                                                                <strong><?= htmlspecialchars((string) ($student['academic_level'] ?? '-')) ?></strong>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <span class="text-muted d-block">الساعات المجتازة</span>
                                                                <strong><?= htmlspecialchars((string) ($student['completed_hours'] ?? '0')) ?></strong>
                                                            </div>

                                                            <div class="col-12">
                                                                <span class="text-muted d-block">العنوان</span>
                                                                <strong><?= htmlspecialchars((string) ($student['address'] ?? '-')) ?></strong>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="modal-footer">
                                                        <button type="button"
                                                                class="btn btn-secondary"
                                                                data-bs-dismiss="modal">
                                                            إغلاق
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Modal: تعديل الطالب -->
                                        <div class="modal fade"
                                             id="editModal<?= (int) ($student['student_id'] ?? 0) ?>"
                                             tabindex="-1"
                                             aria-hidden="true">
                                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                                <div class="modal-content text-end">
                                                    <form action="http://localhost/field-training-system/public/admission/students/update"
                                                          method="POST">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title fw-bold">
                                                                <i class="fa-solid fa-user-pen ms-2 text-warning"></i>
                                                                تعديل بيانات الطالب
                                                            </h5>
                                                            <button type="button"
                                                                    class="btn-close"
                                                                    data-bs-dismiss="modal"
                                                                    aria-label="إغلاق"></button>
                                                        </div>

                                                        <div class="modal-body">
                                                            <input type="hidden"
                                                                   name="student_id"
                                                                   value="<?= (int) ($student['student_id'] ?? 0) ?>">

                                                            <div class="row g-3">
                                                                <div class="col-md-6">
                                                                    <label class="form-label fw-semibold">الاسم الكامل</label>
                                                                    <input type="text"
                                                                           name="full_name"
                                                                           class="form-control"
                                                                           value="<?= htmlspecialchars((string) ($student['full_name'] ?? '')) ?>"
                                                                           required>
                                                                </div>

                                                                <div class="col-md-6">
                                                                    <label class="form-label fw-semibold">البريد الإلكتروني</label>
                                                                    <input type="email"
                                                                           name="email"
                                                                           class="form-control"
                                                                           value="<?= htmlspecialchars((string) ($student['email'] ?? '')) ?>"
                                                                           required>
                                                                </div>

                                                                <div class="col-md-6">
                                                                    <label class="form-label fw-semibold">الرقم الجامعي</label>
                                                                    <input type="text"
                                                                           name="university_number"
                                                                           class="form-control"
                                                                           value="<?= htmlspecialchars((string) ($student['university_number'] ?? '')) ?>"
                                                                           required>
                                                                </div>

                                                                <div class="col-md-6">
                                                                    <label class="form-label fw-semibold">رقم الهاتف</label>
                                                                    <input type="text"
                                                                           name="phone"
                                                                           class="form-control"
                                                                           value="<?= htmlspecialchars((string) ($student['phone'] ?? '')) ?>">
                                                                </div>

                                                                <div class="col-md-6">
                                                                    <label class="form-label fw-semibold">رقم الهوية</label>
                                                                    <input type="text"
                                                                           name="national_id"
                                                                           class="form-control"
                                                                           value="<?= htmlspecialchars((string) ($student['national_id'] ?? '')) ?>">
                                                                </div>

                                                                <div class="col-md-6">
                                                                    <label class="form-label fw-semibold">الجنس</label>
                                                                    <select name="gender" class="form-select">
                                                                        <option value="male" <?= ($student['gender'] ?? '') !== 'female' ? 'selected' : '' ?>>ذكر</option>
                                                                        <option value="female" <?= ($student['gender'] ?? '') === 'female' ? 'selected' : '' ?>>أنثى</option>
                                                                    </select>
                                                                </div>

                                                                <div class="col-md-6">
                                                                    <label class="form-label fw-semibold">التخصص</label>
                                                                    <input type="text"
                                                                           name="academic_major"
                                                                           class="form-control"
                                                                           value="<?= htmlspecialchars((string) ($student['academic_major'] ?? '')) ?>">
                                                                </div>

                                                                <div class="col-md-6">
                                                                    <label class="form-label fw-semibold">السنة الأكاديمية</label>
                                                                    <input type="text"
                                                                           name="academic_year"
                                                                           class="form-control"
                                                                           value="<?= htmlspecialchars((string) ($student['academic_year'] ?? '')) ?>">
                                                                </div>

                                                                <div class="col-md-6">
                                                                    <label class="form-label fw-semibold">المستوى الأكاديمي</label>
                                                                    <input type="text"
                                                                           name="academic_level"
                                                                           class="form-control"
                                                                           value="<?= htmlspecialchars((string) ($student['academic_level'] ?? '')) ?>">
                                                                </div>

                                                                <div class="col-md-6">
                                                                    <label class="form-label fw-semibold">الساعات المجتازة</label>
                                                                    <input type="number"
                                                                           name="completed_hours"
                                                                           class="form-control"
                                                                           min="0"
                                                                           value="<?= (int) ($student['completed_hours'] ?? 0) ?>">
                                                                </div>

                                                                <div class="col-12">
                                                                    <label class="form-label fw-semibold">العنوان</label>
                                                                    <textarea name="address"
                                                                              class="form-control"
                                                                              rows="2"><?= htmlspecialchars((string) ($student['address'] ?? '')) ?></textarea>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="modal-footer">
                                                            <button type="button"
                                                                    class="btn btn-secondary"
                                                                    data-bs-dismiss="modal">
                                                                إلغاء
                                                            </button>

                                                            <button type="submit"
                                                                    class="btn btn-success">
                                                                <i class="fa-solid fa-floppy-disk me-1"></i>
                                                                حفظ التعديلات
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="10" class="text-center text-muted py-4">
                                    لا توجد بيانات طلاب مسجلة في قاعدة البيانات حالياً.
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>