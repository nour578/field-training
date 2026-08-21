<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (!function_exists('url')) {
    function url($path) {
        return '/field-training-system/public' . $path;
    }
}

$messages     = $messages ?? [];
$selected     = $selected ?? null;
$unreadCount  = (int) ($unreadCount ?? 0);
$studentName  = $studentName ?? 'الطالب';
$pageTitle    = $pageTitle ?? 'رسائل المؤسسة';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> - نظام التدريب الميداني</title>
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
        .text-burgundy { color: var(--burgundy-main) !important; }
        .btn-burgundy {
            background: var(--burgundy-main);
            color: #fff;
            border: none;
        }
        .btn-burgundy:hover { background: var(--burgundy-dark); color: #fff; }
        .message-row {
            display: block;
            text-decoration: none;
            color: inherit;
            padding: 14px 16px;
            border-radius: 14px;
            border: 1px solid #edf0f2;
            margin-bottom: 10px;
            background: #fff;
            transition: all 0.2s ease;
        }
        .message-row:hover {
            border-color: rgba(128, 0, 32, 0.25);
            box-shadow: 0 4px 12px rgba(0,0,0,0.04);
            transform: translateX(-2px);
        }
        .message-row.active {
            border-color: var(--burgundy-main);
            background: var(--burgundy-soft);
        }
        .message-row.unread {
            background: #fffafb;
            border-right: 4px solid var(--burgundy-main);
        }
        .badge-unread {
            background: var(--burgundy-main);
            color: #fff;
            font-size: 0.75rem;
            padding: 3px 8px;
            border-radius: 999px;
        }
        .preview {
            color: #6c757d;
            font-size: 0.9rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 100%;
        }
        .detail-body {
            white-space: pre-wrap;
            line-height: 1.8;
            font-size: 1.05rem;
            background: #fafafa;
            border-radius: 14px;
            padding: 18px 20px;
            border: 1px solid #eee;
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
                    <i class="fa-solid fa-comments me-2"></i> رسائل المؤسسة
                </h2>
                <p class="text-muted mb-0">الرسائل الواردة إليك من جهة التدريب / المؤسسة المرتبطة بك</p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <?php if ($unreadCount > 0): ?>
                    <span class="badge-unread"><?= $unreadCount ?> غير مقروءة</span>
                <?php endif; ?>
                <span class="fw-semibold text-burgundy">
                    <i class="fa-solid fa-user-graduate me-1"></i>
                    <?= htmlspecialchars($studentName) ?>
                </span>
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

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="custom-card h-100">
                    <h5 class="fw-bold text-burgundy mb-3 pb-2 border-bottom">
                        <i class="fa-solid fa-inbox me-2"></i> صندوق الوارد
                    </h5>

                    <?php if (!empty($messages)): ?>
                        <?php foreach ($messages as $msg): ?>
                            <?php
                                $mid = (int) ($msg['message_id'] ?? 0);
                                $isUnread = empty($msg['is_read']);
                                $isActive = $selected && (int) ($selected['message_id'] ?? 0) === $mid;
                                $preview = mb_substr((string) ($msg['message'] ?? ''), 0, 80);
                                if (mb_strlen((string) ($msg['message'] ?? '')) > 80) {
                                    $preview .= '…';
                                }
                            ?>
                            <a href="<?= url('/student/messages?id=' . $mid) ?>"
                               class="message-row <?= $isUnread ? 'unread' : '' ?> <?= $isActive ? 'active' : '' ?>">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                    <strong class="text-dark">
                                        <?= htmlspecialchars($msg['sender_name'] ?? 'المؤسسة') ?>
                                    </strong>
                                    <small class="text-muted text-nowrap">
                                        <?= !empty($msg['created_at']) ? date('Y-m-d H:i', strtotime($msg['created_at'])) : '' ?>
                                    </small>
                                </div>
                                <div class="preview"><?= htmlspecialchars($preview) ?></div>
                                <?php if ($isUnread): ?>
                                    <span class="badge-unread mt-2 d-inline-block">جديدة</span>
                                <?php endif; ?>
                            </a>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-5 text-muted">
                            <i class="fa-solid fa-envelope-open fa-2x mb-3 opacity-50 d-block"></i>
                            لا توجد رسائل من المؤسسة حتى الآن.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="custom-card h-100">
                    <?php if ($selected): ?>
                        <div class="d-flex justify-content-between align-items-start mb-3 pb-2 border-bottom">
                            <div>
                                <h5 class="fw-bold text-burgundy mb-1">
                                    <i class="fa-solid fa-building me-2"></i>
                                    <?= htmlspecialchars($selected['sender_name'] ?? 'المؤسسة') ?>
                                </h5>
                                <small class="text-muted">
                                    <?= !empty($selected['created_at']) ? date('Y-m-d H:i', strtotime($selected['created_at'])) : '' ?>
                                </small>
                            </div>
                            <a href="<?= url('/student/messages') ?>" class="btn btn-sm btn-outline-secondary rounded-pill">
                                إغلاق
                            </a>
                        </div>
                        <div class="detail-body">
                            <?= nl2br(htmlspecialchars($selected['message'] ?? '')) ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5 text-muted">
                            <i class="fa-solid fa-envelope fa-3x mb-3 opacity-40 d-block"></i>
                            <p class="mb-0">اختر رسالة من القائمة لعرض تفاصيلها.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
