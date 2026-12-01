<?php
declare(strict_types=1);

define('APP_ROOT', dirname(__DIR__));

$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/');
$scriptDir = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
if (preg_match('~^(.*?)/admin(?:/|$)~', $scriptDir, $matches)) {
    $scriptDir = $matches[1];
}
define('BASE_URL', $scriptDir === '' ? '' : $scriptDir);

require_once APP_ROOT . '/app/helpers.php';
require_once APP_ROOT . '/app/db.php';
require_once APP_ROOT . '/app/csrf.php';
require_once APP_ROOT . '/app/auth.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    $isHttps = !empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off';
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_secure', $isHttps ? '1' : '0');
    ini_set('session.cookie_samesite', 'Lax');
    session_name('swd_blog_session');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => BASE_URL === '' ? '/' : BASE_URL . '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}
