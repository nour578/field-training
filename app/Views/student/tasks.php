<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (!function_exists('url')) {
    function url($path) {
        return '/field-training-system/public' . $path;
    }
}

$pendingTasks    = $pendingTasks ?? [];
$inProgressTasks = $inProgressTasks ?? [];
$completedTasks  = $completedTasks ?? [];
$progressPercent = (int) ($progressPercent ?? 0);
$studentName     = $studentName
    ?? ($profile['full_name'] ?? null)
    ?? ($student['full_name'] ?? null)
    ?? ($user['name'] ?? null)
    ?? 'الطالب';

$statusLabels = [
    'pending'     => 'مكلفة',
    'in_progress' => 'قيد التنفيذ',
    'completed'   => 'مكتملة',
];

$formatDue = static function ($dueDate) {
    if (empty($dueDate)) {
        return 'بدون موعد';
    }
    $ts = strtotime($dueDate);
    if (!$ts) {
        return htmlspecialchars((string) $dueDate);
    }
    $today = strtotime(date('Y-m-d'));
    $diffDays = (int) floor(($ts - $today) / 86400);
    if ($diffDays === 0) {
        return 'اليوم';
    }
    if ($diffDays === 1) {
        return 'غداً';
    }
    if ($diffDays < 0) {
        return 'متأخرة (' . date('Y-m-d', $ts) . ')';
    }
    return date('Y-m-d', $ts);
};
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'المهام الميدانية') ?> - نظام التدريب الميداني</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --burgundy-main: #800020;
            --burgundy-dark: #580016;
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
        .dashboard-container { display: flex; min-height: 100vh; }
        .main-content { flex-grow: 1; padding: 30px; }
        .custom-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
            border: 1px solid rgba(128, 0, 32, 0.08);
            margin-bottom: 25px;
        }
        .page-title {
            color: var(--burgundy-main);
            font-weight: 800;
            margin-bottom: 6px;
        }
        .progress-box {
            background: #fff;
            border-radius: 16px;
            padding: 18px 20px;
            border: 1px solid rgba(128, 0, 32, 0.08);
        }
        .progress { height: 12px; border-radius: 10px; background: #e9ecef; }
        .progress-bar {
            background: linear-gradient(90deg, #d4af37, var(--burgundy-main));
            border-radius: 10px;
        }
        .task-column {
            background: #f8f9fa;
            border-radius: 16px;
            padding: 16px;
            min-height: 220px;
            border: 1px solid #eef0f2;
        }
        .task-card {
            background: #fff;
            border-radius: 14px;
            padding: 16px;
            border: 1px solid #edf0f2;
            margin-bottom: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.03);
        }
        .task-card h5 { font-size: 1rem; font-weight: 700; margin-bottom: 6px; }
        .task-card p { font-size: 0.9rem; color: #6c757d; margin-bottom: 10px; }
        .tag-todo { background: #fff3cd; color: #856404; }
        .tag-in-progress { background: #cfe2ff; color: #084298; }
        .tag-done { background: #d1e7dd; color: #0f5132; }
        .btn-burgundy {
            background: var(--burgundy-main);
            color: #fff;
            border: none;
        }
        .btn-burgundy:hover { background: var(--burgundy-dark); color: #fff; }
        .text-burgundy { color: var(--burgundy-main) !important; }
        .empty-col {
            color: #94a3b8;
            font-size: 0.9rem;
            text-align: center;
            padding: 24px 8px;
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
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <div>
                <h2 class="page-title mb-1">
                    <i class="fa-solid fa-list-check me-2"></i> المهام الميدانية
                </h2>
                <p class="text-muted mb-0">المهام التي تسندها جهة التدريب / المؤسسة إليك</p>
            </div>
            <div class="fw-semibold text-burgundy">
                <i class="fa-solid fa-user-graduate me-1"></i>
                <?= htmlspecialchars($studentName) ?>
            </div>
        </div>

        <?php if (!empty($_SESSION['success'])): ?>
            <div class="alert alert-success rounded-3"><?= htmlspecialchars($_SESSION['success']) ?></div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
        <?php if (!empty($_SESSION['error'])): ?>
            <div class="alert alert-danger rounded-3"><?= htmlspecialchars($_SESSION['error']) ?></div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <div class="progress-box mb-4">
            <div class="d-flex justify-content-between fw-bold mb-2">
                <span>نسبة إنجاز المهام المسندة</span>
                <span><?= $progressPercent ?>%</span>
            </div>
            <div class="progress">
                <div class="progress-bar" role="progressbar" style="width: <?= max(0, min(100, $progressPercent)) ?>%;"></div>
            </div>
            <div class="d-flex flex-wrap gap-3 mt-3 small text-muted">
                <span>مكلفة: <strong><?= count($pendingTasks) ?></strong></span>
                <span>قيد التنفيذ: <strong><?= count($inProgressTasks) ?></strong></span>
                <span>مكتملة: <strong><?= count($completedTasks) ?></strong></span>
            </div>
        </div>

        <div class="row g-3">
            <!-- مكلفة -->
            <div class="col-12 col-lg-4">
                <div class="task-column">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-bold"><i class="fa-solid fa-circle-exclamation text-warning me-1"></i> مكلفة</span>
                        <span class="badge bg-secondary-subtle text-secondary"><?= count($pendingTasks) ?></span>
                    </div>
                    <?php if (empty($pendingTasks)): ?>
                        <div class="empty-col">لا توجد مهام معلقة</div>
                    <?php else: ?>
                        <?php foreach ($pendingTasks as $task): ?>
                            <div class="task-card">
                                <span class="badge tag-todo mb-2">موعد التسليم: <?= $formatDue($task['due_date'] ?? null) ?></span>
                                <h5><?= htmlspecialchars($task['title'] ?? '') ?></h5>
                                <p><?= nl2br(htmlspecialchars($task['description'] ?: 'لا يوجد وصف إضافي.')) ?></p>
                                <div class="d-flex flex-wrap gap-2">
                                    <form method="POST" action="<?= url('/student/tasks/update-status') ?>">
                                        <input type="hidden" name="task_id" value="<?= (int) ($task['task_id'] ?? 0) ?>">
                                        <input type="hidden" name="status" value="in_progress">
                                        <button type="submit" class="btn btn-sm btn-outline-primary">بدء التنفيذ</button>
                                    </form>
                                    <form method="POST" action="<?= url('/student/tasks/update-status') ?>">
                                        <input type="hidden" name="task_id" value="<?= (int) ($task['task_id'] ?? 0) ?>">
                                        <input type="hidden" name="status" value="completed">
                                        <button type="submit" class="btn btn-sm btn-burgundy">تسليم مكتملة</button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- قيد التنفيذ -->
            <div class="col-12 col-lg-4">
                <div class="task-column">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-bold"><i class="fa-solid fa-spinner text-primary me-1"></i> قيد التنفيذ</span>
                        <span class="badge bg-secondary-subtle text-secondary"><?= count($inProgressTasks) ?></span>
                    </div>
                    <?php if (empty($inProgressTasks)): ?>
                        <div class="empty-col">لا توجد مهام قيد التنفيذ</div>
                    <?php else: ?>
                        <?php foreach ($inProgressTasks as $task): ?>
                            <div class="task-card">
                                <span class="badge tag-in-progress mb-2"><?= $statusLabels['in_progress'] ?> — <?= $formatDue($task['due_date'] ?? null) ?></span>
                                <h5><?= htmlspecialchars($task['title'] ?? '') ?></h5>
                                <p><?= nl2br(htmlspecialchars($task['description'] ?: 'لا يوجد وصف إضافي.')) ?></p>
                                <form method="POST" action="<?= url('/student/tasks/update-status') ?>">
                                    <input type="hidden" name="task_id" value="<?= (int) ($task['task_id'] ?? 0) ?>">
                                    <input type="hidden" name="status" value="completed">
                                    <button type="submit" class="btn btn-sm btn-burgundy">
                                        <i class="fa-solid fa-check me-1"></i> إكمال المهمة
                                    </button>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- مكتملة -->
            <div class="col-12 col-lg-4">
                <div class="task-column">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-bold"><i class="fa-solid fa-circle-check text-success me-1"></i> مكتملة</span>
                        <span class="badge bg-secondary-subtle text-secondary"><?= count($completedTasks) ?></span>
                    </div>
                    <?php if (empty($completedTasks)): ?>
                        <div class="empty-col">لم تُنجز مهام بعد</div>
                    <?php else: ?>
                        <?php foreach ($completedTasks as $task): ?>
                            <div class="task-card">
                                <span class="badge tag-done mb-2">مكتملة</span>
                                <h5><?= htmlspecialchars($task['title'] ?? '') ?></h5>
                                <p><?= nl2br(htmlspecialchars($task['description'] ?: 'لا يوجد وصف إضافي.')) ?></p>
                                <div class="small text-muted">
                                    موعد التسليم: <?= htmlspecialchars($task['due_date'] ?? '—') ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php if (empty($pendingTasks) && empty($inProgressTasks) && empty($completedTasks)): ?>
            <div class="custom-card text-center mt-2">
                <i class="fa-solid fa-clipboard-list fa-3x text-muted mb-3 opacity-50"></i>
                <h5 class="fw-bold">لا توجد مهام مسندة حالياً</h5>
                <p class="text-muted mb-0">ستظهر هنا المهام التي تعيّنها جهة التدريب من لوحة المؤسسة.</p>
            </div>
        <?php endif; ?>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
