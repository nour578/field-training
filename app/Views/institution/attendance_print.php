<?php
if (!function_exists('url')) {
    function url($path) {
        $cleanPath = ltrim($path, '/');
        return '/field-training-system/public/' . $cleanPath;
    }
}

$statusLabels = [
    'present' => 'حاضر',
    'absent'  => 'غائب',
    'late'    => 'متأخر',
    'excused' => 'إجازة / عذر',
];

$companyName  = $companyName ?? 'المؤسسة / الشركة';
$dateFrom     = $dateFrom ?? date('Y-m-d');
$dateTo       = $dateTo ?? $dateFrom;
$isRange      = !empty($isRange);
$attendances  = $attendances ?? [];
$selectedDate = $selectedDate ?? $dateFrom;
$backUrl      = url('institution/attendance?date=' . urlencode($selectedDate));
$pageTitle    = 'طباعة سجل الحضور والغياب';

$headerPath = __DIR__ . '/../layouts/header.php';
if (file_exists($headerPath)) {
    include_once $headerPath;
}
?>

<style>
    :root {
        --primary-green: #2D5A27;
        --burgundy: #6c1b2e;
    }

    body {
        background-color: #f8f9fa;
        font-family: 'Tajawal', sans-serif;
    }

    .print-toolbar {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }

    .btn-custom-green {
        background-color: var(--primary-green);
        color: #fff;
        font-weight: 600;
        border-radius: 8px;
        border: none;
    }

    .btn-custom-green:hover {
        background-color: #23471F;
        color: #fff;
    }

    .print-sheet {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
    }

    .print-header {
        border-bottom: 3px solid var(--burgundy);
        padding-bottom: 1rem;
        margin-bottom: 1.25rem;
    }

    .print-header h2 {
        color: var(--burgundy);
        font-weight: 800;
    }

    .meta-line {
        color: #495057;
        font-size: 0.95rem;
    }

    .table-print thead {
        background: #f4f6f8;
        color: #495057;
    }

    .table-print th,
    .table-print td {
        vertical-align: middle;
    }

    .status-present { color: #198754; font-weight: 700; }
    .status-absent  { color: #dc3545; font-weight: 700; }
    .status-late    { color: #fd7e14; font-weight: 700; }
    .status-excused { color: #b78103; font-weight: 700; }

    @media print {
        body {
            background: #fff !important;
        }

        .no-print,
        .navbar,
        .navbar-custom,
        nav,
        footer,
        .sidebar-card {
            display: none !important;
        }

        .container-fluid,
        .print-sheet {
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            box-shadow: none !important;
            border-radius: 0 !important;
        }

        .print-sheet {
            width: 100%;
        }

        a[href]::after {
            content: none !important;
        }

        @page {
            margin: 12mm;
        }
    }
</style>

<div class="container-fluid py-4 px-4" dir="rtl">
    <div class="print-toolbar no-print p-3 mb-4 d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-print text-success"></i>
            <span class="fw-bold">معاينة طباعة سجل الحضور والغياب</span>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button type="button" class="btn btn-custom-green px-4" onclick="window.print()">
                <i class="fas fa-print me-1"></i> طباعة
            </button>
            <a href="<?= htmlspecialchars($backUrl) ?>" class="btn btn-outline-secondary rounded-3 fw-bold px-3">
                <i class="fas fa-arrow-right me-1"></i> رجوع للسجل
            </a>
        </div>
    </div>

    <div class="print-sheet p-4 p-md-5">
        <div class="print-header">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                <div>
                    <h2 class="mb-2">سجل الحضور والغياب</h2>
                    <div class="meta-line mb-1">
                        <strong>المؤسسة / الشركة:</strong>
                        <?= htmlspecialchars($companyName) ?>
                    </div>
                    <div class="meta-line mb-1">
                        <strong><?= $isRange ? 'الفترة:' : 'التاريخ:' ?></strong>
                        <?php if ($isRange): ?>
                            من <?= htmlspecialchars($dateFrom) ?> إلى <?= htmlspecialchars($dateTo) ?>
                        <?php else: ?>
                            <?= htmlspecialchars($dateFrom) ?>
                        <?php endif; ?>
                    </div>
                    <div class="meta-line text-muted small">
                        تاريخ الطباعة: <?= date('Y-m-d H:i') ?>
                    </div>
                </div>
                <div class="text-start text-md-end">
                    <div class="fw-bold" style="color: var(--primary-green);">نظام إدارة التدريب الميداني</div>
                    <div class="small text-muted">لوحة المؤسسة</div>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-print text-center mb-0">
                <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th class="text-start">اسم المتدرب</th>
                        <th>الرقم الجامعي</th>
                        <th>التاريخ</th>
                        <th>الحالة</th>
                        <th class="text-start">ملاحظات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($attendances)): ?>
                        <?php foreach ($attendances as $index => $row): ?>
                            <?php
                                $status = $row['status'] ?? 'absent';
                                $label = $statusLabels[$status] ?? $status;
                                $statusClass = 'status-' . preg_replace('/[^a-z_]/', '', (string) $status);
                            ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td class="text-start fw-bold"><?= htmlspecialchars($row['student_name'] ?? 'غير محدد') ?></td>
                                <td><?= htmlspecialchars($row['university_id'] ?? 'غير متوفر') ?></td>
                                <td><?= htmlspecialchars($row['attendance_date'] ?? $dateFrom) ?></td>
                                <td class="<?= htmlspecialchars($statusClass) ?>"><?= htmlspecialchars($label) ?></td>
                                <td class="text-start"><?= htmlspecialchars($row['notes'] ?? '') !== '' ? htmlspecialchars($row['notes']) : '—' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="py-5 text-muted">لا توجد سجلات حضور للطباعة ضمن نطاق هذه الشركة.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-4 pt-3 border-top small text-muted d-flex justify-content-between flex-wrap gap-2">
            <span>عدد السجلات: <?= count($attendances) ?></span>
            <span>هذا السجل مقصور على متدربي المؤسسة الحالية فقط.</span>
        </div>
    </div>
</div>

<script>
    // فتح مربع الطباعة تلقائياً بعد تحميل الصفحة
    window.addEventListener('load', function () {
        setTimeout(function () {
            window.print();
        }, 350);
    });
</script>

<?php
$footerPath = __DIR__ . '/../layouts/footer.php';
if (file_exists($footerPath)) {
    include_once $footerPath;
}
?>
