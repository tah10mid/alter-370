<?php
require __DIR__ . '/_boot.php';
$u = require_login();

use App\Models\Project;
$owned  = Project::ownedBy((int) $u['id']);
$joined = Project::joinedBy((int) $u['id']);
$supervised = $u['role'] === 'teacher' ? Project::supervisedBy((int) $u['id']) : [];

render_head('My projects');
?>
<?php render_nav('my'); render_flash(); ?>

<main><div class="container section">
  <div class="page-header">
    <div><h1>My projects</h1><p class="subtitle">Everything you own, supervise, or have joined.</p></div>
    <div class="flex gap-2">
      <a href="/pages/project-create.php" class="btn btn-primary">New project</a>
    </div>
  </div>

  <div data-tabs>
    <div class="tabs">
      <button class="tab active" data-tab="owned">Owned (<?= count($owned) ?>)</button>
      <button class="tab" data-tab="joined">Joined (<?= count($joined) ?>)</button>
      <?php if ($supervised): ?><button class="tab" data-tab="supervised">Supervising (<?= count($supervised) ?>)</button><?php endif; ?>
    </div>

    <div data-tab-panel="owned">
      <?php if (!$owned): ?>
        <div class="card empty-state">
          <div class="empty-icon">+</div><h4>No projects yet</h4>
          <p>Post a project to find teammates or get a supervisor.</p>
          <a href="/pages/project-create.php" class="btn btn-primary mt-3">Create one</a>
        </div>
      <?php else: ?>
        <div class="grid grid-cards">
          <?php foreach ($owned as $p): ?>
            <a href="/pages/project-detail.php?id=<?= (int) $p['project_id'] ?>" class="project-card">
              <div class="project-meta">
                <span class="badge <?= $p['thesis_flag'] ? 'badge-accent' : 'badge-info' ?>"><?= $p['thesis_flag'] ? 'Thesis' : 'Project' ?></span>
                <span class="badge"><?= e((string) ($p['status'] ?? 'open')) ?></span>
              </div>
              <h3><?= e((string) $p['title']) ?></h3>
              <p class="desc"><?= e(mb_substr((string) $p['description'], 0, 180)) ?></p>
              <div class="footer-row">
                <span><?= (int) $p['members_count'] ?>/<?= (int) $p['open_slots'] ?> filled</span>
                <span>Posted <?= e(time_ago((string) $p['created_at'])) ?></span>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <div data-tab-panel="joined" style="display:none;">
      <?php if (!$joined): ?>
        <div class="card empty-state"><h4>You haven't joined a project yet</h4><p><a href="/pages/browse.php">Browse</a> open projects to get started.</p></div>
      <?php else: ?>
        <div class="grid grid-cards">
          <?php foreach ($joined as $p): ?>
            <a href="/pages/project-detail.php?id=<?= (int) $p['project_id'] ?>" class="project-card">
              <div class="project-meta">
                <span class="badge <?= $p['thesis_flag'] ? 'badge-accent' : 'badge-info' ?>"><?= $p['thesis_flag'] ? 'Thesis' : 'Project' ?></span>
                <span class="badge"><?= e((string) ($p['status'] ?? 'open')) ?></span>
              </div>
              <h3><?= e((string) $p['title']) ?></h3>
              <p class="desc"><?= e(mb_substr((string) $p['description'], 0, 180)) ?></p>
              <div class="footer-row">
                <span><?= e((string) $p['owner_name']) ?></span>
                <span>Joined <?= e(time_ago((string) $p['joined_at'])) ?></span>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <?php if ($supervised): ?>
    <div data-tab-panel="supervised" style="display:none;">
      <div class="grid grid-cards">
        <?php foreach ($supervised as $p): ?>
          <a href="/pages/project-detail.php?id=<?= (int) $p['project_id'] ?>" class="project-card">
            <div class="project-meta">
              <span class="badge badge-accent">Thesis</span>
              <span class="badge"><?= e((string) ($p['status'] ?? 'open')) ?></span>
            </div>
            <h3><?= e((string) $p['title']) ?></h3>
            <p class="desc"><?= e(mb_substr((string) $p['description'], 0, 180)) ?></p>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div></main>

<script src="/assets/js/main.js"></script>
</body></html>
