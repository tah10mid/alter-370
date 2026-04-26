<?php
require __DIR__ . '/_boot.php';
$u = current_user();

use App\Models\Project;

$id = (int) ($_GET['id'] ?? 0);
$project = $id > 0 ? Project::find($id) : null;
if (!$project) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    return;
}
$skills  = Project::getSkills($id);
$members = Project::members($id);

render_head($project['title']);
?>
<?php render_nav('browse'); render_flash(); ?>

<main><div class="container section">
  <a href="/pages/browse.php" class="text-sm muted" style="display:inline-flex; gap:6px; align-items:center;">
    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
    Back to browse
  </a>

  <div class="grid mt-3" style="grid-template-columns: 2fr 1fr; gap: var(--sp-5);">
    <article>
      <div class="flex items-center gap-2 mb-3">
        <span class="badge <?= $project['thesis_flag'] ? 'badge-accent' : 'badge-info' ?>"><?= $project['thesis_flag'] ? 'Thesis' : 'Project' ?></span>
        <span class="badge badge-success"><span class="dot"></span><?= e((string) ($project['status'] ?? 'open')) ?></span>
        <span class="text-xs muted">Posted <?= e(time_ago((string) $project['created_at'])) ?></span>
      </div>
      <h1 class="serif" style="font-weight: 500; line-height: 1.2;"><?= e((string) $project['title']) ?></h1>

      <div class="card">
        <h3>About</h3>
        <p style="white-space: pre-line;"><?= e((string) $project['description']) ?></p>
        <?php if ($skills): ?>
          <h4>Required skills</h4>
          <div class="tag-list">
            <?php foreach ($skills as $s): ?><span class="tag"><?= e($s) ?></span><?php endforeach; ?>
          </div>
        <?php endif; ?>
        <?php if (!empty($project['start_at'])): ?>
          <h4 class="mt-5">Timeline</h4>
          <p class="text-sm muted">Starts <?= e((string) $project['start_at']) ?></p>
        <?php endif; ?>
      </div>

      <div class="card mt-4">
        <h3>Current team</h3>
        <?php if (!$members): ?>
          <p class="muted text-sm">No members yet — could be you.</p>
        <?php else: foreach ($members as $m): ?>
          <div class="flex items-center gap-3" style="padding: var(--sp-2) 0;">
            <div class="avatar avatar-sm color-<?= avatar_color((int) $m['id']) ?>"><?= e(initials((string) $m['full_name'])) ?></div>
            <div style="flex:1;">
              <div class="text-bold text-sm"><?= e((string) $m['full_name']) ?></div>
              <div class="text-xs muted">Joined <?= e(time_ago((string) $m['joined_at'])) ?></div>
            </div>
          </div>
        <?php endforeach; endif; ?>
      </div>
    </article>

    <aside class="flex flex-col gap-4">
      <?php if ($u && (int) $u['id'] !== (int) $project['owner_id']): ?>
        <div class="card">
          <h3 style="font-size: var(--fs-lg);">Interested?</h3>
          <p class="text-sm muted">Send a join request with a short note.</p>
          <button class="btn btn-primary btn-block mb-2" data-modal-open="join-modal">Request to join</button>
          <a href="/pages/messages.php?peer=<?= (int) ($project['supervisor_id'] ?? $project['owner_id']) ?>" class="btn btn-secondary btn-block">Message</a>
        </div>
      <?php elseif (!$u): ?>
        <div class="card">
          <h3 style="font-size: var(--fs-lg);">Want to join?</h3>
          <a href="/pages/login.php" class="btn btn-primary btn-block">Log in to request</a>
        </div>
      <?php endif; ?>

      <div class="card">
        <h3 style="font-size: var(--fs-lg);">At a glance</h3>
        <dl style="margin:0; display: grid; grid-template-columns: 1fr 1.4fr; row-gap: var(--sp-2); font-size: var(--fs-sm);">
          <dt class="muted">Type</dt><dd style="margin:0;"><?= $project['thesis_flag'] ? 'Thesis' : 'Project' ?></dd>
          <dt class="muted">Department</dt><dd style="margin:0;"><?= e((string) ($project['dept'] ?? '—')) ?></dd>
          <dt class="muted">Slots</dt><dd style="margin:0;"><?= count($members) ?>/<?= (int) $project['open_slots'] ?></dd>
          <dt class="muted">Owner</dt><dd style="margin:0;"><?= e((string) $project['owner_name']) ?></dd>
          <?php if (!empty($project['supervisor_name'])): ?>
            <dt class="muted">Supervisor</dt><dd style="margin:0;"><?= e((string) $project['supervisor_name']) ?></dd>
          <?php endif; ?>
          <dt class="muted">Posted</dt><dd style="margin:0;"><?= e(time_ago((string) $project['created_at'])) ?></dd>
        </dl>
      </div>
    </aside>
  </div>
</div></main>

<?php if ($u && (int) $u['id'] !== (int) $project['owner_id']): ?>
<div class="modal-backdrop" id="join-modal">
  <div class="modal" role="dialog" aria-labelledby="join-title">
    <div class="modal-header">
      <h3 id="join-title">Request to join</h3>
      <button class="modal-close" data-modal-close aria-label="Close">×</button>
    </div>
    <form action="/team-requests/create" method="POST" data-validate>
      <?= csrf_field() ?>
      <input type="hidden" name="project_id" value="<?= (int) $project['project_id'] ?>">
      <p class="text-sm muted">Tell <strong><?= e((string) ($project['supervisor_name'] ?? $project['owner_name'])) ?></strong> why you'd be a great fit.</p>
      <div class="form-row">
        <label class="label">Your message <span class="req">*</span></label>
        <textarea class="textarea" name="note" required minlength="40" data-autogrow placeholder="Hi — I have edge ML experience and would love to contribute…"></textarea>
        <span class="help">40+ characters.</span>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn btn-secondary" data-modal-close>Cancel</button>
        <button type="submit" class="btn btn-primary">Send request</button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<script src="/assets/js/main.js"></script>
</body></html>
