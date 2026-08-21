<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (!function_exists('url')) {
    function url($path) {
        return '/field-training-system/public' . $path;
    }
}

$studentName  = $studentName ?? $user['name'] ?? $_SESSION['user_name'] ?? 'الطالب';
$studentEmail = $studentEmail ?? $user['email'] ?? $_SESSION['user_email'] ?? '';

$companies = $companies ?? [];
$opportunities = $opportunities ?? [];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>الشركات والفرص التدريبية - نظام التدريب الميداني</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap"
          rel="stylesheet">

    <style>
        :root {
            --burgundy-main: #800020;
            --burgundy-dark: #580016;
            --burgundy-light: #a31c3f;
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

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        .main-content {
            flex-grow: 1;
            padding: 30px;
        }

        .page-card {
            background: #fff;
            border-radius: 18px;
            padding: 25px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.04);
            border: 1px solid rgba(128,0,32,0.08);
        }

        .company-card {
            border: none;
            border-radius: 18px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.06);
            transition: 0.3s;
            height: 100%;
        }

        .company-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 22px rgba(0,0,0,0.10);
        }

        .company-icon {
            width: 55px;
            height: 55px;
            border-radius: 14px;
            background: var(--burgundy-soft);
            display: flex;
            justify-content: center;
            align-items: center;
            color: var(--burgundy-main);
            font-size: 24px;
        }

        .text-burgundy {
            color: var(--burgundy-main) !important;
        }

        .badge-opportunity {
            background-color: var(--burgundy-soft);
            color: var(--burgundy-main);
            border: 1px solid rgba(128,0,32,.15);
        }

        .info-box {
            background: #fff8e6;
            border: 1px solid #ffe4a3;
            border-radius: 14px;
            padding: 16px;
        }

        .opportunity-card {
            border: 1px solid #eee;
            border-radius: 15px;
            background: #fff;
            padding: 18px;
            height: 100%;
        }
    </style>
</head>

<body>

<div class="dashboard-container">

    <?php
    if (file_exists(__DIR__ . '/sidebar.php')) {
        include __DIR__ . '/sidebar.php';
    }
    ?>

    <main class="main-content">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1">
                    <i class="fa-solid fa-building text-burgundy me-2"></i>
                    الشركات والفرص التدريبية
                </h3>

                <p class="text-muted mb-0">
                    يمكنك الاطلاع على المؤسسات والفرص التدريبية المتاحة.
                </p>
            </div>

            <div class="text-muted">
                <i class="fa-solid fa-user-graduate me-1"></i>
                <?= htmlspecialchars($studentName) ?>
            </div>
        </div>

        <div class="info-box mb-4">
            <div class="d-flex align-items-start gap-3">
                <i class="fa-solid fa-circle-info text-warning fs-4"></i>

                <div>
                    <strong>ملاحظة مهمة</strong>

                    <div class="mt-1 text-muted">
                        الشركات والفرص التدريبية المعروضة هنا للاطلاع فقط.
                        يقوم المشرف الأكاديمي بتسجيل الطالب رسميًا في المؤسسة
                        وتحديد الفرصة التدريبية واعتماد التدريب.
                    </div>
                </div>
            </div>
        </div>

        <div class="page-card mb-4">

            <h5 class="fw-bold text-burgundy mb-4">
                <i class="fa-solid fa-building-columns me-2"></i>
                المؤسسات والشركات المتاحة
            </h5>

            <?php if (!empty($companies)): ?>

                <div class="row g-4">

                    <?php foreach ($companies as $company): ?>

                        <?php
                        $companyId =
                            $company['company_id']
                            ?? $company['id']
                            ?? 0;

                        $companyName =
                            $company['company_name']
                            ?? $company['name']
                            ?? 'مؤسسة تدريب';

                        $companyField =
                            $company['field']
                            ?? $company['specialization']
                            ?? $company['training_field']
                            ?? '';

                        $companyAddress =
                            $company['address']
                            ?? '';

                        $companyPhone =
                            $company['phone']
                            ?? $company['contact_phone']
                            ?? '';

                        $companyEmail =
                            $company['email']
                            ?? $company['contact_email']
                            ?? '';
                        ?>

                        <div class="col-lg-4 col-md-6">

                            <div class="card company-card">

                                <div class="card-body p-4">

                                    <div class="d-flex align-items-center gap-3 mb-3">

                                        <div class="company-icon">
                                            <i class="fa-solid fa-building"></i>
                                        </div>

                                        <div>
                                            <h5 class="fw-bold mb-1">
                                                <?= htmlspecialchars($companyName) ?>
                                            </h5>

                                            <?php if (!empty($companyField)): ?>
                                                <small class="text-muted">
                                                    <?= htmlspecialchars($companyField) ?>
                                                </small>
                                            <?php endif; ?>
                                        </div>

                                    </div>

                                    <?php if (!empty($companyAddress)): ?>

                                        <p class="mb-2 text-muted small">
                                            <i class="fa-solid fa-location-dot text-burgundy me-2"></i>
                                            <?= htmlspecialchars($companyAddress) ?>
                                        </p>

                                    <?php endif; ?>

                                    <?php if (!empty($companyPhone)): ?>

                                        <p class="mb-2 text-muted small">
                                            <i class="fa-solid fa-phone text-burgundy me-2"></i>
                                            <?= htmlspecialchars($companyPhone) ?>
                                        </p>

                                    <?php endif; ?>

                                    <?php if (!empty($companyEmail)): ?>

                                        <p class="mb-0 text-muted small">
                                            <i class="fa-solid fa-envelope text-burgundy me-2"></i>
                                            <?= htmlspecialchars($companyEmail) ?>
                                        </p>

                                    <?php endif; ?>

                                </div>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="text-center py-5">

                    <i class="fa-solid fa-building-circle-xmark
                              fa-3x text-muted mb-3"></i>

                    <h6 class="fw-bold">
                        لا توجد مؤسسات متاحة حاليًا
                    </h6>

                    <p class="text-muted mb-0">
                        سيتم عرض المؤسسات هنا عند إضافتها واعتمادها.
                    </p>

                </div>

            <?php endif; ?>

        </div>

        <div class="page-card">

            <h5 class="fw-bold text-burgundy mb-4">
                <i class="fa-solid fa-briefcase me-2"></i>
                الفرص التدريبية المتاحة
            </h5>

            <?php if (!empty($opportunities)): ?>

                <div class="row g-4">

                    <?php foreach ($opportunities as $opportunity): ?>

                        <?php
                        $opportunityTitle =
                            $opportunity['title']
                            ?? $opportunity['opportunity_title']
                            ?? $opportunity['name']
                            ?? 'فرصة تدريبية';

                        $description =
                            $opportunity['description']
                            ?? '';

                        $requiredSpecialization =
                            $opportunity['required_specialization']
                            ?? $opportunity['specialization']
                            ?? '';

                        $availableSeats =
                            $opportunity['available_seats']
                            ?? $opportunity['seats']
                            ?? null;

                        $opportunityCompany =
                            $opportunity['company_name']
                            ?? '';
                        ?>

                        <div class="col-lg-4 col-md-6">

                            <div class="opportunity-card">

                                <div class="mb-3">
                                    <span class="badge badge-opportunity px-3 py-2">
                                        فرصة تدريبية
                                    </span>
                                </div>

                                <h5 class="fw-bold">
                                    <?= htmlspecialchars($opportunityTitle) ?>
                                </h5>

                                <?php if (!empty($opportunityCompany)): ?>

                                    <p class="text-muted small mb-2">
                                        <i class="fa-solid fa-building me-1"></i>
                                        <?= htmlspecialchars($opportunityCompany) ?>
                                    </p>

                                <?php endif; ?>

                                <?php if (!empty($description)): ?>

                                    <p class="text-muted small">
                                        <?= nl2br(htmlspecialchars($description)) ?>
                                    </p>

                                <?php endif; ?>

                                <?php if (!empty($requiredSpecialization)): ?>

                                    <div class="small mb-2">

                                        <strong>
                                            التخصص المطلوب:
                                        </strong>

                                        <?= htmlspecialchars($requiredSpecialization) ?>

                                    </div>

                                <?php endif; ?>

                                <?php if ($availableSeats !== null): ?>

                                    <div class="small">

                                        <strong>
                                            المقاعد المتاحة:
                                        </strong>

                                        <?= htmlspecialchars((string)$availableSeats) ?>

                                    </div>

                                <?php endif; ?>

                                <div class="alert alert-light border mt-3 mb-0 small">
                                    <i class="fa-solid fa-lock me-1 text-burgundy"></i>

                                    التسجيل في هذه الفرصة يتم عن طريق
                                    المشرف الأكاديمي.
                                </div>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="text-center py-5">

                    <i class="fa-solid fa-briefcase
                              fa-3x text-muted mb-3"></i>

                    <h6 class="fw-bold">
                        لا توجد فرص تدريبية متاحة حاليًا
                    </h6>

                    <p class="text-muted">
                        سيتم عرض الفرص الجديدة هنا فور إضافتها.
                    </p>

                </div>

            <?php endif; ?>

        </div>

    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>