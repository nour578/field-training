<?php

namespace App\Core;

use App\Config\Database;
use PDO;

class Auth
{
    private static function getDbConnection(): PDO
    {
        if (method_exists('App\Config\Database', 'getInstance')) {
            $db = Database::getInstance();
            if ($db instanceof PDO) {
                return $db;
            }
        }
        
        if (method_exists('App\Config\Database', 'getConnection')) {
            return Database::getConnection();
        }

        throw new \Exception("لم يتم العثور على طريقة الاتصال بقاعدة البيانات في Database.php");
    }

    public static function attempt(string $email, string $password, bool $remember = false): bool
    {
        $db = self::getDbConnection();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        $isPasswordValid = false;
        if (class_exists('App\Core\Security') && method_exists('App\Core\Security', 'verifyPassword')) {
            $isPasswordValid = $user && Security::verifyPassword($password, $user['password']);
        } else {
            $isPasswordValid = $user && password_verify($password, $user['password']);
        }

        if ($isPasswordValid) {
            if (isset($user['status']) && $user['status'] !== 'active') {
                if (class_exists('App\Core\Session')) {
                    Session::setFlash('error', 'حسابك غير نشط، يرجى مراجعة إدارة النظام.');
                }
                return false;
            }

            self::login($user, $remember);
            return true;
        }

        if (class_exists('App\Core\Session')) {
            Session::setFlash('error', 'البريد الإلكتروني أو كلمة المرور غير صحيحة.');
        }

        return false;
    }

    private static function login(array $user, bool $remember = false): void
    {
        $role = self::normalizeRole($user['role'] ?? 'student');
        
        $userId = $user['user_id'] ?? $user['id'] ?? null;

        if (class_exists('App\Core\Session')) {
            Session::regenerate();
            Session::set('user_id', $userId);
            Session::set('role', $role);
            Session::set('email', $user['email']);
            Session::set('name', $user['full_name'] ?? '');
            Session::set('last_activity', time());
        } else {
            $_SESSION['user_id'] = $userId;
            $_SESSION['role']    = $role;
            $_SESSION['email']   = $user['email'];
            $_SESSION['name']    = $user['full_name'] ?? '';
            $_SESSION['last_activity'] = time();
        }

        try {
            $db = self::getDbConnection();
            $stmt = $db->prepare("UPDATE users SET last_login = NOW() WHERE user_id = :id");
            $stmt->execute(['id' => $userId]);
        } catch (\Exception $e) {}

        // ربط حساب المؤسسة/الشركة بـ company_id في الجلسة
        if ($userId && self::isInstitutionRole($role)) {
            $companyId = self::resolveCompanyIdForUser((int) $userId);
            if (class_exists('App\Core\Session')) {
                Session::set('company_id', $companyId);
            } else {
                $_SESSION['company_id'] = $companyId;
            }
        }

        // ربط حساب المشرف الأكاديمي بـ supervisor_id في الجلسة
        if ($userId && self::isSupervisorRole($role)) {
            $supervisorId = self::resolveSupervisorIdForUser((int) $userId);
            if (class_exists('App\Core\Session')) {
                Session::set('supervisor_id', $supervisorId);
            } else {
                $_SESSION['supervisor_id'] = $supervisorId;
            }
        }

        if ($remember && $userId) {
            self::createRememberToken((int)$userId);
        }
    }

    /** هل الدور يمثل مشرفاً أكاديمياً؟ (دور واحد موحّد) */
    public static function isSupervisorRole(?string $role): bool
    {
        $role = self::normalizeRole($role);
        return $role === 'supervisor' || mb_strpos((string) $role, 'مشرف') !== false;
    }

    /** أسماء الأدوار التي تُخزَّن كـ supervisor في قاعدة البيانات */
    private static function supervisorRoleAliases(): array
    {
        return ['academic_supervisor', 'academic', 'doctor'];
    }

    /**
     * supervisor_id للمستخدم الحالي (من الجلسة أو جدول supervisors).
     */
    public static function supervisorId(?int $userId = null): int
    {
        if ($userId === null) {
            if (class_exists('App\Core\Session') && Session::has('supervisor_id')) {
                $cached = (int) Session::get('supervisor_id');
                if ($cached > 0) {
                    return $cached;
                }
            } elseif (!empty($_SESSION['supervisor_id'])) {
                return (int) $_SESSION['supervisor_id'];
            }

            $user = self::user();
            $userId = (int) ($user['user_id'] ?? 0);
            if ($userId <= 0 || !self::isSupervisorRole($user['role'] ?? '')) {
                return 0;
            }
        }

        $supervisorId = self::resolveSupervisorIdForUser($userId);
        if ($supervisorId > 0) {
            if (class_exists('App\Core\Session')) {
                Session::set('supervisor_id', $supervisorId);
            } else {
                $_SESSION['supervisor_id'] = $supervisorId;
            }
        }
        return $supervisorId;
    }

    /**
     * يحل supervisors.supervisor_id لمستخدم دوره مشرف.
     */
    public static function resolveSupervisorIdForUser(int $userId): int
    {
        if ($userId <= 0) {
            return 0;
        }

        try {
            $db = self::getDbConnection();
            $stmt = $db->prepare("SELECT supervisor_id FROM supervisors WHERE user_id = :uid LIMIT 1");
            $stmt->execute(['uid' => $userId]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($row && !empty($row['supervisor_id'])) {
                return (int) $row['supervisor_id'];
            }
        } catch (\Exception $e) {}

        return 0;
    }

    /** هل الدور يمثل مؤسسة/شركة تدريبية؟ */
    public static function isInstitutionRole(?string $role): bool
    {
        $role = self::normalizeRole($role);
        if (in_array($role, ['institution', 'company'], true)) {
            return true;
        }
        return mb_strpos((string) $role, 'مؤسسة') !== false
            || mb_strpos((string) $role, 'شركة') !== false;
    }

    /**
     * company_id للمستخدم الحالي (من الجلسة أو قاعدة البيانات).
     */
    public static function companyId(?int $userId = null): int
    {
        if ($userId === null) {
            if (class_exists('App\Core\Session') && Session::has('company_id')) {
                $cached = (int) Session::get('company_id');
                if ($cached > 0) {
                    return $cached;
                }
            } elseif (!empty($_SESSION['company_id'])) {
                return (int) $_SESSION['company_id'];
            }

            $user = self::user();
            $userId = (int) ($user['user_id'] ?? 0);
            if ($userId <= 0 || !self::isInstitutionRole($user['role'] ?? '')) {
                return 0;
            }
        }

        $companyId = self::resolveCompanyIdForUser($userId);
        if ($companyId > 0) {
            if (class_exists('App\Core\Session')) {
                Session::set('company_id', $companyId);
            } else {
                $_SESSION['company_id'] = $companyId;
            }
        }
        return $companyId;
    }

    /**
     * يحل companies.company_id للمستخدم (طلبات/تكليفات التدريب مربوطة بهذا المفتاح).
     */
    public static function resolveCompanyIdForUser(int $userId): int
    {
        if ($userId <= 0) {
            return 0;
        }

        try {
            $db = self::getDbConnection();

            // 1) ربط مباشر companies.user_id
            try {
                $stmt = $db->prepare("SELECT company_id FROM companies WHERE user_id = :uid LIMIT 1");
                $stmt->execute(['uid' => $userId]);
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($row && !empty($row['company_id'])) {
                    return (int) $row['company_id'];
                }
            } catch (\Exception $e) {
                // عمود user_id قد لا يكون موجوداً
            }

            // 2) مطابقة البريد users.email ↔ companies.email
            $stmt = $db->prepare("
                SELECT c.company_id
                FROM companies c
                INNER JOIN users u ON LOWER(u.email) = LOWER(c.email)
                WHERE u.user_id = :uid
                LIMIT 1
            ");
            $stmt->execute(['uid' => $userId]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($row && !empty($row['company_id'])) {
                self::tryBindCompanyUser($db, (int) $row['company_id'], $userId);
                return (int) $row['company_id'];
            }

            // 3) عبر جدول institutions ثم مطابقة/إنشاء شركة
            try {
                $stmt = $db->prepare("
                    SELECT institution_id, institution_name, email, phone, address, institution_type
                    FROM institutions
                    WHERE user_id = :uid
                    LIMIT 1
                ");
                $stmt->execute(['uid' => $userId]);
                $inst = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($inst) {
                    $find = $db->prepare("
                        SELECT company_id FROM companies
                        WHERE (email IS NOT NULL AND LOWER(email) = LOWER(:email))
                           OR company_name = :name
                        LIMIT 1
                    ");
                    $find->execute([
                        'email' => $inst['email'] ?? '',
                        'name' => $inst['institution_name'] ?? '',
                    ]);
                    $company = $find->fetch(PDO::FETCH_ASSOC);
                    if ($company && !empty($company['company_id'])) {
                        self::tryBindCompanyUser($db, (int) $company['company_id'], $userId);
                        return (int) $company['company_id'];
                    }

                    $ins = $db->prepare("
                        INSERT INTO companies (company_name, field, address, phone, email, status, created_at)
                        VALUES (:name, :field, :address, :phone, :email, 'active', NOW())
                    ");
                    $ins->execute([
                        'name' => $inst['institution_name'] ?: ('مؤسسة-' . $userId),
                        'field' => $inst['institution_type'] ?? null,
                        'address' => $inst['address'] ?? null,
                        'phone' => $inst['phone'] ?? null,
                        'email' => $inst['email'] ?? null,
                    ]);
                    $newId = (int) $db->lastInsertId();
                    self::tryBindCompanyUser($db, $newId, $userId);
                    return $newId;
                }
            } catch (\Exception $e) {}

            // 4) مستخدم مؤسسة بدون ملف: أنشئ شركة باسمه
            $u = $db->prepare("SELECT full_name, email, phone FROM users WHERE user_id = :uid LIMIT 1");
            $u->execute(['uid' => $userId]);
            $user = $u->fetch(PDO::FETCH_ASSOC);
            if ($user) {
                $ins = $db->prepare("
                    INSERT INTO companies (company_name, phone, email, status, created_at)
                    VALUES (:name, :phone, :email, 'active', NOW())
                ");
                $ins->execute([
                    'name' => $user['full_name'] ?: ('شركة-' . $userId),
                    'phone' => $user['phone'] ?? null,
                    'email' => $user['email'] ?? null,
                ]);
                $newId = (int) $db->lastInsertId();
                self::tryBindCompanyUser($db, $newId, $userId);
                return $newId;
            }
        } catch (\Exception $e) {}

        return 0;
    }

    private static function tryBindCompanyUser(PDO $db, int $companyId, int $userId): void
    {
        try {
            $stmt = $db->prepare("UPDATE companies SET user_id = :uid WHERE company_id = :cid AND (user_id IS NULL OR user_id = 0)");
            $stmt->execute(['uid' => $userId, 'cid' => $companyId]);
        } catch (\Exception $e) {}
    }

    public static function logout(): void
    {
        if (self::check()) {
            try {
                $db = self::getDbConnection();
                if (isset($_COOKIE['remember_token'])) {
                    $tokenHash = hash('sha256', $_COOKIE['remember_token']);
                    $stmt = $db->prepare("DELETE FROM remember_tokens WHERE token_hash = :hash");
                    $stmt->execute(['hash' => $tokenHash]);
                    setcookie('remember_token', '', time() - 3600, '/');
                }
            } catch (\Exception $e) {}
        }

        if (class_exists('App\Core\Session')) {
            Session::remove('company_id');
            Session::remove('supervisor_id');
            Session::destroy();
        } else {
            unset($_SESSION['company_id'], $_SESSION['supervisor_id']);
            $_SESSION = [];
            if (ini_get("session.use_cookies")) {
                $params = session_get_cookie_params();
                setcookie(session_name(), '', time() - 42000,
                    $params["path"], $params["domain"],
                    $params["secure"], $params["httponly"]
                );
            }
            @session_destroy();
        }
    }

    public static function check(): bool
    {
        if (class_exists('App\Core\Session')) {
            return Session::has('user_id');
        }
        return !empty($_SESSION['user_id']);
    }

    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }

        $userId = class_exists('App\Core\Session') ? Session::get('user_id') : ($_SESSION['user_id'] ?? null);

        if (!$userId) {
            return null;
        }

        try {
            $db = self::getDbConnection();
            $stmt = $db->prepare("SELECT * FROM users WHERE user_id = :id LIMIT 1");
            $stmt->execute(['id' => $userId]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                $user['role'] = self::normalizeRole($user['role'] ?? 'student');
                return $user;
            }

            return null;
        } catch (\Exception $e) {
            $sessionRole = class_exists('App\Core\Session') ? Session::get('role') : ($_SESSION['role'] ?? 'student');
            $cleanSessionRole = (!empty(trim($sessionRole))) ? strtolower(trim($sessionRole)) : 'student';
            
            return [
                'user_id'   => $userId,
                'role'      => $cleanSessionRole,
                'email'     => class_exists('App\Core\Session') ? Session::get('email') : ($_SESSION['email'] ?? ''),
                'full_name' => class_exists('App\Core\Session') ? Session::get('name') : ($_SESSION['name'] ?? '')
            ];
        }
    }

    public static function requireRole($roles, string $redirectUrl = '/login'): void
    {
        if (!self::check()) {
            if (class_exists('App\Core\Session')) {
                Session::setFlash('error', 'يرجى تسجيل الدخول أولاً للوصول لهذه الصفحة.');
            }
            header("Location: {$redirectUrl}");
            exit;
        }

        $allowedRoles = (array) $roles;
        $userRole = class_exists('App\Core\Session') ? Session::get('role') : ($_SESSION['role'] ?? null);
        
        if (!$userRole) {
            $user = self::user();
            $userRole = $user['role'] ?? null;
        }

        $userRole = self::normalizeRole($userRole);

        $isAllowed = false;
        foreach ($allowedRoles as $role) {
            if (self::normalizeRole($role) === $userRole) {
                $isAllowed = true;
                break;
            }
        }

        if (!$isAllowed) {
            http_response_code(403);
            echo "<h1>403 - Forbidden</h1>";
            echo "<p>عذراً، لا تملك الصلاحية الكافية للوصول إلى هذه الصفحة.</p>";
            exit;
        }
    }

    public static function checkSessionTimeout(): void
    {
        $lastActivity = class_exists('App\Core\Session') ? Session::get('last_activity') : ($_SESSION['last_activity'] ?? null);

        if (self::check() && $lastActivity) {
            $timeout = 7200;
            if (time() - $lastActivity > $timeout) {
                self::logout();
                if (class_exists('App\Core\Session')) {
                    Session::start();
                    Session::setFlash('error', 'انتهت الجلسة بسبب الخمول. يرجى تسجيل الدخول مجدداً.');
                }
            } else {
                if (class_exists('App\Core\Session')) {
                    Session::set('last_activity', time());
                } else {
                    $_SESSION['last_activity'] = time();
                }
            }
        }
    }

    private static function createRememberToken(int $userId): void
    {
        try {
            $token = bin2hex(random_bytes(32));
            if (class_exists('App\Core\Security') && method_exists('App\Core\Security', 'generateToken')) {
                $token = Security::generateToken(32);
            }

            $tokenHash = hash('sha256', $token);
            $expiresAt = date('Y-m-d H:i:s', time() + 2592000);

            $db = self::getDbConnection();
            $stmt = $db->prepare("INSERT INTO remember_tokens (user_id, token_hash, expires_at) VALUES (:user_id, :hash, :expires)");
            $stmt->execute([
                'user_id' => $userId,
                'hash' => $tokenHash,
                'expires' => $expiresAt
            ]);

            setcookie('remember_token', $token, time() + 2592000, '/', '', false, true);
        } catch (\Exception $e) {}
    }

    public static function verifyRememberToken(): void
    {
        if (isset($_COOKIE['remember_token']) && !self::check()) {
            try {
                $token = $_COOKIE['remember_token'];
                $tokenHash = hash('sha256', $token);

                $db = self::getDbConnection();
                $stmt = $db->prepare("SELECT * FROM remember_tokens WHERE token_hash = :hash AND expires_at > NOW() LIMIT 1");
                $stmt->execute(['hash' => $tokenHash]);
                $record = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($record) {
                    $stmtUser = $db->prepare("SELECT * FROM users WHERE user_id = :id AND status = 'active' LIMIT 1");
                    $stmtUser->execute(['id' => $record['user_id']]);
                    $user = $stmtUser->fetch(PDO::FETCH_ASSOC);

                    if ($user) {
                        self::login($user, false);
                    }
                } else {
                    setcookie('remember_token', '', time() - 3600, '/');
                }
            } catch (\Exception $e) {}
        }
    }

    /**
     * توحيد الدور: أحرف إنجليزية صغيرة، مع الإبقاء على الأدوار العربية كما هي.
     */
    public static function normalizeRole(?string $role): string
    {
        $role = trim((string) $role);
        if ($role === '') {
            return 'student';
        }

        // أدوار ASCII فقط تُحوّل لحروف صغيرة؛ العربية تُترك كما في قاعدة البيانات
        if (preg_match('/^[\x00-\x7F]+$/', $role)) {
            $role = strtolower($role);
            if (in_array($role, self::supervisorRoleAliases(), true)) {
                return 'supervisor';
            }
            return $role;
        }

        if (mb_strpos($role, 'مشرف') !== false && mb_strpos($role, 'مؤسسة') === false) {
            return 'supervisor';
        }

        return $role;
    }

    public static function generatePasswordResetToken(string $email): ?string
    {
        try {
            $db = self::getDbConnection();
            $stmt = $db->prepare("SELECT user_id FROM users WHERE email = :email LIMIT 1");
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$user) {
                return null;
            }

            $token = bin2hex(random_bytes(32));
            if (class_exists('App\Core\Security') && method_exists('App\Core\Security', 'generateToken')) {
                $token = Security::generateToken(32);
            }

            $expiresAt = date('Y-m-d H:i:s', time() + 3600);

            $stmtInsert = $db->prepare("INSERT INTO password_resets (user_id, token, expires_at) VALUES (:user_id, :token, :expires)");
            $stmtInsert->execute([
                'user_id' => $user['user_id'],
                'token' => $token,
                'expires' => $expiresAt
            ]);

            return $token;
        } catch (\Exception $e) {
            return null;
        }
    }

    public static function resetPassword(string $token, string $newPassword): bool
    {
        try {
            $db = self::getDbConnection();
            $stmt = $db->prepare("SELECT * FROM password_resets WHERE token = :token AND used_at IS NULL AND expires_at > NOW() LIMIT 1");
            $stmt->execute(['token' => $token]);
            $resetRecord = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$resetRecord) {
                return false;
            }

            $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
            if (class_exists('App\Core\Security') && method_exists('App\Core\Security', 'hashPassword')) {
                $hashedPassword = Security::hashPassword($newPassword);
            }
            
            $stmtUpdate = $db->prepare("UPDATE users SET password = :password WHERE user_id = :user_id");
            $stmtUpdate->execute([
                'password' => $hashedPassword,
                'user_id' => $resetRecord['user_id']
            ]);

            $stmtUsed = $db->prepare("UPDATE password_resets SET used_at = NOW() WHERE reset_id = :reset_id");
            $stmtUsed->execute(['reset_id' => $resetRecord['reset_id']]);

            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}