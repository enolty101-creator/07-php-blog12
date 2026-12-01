<?php
declare(strict_types=1);

function current_admin(): ?array
{
    if (!isset($_SESSION['admin']) || !is_array($_SESSION['admin'])) {
        return null;
    }

    $now = time();
    $authenticatedAt = $_SESSION['authenticated_at'] ?? 0;
    $lastActivity = $_SESSION['last_activity'] ?? 0;
    if (!is_int($authenticatedAt) || !is_int($lastActivity)
        || $now - $lastActivity > 1800 || $now - $authenticatedAt > 28800) {
        logout_admin();
        return null;
    }

    $_SESSION['last_activity'] = $now;
    return $_SESSION['admin'];
}

function require_admin(): void
{
    if (current_admin() === null) {
        redirect('/admin/login.php');
    }
}

function login_admin(array $admin): void
{
    session_regenerate_id(true);
    $_SESSION['admin'] = [
        'id' => (int) $admin['id'],
        'name' => (string) $admin['name'],
        'email' => (string) $admin['email'],
    ];
    $_SESSION['authenticated_at'] = time();
    $_SESSION['last_activity'] = time();
    unset($_SESSION['_csrf']);
}

function logout_admin(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => $params['samesite'] ?? 'Lax',
        ]);
    }
    session_destroy();
}
