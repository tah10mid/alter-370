<?php
require __DIR__ . '/_boot.php';
$u = require_login();

use App\Models\Project;
use App\Models\TeamRequest;
use App\Models\Message;

$recommended = Project::search(['limit' => 3]);
$myRequests  = TeamRequest::outgoingFor((int) $u['id']);
$conversations = Message::conversationsFor((int) $u['id']);
$unread        = Message::unreadCountFor((int) $u['id']);
$activeCount   = count(Project::joinedBy((int) $u['id']));
$openReq       = count(array_filter($myRequests, fn ($r) => ($r['status'] ?? 'pending') === 'pending'));

render_head('Dashboard');
?>
<?php render_nav('dashboard'); render_flash(); ?>

<main><div class="container section">
  <div class="page-header">
    <div>
      <h1 class="serif" style="font-weight: 500;">Welcome back, <em style="color: var(--c-accent); font-style: italic;"><?= e(explode(' ', (string) $u['full_name'])[0]) ?></em></h1>
      <p class="subtitle">Here's what's happening in your projects.</p>
    </div>
    <div class="flex gap-2">
      <a href="/pages/browse.php" class="btn btn-secondary">Find a project</a>
      <a href="/pages/project-create.php" class="btn btn-primary">Post your own</a>
    </div>
  </div>

  <div class="grid grid-4 mb-6">
    <div class="stat"><div class="stat-label">Active projects</div><div class="stat-value"><?= (int) $activeCount ?></div></div>
    <div class="stat"><div class="stat-label">Open requests</div><div class="stat-value"><?= (int) $openReq ?></div></div>
    <div class="stat"><div class="stat-label">Unread messages</div><div class="stat-value"><?= (int) $unread ?></div></div>
    <div class="stat"><div class="stat-label">Total conversations</div><div class="stat-value"><?= count($conversations) ?></div></div>
  </div>

  <div class="grid" style="grid-template-columns: 1.5fr 1fr; gap: var(--sp-5);">
    <div>
      <div class="card-header" style="border:0; padding:0;">
        <h3>Recommended for you</h3>
        <a href="/pages/browse.php" class="text-sm">See all →</a>
      </div>
      <?php if (!$recommended): ?>
        <div class="card empty-state">
          <div class="empty-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></div>
          <h4>Nothing yet</h4>
          <p>Once people start posting projects, you'll see recommendations here.</p>
        </div>
      <?php else: ?>
        <div class="grid" style="grid-template-columns: 1fr; gap: var(--sp-3);">
          <?php foreach ($recommended as $p): ?>
            <a href="/pages/project-detail.php?id=<?= (int) $p['project_id'] ?>" class="project-card">
              <div class="project-meta">
                <span class="badge <?= $p['thesis_flag'] ? 'badge-accent' : 'badge-info' ?>"><?= $p['thesis_flag'] ? 'Thesis' : 'Project' ?></span>
                <span class="text-xs muted"><?= e((string) ($p['dept'] ?? '')) ?></span>
              </div>
              <h3><?= e((string) $p['title']) ?></h3>
              <p class="desc"><?= e(mb_substr((string) $p['description'], 0, 220)) ?></p>
              <div class="footer-row">
                <span><?= e((string) ($p['supervisor_name'] ?? $p['owner_name'])) ?> · <?= (int) $p['members_count'] ?>/<?= (int) $p['open_slots'] ?> slots</span>
                <span class="badge badge-success"><span class="dot"></span><?= e((string) ($p['status'] ?? 'open')) ?></span>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <div class="flex flex-col gap-4">
      <div class="card">
        <div class="card-header">
          <h3 style="font-size: var(--fs-lg);">Recent messages</h3>
          <a href="/pages/messages.php" class="text-sm">Inbox</a>
        </div>
        <?php if (!$conversations): ?>
          <p class="muted text-sm">No conversations yet.</p>
        <?php else: foreach (array_slice($conversations, 0, 4) as $c): ?>
          <a href="/pages/messages.php?peer=<?= (int) $c['peer_id'] ?>" style="display:flex; gap: var(--sp-3); align-items:center; text-decoration:none; color:inherit; padding: var(--sp-2) 0;">
            <div class="avatar avatar-sm color-<?= avatar_color((int) $c['peer_id']) ?>"><?= e(initials((string) $c['peer_name'])) ?></div>
            <div style="flex:1; min-width:0;">
              <div class="text-sm text-bold"><?= e((string) $c['peer_name']) ?></div>
              <div class="text-xs muted" style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"><?= e(mb_substr((string) $c['last_content'], 0, 60)) ?></div>
            </div>
            <?php if ((int) $c['unread'] > 0): ?><span class="badge badge-accent">New</span><?php endif; ?>
          </a>
        <?php endforeach; endif; ?>
      </div>

      <div class="card">
        <div class="card-header"><h3 style="font-size: var(--fs-lg);">My open requests</h3><a href="/pages/team-requests.php" class="text-sm">All</a></div>
        <?php if (!$myRequests): ?>
          <p class="muted text-sm">No requests sent yet. <a href="/pages/browse.php">Browse projects</a>.</p>
        <?php else: foreach (array_slice($myRequests, 0, 3) as $r): ?>
          <div style="padding: var(--sp-2) 0; border-bottom: 1px solid var(--c-border);">
            <div class="flex justify-between items-center gap-2">
              <strong class="text-sm" style="min-width:0; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;"><?= e((string) $r['project_title']) ?></strong>
              <span class="badge <?= ['pending' => 'badge-warn','accepted' => 'badge-success','rejected' => 'badge-error','cancelled' => 'badge'][$r['status'] ?? 'pending'] ?>"><?= e((string) ($r['status'] ?? 'pending')) ?></span>
            </div>
            <p class="text-xs muted m-0"><?= e(time_ago((string) $r['requested_at'])) ?></p>
          </div>
        <?php endforeach; endif; ?>
      </div>
    </div>
  </div>
</div></main>

<script src="/assets/js/main.js"></script>
</body></html>
