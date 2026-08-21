<?php
// بدء الجلسة لجلب بيانات الدكتور المسجل
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// إظهار كافة الأخطاء للتشخيص
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$supervisorName = $_SESSION['supervisor_name'] ?? $supervisor['name'] ?? $_SESSION['user_name'] ?? 'المشرف الأكاديمي';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الطلاب - المشرف الأكاديمي</title>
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

        .table > :not(caption) > * > * {
            padding: 1rem 0.8rem;
        }

        .avatar-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--aqsa-green-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: var(--aqsa-green);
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

        .btn-outline-aqsa {
            border-color: var(--aqsa-green);
            color: var(--aqsa-green);
        }

        .btn-outline-aqsa:hover {
            background-color: var(--aqsa-green);
            color: #ffffff;
        }
    </style>
</head>
<body>

<div class="dashboard-container">
    
    <!-- استدعاء السايدبار -->
    <?php include __DIR__ . '/sidebar.php'; ?>

    <!-- المحتوى الرئيسي -->
    <main class="main-content">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1 text-dark">
                    قائمة الطلاب - د. <span class="text-aqsa"><?= htmlspecialchars($supervisorName) ?></span>
                </h3>
                <p class="text-muted mb-0">إدارة ومتابعة كافة الطلاب المسجلين تحت إشرافك الأكاديمي.</p>
            </div>
            <div>
                <span class="badge bg-white text-dark shadow-sm p-2 px-3 rounded-pill border">
                    <i class="fa-solid fa-users text-aqsa me-2"></i>
                    إجمالي الطلاب: <?= isset($students) ? count($students) : 0 ?>
                </span>
            </div>
        </div>

        <!-- أداة البحث والتصفية -->
        <div class="card card-custom mb-4 p-3">
            <form method="GET" action="<?= url('/supervisor/students') ?>" class="row g-3 align-items-center">
                <div class="col-12 col-md-6 col-lg-5">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                        <input type="text" name="search" class="form-control bg-light border-0" placeholder="ابحث باسم الطالب أو الرقم الجامعي..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-12 col-md-4 col-lg-3">
                    <select name="status" class="form-select bg-light border-0">
                        <option value="">جميع الحالات</option>
                        <option value="active" <?= ($_GET['status'] ?? '') === 'active' ? 'selected' : '' ?>>قيد التدريب</option>
                        <option value="completed" <?= ($_GET['status'] ?? '') === 'completed' ? 'selected' : '' ?>>أنهى التدريب</option>
                        <option value="pending" <?= ($_GET['status'] ?? '') === 'pending' ? 'selected' : '' ?>>بانتظار الموافقة</option>
                    </select>
                </div>
                <div class="col-12 col-md-2 col-lg-2">
                    <button type="submit" class="btn btn-aqsa w-100 rounded-pill fw-semibold">تصفية</button>
                </div>
            </form>
        </div>

        <!-- جدول الطلاب -->
        <div class="card card-custom mb-4">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">الطالب</th>
                                <th>الرقم الجامعي</th>
                                <th>التخصص</th>
                                <th>جهة التدريب</th>
                                <th>حالة التدريب</th>
                                <th class="text-center">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $studentsList = isset($students) && is_array($students) ? $students : [];
                            
                            if(!empty($studentsList)): 
                                foreach($studentsList as $student): 
                            ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar-circle">
                                            <?= mb_substr($student['name'] ?? 'ط', 0, 1, 'UTF-8') ?>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 fw-bold text-dark"><?= htmlspecialchars($student['name'] ?? '') ?></h6>
                                            <small class="text-muted"><?= htmlspecialchars($student['email'] ?? '') ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td class="fw-medium text-secondary"><?= htmlspecialchars($student['academic_id'] ?? '-') ?></td>
                                <!-- تم استخدام الحقل الصحيح academic_major من قاعدة البيانات -->
                                <td><?= htmlspecialchars($student['academic_major'] ?? 'غير محدد') ?></td>
                                <td><?= htmlspecialchars($student['company_name'] ?? 'غير محدد') ?></td>
                                <td>
                                    <?php 
                                    $status = $student['status'] ?? 'pending';
                                    if ($status === 'active'): ?>
                                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill fw-semibold">قيد التدريب</span>
                                    <?php elseif ($status === 'completed'): ?>
                                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-semibold">مكتمل</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill fw-semibold">معلق</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <!-- زر عرض التفاصيل عبر جافا سكريبت باستخدام Data Attributes -->
                                    <button type="button" class="btn btn-sm btn-outline-aqsa rounded-pill px-3 me-1" 
                                            onclick='showStudentModal(<?= json_encode($student, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                                        <i class="fa-regular fa-eye me-1"></i> الملف
                                    </button>
                                </td>
                            </tr>
                            <?php 
                                endforeach; 
                            else: 
                            ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-user-slash fs-2 d-block mb-2 text-secondary"></i>
                                    لا يوجد طلاب مسجلون حالياً وفق خيارات البحث.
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

<!-- Modal لعرض بيانات الطالب عبر JavaScript -->
<div class="modal fade" id="studentDetailsModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-header bg-light border-0">
        <h5 class="modal-title fw-bold text-aqsa"><i class="fa-solid fa-user-graduate me-2"></i>ملف الطالب التفصيلي</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <ul class="list-group list-group-flush">
            <li class="list-group-item d-flex justify-content-between py-3">
                <span class="fw-semibold text-muted">اسم الطالب:</span>
                <span id="modal-student-name" class="fw-bold text-dark">-</span>
            </li>
            <li class="list-group-item d-flex justify-content-between py-3">
                <span class="fw-semibold text-muted">البريد الإلكتروني:</span>
                <span id="modal-student-email" class="text-dark">-</span>
            </li>
            <li class="list-group-item d-flex justify-content-between py-3">
                <span class="fw-semibold text-muted">رقم الهاتف:</span>
                <span id="modal-student-phone" class="text-dark">-</span>
            </li>
            <li class="list-group-item d-flex justify-content-between py-3">
                <span class="fw-semibold text-muted">الرقم الجامعي:</span>
                <span id="modal-student-id" class="text-dark">-</span>
            </li>
            <li class="list-group-item d-flex justify-content-between py-3">
                <span class="fw-semibold text-muted">التخصص الأكاديمي:</span>
                <span id="modal-student-major" class="text-dark">-</span>
            </li>
            <li class="list-group-item d-flex justify-content-between py-3">
                <span class="fw-semibold text-muted">جهة التدريب:</span>
                <span id="modal-student-company" class="text-dark">-</span>
            </li>
        </ul>
      </div>
      <div class="modal-footer border-0 bg-light">
        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">إغلاق</button>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS & Custom JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function showStudentModal(student) {
        // تعبئة بيانات الطالب داخل عناصر الـ Modal
        document.getElementById('modal-student-name').innerText = student.name || 'غير متوفر';
        document.getElementById('modal-student-email').innerText = student.email || 'غير متوفر';
        document.getElementById('modal-student-phone').innerText = student.phone || 'غير متوفر';
        document.getElementById('modal-student-id').innerText = student.academic_id || student.student_number || '-';
        document.getElementById('modal-student-major').innerText = student.academic_major || 'نظم معلومات إدارية';
        document.getElementById('modal-student-company').innerText = student.company_name || 'غير محدد';

        // إظهار النافذة المنبثقة باستخدام Bootstrap Modal API
        var myModal = new bootstrap.Modal(document.getElementById('studentDetailsModal'));
        myModal.show();
    }
</script>
</body>
</html>