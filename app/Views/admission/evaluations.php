<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars((string) ($pageTitle ?? 'تقييمات التدريب الميداني')) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; }
        .dashboard-container { display: flex; min-height: 100vh; }
        .main-content { flex: 1; padding: 2.5rem; overflow-y: auto; }
        .sidebar { width: 260px; background: #ffffff; box-shadow: -2px 0 15px rgba(0,0,0,0.05); display: flex; flex-direction: column; min-height: 100vh; flex-shrink: 0; }
        .sidebar-header { padding: 1.5rem 1rem; background: linear-gradient(135deg, #800020 0%, #4a0013 100%); color: #fff; text-align: center; }
        .sidebar-menu { list-style: none; padding: 1rem 0; margin: 0; }
        .sidebar-menu .menu-header { font-size: 0.75rem; text-transform: uppercase; color: #adb5bd; font-weight: 700; padding: 0.75rem 1.5rem 0.25rem; }
        .sidebar-menu li a { display: flex; align-items: center; padding: 0.85rem 1.5rem; color: #495057; text-decoration: none; font-weight: 600; font-size: 0.92rem; border-left: 4px solid transparent; transition: all 0.2s ease; }
        .sidebar-menu li a i { width: 25px; font-size: 1.1rem; margin-left: 10px; color: #6c757d; }
        .sidebar-menu li.active a, .sidebar-menu li a:hover { color: #800020; background-color: rgba(128, 0, 32, 0.05); border-left-color: #800020; }
        .sidebar-menu li.active a i, .sidebar-menu li a:hover i { color: #800020; }
        .score-pill { display: inline-block; min-width: 72px; padding: 0.35rem 0.75rem; border-radius: 999px; font-weight: 700; background: #f1f3f5; }
    </style>
</head>
<body>
<?php
$successMsg = \App\Core\Session::getFlash('success');
$errorMsg = \App\Core\Session::getFlash('error');
$evaluationsList = $evaluationsList ?? [];
$base = 'http://localhost/field-training-system/public/admission';
?>

<div class="dashboard-container">
    <aside class="sidebar">
        <div class="sidebar-header">
            <h6 class="fw-bold mb-0"><i class="fa-solid fa-graduation-cap me-1 text-warning"></i> القبول والتسجيل</h6>
            <small class="text-white-50">النظام الأكاديمي</small>
        </div>
        <ul class="sidebar-menu">
            <li class="menu-header">الرئيسية</li>
            <li class="<?= ($currentPage ?? '') === 'dashboard' ? 'active' : '' ?>">
                <a href="<?= $base ?>/dashboard"><i class="fa-solid fa-chart-pie"></i> لوحة التحكم</a>
            </li>
            <li class="menu-header">الأقسام الأكاديمية</li>
            <li class="<?= ($currentPage ?? '') === 'students' ? 'active' : '' ?>">
                <a href="<?= $base ?>/students"><i class="fa-solid fa-users-gear"></i> إدارة الطلاب</a>
            </li>
            <li class="<?= ($currentPage ?? '') === 'registration' ? 'active' : '' ?>">
                <a href="<?= $base ?>/registration"><i class="fa-solid fa-file-pen"></i> عمليات التسجيل</a>
            </li>
            <li class="<?= ($currentPage ?? '') === 'academic_records' ? 'active' : '' ?>">
                <a href="<?= $base ?>/records"><i class="fa-solid fa-book-open"></i> السجلات الأكاديمية</a>
            </li>
            <li class="<?= ($currentPage ?? '') === 'grades' ? 'active' : '' ?>">
                <a href="<?= $base ?>/grades"><i class="fa-solid fa-square-poll-vertical"></i> رصد الدرجات</a>
            </li>
            <li class="<?= ($currentPage ?? '') === 'evaluations' ? 'active' : '' ?>">
                <a href="<?= $base ?>/evaluations"><i class="fa-solid fa-star"></i> تقييمات التدريب</a>
            </li>
            <li class="menu-header">النظام</li>
            <li class="<?= ($currentPage ?? '') === 'settings' ? 'active' : '' ?>">
                <a href="<?= $base ?>/settings"><i class="fa-solid fa-sliders"></i> الإعدادات</a>
            </li>
            <li class="<?= ($currentPage ?? '') === 'help' ? 'active' : '' ?>">
                <a href="<?= $base ?>/help"><i class="fa-solid fa-circle-question"></i> المساعدة</a>
            </li>
            <li class="menu-header">الحساب</li>
            <li>
                <a href="http://localhost/field-training-system/public/logout" class="text-danger"><i class="fa-solid fa-right-from-bracket text-danger"></i> تسجيل الخروج</a>
            </li>
        </ul>
    </aside>

    <main class="main-content">
        <?php if ($successMsg): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <?= htmlspecialchars((string) $successMsg) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if ($errorMsg): ?>
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <?= htmlspecialchars((string) $errorMsg) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="d-flex justify-content-between align-items-center pt-2 pb-3 mb-4 border-bottom">
            <div>
                <h1 class="h3 fw-bold text-dark mb-1">
                    <i class="fa-solid fa-star ms-2 text-secondary"></i>
                    تقييمات التدريب الميداني
                </h1>
                <p class="text-muted mb-0">التقييمات التي أرسلها المشرف الأكاديمي إلى القبول والتسجيل، مع تقييم جهة التدريب إن وُجد.</p>
            </div>
            <span class="badge bg-white text-dark border shadow-sm px-3 py-2 rounded-pill">
                الوارد: <?= count($evaluationsList) ?>
            </span>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-center">
                    <thead class="table-light">
                        <tr>
                            <th class="text-start ps-4">الطالب</th>
                            <th>الرقم الجامعي</th>
                            <th>جهة التدريب</th>
                            <th>درجة المؤسسة</th>
                            <th>درجة المشرف</th>
                            <th>المشرف</th>
                            <th>تاريخ الإرسال</th>
                            <th>ملاحظات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($evaluationsList)): ?>
                            <?php foreach ($evaluationsList as $row): ?>
                                <tr>
                                    <td class="text-start ps-4 fw-bold"><?= htmlspecialchars($row['student_name'] ?? '-') ?></td>
                                    <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($row['academic_id'] ?? '-') ?></span></td>
                                    <td><?= htmlspecialchars($row['institution_name'] ?? '-') ?></td>
                                    <td>
                                        <?php if (isset($row['institution_score']) && $row['institution_score'] !== null && $row['institution_score'] !== ''): ?>
                                            <span class="score-pill text-success"><?= htmlspecialchars((string) $row['institution_score']) ?>/100</span>
                                        <?php else: ?>
                                            <span class="text-muted small">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="score-pill" style="background:#fbf2f4;color:#800020;">
                                            <?= htmlspecialchars((string) ($row['supervisor_score'] ?? '—')) ?>/100
                                        </span>
                                    </td>
                                    <td><?= htmlspecialchars($row['supervisor_name'] ?? '-') ?></td>
                                    <td class="small text-muted">
                                        <?= htmlspecialchars($row['sent_to_admission_at'] ?? $row['supervisor_date'] ?? '-') ?>
                                    </td>
                                    <td class="text-start small text-muted" style="max-width:220px;">
                                        <?php
                                        $notes = trim((string) ($row['supervisor_comments'] ?? ''));
                                        if ($notes === '' && !empty($row['institution_comments'])) {
                                            $notes = (string) $row['institution_comments'];
                                        }
                                        echo $notes !== '' ? htmlspecialchars($notes) : '—';
                                        ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="py-5 text-muted">
                                    <i class="fa-regular fa-inbox fa-2x d-block mb-2 opacity-50"></i>
                                    لا توجد تقييمات مرسلة من المشرفين حتى الآن.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
