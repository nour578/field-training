<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$supervisorName = $_SESSION['supervisor_name']
    ?? $supervisor['name']
    ?? $_SESSION['user_name']
    ?? 'المشرف الأكاديمي';

$students = isset($students) && is_array($students) ? $students : [];
$companies = isset($companies) && is_array($companies) ? $companies : [];
$opportunities = isset($opportunities) && is_array($opportunities) ? $opportunities : [];
$registrations = isset($registrations) && is_array($registrations) ? $registrations : [];

function h($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إرسال كتاب التدريب للمؤسسة - المشرف الأكاديمي</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --aqsa-green: #0a6b3d;
            --aqsa-dark: #07512f;
            --aqsa-light: #e8f5e9;
            --bg-color: #f4f6f9;
        }

        body {
            background: var(--bg-color);
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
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
            border: 0;
            border-radius: 16px;
            box-shadow: 0 4px 18px rgba(0,0,0,.05);
        }

        .text-aqsa {
            color: var(--aqsa-green) !important;
        }

        .btn-aqsa {
            background: var(--aqsa-green);
            color: #fff;
            border: 0;
        }

        .btn-aqsa:hover {
            background: var(--aqsa-dark);
            color: #fff;
        }

        .form-label {
            font-weight: 700;
            color: #343a40;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            padding: .75rem;
        }

        .hours-box {
            background: var(--aqsa-light);
            color: var(--aqsa-green);
            border: 1px solid #cfe8d6;
            border-radius: 12px;
            padding: 14px;
            font-weight: 700;
        }

        .avatar-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--aqsa-light);
            color: var(--aqsa-green);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }
    </style>
</head>

<body>

<div class="dashboard-container">

    <?php include __DIR__ . '/sidebar.php'; ?>

    <main class="main-content">

        <div class="mb-4">
            <h3 class="fw-bold mb-1">
                <i class="fa-solid fa-user-plus text-aqsa me-2"></i>
                إرسال كتاب التدريب للمؤسسة
            </h3>

            <p class="text-muted mb-0">
                المشرف الأكاديمي: د. <?= h($supervisorName) ?>
            </p>
        </div>

        <?php if (!empty($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check me-2"></i>
                <?= h($_SESSION['success']) ?>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['error'])): ?>
            <div class="alert alert-danger">
                <i class="fa-solid fa-circle-exclamation me-2"></i>
                <?= h($_SESSION['error']) ?>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <div class="card card-custom mb-4">
            <div class="card-body p-4">

                <h5 class="fw-bold text-aqsa mb-4">
                    <i class="fa-solid fa-pen-to-square me-2"></i>
                    بيانات كتاب التدريب
                </h5>

                <form method="POST"
                      action="<?= url('/supervisor/requests/store') ?>"
                      enctype="multipart/form-data">

                    <div class="row g-4">

                        <div class="col-md-6">
                            <label class="form-label">الطالب</label>

                            <select name="student_id"
                                    id="student_id"
                                    class="form-select"
                                    required>

                                <option value="">اختر الطالب</option>

                                <?php foreach ($students as $student): ?>
                                    <?php
                                    $studentId = $student['student_id'] ?? $student['id'] ?? '';
                                    $studentName = $student['full_name']
                                        ?? $student['student_name']
                                        ?? $student['name']
                                        ?? 'طالب';

                                    $studentNumber = $student['university_id']
                                        ?? $student['student_number']
                                        ?? $student['academic_id']
                                        ?? '';

                                    $specialization = $student['academic_major']
                                        ?? $student['specialization']
                                        ?? '';
                                    ?>

                                    <option
                                        value="<?= h($studentId) ?>"
                                        data-number="<?= h($studentNumber) ?>"
                                        data-name="<?= h($studentName) ?>"
                                        data-specialization="<?= h($specialization) ?>"
                                    >
                                        <?= h($studentName) ?>
                                        <?= $studentNumber !== '' ? ' - ' . h($studentNumber) : '' ?>
                                    </option>
                                <?php endforeach; ?>

                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">الرقم الجامعي</label>
                            <input type="text"
                                   id="student_number"
                                   class="form-control"
                                   readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">اسم الطالب</label>
                            <input type="text"
                                   id="student_name"
                                   class="form-control"
                                   readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">التخصص</label>
                            <input type="text"
                                   id="specialization"
                                   class="form-control"
                                   readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">المؤسسة / الشركة</label>

                            <select name="company_id"
                                    id="company_id"
                                    class="form-select"
                                    required>

                                <option value="">اختر المؤسسة</option>

                                <?php foreach ($companies as $company): ?>
                                    <?php
                                    $companyId = $company['company_id'] ?? $company['id'] ?? '';
                                    $companyName = $company['company_name'] ?? $company['name'] ?? 'مؤسسة';
                                    ?>

                                    <option value="<?= h($companyId) ?>">
                                        <?= h($companyName) ?>
                                    </option>
                                <?php endforeach; ?>

                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">الفرصة التدريبية</label>

                            <select name="opportunity_id"
                                    id="opportunity_id"
                                    class="form-select">

                                <option value="">بدون فرصة محددة</option>

                                <?php foreach ($opportunities as $opportunity): ?>
                                    <?php
                                    $opportunityId = $opportunity['opportunity_id'] ?? $opportunity['id'] ?? '';
                                    $title = $opportunity['title']
                                        ?? $opportunity['opportunity_title']
                                        ?? $opportunity['name']
                                        ?? 'فرصة تدريبية';

                                    $companyId = $opportunity['company_id'] ?? '';
                                    ?>

                                    <option
                                        value="<?= h($opportunityId) ?>"
                                        data-company="<?= h($companyId) ?>"
                                    >
                                        <?= h($title) ?>
                                    </option>
                                <?php endforeach; ?>

                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">تاريخ بداية التدريب</label>

                            <input type="date"
                                   name="training_start_date"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">عدد الساعات التدريبية</label>

                            <div class="hours-box">
                                <i class="fa-solid fa-clock me-2"></i>
                                120 ساعة تدريبية
                            </div>

                            <input type="hidden"
                                   name="training_hours"
                                   value="120">
                        </div>

                        <div class="col-12">
                            <label class="form-label">رسالة المشرف للمؤسسة</label>

                            <textarea name="supervisor_message"
                                      class="form-control"
                                      rows="4"
                                      required>نفيدكم بأن الطالب المذكور أعلاه معتمد للتدريب لديكم بواقع 120 ساعة تدريبية ضمن متطلبات التدريب الميداني.</textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label">
                                كتاب طلب التدريب للمؤسسة
                            </label>

                            <input type="file"
                                   name="institution_letter"
                                   class="form-control"
                                   accept=".pdf,.jpg,.jpeg,.png"
                                   required>

                            <div class="form-text">
                                الملفات المسموحة: PDF أو JPG أو PNG.
                            </div>
                        </div>

                        <div class="col-12">
                            <button type="submit"
                                    class="btn btn-aqsa px-5 py-2 rounded-pill fw-bold">

                                <i class="fa-solid fa-floppy-disk me-2"></i>
                                إرسال كتاب التدريب للمؤسسة

                            </button>
                        </div>

                    </div>

                </form>

            </div>
        </div>

        <div class="card card-custom">

            <div class="card-body p-0">

                <div class="p-4 border-bottom">
                    <h5 class="fw-bold text-aqsa mb-0">
                        <i class="fa-solid fa-list-check me-2"></i>
                        كتب التدريب المرسلة للمؤسسات
                    </h5>
                </div>

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                        <tr>
                            <th class="ps-4">الطالب</th>
                            <th>الرقم الجامعي</th>
                            <th>التخصص</th>
                            <th>المؤسسة</th>
                            <th>الفرصة</th>
                            <th>بداية التدريب</th>
                            <th>الساعات</th>
                            <th>الحالة</th>
                        </tr>
                        </thead>

                        <tbody>

                        <?php if (!empty($registrations)): ?>

                            <?php foreach ($registrations as $registration): ?>

                                <tr>

                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-2">

                                            <div class="avatar-circle">
                                                <?= h(mb_substr($registration['student_name'] ?? 'ط', 0, 1, 'UTF-8')) ?>
                                            </div>

                                            <strong>
                                                <?= h($registration['student_name'] ?? '') ?>
                                            </strong>

                                        </div>
                                    </td>

                                    <td>
                                        <?= h($registration['student_number'] ?? '') ?>
                                    </td>

                                    <td>
                                        <?= h($registration['specialization'] ?? '') ?>
                                    </td>

                                    <td>
                                        <?= h($registration['company_name'] ?? '') ?>
                                    </td>

                                    <td>
                                        <?= h($registration['opportunity_title'] ?? 'غير محددة') ?>
                                    </td>

                                    <td>
                                        <?= h($registration['training_start_date'] ?? '') ?>
                                    </td>

                                    <td>
                                        <?= h($registration['training_hours'] ?? 120) ?>
                                    </td>

                                    <td>
                                        <?php
                                        $status = $registration['status'] ?? 'pending';
                                        ?>

                                        <?php if ($status === 'pending'): ?>

                                            <span class="badge bg-warning text-dark">
                                                <i class="fa-solid fa-clock me-1"></i>
                                                بانتظار اعتماد المؤسسة
                                            </span>

                                        <?php elseif ($status === 'active'): ?>

                                            <span class="badge bg-success">
                                                <i class="fa-solid fa-circle-check me-1"></i>
                                                نشط
                                            </span>

                                        <?php elseif ($status === 'completed'): ?>

                                            <span class="badge bg-primary">
                                                مكتمل
                                            </span>

                                        <?php elseif ($status === 'cancelled'): ?>

                                            <span class="badge bg-danger">
                                                ملغي
                                            </span>

                                        <?php else: ?>

                                            <span class="badge bg-secondary">
                                                <?= h($status) ?>
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="8"
                                    class="text-center text-muted py-5">

                                    <i class="fa-solid fa-users-slash fs-2 d-block mb-2"></i>

                                    لا يوجد طلاب مسجلون في المؤسسات حالياً.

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

<script>
const studentSelect = document.getElementById('student_id');

studentSelect.addEventListener('change', function () {

    const option = this.options[this.selectedIndex];

    document.getElementById('student_number').value =
        option.dataset.number || '';

    document.getElementById('student_name').value =
        option.dataset.name || '';

    document.getElementById('specialization').value =
        option.dataset.specialization || '';
});


const companySelect = document.getElementById('company_id');
const opportunitySelect = document.getElementById('opportunity_id');

companySelect.addEventListener('change', function () {

    const companyId = this.value;

    for (const option of opportunitySelect.options) {

        if (!option.value) {
            option.hidden = false;
            continue;
        }

        const opportunityCompany =
            option.dataset.company || '';

        option.hidden =
            opportunityCompany !== ''
            && opportunityCompany !== companyId;
    }

    if (
        opportunitySelect.selectedOptions.length
        &&
        opportunitySelect.selectedOptions[0].hidden
    ) {
        opportunitySelect.value = '';
    }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>