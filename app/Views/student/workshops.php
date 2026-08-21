<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (!function_exists('url')) {
    function url($path) {
        return '/field-training-system/public' . $path;
    }
}

$workshops   = $workshops ?? [];
$stats       = $stats ?? ['registered' => 0, 'attended' => 0, 'completed' => 0];
$majorLabel  = $majorLabel ?? 'جميع التخصصات';
$studentName = $studentName ?? 'الطالب';
$schemaError = $schemaError ?? null;
$filter      = $_GET['filter'] ?? 'all';

// مكتبة الإرشادات وقنوات اليوتيوب مصنفة حسب التخصص المستلم من قاعدة البيانات
$majorGuides = [
    'نظم معلومات' => [
        'title' => 'إرشادات تخصص نظم المعلومات الإدارة (MIS & IT)',
        'desc' => 'التركيز على تطوير الويب، قواعد البيانات، تحليل الأنظمة، وإدارة مشاريع تكنولوجيا المعلومات.',
        'channels' => [
            ['name' => 'برمجيات بالعربي', 'url' => 'https://www.youtube.com/@ProgrammingArabic', 'desc' => 'شرح قواعد البيانات والبرمجة'],
            ['name' => 'Elzero Web School', 'url' => 'https://www.youtube.com/@ElzeroWebSchool', 'desc' => 'تطوير واجهات وتصميم الويب'],
            ['name' => 'Hassouna Academy', 'url' => 'https://www.youtube.com/@HassounaAcademy', 'desc' => 'أساسيات البرمجة وقواعد البيانات']
        ]
    ],
    'محاسبة' => [
        'title' => 'إرشادات تخصص المحاسبة (Accounting)',
        'desc' => 'التركيز على المعايير المحاسبية، التحليل المالي، واستخدام البرامج المحاسبية المتقدمة.',
        'channels' => [
            ['name' => 'قناة المحاسب المعتمد', 'url' => 'https://www.youtube.com/', 'desc' => 'محاسبة مالية وتطبيقات عملية'],
            ['name' => 'عالم الإكسل والمحاسبة', 'url' => 'https://www.youtube.com/', 'desc' => 'تطبيقات الإكسل في العمل المحاسبي']
        ]
    ],
    'إدارة أعمال' => [
        'title' => 'إرشادات تخصص إدارة الأعمال (Business Administration)',
        'desc' => 'التركيز على الإدارة الإستراتيجية، التسويق الرقمي، إدارة الموارد البشرية، وريادة الأعمال.',
        'channels' => [
            ['name' => 'إدارة أعمال وثقافة مالية', 'url' => 'https://www.youtube.com/', 'desc' => 'مفاهيم الإدارة الحديثة'],
            ['name' => 'أكاديمية التسويق الرقمي', 'url' => 'https://www.youtube.com/', 'desc' => 'أساسيات التسويق وإدارة المشاريع']
        ]
    ]
];

// اختيار الإرشادات بناءً على تخصص الطالب الفعلي أو إظهار إرشادات عامة
$currentGuide = $majorGuides[$majorLabel] ?? [
    'title' => 'إرشادات عامة للتدريب الميداني (' . $majorLabel . ')',
    'desc' => 'تطوير المهارات المهنية والشخصية المطلوبة في سوق العمل وتخصصك الأكاديمي.',
    'channels' => [
        ['name' => 'قناة تطوير المهارات المهنية', 'url' => 'https://www.youtube.com/', 'desc' => 'كورسات متنوعة لتطوير الذات والعمل']
    ]
];

$statusMeta = [
    'available'  => ['label' => 'متاحة للتسجيل', 'class' => 'st-available'],
    'registered' => ['label' => 'مسجّل', 'class' => 'st-registered'],
    'attended'   => ['label' => 'حضر', 'class' => 'st-attended'],
    'completed'  => ['label' => 'مكتملة', 'class' => 'st-completed'],
    'full'       => ['label' => 'مكتملة المقاعد', 'class' => 'st-full'],
    'ended'      => ['label' => 'انتهى الموعد', 'class' => 'st-ended'],
];

$filtered = array_values(array_filter($workshops, static function ($w) use ($filter) {
    $ui = $w['ui_status'] ?? 'available';
    return match ($filter) {
        'available'  => in_array($ui, ['available'], true),
        'registered' => in_array($ui, ['registered', 'attended'], true),
        'completed'  => $ui === 'completed',
        default      => true,
    };
}));

$availableCount = count(array_filter($workshops, fn($w) => ($w['ui_status'] ?? '') === 'available'));
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'الورش التعليمية والإرشاد المهني') ?> - نظام التدريب الميداني</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --burgundy-main: #800020;
            --burgundy-dark: #580016;
            --burgundy-soft: #fbf2f4;
            --bg-color: #f4f2f0;
            --text-dark: #2c3e50;
            --line: rgba(128, 0, 32, 0.12);
            --gold: #b8860b;
        }
        body {
            background:
                radial-gradient(1200px 400px at 100% -10%, rgba(128, 0, 32, 0.06), transparent 60%),
                radial-gradient(800px 300px at 0% 100%, rgba(184, 134, 11, 0.05), transparent 55%),
                var(--bg-color);
            font-family: 'Cairo', sans-serif;
            margin: 0;
            color: var(--text-dark);
        }
        .dashboard-container { display: flex; min-height: 100vh; }
        .main-content { flex-grow: 1; padding: 28px 32px; }
        .page-kicker {
            color: var(--burgundy-main);
            font-weight: 700;
            font-size: 0.85rem;
            letter-spacing: 0.02em;
            margin-bottom: 4px;
        }
        .page-title {
            color: var(--burgundy-main);
            font-weight: 800;
            margin-bottom: 6px;
            font-size: 1.75rem;
        }
        .page-lead { color: #6c757d; margin-bottom: 0; max-width: 52ch; }

        .hero-band {
            border-bottom: 1px solid var(--line);
            padding-bottom: 22px;
            margin-bottom: 22px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 16px;
            flex-wrap: wrap;
        }
        .major-chip {
            background: var(--burgundy-soft);
            color: var(--burgundy-main);
            border: 1px solid var(--line);
            border-radius: 999px;
            padding: 8px 14px;
            font-weight: 700;
            font-size: 0.9rem;
            white-space: nowrap;
        }

        .guide-section {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 28px;
            box-shadow: 0 4px 12px rgba(128, 0, 32, 0.03);
        }
        .guide-section h3 {
            color: var(--burgundy-main);
            font-weight: 800;
            font-size: 1.25rem;
            margin-bottom: 10px;
        }
        .channel-card {
            background: var(--burgundy-soft);
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: 0.2s;
        }
        .channel-card:hover {
            border-color: var(--burgundy-main);
            background: #f7e6eb;
        }

        .meter {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 22px;
        }
        .meter-item {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 14px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .meter-item strong {
            display: block;
            font-size: 1.45rem;
            color: var(--burgundy-main);
            line-height: 1.1;
        }
        .meter-item span { color: #6c757d; font-size: 0.9rem; font-weight: 600; }
        .meter-icon {
            width: 42px; height: 42px; border-radius: 10px;
            display: grid; place-items: center;
            background: var(--burgundy-soft);
            color: var(--burgundy-main);
        }

        .filter-bar {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }
        .filter-bar a {
            text-decoration: none;
            color: var(--text-dark);
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 999px;
            padding: 7px 14px;
            font-weight: 700;
            font-size: 0.9rem;
            transition: .2s ease;
        }
        .filter-bar a:hover { border-color: var(--burgundy-main); color: var(--burgundy-main); }
        .filter-bar a.active {
            background: var(--burgundy-main);
            border-color: var(--burgundy-main);
            color: #fff;
        }

        .workshop-list {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 18px;
            overflow: hidden;
        }
        .workshop-row {
            display: grid;
            grid-template-columns: 88px 1fr auto;
            gap: 16px;
            padding: 18px 20px;
            border-bottom: 1px solid #f0f0f0;
            align-items: start;
        }
        .workshop-row:last-child { border-bottom: none; }
        .workshop-row:hover { background: #fcfafa; }

        .date-block {
            background: linear-gradient(160deg, var(--burgundy-main), var(--burgundy-dark));
            color: #fff;
            border-radius: 12px;
            text-align: center;
            padding: 10px 6px;
            min-height: 72px;
        }
        .date-block .day { font-size: 1.5rem; font-weight: 800; line-height: 1; }
        .date-block .mon { font-size: 0.78rem; opacity: .9; margin-top: 4px; }

        .ws-title {
            font-weight: 800;
            font-size: 1.05rem;
            margin: 0 0 6px;
            color: #1f2937;
        }
        .ws-desc {
            color: #6b7280;
            font-size: 0.92rem;
            margin: 0 0 10px;
            line-height: 1.7;
        }
        .meta-line {
            display: flex;
            flex-wrap: wrap;
            gap: 10px 16px;
            color: #4b5563;
            font-size: 0.86rem;
            font-weight: 600;
        }
        .meta-line i { color: var(--burgundy-main); width: 16px; }

        .status-pill {
            display: inline-block;
            border-radius: 8px;
            padding: 4px 10px;
            font-size: 0.78rem;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .st-available { background: #e8f5e9; color: #1b5e20; }
        .st-registered { background: #e3f2fd; color: #0d47a1; }
        .st-attended { background: #fff8e1; color: #8d6e00; }
        .st-completed { background: #f3e5f5; color: #6a1b9a; }
        .st-full, .st-ended { background: #eceff1; color: #455a64; }

        .actions {
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-width: 150px;
            align-items: stretch;
        }
        .btn-burgundy {
            background: var(--burgundy-main);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 8px 12px;
            font-weight: 700;
            font-size: 0.88rem;
        }
        .btn-burgundy:hover { background: var(--burgundy-dark); color: #fff; }
        .btn-outline-burgundy {
            background: transparent;
            color: var(--burgundy-main);
            border: 1px solid var(--burgundy-main);
            border-radius: 10px;
            padding: 8px 12px;
            font-weight: 700;
            font-size: 0.88rem;
            text-align: center;
            text-decoration: none;
        }
        .btn-outline-burgundy:hover { background: var(--burgundy-soft); color: var(--burgundy-main); }
        .btn-ghost {
            background: #f8f9fa;
            border: 1px solid #e5e7eb;
            color: #495057;
            border-radius: 10px;
            padding: 8px 12px;
            font-weight: 700;
            font-size: 0.88rem;
        }
        .cert-code {
            font-family: ui-monospace, monospace;
            background: #fff8e1;
            color: #7a5c00;
            border: 1px dashed #e0c35a;
            border-radius: 8px;
            padding: 6px 8px;
            font-size: 0.8rem;
            text-align: center;
        }
        .empty-state {
            text-align: center;
            padding: 48px 20px;
            color: #6c757d;
        }
        .empty-state i { font-size: 2rem; color: var(--burgundy-main); margin-bottom: 10px; }

        .details-toggle {
            margin-top: 8px;
            background: none;
            border: none;
            color: var(--burgundy-main);
            font-weight: 700;
            font-size: 0.86rem;
            padding: 0;
        }
        .ws-details {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px dashed #ececec;
            display: none;
        }
        .ws-details.open { display: block; }
        .ws-details p { margin-bottom: 6px; font-size: 0.9rem; color: #4b5563; }

        @media (max-width: 768px) {
            .main-content { padding: 18px; }
            .workshop-row { grid-template-columns: 72px 1fr; }
            .actions { grid-column: 1 / -1; flex-direction: row; flex-wrap: wrap; }
            .meter { grid-template-columns: 1fr; }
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
        <div class="hero-band">
            <div>
                <div class="page-kicker">جامعة الأقصى · التدريب الميداني</div>
                <h1 class="page-title">الورش التعليمية والإرشاد المهني</h1>
                <p class="page-lead">
                    كتالوج ورش الجامعة، الإرشادات التخصصية، وقنوات يوتيوب المقترحة لدعم مسيرتك التدريبية.
                </p>
            </div>
            <div class="major-chip">
                <i class="fa-solid fa-user-graduate me-1"></i>
                <?= htmlspecialchars($studentName) ?> · <?= htmlspecialchars($majorLabel) ?>
            </div>
        </div>

        <!-- قسم التعليمات وقنوات اليوتيوب المخصصة حسب تخصص الطالب -->
        <section class="guide-section">
            <h3><i class="fa-solid fa-compass me-2"></i><?= htmlspecialchars($currentGuide['title']) ?></h3>
            <p class="text-muted mb-3"><?= htmlspecialchars($currentGuide['desc']) ?></p>
            
            <h6 class="fw-bold text-dark mb-2"><i class="fa-brands fa-youtube text-danger me-1"></i> قنوات ومصادر يوتيوب المقترحة لتخصصك:</h6>
            <div class="row g-2">
                <?php foreach ($currentGuide['channels'] as $channel): ?>
                    <div class="col-md-4">
                        <div class="channel-card">
                            <div>
                                <h6 class="fw-bold mb-1 text-dark"><?= htmlspecialchars($channel['name']) ?></h6>
                                <span class="text-muted small"><?= htmlspecialchars($channel['desc']) ?></span>
                            </div>
                            <a href="<?= htmlspecialchars($channel['url']) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-burgundy">
                                <i class="fa-solid fa-play"></i> زيارة
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <?php if (!empty($_SESSION['success'])): ?>
            <div class="alert alert-success border-0 shadow-sm"><?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        <?php if (!empty($_SESSION['error'])): ?>
            <div class="alert alert-danger border-0 shadow-sm"><?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        <?php if ($schemaError): ?>
            <div class="alert alert-warning border-0 shadow-sm"><?= htmlspecialchars($schemaError) ?></div>
        <?php endif; ?>

        <div class="meter">
            <div class="meter-item">
                <div>
                    <strong><?= (int) $stats['registered'] ?></strong>
                    <span>ورشة مسجّلة</span>
                </div>
                <div class="meter-icon"><i class="fa-solid fa-clipboard-list"></i></div>
            </div>
            <div class="meter-item">
                <div>
                    <strong><?= (int) $stats['attended'] ?></strong>
                    <span>حضور مؤكّد</span>
                </div>
                <div class="meter-icon"><i class="fa-solid fa-user-check"></i></div>
            </div>
            <div class="meter-item">
                <div>
                    <strong><?= (int) $stats['completed'] ?></strong>
                    <span>ورشة مكتملة</span>
                </div>
                <div class="meter-icon"><i class="fa-solid fa-certificate"></i></div>
            </div>
        </div>

        <div class="filter-bar">
            <a href="<?= url('/student/workshops') ?>" class="<?= $filter === 'all' ? 'active' : '' ?>">الكل (<?= count($workshops) ?>)</a>
            <a href="<?= url('/student/workshops?filter=available') ?>" class="<?= $filter === 'available' ? 'active' : '' ?>">متاحة (<?= $availableCount ?>)</a>
            <a href="<?= url('/student/workshops?filter=registered') ?>" class="<?= $filter === 'registered' ? 'active' : '' ?>">مسجّل / حضور</a>
            <a href="<?= url('/student/workshops?filter=completed') ?>" class="<?= $filter === 'completed' ? 'active' : '' ?>">مكتملة</a>
        </div>

        <section class="workshop-list" aria-label="قائمة الورش">
            <?php if (empty($filtered)): ?>
                <div class="empty-state">
                    <i class="fa-solid fa-chalkboard-user d-block"></i>
                    <h5 class="fw-bold text-dark">لا توجد ورش في هذه التصفية</h5>
                    <p class="mb-0">جرّب عرض «الكل» أو سجّل في ورشة متاحة من القائمة.</p>
                </div>
            <?php else: ?>
                <?php foreach ($filtered as $ws): ?>
                    <?php
                        $ui = $ws['ui_status'] ?? 'available';
                        $meta = $statusMeta[$ui] ?? $statusMeta['available'];
                        $wid = (int) ($ws['workshop_id'] ?? 0);
                        $ts = strtotime($ws['workshop_date'] ?? 'now');
                        $day = date('d', $ts);
                        $mon = date('m/Y', $ts);
                        $timeRange = substr((string)($ws['start_time'] ?? ''), 0, 5) . ' – ' . substr((string)($ws['end_time'] ?? ''), 0, 5);
                        $detailId = 'ws-detail-' . $wid;
                    ?>
                    <article class="workshop-row">
                        <div class="date-block" aria-label="تاريخ الورشة">
                            <div class="day"><?= htmlspecialchars($day) ?></div>
                            <div class="mon"><?= htmlspecialchars($mon) ?></div>
                        </div>

                        <div>
                            <span class="status-pill <?= $meta['class'] ?>"><?= $meta['label'] ?></span>
                            <h2 class="ws-title"><?= htmlspecialchars($ws['title'] ?? '') ?></h2>
                            <p class="ws-desc"><?= htmlspecialchars($ws['description'] ?? '') ?></p>
                            <div class="meta-line">
                                <span><i class="fa-regular fa-clock"></i> <?= htmlspecialchars($timeRange) ?></span>
                                <span><i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($ws['location'] ?? '') ?></span>
                                <span><i class="fa-solid fa-layer-group"></i> <?= htmlspecialchars($ws['category'] ?? '') ?></span>
                                <span><i class="fa-solid fa-users"></i> متبقي <?= (int)($ws['seats_left'] ?? 0) ?> مقعد</span>
                                <span><i class="fa-solid fa-graduation-cap"></i> <?= htmlspecialchars($ws['major_label'] ?? '') ?></span>
                            </div>

                            <button type="button" class="details-toggle" data-target="<?= $detailId ?>">
                                <i class="fa-solid fa-chevron-down me-1"></i> التفاصيل والمواد
                            </button>
                            <div class="ws-details" id="<?= $detailId ?>">
                                <?php if (!empty($ws['instructor_name'])): ?>
                                    <p><strong>المدرّب:</strong> <?= htmlspecialchars($ws['instructor_name']) ?></p>
                                <?php endif; ?>
                                <?php if (!empty($ws['materials_url'])): ?>
                                    <p>
                                        <strong>مواد الورشة:</strong>
                                        <a href="<?= htmlspecialchars($ws['materials_url']) ?>" target="_blank" rel="noopener">فتح الرابط</a>
                                    </p>
                                <?php endif; ?>
                                <?php if (!empty($ws['meeting_link'])): ?>
                                    <p>
                                        <strong>رابط الحضور عن بُعد:</strong>
                                        <a href="<?= htmlspecialchars($ws['meeting_link']) ?>" target="_blank" rel="noopener">انضمام</a>
                                    </p>
                                <?php endif; ?>
                                <?php if (!empty($ws['certificate_code'])): ?>
                                    <p><strong>رمز الشهادة:</strong> <?= htmlspecialchars($ws['certificate_code']) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="actions">
                            <?php if ($ui === 'available'): ?>
                                <form method="post" action="<?= url('/student/workshops/register') ?>">
                                    <input type="hidden" name="workshop_id" value="<?= $wid ?>">
                                    <button type="submit" class="btn btn-burgundy w-100">تسجيل في الورشة</button>
                                </form>
                            <?php elseif ($ui === 'registered'): ?>
                                <?php if (!empty($ws['is_past']) || !empty($ws['is_today'])): ?>
                                    <form method="post" action="<?= url('/student/workshops/attend') ?>">
                                        <input type="hidden" name="workshop_id" value="<?= $wid ?>">
                                        <button type="submit" class="btn btn-burgundy w-100">تأكيد الحضور</button>
                                    </form>
                                <?php else: ?>
                                    <span class="btn-outline-burgundy" style="pointer-events:none;opacity:.75;">بانتظار يوم الورشة</span>
                                <?php endif; ?>
                                <form method="post" action="<?= url('/student/workshops/cancel') ?>" onsubmit="return confirm('هل تريد إلغاء التسجيل؟');">
                                    <input type="hidden" name="workshop_id" value="<?= $wid ?>">
                                    <button type="submit" class="btn btn-ghost w-100">إلغاء التسجيل</button>
                                </form>
                            <?php elseif ($ui === 'attended'): ?>
                                <form method="post" action="<?= url('/student/workshops/complete') ?>">
                                    <input type="hidden" name="workshop_id" value="<?= $wid ?>">
                                    <button type="submit" class="btn btn-burgundy w-100">إتمام الورشة</button>
                                </form>
                                <?php if (!empty($ws['materials_url'])): ?>
                                    <a class="btn-outline-burgundy" href="<?= htmlspecialchars($ws['materials_url']) ?>" target="_blank" rel="noopener">مراجعة المواد</a>
                                <?php endif; ?>
                            <?php elseif ($ui === 'completed'): ?>
                                <div class="cert-code" title="رمز شهادة الإتمام">
                                    <?= htmlspecialchars($ws['certificate_code'] ?? 'مكتملة') ?>
                                </div>
                            <?php else: ?>
                                <span class="btn-ghost" style="text-align:center;"><?= $meta['label'] ?></span>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
    </main>
</div>

<script>
document.querySelectorAll('.details-toggle').forEach(function (btn) {
    btn.addEventListener('click', function () {
        var el = document.getElementById(btn.getAttribute('data-target'));
        if (!el) return;
        el.classList.toggle('open');
        btn.querySelector('i')?.classList.toggle('fa-chevron-down');
        btn.querySelector('i')?.classList.toggle('fa-chevron-up');
    });
});
</script>
</body>
</html>