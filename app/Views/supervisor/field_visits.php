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
$supervisorName = $_SESSION['supervisor_name']
    ?? $supervisor['name']
    ?? $_SESSION['user_name']
    ?? 'المشرف الأكاديمي';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الزيارات الميدانية - المشرف الأكاديمي</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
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
    </style>
</head>
<body>

<div class="dashboard-container">

    <?php include __DIR__ . '/sidebar.php'; ?>

    <main class="main-content">

        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h3 class="fw-bold mb-1 text-dark">
                    متابعة الزيارات الميدانية - د.
                    <span class="text-aqsa"><?= htmlspecialchars($supervisorName) ?></span>
                </h3>
                <p class="text-muted mb-0">
                    جدولة وتوثيق الزيارات الميدانية لمواقع تدريب الطلاب وتدوين الملاحظات.
                </p>
            </div>

            <div class="d-flex gap-2">
                <button type="button"
                        class="btn btn-aqsa rounded-pill px-4 fw-semibold shadow-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#addVisitModal">
                    <i class="fa-solid fa-plus me-2"></i>
                    إضافة زيارة جديدة
                </button>
            </div>
        </div>

        <div class="card card-custom mb-4 p-3">
            <form method="GET"
                  action="<?= url('/supervisor/visits') ?>"
                  class="row g-3 align-items-center">

                <div class="col-12 col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0">
                            <i class="fa-solid fa-magnifying-glass text-muted"></i>
                        </span>

                        <input type="text"
                               name="search"
                               class="form-control bg-light border-0"
                               placeholder="ابحث باسم الطالب أو جهة التدريب..."
                               value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <select name="status" class="form-select bg-light border-0">
                        <option value="">جميع الحالات</option>

                        <option value="completed"
                            <?= ($_GET['status'] ?? '') === 'completed' ? 'selected' : '' ?>>
                            تمت الزيارة
                        </option>

                        <option value="scheduled"
                            <?= ($_GET['status'] ?? '') === 'scheduled' ? 'selected' : '' ?>>
                            مجدولة / قادمة
                        </option>

                        <option value="cancelled"
                            <?= ($_GET['status'] ?? '') === 'cancelled' ? 'selected' : '' ?>>
                            ملغاة
                        </option>
                    </select>
                </div>

                <div class="col-12 col-md-3">
                    <button type="submit"
                            class="btn btn-aqsa w-100 rounded-pill fw-semibold">
                        تصفية
                    </button>
                </div>

            </form>
        </div>

        <div class="card card-custom mb-4">
            <div class="card-body p-0">
                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">جهة التدريب</th>
                                <th>الطالب المستهدف</th>
                                <th>تاريخ الزيارة</th>
                                <th>وقت الزيارة</th>
                                <th>الحالة</th>
                                <th class="text-center">الإجراءات</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php
                        $visitsList = isset($visits) && is_array($visits)
                            ? $visits
                            : [];
                        ?>

                        <?php if (!empty($visitsList)): ?>

                            <?php foreach ($visitsList as $visit): ?>

                                <tr>

                                    <td class="ps-4 fw-bold text-dark">
                                        <i class="fa-solid fa-building text-aqsa me-2"></i>
                                        <?= htmlspecialchars(
                                            $visit['company_name']
                                            ?? 'جهة تدريب غير محددة'
                                        ) ?>
                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center gap-3">

                                            <div class="avatar-circle">
                                                <?= mb_substr(
                                                    $visit['student_name'] ?? 'ط',
                                                    0,
                                                    1,
                                                    'UTF-8'
                                                ) ?>
                                            </div>

                                            <div>
                                                <h6 class="mb-0 fw-bold text-dark">
                                                    <?= htmlspecialchars(
                                                        $visit['student_name']
                                                        ?? 'جميع الطلاب'
                                                    ) ?>
                                                </h6>

                                                <small class="text-muted">
                                                    <?= htmlspecialchars(
                                                        $visit['academic_id']
                                                        ?? ''
                                                    ) ?>
                                                </small>
                                            </div>

                                        </div>
                                    </td>

                                    <td class="text-secondary fw-medium">
                                        <?= htmlspecialchars(
                                            $visit['visit_date']
                                            ?? date('Y-m-d')
                                        ) ?>
                                    </td>

                                    <td class="text-secondary">
                                        <?= htmlspecialchars(
                                            $visit['visit_time']
                                            ?? '--:--'
                                        ) ?>
                                    </td>

                                    <td>
                                        <?php
                                        $status = $visit['status'] ?? 'scheduled';
                                        ?>

                                        <?php if ($status === 'completed'): ?>

                                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill fw-semibold">
                                                <i class="fa-solid fa-check me-1"></i>
                                                تمت الزيارة
                                            </span>

                                        <?php elseif ($status === 'cancelled'): ?>

                                            <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill fw-semibold">
                                                <i class="fa-solid fa-xmark me-1"></i>
                                                ملغاة
                                            </span>

                                        <?php else: ?>

                                            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-semibold">
                                                <i class="fa-regular fa-clock me-1"></i>
                                                مجدولة
                                            </span>

                                        <?php endif; ?>
                                    </td>

                                    <td class="text-center">
                                        <a href="<?= url(
                                            '/supervisor/field-visits/details?id='
                                            . ($visit['visit_id'] ?? 0)
                                        ) ?>"
                                           class="btn btn-sm btn-outline-success rounded-pill px-3">

                                            <i class="fa-regular fa-pen-to-square me-1"></i>
                                            التقرير والملاحظات
                                        </a>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="6"
                                    class="text-center py-5 text-muted">

                                    <i class="fa-solid fa-location-dot fs-2 d-block mb-2 text-secondary"></i>

                                    لا توجد زيارات ميدانية مسجلة حالياً.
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

<div class="modal fade"
     id="addVisitModal"
     tabindex="-1"
     aria-labelledby="addVisitModalLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 shadow"
             style="border-radius: 16px;">

            <div class="modal-header border-0 pb-0">

                <h5 class="modal-title fw-bold text-dark"
                    id="addVisitModalLabel">

                    <i class="fa-solid fa-calendar-plus text-aqsa me-2"></i>
                    جدولة زيارة ميدانية جديدة
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="إغلاق">
                </button>
            </div>

            <form action="<?= url('/supervisor/visits/store') ?>"
                  method="POST">

                <div class="modal-body py-4">

                    <div class="mb-3">

                        <label class="form-label fw-semibold text-dark">
                            اختر الطالب / جهة التدريب
                        </label>

                        <select name="student_id"
                                class="form-select bg-light border-0"
                                required>

                            <option value="" selected disabled>
                                اختر الطالب...
                            </option>

                            <?php if (!empty($studentsList)): ?>

                                <?php foreach ($studentsList as $student): ?>

                                    <?php
                                    /*
                                     * SupervisorController الجديد يعيد:
                                     * student_id
                                     * student_name
                                     * company_name
                                     *
                                     * ونضع fallback للمفاتيح القديمة حتى لا تظهر
                                     * Undefined array key لو كانت هناك نسخة قديمة.
                                     */
                                    $studentId = $student['student_id']
                                        ?? $student['id']
                                        ?? 0;

                                    $studentName = $student['student_name']
                                        ?? $student['name']
                                        ?? 'طالب';

                                    $companyName = $student['company_name']
                                        ?? 'جهة تدريب غير محددة';
                                    ?>

                                    <?php if ((int)$studentId > 0): ?>

                                        <option value="<?= (int)$studentId ?>">
                                            <?= htmlspecialchars($studentName) ?>
                                            (<?= htmlspecialchars($companyName) ?>)
                                        </option>

                                    <?php endif; ?>

                                <?php endforeach; ?>

                            <?php endif; ?>

                        </select>
                    </div>

                    <div class="row g-3 mb-3">

                        <div class="col-md-6">

                            <label class="form-label fw-semibold text-dark">
                                تاريخ الزيارة
                            </label>

                            <input type="date"
                                   name="visit_date"
                                   class="form-control bg-light border-0"
                                   required
                                   value="<?= date('Y-m-d') ?>">

                        </div>

                        <div class="col-md-6">

                            <label class="form-label fw-semibold text-dark">
                                الوقت المتوقع
                            </label>

                            <input type="time"
                                   name="visit_time"
                                   class="form-control bg-light border-0"
                                   required>

                        </div>

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold text-dark">
                            أهداف أو ملاحظات أولية للزيارة
                        </label>

                        <textarea name="notes"
                                  class="form-control bg-light border-0"
                                  rows="3"
                                  placeholder="اكتب الهدف من الزيارة أو ملاحظات مسبقة..."></textarea>
                    </div>

                </div>

                <div class="modal-footer border-0 pt-0">

                    <button type="button"
                            class="btn btn-light rounded-pill px-4"
                            data-bs-dismiss="modal">
                        إلغاء
                    </button>

                    <button type="submit"
                            class="btn btn-aqsa rounded-pill px-4 fw-semibold">
                        حفظ وجدولة
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>