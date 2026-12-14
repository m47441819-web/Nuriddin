<?php
/**
 * Application Configuration
 * Umumiy O'rta Ta'lim Maktabi
 */

declare(strict_types=1);

if (defined('APP_INITIALIZED')) {
    return;
}
define('APP_INITIALIZED', true);

// Environment mode: 'production' or 'development'
define('APP_ENV', getenv('APP_ENV') ?: 'production');
date_default_timezone_set('Asia/Tashkent');

// Error reporting based on environment
if (APP_ENV === 'development') {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
}

// Paths
define('ROOT_PATH', dirname(__DIR__));
define('UPLOAD_DIR', ROOT_PATH . DIRECTORY_SEPARATOR . 'uploads');
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5 MB

// Dynamic Base URL detection (supports root domain or subfolder deployment)
$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$docRoot    = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '');
$rootReal   = str_replace('\\', '/', realpath(ROOT_PATH) ?: ROOT_PATH);

$basePath = '';
if ($docRoot !== '' && strpos($rootReal, $docRoot) === 0) {
    $basePath = rtrim(substr($rootReal, strlen($docRoot)), '/');
} elseif (preg_match('#^(.*?)/(?:admin|api)/#', $scriptName, $m)) {
    $basePath = $m[1];
} else {
    $dir = rtrim(dirname($scriptName), '/');
    $basePath = ($dir === '.' || $dir === '/') ? '' : $dir;
}
define('BASE_URL', $basePath);

// Database Configuration (override via environment variables in production)
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'school_website');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');
define('DB_CHARSET', 'utf8mb4');

// Security Settings
define('LOGIN_MAX_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_MINUTES', 15);
define('ITEMS_PER_PAGE', 9);
define('ADMIN_ITEMS_PER_PAGE', 10);

// Secure Session Initialization
if (session_status() === PHP_SESSION_NONE && PHP_SAPI !== 'cli') {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? '') == 443);

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_httponly', '1');

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => (BASE_URL !== '' ? BASE_URL : '') . '/',
        'domain'   => '',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_name('MAKTAB_SESSID');
    session_start();
}
