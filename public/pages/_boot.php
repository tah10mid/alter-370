<?php
declare(strict_types=1);

require_once __DIR__ . '/../../app/helpers/auth.php';
require_once __DIR__ . '/../../app/helpers/csrf.php';
require_once __DIR__ . '/../../app/helpers/validation.php';
require_once __DIR__ . '/../../app/models/User.php';
require_once __DIR__ . '/../../app/models/Profile.php';
require_once __DIR__ . '/../../app/models/Project.php';
require_once __DIR__ . '/../../app/models/TeamRequest.php';
require_once __DIR__ . '/../../app/models/Message.php';

/** Render the auth-aware top nav. */
function render_nav(string $active = ''): void
{
    $u = current_user();
    ?>
    <nav class="nav">
      <div class="container nav-inner">
        <a class="nav-brand" href="/pages/<?= $u ? ($u['role'] === 'teacher' ? 'dashboard-teacher.php' : 'dashboard-student.php') : 'index.php' ?>">
          <span class="brand-mark">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h10"/></svg>
          </span>
          ThesisFinder
        </a>
        <button class="nav-toggle" aria-label="Toggle menu" aria-expanded="false">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
        <ul class="nav-links">
        <?php if ($u): ?>
          <li><a href="/pages/<?= $u['role'] === 'teacher' ? 'dashboard-teacher.php' : 'dashboard-student.php' ?>" class="<?= $active === 'dashboard' ? 'active' : '' ?>">Dashboard</a></li>
          <li><a href="/pages/browse.php"        class="<?= $active === 'browse'   ? 'active' : '' ?>">Browse</a></li>
          <li><a href="/pages/my-projects.php"   class="<?= $active === 'my'       ? 'active' : '' ?>">My projects</a></li>
          <li><a href="/pages/team-requests.php" class="<?= $active === 'requests' ? 'active' : '' ?>">Requests</a></li>
          <li><a href="/pages/messages.php"      class="<?= $active === 'messages' ? 'active' : '' ?>">Messages</a></li>
        <?php else: ?>
          <li><a href="/pages/browse.php">Browse</a></li>
          <li><a href="/pages/index.php#how">How it works</a></li>
        <?php endif; ?>
        </ul>
        <div class="nav-spacer"></div>
        <div class="nav-actions">
        <?php if ($u): ?>
          <a href="/pages/project-create.php" class="btn btn-primary btn-sm">
            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            New
          </a>
          <a href="/pages/profile.php" class="avatar avatar-sm color-<?= avatar_color((int) $u['id']) ?>" title="<?= e($u['full_name']) ?>"><?= e(initials($u['full_name'])) ?></a>
        <?php else: ?>
          <a href="/pages/login.php" class="btn btn-ghost">Log in</a>
          <a href="/pages/register.php" class="btn btn-primary">Get started</a>
        <?php endif; ?>
        </div>
      </div>
    </nav>
    <?php
}

function render_flash(): void
{
    $err = flash('error');
    $ok  = flash('success');
    if ($err) {
        echo '<div class="container" style="margin-top: var(--sp-3);"><div class="flash flash-error">' . nl2br(e($err)) . '</div></div>';
    }
    if ($ok) {
        echo '<div class="container" style="margin-top: var(--sp-3);"><div class="flash flash-success">' . e($ok) . '</div></div>';
    }
}

function render_head(string $title): void
{
    ?>
    <!DOCTYPE html><html lang="en"><head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title><?= e($title) ?> — ThesisFinder</title>
      <link rel="preconnect" href="https://fonts.googleapis.com">
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
      <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&display=swap" rel="stylesheet">
      <link rel="stylesheet" href="/assets/css/tokens.css">
      <link rel="stylesheet" href="/assets/css/base.css">
      <link rel="stylesheet" href="/assets/css/components.css">
      <link rel="stylesheet" href="/assets/css/layout.css">
      <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%234f46e5'/%3E%3Cpath d='M10 9h12M10 14h12M10 19h7' stroke='white' stroke-width='2' stroke-linecap='round'/%3E%3C/svg%3E">
    </head><body>
    <?php
}
