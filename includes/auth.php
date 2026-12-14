<?php
/**
 * Admin Authentication & Rate Limiting Helpers
 */

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

/**
 * Check if at least one admin account exists in the database.
 */
function hasAnyAdmin(): bool
{
    try {
        $count = (int)db()->query('SELECT COUNT(*) FROM admins')->fetchColumn();
        return $count > 0;
    } catch (Throwable $e) {
        error_log('Admin existence check failed: ' . $e->getMessage());
        return true; // Fail safe: do not expose setup if DB is unreachable
    }
}

/**
 * Check whether current session belongs to an authenticated admin.
 */
function isAdminLoggedIn(): bool
{
    return !empty($_SESSION['admin_id']) && !empty($_SESSION['admin_username']);
}

/**
 * Return current logged-in admin data or null.
 */
function currentAdmin(): ?array
{
    if (!isAdminLoggedIn()) {
        return null;
    }

    static $admin = null;
    if ($admin !== null) {
        return $admin;
    }

    $stmt = db()->prepare('SELECT id, full_name, username, email, role, is_active, last_login_at FROM admins WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => (int)$_SESSION['admin_id']]);
    $row = $stmt->fetch();

    if (!$row || (int)$row['is_active'] !== 1) {
        logoutAdmin();
        return null;
    }

    $admin = $row;
    return $admin;
}

/**
 * Enforce authentication on protected admin routes.
 */
function requireAdmin(): array
{
    if (!hasAnyAdmin()) {
        redirect('admin/setup.php');
    }

    $admin = currentAdmin();
    if ($admin === null) {
        redirect('admin/login.php');
    }

    // Idle timeout check (2 hours)
    $timeout = 7200;
    if (!empty($_SESSION['last_activity']) && (time() - (int)$_SESSION['last_activity']) > $timeout) {
        logoutAdmin();
        setFlash('warning', 'Sessiya muddati tugadi. Iltimos, tizimga qayta kiring.');
        redirect('admin/login.php');
    }
    $_SESSION['last_activity'] = time();

    return $admin;
}

/**
 * Check if IP or username is currently rate-limited.
 */
function isLoginRateLimited(string $ip, string $username): array
{
    $stmt = db()->prepare(
        'SELECT COUNT(*) FROM login_attempts
         WHERE was_successful = 0
           AND attempted_at >= DATE_SUB(NOW(), INTERVAL :mins MINUTE)
           AND (ip_address = :ip OR (username = :username AND username <> ""))'
    );
    $stmt->bindValue(':mins', LOGIN_LOCKOUT_MINUTES, PDO::PARAM_INT);
    $stmt->bindValue(':ip', $ip, PDO::PARAM_STR);
    $stmt->bindValue(':username', $username, PDO::PARAM_STR);
    $stmt->execute();

    $failures = (int)$stmt->fetchColumn();
    $blocked  = $failures >= LOGIN_MAX_ATTEMPTS;

    return [
        'blocked'   => $blocked,
        'failures'  => $failures,
        'remaining' => max(0, LOGIN_MAX_ATTEMPTS - $failures),
    ];
}

/**
 * Record login attempt for rate-limiting audit.
 */
function recordLoginAttempt(string $ip, string $username, bool $success): void
{
    $stmt = db()->prepare(
        'INSERT INTO login_attempts (ip_address, username, was_successful) VALUES (:ip, :username, :success)'
    );
    $stmt->execute([
        ':ip'       => $ip,
        ':username' => mb_substr($username, 0, 60, 'UTF-8'),
        ':success'  => $success ? 1 : 0,
    ]);

    if ($success) {
        // Clear previous failed attempts for this IP/username
        $clear = db()->prepare('DELETE FROM login_attempts WHERE ip_address = :ip OR username = :username');
        $clear->execute([':ip' => $ip, ':username' => $username]);
    }
}

/**
 * Attempt admin login with password verification and rate limiting.
 */
function attemptAdminLogin(string $username, string $password): array
{
    $username = trim($username);
    $ip       = getClientIp();

    $rate = isLoginRateLimited($ip, $username);
    if ($rate['blocked']) {
        return [
            'success' => false,
            'message' => 'Juda ko\'p muvaffaqiyatsiz urinish. Iltimos, ' . LOGIN_LOCKOUT_MINUTES . ' daqiqadan so\'ng qayta urinib ko\'ring.',
        ];
    }

    if ($username === '' || $password === '') {
        return [
            'success' => false,
            'message' => 'Foydalanuvchi nomi va parolni kiriting.',
        ];
    }

    $stmt = db()->prepare(
        'SELECT id, full_name, username, email, password_hash, role, is_active
         FROM admins
         WHERE (username = :username OR email = :email)
         LIMIT 1'
    );
    $stmt->execute([
        ':username' => $username,
        ':email'    => $username,
    ]);
    $admin = $stmt->fetch();

    if (!$admin || (int)$admin['is_active'] !== 1 || !password_verify($password, $admin['password_hash'])) {
        recordLoginAttempt($ip, $username, false);
        return [
            'success' => false,
            'message' => 'Foydalanuvchi nomi yoki parol noto\'g\'ri.',
        ];
    }

    // Rehash password if algorithm cost changed
    if (password_needs_rehash($admin['password_hash'], PASSWORD_DEFAULT)) {
        $newHash = password_hash($password, PASSWORD_DEFAULT);
        $updHash = db()->prepare('UPDATE admins SET password_hash = :hash WHERE id = :id');
        $updHash->execute([':hash' => $newHash, ':id' => $admin['id']]);
    }

    recordLoginAttempt($ip, $username, true);

    // Regenerate session ID to prevent session fixation
    session_regenerate_id(true);
    $_SESSION['admin_id']       = (int)$admin['id'];
    $_SESSION['admin_username'] = $admin['username'];
    $_SESSION['admin_role']     = $admin['role'];
    $_SESSION['last_activity']  = time();

    // Update last login timestamp
    $upd = db()->prepare('UPDATE admins SET last_login_at = NOW() WHERE id = :id');
    $upd->execute([':id' => $admin['id']]);

    return [
        'success' => true,
        'message' => 'Tizimga muvaffaqiyatli kirdingiz.',
    ];
}

/**
 * Log out current admin securely.
 */
function logoutAdmin(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }
    session_destroy();
}
