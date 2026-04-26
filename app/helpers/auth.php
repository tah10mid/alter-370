<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';

/**
 * Session helpers + role guards.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    static $cache = null;
    if ($cache && $cache['id'] === $_SESSION['user_id']) {
        return $cache;
    }
    $stmt = db()->prepare(
        'SELECT u.*,
                (SELECT 1 FROM student s WHERE s.user_id = u.id) AS is_student,
                (SELECT 1 FROM teacher t WHERE t.user_id = u.id) AS is_teacher
         FROM user u
         WHERE u.id = ?'
    );
    $stmt->execute([$_SESSION['user_id']]);
    $row = $stmt->fetch();
    if (!$row) {
        unset($_SESSION['user_id']);
        return null;
    }
    $row['role'] = $row['is_teacher'] ? 'teacher' : ($row['is_student'] ? 'student' : 'user');
    $cache = $row;
    return $row;
}

function login_user(int $userId): void
{
    session_regenerate_id(true);
    $_SESSION['user_id'] = $userId;
}

function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

function require_login(): array
{
    $u = current_user();
    if (!$u) {
        header('Location: /pages/login.html');
        exit;
    }
    return $u;
}

function require_role(string $role): array
{
    $u = require_login();
    if ($u['role'] !== $role) {
        http_response_code(403);
        echo '<h1>403 Forbidden</h1><p>This page is restricted to ' . htmlspecialchars($role) . ' accounts.</p>';
        exit;
    }
    return $u;
}

function flash(string $key, ?string $value = null): ?string
{
    if ($value !== null) {
        $_SESSION['_flash'][$key] = $value;
        return null;
    }
    $v = $_SESSION['_flash'][$key] ?? null;
    if ($v !== null) {
        unset($_SESSION['_flash'][$key]);
    }
    return $v;
}

function redirect(string $to): void
{
    header('Location: ' . $to);
    exit;
}
