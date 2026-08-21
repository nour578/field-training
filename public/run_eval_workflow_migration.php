<?php
/**
 * تشغيل هجرة أعمدة مسار التقييم مرة واحدة.
 * افتح: http://localhost/field-training-system/public/run_eval_workflow_migration.php
 * ثم احذف هذا الملف بعد النجاح.
 */
header('Content-Type: text/html; charset=utf-8');

$host = 'localhost';
$db   = 'field_training_system';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    $messages = [];

    $col = $pdo->query("SHOW COLUMNS FROM evaluations LIKE 'workflow_status'")->fetch();
    if (!$col) {
        $pdo->exec("ALTER TABLE evaluations
            ADD COLUMN workflow_status ENUM('draft','sent_to_supervisor','sent_to_admission')
            NOT NULL DEFAULT 'draft'
            COMMENT 'draft=مسودة | sent_to_supervisor=أُرسل للمشرف | sent_to_admission=أُرسل للقبول'
            AFTER created_at");
        $messages[] = 'تمت إضافة العمود workflow_status';
    } else {
        $messages[] = 'العمود workflow_status موجود مسبقاً';
    }

    $col = $pdo->query("SHOW COLUMNS FROM evaluations LIKE 'sent_to_supervisor_at'")->fetch();
    if (!$col) {
        $pdo->exec("ALTER TABLE evaluations ADD COLUMN sent_to_supervisor_at DATETIME NULL DEFAULT NULL AFTER workflow_status");
        $messages[] = 'تمت إضافة العمود sent_to_supervisor_at';
    } else {
        $messages[] = 'العمود sent_to_supervisor_at موجود مسبقاً';
    }

    $col = $pdo->query("SHOW COLUMNS FROM evaluations LIKE 'sent_to_admission_at'")->fetch();
    if (!$col) {
        $pdo->exec("ALTER TABLE evaluations ADD COLUMN sent_to_admission_at DATETIME NULL DEFAULT NULL AFTER sent_to_supervisor_at");
        $messages[] = 'تمت إضافة العمود sent_to_admission_at';
    } else {
        $messages[] = 'العمود sent_to_admission_at موجود مسبقاً';
    }

    $idx = $pdo->query("SHOW INDEX FROM evaluations WHERE Key_name = 'idx_evaluations_workflow_status'")->fetch();
    if (!$idx) {
        $pdo->exec("ALTER TABLE evaluations ADD INDEX idx_evaluations_workflow_status (workflow_status)");
        $messages[] = 'تمت إضافة الفهرس idx_evaluations_workflow_status';
    } else {
        $messages[] = 'الفهرس موجود مسبقاً';
    }

    echo '<h2 dir="rtl">نجاح هجرة مسار التقييمات</h2><ul dir="rtl">';
    foreach ($messages as $m) {
        echo '<li>' . htmlspecialchars($m) . '</li>';
    }
    echo '</ul><p dir="rtl">احذف الملف public/run_eval_workflow_migration.php بعد التحقق.</p>';
} catch (Throwable $e) {
    http_response_code(500);
    echo '<h2 dir="rtl">فشل الهجرة</h2><pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
}
