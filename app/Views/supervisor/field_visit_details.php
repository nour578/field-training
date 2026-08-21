<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$visit = isset($visit) && is_array($visit) ? $visit : [];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقرير الزيارة الميدانية</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --aqsa-green:#087a45; --bg:#f4f6f9; }
        body { background:var(--bg); font-family:'Segoe UI',Tahoma,sans-serif; margin:0; }
        .dashboard-container { display:flex; min-height:100vh; width:100%; }
        .main-content { flex:1; padding:32px; min-width:0; }
        .card-custom { border:0; border-radius:18px; box-shadow:0 5px 20px rgba(0,0,0,.05); background:#fff; }
        .text-aqsa { color:var(--aqsa-green)!important; }
        .btn-aqsa { background:var(--aqsa-green); color:#fff; }
        .btn-aqsa:hover { background:#056638; color:#fff; }
        .info-box { background:#f8fafb; border-radius:14px; padding:18px; height:100%; }
        .label { color:#6c757d; font-size:.9rem; margin-bottom:6px; }
        .value { font-weight:700; color:#212529; }
    </style>
</head>
<body>
<div class="dashboard-container">
    <?php include __DIR__ . '/sidebar.php'; ?>

    <main class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h3 class="fw-bold mb-1">تقرير وملاحظات <span class="text-aqsa">الزيارة الميدانية</span></h3>
                <p class="text-muted mb-0">عرض بيانات الزيارة وتسجيل نتيجة الزيارة والملاحظات الأكاديمية.</p>
            </div>
            <a href="/field-training-system/public/supervisor/visits" class="btn btn-outline-secondary rounded-pill px-4">
                <i class="fa-solid fa-arrow-right ms-1"></i> العودة للزيارات
            </a>
        </div>

        <?php if (!empty($_SESSION['success_message'])): ?>
            <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success_message']) ?></div>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['error_message'])): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['error_message']) ?></div>
            <?php unset($_SESSION['error_message']); ?>
        <?php endif; ?>

        <div class="card card-custom mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4">
                    <i class="fa-solid fa-circle-info text-aqsa ms-2"></i>
                    بيانات الزيارة
                </h5>

                <div class="row g-3">
                    <div class="col-md-6 col-xl-3">
                        <div class="info-box">
                            <div class="label">الطالب</div>
                            <div class="value"><?= htmlspecialchars($visit['student_name'] ?? '-') ?></div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-3">
                        <div class="info-box">
                            <div class="label">الرقم الجامعي</div>
                            <div class="value"><?= htmlspecialchars($visit['academic_id'] ?? '-') ?></div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-3">
                        <div class="info-box">
                            <div class="label">جهة التدريب</div>
                            <div class="value"><?= htmlspecialchars($visit['company_name'] ?? '-') ?></div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-3">
                        <div class="info-box">
                            <div class="label">التخصص</div>
                            <div class="value"><?= htmlspecialchars($visit['academic_major'] ?? '-') ?></div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-box">
                            <div class="label">تاريخ الزيارة</div>
                            <div class="value"><?= htmlspecialchars($visit['visit_date'] ?? '-') ?></div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-box">
                            <div class="label">وقت الزيارة</div>
                            <div class="value"><?= htmlspecialchars($visit['visit_time'] ?? '-') ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-custom">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4">
                    <i class="fa-regular fa-pen-to-square text-aqsa ms-2"></i>
                    التقرير والملاحظات
                </h5>

                <form method="POST" action="/field-training-system/public/supervisor/field-visits/details/update">
                    <input type="hidden" name="visit_id" value="<?= (int)($visit['visit_id'] ?? 0) ?>">

                    <div class="mb-4">
                        <label class="form-label fw-semibold">حالة الزيارة</label>
                        <?php $currentStatus = $visit['status'] ?? 'upcoming'; ?>
                        <select name="status" class="form-select bg-light border-0 py-3">
                            <option value="upcoming" <?= $currentStatus === 'upcoming' ? 'selected' : '' ?>>مجدولة / قادمة</option>
                            <option value="completed" <?= $currentStatus === 'completed' ? 'selected' : '' ?>>تمت الزيارة</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">تقرير وملاحظات المشرف</label>
                        <textarea name="notes"
                                  rows="8"
                                  class="form-control bg-light border-0"
                                  placeholder="اكتب ملاحظاتك ونتائج الزيارة الميدانية هنا..."><?= htmlspecialchars($visit['notes'] ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-aqsa rounded-pill px-5 fw-semibold">
                        <i class="fa-solid fa-floppy-disk ms-1"></i>
                        حفظ التقرير والملاحظات
                    </button>
                </form>
            </div>
        </div>
    </main>
</div>
</body>
</html>