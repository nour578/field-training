<?php
/**
 * تطبيق هجرة أعمدة مسار التقييمات.
 * تشغيل مرة واحدة: php database/migrations/apply_evaluation_workflow.php
 */
$host = 'localhost';
$db   = 'field_training_system';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    $cols = $pdo->query("SHOW COLUMNS FROM evaluations")->fetchAll(PDO::FETCH_COLUMN);
    $have = array_flip($cols);

    if (!isset($have['workflow_status'])) {
        $pdo->exec("ALTER TABLE evaluations ADD COLUMN workflow_status ENUM('draft','sent_to_supervisor','sent_to_admission') NOT NULL DEFAULT 'draft' AFTER created_at");
        echo "Added workflow_status\n";
    } else {
        echo "workflow_status already exists\n";
    }

    if (!isset($have['sent_to_supervisor_at'])) {
        $pdo->exec("ALTER TABLE evaluations ADD COLUMN sent_to_supervisor_at DATETIME NULL DEFAULT NULL AFTER workflow_status");
        echo "Added sent_to_supervisor_at\n";
    } else {
        echo "sent_to_supervisor_at already exists\n";
    }

    if (!isset($have['sent_to_admission_at'])) {
        $pdo->exec("ALTER TABLE evaluations ADD COLUMN sent_to_admission_at DATETIME NULL DEFAULT NULL AFTER sent_to_supervisor_at");
        echo "Added sent_to_admission_at\n";
    } else {
        echo "sent_to_admission_at already exists\n";
    }

    $idx = $pdo->query("SHOW INDEX FROM evaluations WHERE Key_name = 'idx_evaluations_workflow_status'")->fetch();
    if (!$idx) {
        $pdo->exec("ALTER TABLE evaluations ADD INDEX idx_evaluations_workflow_status (workflow_status)");
        echo "Added index idx_evaluations_workflow_status\n";
    } else {
        echo "Index already exists\n";
    }

    echo "OK\n";
} catch (Throwable $e) {
    fwrite(STDERR, "ERROR: " . $e->getMessage() . "\n");
    exit(1);
}
