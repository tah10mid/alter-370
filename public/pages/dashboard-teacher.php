<?php
require __DIR__ . '/_boot.php';
$u = require_login();

use App\Models\Project;
use App\Models\TeamRequest;
use App\Models\Profile;
use App\Models\Message;

$incoming = TeamRequest::incomingFor((int) $u['id']);
$pending  = array_filter($incoming, fn ($r) => ($r['status'] ?? 'pending') === 'pending');
$supervised = Project::supervisedBy((int) $u['id']);
$slots = Profile::getMulti('teacher_thesis_slot', 'id', 'thesis_slot', (int) $u['id']);
$unread = Message::unreadCountFor((int) $u['id']);

render_head('Faculty dashboard');
?>
<?php render_nav('dashboard'); render_flash(); ?>

<main><div class="container section">
  <div class="page-header">
    <div>
      <h1 class="serif" style="font-weight: 500;">Good afternoon, <em style="color: var(--c-accent); font-style: italic;"><?= e((string) $u['full_name']) ?></em></h1>
      <p class="subtitle"><?= count($pending) ?> students are waiting on your reply.</p>
    </div>
    <div class="flex gap-2">
      <a href="/pages/team-requests.php" class="btn btn-secondary">Review requests</a>
      <a href="/pages/project-create.php" class="btn btn-primary">Post a slot</a>
    </div>
  </div>

  <div class="grid grid-4 mb-6">
    <div class="stat"><div class="stat-label">Active supervisions</div><div class="stat-value"><?= count($supervised) ?></div></div>
    <div class="stat"><div class="stat-label">Open thesis slots</div><div class="stat-value"><?= count($slots) ?></div></div>
    <div class="stat"><div class="stat-label">Pending requests</div><div class="stat-value"><?= count($pending) ?></div></div>
    <div class="stat"><div class="stat-label">Unread messages</div><div class="stat-value"><?= (int) $unread ?></div></div>
  </div>

  <div class="grid" style="grid-template-columns: 1.5fr 1fr; gap: var(--sp-5);">
    <div class="flex flex-col gap-5">
      <div class="card">
        <div class="card-header"><h3 style="font-size: var(--fs-lg);">Pending team requests</h3><a href="/pages/team-requests.php" class="text-sm">All →</a></div>
        <?php if (!$pending): ?>
          <p class="muted text-sm">No pending requests.</p>
        <?php else: foreach (array_slice(array_values($pending), 0, 5) as $r): ?>
          <div class="flex items-center gap-3" style="padding: var(--sp-3) 0; border-bottom: 1px solid var(--c-border);">
            <div class="avatar color-<?= avatar_color((int) $r['requester_id']) ?>"><?= e(initials((string) $r['requester_name'])) ?></div>
            <div style="flex:1; min-width:0;">
              <div class="text-bold text-sm"><?= e((string) $r['requester_name']) ?> — <?= e((string) $r['project_title']) ?></div>
              <div class="text-xs muted"><?= e((string) ($r['req_dept'] ?? '')) ?> · <?= e((string) ($r['req_sem'] ?? '')) ?> · CGPA <?= e((string) ($r['req_cgpa'] ?? '—')) ?></div>
            </div>
            <form action="/team-requests/status" method="POST" style="display:flex; gap: var(--sp-2);">
              <?= csrf_field() ?>
              <input type="hidden" name="request_id" value="<?= (int) $r['request_id'] ?>">
              <button name="action" value="accept" class="btn btn-sm btn-success">Accept</button>
              <button name="action" value="reject" class="btn btn-sm btn-ghost" style="color: var(--c-error);">Decline</button>
            </form>
          </div>
        <?php endforeach; endif; ?>
      </div>

      <div class="card">
        <div class="card-header"><h3 style="font-size: var(--fs-lg);">Projects I supervise</h3><a href="/pages/my-projects.php" class="text-sm">My projects →</a></div>
        <?php if (!$supervised): ?>
          <p class="muted text-sm">You haven't been assigned as a supervisor yet.</p>
        <?php else: ?>
          <div class="grid grid-cards">
            <?php foreach ($supervised as $p): ?>
              <a href="/pages/project-detail.php?id=<?= (int) $p['project_id'] ?>" class="project-card" style="padding: var(--sp-4);">
                <div class="project-meta">
                  <span class="badge <?= $p['thesis_flag'] ? 'badge-accent' : 'badge-info' ?>"><?= $p['thesis_flag'] ? 'Thesis' : 'Project' ?></span>
                  <span class="badge"><span class="dot"></span><?= e((string) ($p['status'] ?? 'open')) ?></span>
                </div>
                <h3 style="font-size: var(--fs-md);"><?= e((string) $p['title']) ?></h3>
              </a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <div class="flex flex-col gap-4">
      <div class="card">
        <div class="card-header"><h3 style="font-size: var(--fs-lg);">My thesis slots</h3><a href="/pages/profile.php" class="text-sm">Edit →</a></div>
        <?php if (!$slots): ?>
          <p class="muted text-sm">No thesis slots posted. Add some on your profile.</p>
        <?php else: ?>
          <div class="tag-list">
            <?php foreach ($slots as $s): ?><span class="tag"><?= e($s) ?></span><?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div></main>
<script src="/assets/js/main.js"></script>
</body></html>
