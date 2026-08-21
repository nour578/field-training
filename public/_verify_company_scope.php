<?php
/**
 * Verify company scoping + admission enrollment_id PK.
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
$ok = true;

function fail(string $msg): void
{
    global $ok;
    $ok = false;
    echo "FAIL: {$msg}\n";
}

function pass(string $msg): void
{
    echo "OK: {$msg}\n";
}

// 1) student_courses PK
$pk = $pdo->query("
    SELECT COLUMN_NAME
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'student_courses'
      AND COLUMN_KEY = 'PRI'
")->fetchColumn();
if ($pk === 'enrollment_id') {
    pass("student_courses PK = enrollment_id");
} else {
    fail("student_courses PK is '{$pk}', expected enrollment_id");
}

$cols = $pdo->query("SHOW COLUMNS FROM student_courses LIKE 'student_course_id'")->fetchAll();
if (!$cols) {
    pass("no student_course_id column (expected)");
} else {
    fail("unexpected student_course_id column exists");
}

// 2) Admission SQL uses enrollment_id
$admissionSrc = file_get_contents(__DIR__ . '/app/Controllers/AdmissionController.php');
if (preg_match('/sc\\.student_course_id/', $admissionSrc)) {
    fail("AdmissionController still references sc.student_course_id");
} else {
    pass("AdmissionController has no sc.student_course_id");
}

try {
    $st = $pdo->prepare("
        SELECT sc.enrollment_id, c.course_code
        FROM student_courses sc
        INNER JOIN courses c ON c.course_id = sc.course_id
        WHERE sc.student_id = :sid AND sc.status <> 'dropped'
        LIMIT 5
    ");
    $st->execute(['sid' => 1]);
    $rows = $st->fetchAll(PDO::FETCH_ASSOC);
    pass('admission enrollment query works, rows=' . count($rows));
} catch (Throwable $e) {
    fail('admission enrollment query: ' . $e->getMessage());
}

// 3) Auth company resolve
if (!method_exists(App\Core\Auth::class, 'companyId')) {
    fail('Auth::companyId missing');
} else {
    pass('Auth::companyId exists');
}

$instUsers = $pdo->query("
    SELECT u.user_id, u.email, c.company_id
    FROM users u
    LEFT JOIN companies c ON c.user_id = u.user_id
    WHERE u.role IN ('institution', 'company')
")->fetchAll(PDO::FETCH_ASSOC);

foreach ($instUsers as $u) {
    $cid = App\Core\Auth::resolveCompanyIdForUser((int) $u['user_id']);
    if ($cid <= 0) {
        fail("user {$u['user_id']} ({$u['email']}) has no company_id");
        continue;
    }
    pass("user {$u['user_id']} => company_id={$cid}");

    $st = $pdo->prepare("
        SELECT COUNT(DISTINCT student_id) FROM (
            SELECT student_id FROM training_requests WHERE company_id = :cid
            UNION
            SELECT student_id FROM training_assignments
            WHERE company_id = :cid2 AND status IN ('pending','active','completed')
        ) x
    ");
    $st->execute(['cid' => $cid, 'cid2' => $cid]);
    $scoped = (int) $st->fetchColumn();

    $all = (int) $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
    if ($scoped > $all) {
        fail("scoped count {$scoped} > all students {$all}");
    } else {
        pass("company {$cid}: scoped_students={$scoped} (all_students={$all})");
    }
}

// 4) InstitutionController must filter by company_id
$instSrc = file_get_contents(__DIR__ . '/app/Controllers/InstitutionController.php');
foreach (['function students', 'function attendance', 'function reports'] as $fn) {
    if (strpos($instSrc, $fn) === false) {
        fail("missing {$fn}");
    }
}
if (preg_match('/function reports\\(\\)[\\s\\S]*?SELECT COUNT\\(\\*\\) AS total FROM students/', $instSrc)) {
    fail('reports() still counts ALL students');
} else {
    pass('reports() does not count all students');
}
if (substr_count($instSrc, 'WHERE company_id') + substr_count($instSrc, 'company_id =') < 5) {
    fail('InstitutionController seems to lack company_id filters');
} else {
    pass('InstitutionController has company_id filters');
}

echo $ok ? "\nALL CHECKS PASSED\n" : "\nSOME CHECKS FAILED\n";
exit($ok ? 0 : 1);
