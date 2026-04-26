<?php
declare(strict_types=1);

/**
 * Front controller — handles POST routes (controller actions) and
 * directs everything else to /pages or shows the landing page.
 *
 * For the simplest XAMPP setup you can also call
 * /pages/<page>.php directly without going through this router.
 */

require_once __DIR__ . '/../app/helpers/auth.php';

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// Static asset / page passthrough.
if (str_starts_with($path, '/assets/') || str_starts_with($path, '/pages/')) {
    return false; // let the built-in / Apache server handle the file
}

$routes = [
    // GETs
    ['GET',  '/',                      fn () => render_page('index.php')],
    ['GET',  '/login',                 fn () => render_page('login.php')],
    ['GET',  '/register',              fn () => render_page('register.php')],
    ['GET',  '/verify-email',          fn () => render_page('verify-email.php')],
    ['GET',  '/dashboard',             fn () => dashboard()],
    ['GET',  '/profile',               fn () => render_page('profile.php')],
    ['GET',  '/browse',                fn () => render_page('browse.php')],
    ['GET',  '/projects',              fn () => render_page('browse.php')],
    ['GET',  '/projects/new',          fn () => render_page('project-create.php')],
    ['GET',  '/messages',              fn () => render_page('messages.php')],
    ['GET',  '/team-requests',         fn () => render_page('team-requests.php')],
    ['GET',  '/my-projects',           fn () => render_page('my-projects.php')],

    // Controller actions
    ['POST', '/register',              ['App\Controllers\AuthController', 'register']],
    ['POST', '/login',                 ['App\Controllers\AuthController', 'login']],
    ['POST', '/logout',                ['App\Controllers\AuthController', 'logout']],
    ['GET',  '/logout',                ['App\Controllers\AuthController', 'logout']],
    ['GET',  '/verify',                ['App\Controllers\AuthController', 'verifyEmail']],
    ['POST', '/resend-verification',   ['App\Controllers\AuthController', 'resendVerification']],
    ['POST', '/profile/update',        ['App\Controllers\ProfileController', 'update']],
    ['POST', '/projects/create',       ['App\Controllers\ProjectController', 'create']],
    ['POST', '/team-requests/create',  ['App\Controllers\TeamRequestController', 'create']],
    ['POST', '/team-requests/status',  ['App\Controllers\TeamRequestController', 'setStatus']],
    ['POST', '/messages/send',         ['App\Controllers\MessageController', 'send']],
];

foreach ($routes as [$m, $p, $h]) {
    if ($m === $method && $p === $path) {
        if (is_array($h)) {
            [$ctrl, $fn] = $h;
            require_once __DIR__ . '/../app/controllers/' . substr(strrchr($ctrl, '\\'), 1) . '.php';
            $ctrl::$fn();
        } else {
            $h();
        }
        exit;
    }
}

http_response_code(404);
require __DIR__ . '/pages/404.php';

function render_page(string $file): void
{
    $full = __DIR__ . '/pages/' . $file;
    if (!is_file($full)) {
        $html = __DIR__ . '/pages/' . str_replace('.php', '.html', $file);
        if (is_file($html)) { readfile($html); return; }
        http_response_code(404);
        require __DIR__ . '/pages/404.php';
        return;
    }
    require $full;
}

function dashboard(): void
{
    $u = \current_user();
    if (!$u) \redirect('/pages/login.php');
    \redirect($u['role'] === 'teacher' ? '/pages/dashboard-teacher.php' : '/pages/dashboard-student.php');
}
