<?php
/**
 * Repair: link students historically marked under institutions.institution_id
 * (attendance.institution_id) to the company owned by that institution user.
 * Does NOT copy other companies' training_requests.
 */
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/app/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    $file = $base_dir . str_replace('\\', '/', substr($class, $len)) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

$pdo = App\Config\Database::getInstance();

$sql = "
INSERT INTO training_assignments (student_id, company_id, status, created_at)
SELECT DISTINCT a.student_id, c.company_id, 'active', NOW()
FROM attendance a
INNER JOIN institutions i ON i.institution_id = a.institution_id
INNER JOIN companies c ON c.user_id = i.user_id
WHERE a.institution_id IS NOT NULL
  AND a.student_id IS NOT NULL
  AND c.company_id IS NOT NULL
  AND NOT EXISTS (
      SELECT 1 FROM training_assignments ta
      WHERE ta.student_id = a.student_id AND ta.company_id = c.company_id
  )
  AND NOT EXISTS (
      SELECT 1 FROM training_requests tr
      WHERE tr.student_id = a.student_id AND tr.company_id = c.company_id
  )
";

try {
    $n = $pdo->exec($sql);
    echo "Linked assignments created: " . (int) $n . PHP_EOL;
} catch (Throwable $e) {
    echo "SKIP/FAIL assignments: " . $e->getMessage() . PHP_EOL;
}

// Also approve-link via training_requests for the same set (idempotent)
$sql2 = "
INSERT INTO training_requests (student_id, company_id, opportunity_id, status, application_date, notes, created_at)
SELECT DISTINCT a.student_id, c.company_id, 0, 'approved', CURDATE(), 'ربط تاريخي من سجلات الحضور', NOW()
FROM attendance a
INNER JOIN institutions i ON i.institution_id = a.institution_id
INNER JOIN companies c ON c.user_id = i.user_id
WHERE a.institution_id IS NOT NULL
  AND NOT EXISTS (
      SELECT 1 FROM training_requests tr
      WHERE tr.student_id = a.student_id AND tr.company_id = c.company_id
  )
";

try {
    $n2 = $pdo->exec($sql2);
    echo "Linked requests created: " . (int) $n2 . PHP_EOL;
} catch (Throwable $e) {
    echo "SKIP/FAIL requests: " . $e->getMessage() . PHP_EOL;
}

foreach ([4, 51] as $uid) {
    $cid = App\Core\Auth::resolveCompanyIdForUser($uid);
    $st = $pdo->prepare("
        SELECT COUNT(DISTINCT student_id) FROM (
            SELECT student_id FROM training_requests WHERE company_id = :cid
            UNION
            SELECT student_id FROM training_assignments
            WHERE company_id = :cid2 AND status IN ('pending','active','completed')
        ) x
    ");
    $st->execute(['cid' => $cid, 'cid2' => $cid]);
    echo "user {$uid} company {$cid} scoped_students=" . (int) $st->fetchColumn() . PHP_EOL;
}

$all = (int) $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
echo "all_students={$all}\n";
