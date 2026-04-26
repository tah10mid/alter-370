<?php
require __DIR__ . '/_boot.php';
$u = current_user(); // browse is accessible to everyone

use App\Models\Project;

$filters = [
    'q'          => trim_or_null($_GET['q']         ?? ''),
    'type'       => trim_or_null($_GET['type']      ?? ''),
    'status'     => trim_or_null($_GET['status']    ?? ''),
    'dept'       => trim_or_null($_GET['dept']      ?? ''),
    'supervisor' => trim_or_null($_GET['supervisor'] ?? ''),
    'skill'      => trim_or_null($_GET['skill']     ?? ''),
];
$page    = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 12;
$filters['limit']  = $perPage;
$filters['offset'] = ($page - 1) * $perPage;

$total = Project::countSearch($filters);
$rows  = Project::search($filters);
$pages = max(1, (int) ceil($total / $perPage));

render_head('Browse');
?>
<?php render_nav('browse'); render_flash(); ?>

<main><div class="container section">
  <div class="page-header">
    <div>
      <h1>Browse projects &amp; theses</h1>
      <p class="subtitle"><?= $total ?> active opportunit<?= $total === 1 ? 'y' : 'ies' ?>.</p>
    </div>
  </div>

  <div class="card mb-5" style="padding: var(--sp-3);">
    <form class="flex gap-3 items-center" action="/pages/browse.php" method="GET">
      <div class="input-group" style="flex:1;">
        <svg class="icon-leading" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input class="input" type="search" name="q" value="<?= e((string) ($filters['q'] ?? '')) ?>" placeholder="Search by title, supervisor, skill, keyword…">
      </div>
      <button class="btn btn-primary">Search</button>
    </form>
  </div>

  <div class="two-col">
    <aside>
      <form action="/pages/browse.php" method="GET" class="card" style="position: sticky; top: calc(var(--nav-h) + var(--sp-3));">
        <h3 style="font-size: var(--fs-lg);">Filters</h3>
        <input type="hidden" name="q" value="<?= e((string) ($filters['q'] ?? '')) ?>">

        <div class="form-row">
          <label class="label">Type</label>
          <select class="select" name="type">
            <option value="">All types</option>
            <option value="thesis"  <?= $filters['type'] === 'thesis'  ? 'selected' : '' ?>>Thesis</option>
            <option value="project" <?= $filters['type'] === 'project' ? 'selected' : '' ?>>Project</option>
          </select>
        </div>

        <div class="form-row">
          <label class="label">Status</label>
          <select class="select" name="status">
            <option value="">Any</option>
            <?php foreach (['open','recruiting','in_progress','completed','closed'] as $s): ?>
              <option value="<?= $s ?>" <?= $filters['status'] === $s ? 'selected' : '' ?>><?= str_replace('_',' ', $s) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-row">
          <label class="label">Department</label>
          <select class="select" name="dept">
            <option value="">All departments</option>
            <?php foreach (['Computer Science','Electrical Engineering','Mechanical Engineering','Mathematics','Physics'] as $d): ?>
              <option <?= $filters['dept'] === $d ? 'selected' : '' ?>><?= e($d) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-row"><label class="label">Supervisor</label><input class="input" name="supervisor" value="<?= e((string) ($filters['supervisor'] ?? '')) ?>" placeholder="Any supervisor"></div>
        <div class="form-row"><label class="label">Skill</label><input class="input" name="skill" value="<?= e((string) ($filters['skill'] ?? '')) ?>" placeholder="e.g. Python"></div>

        <button class="btn btn-primary btn-block">Apply</button>
        <a href="/pages/browse.php" class="btn btn-secondary btn-block mt-2">Clear</a>
      </form>
    </aside>

    <div>
      <div class="flex items-center justify-between mb-4">
        <span class="muted text-sm">Page <?= $page ?> of <?= $pages ?> · <?= $total ?> result<?= $total === 1 ? '' : 's' ?></span>
      </div>

      <?php if (!$rows): ?>
        <div class="card empty-state">
          <div class="empty-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></div>
          <h4>Nothing matches that</h4>
          <p>Try clearing some filters or broadening your search.</p>
        </div>
      <?php else: ?>
        <div class="grid grid-cards">
          <?php foreach ($rows as $p): ?>
            <a href="/pages/project-detail.php?id=<?= (int) $p['project_id'] ?>" class="project-card">
              <div class="project-meta">
                <span class="badge <?= $p['thesis_flag'] ? 'badge-accent' : 'badge-info' ?>"><?= $p['thesis_flag'] ? 'Thesis' : 'Project' ?></span>
                <span class="badge badge-success"><span class="dot"></span><?= e((string) ($p['status'] ?? 'open')) ?></span>
              </div>
              <h3><?= e((string) $p['title']) ?></h3>
              <p class="desc"><?= e(mb_substr((string) $p['description'], 0, 220)) ?></p>
              <div class="footer-row">
                <span><?= e((string) ($p['supervisor_name'] ?? $p['owner_name'])) ?> · <?= e((string) ($p['dept'] ?? '')) ?></span>
                <span><?= (int) $p['members_count'] ?>/<?= (int) $p['open_slots'] ?> filled</span>
              </div>
            </a>
          <?php endforeach; ?>
        </div>

        <?php if ($pages > 1): ?>
        <div class="flex items-center justify-center gap-2 mt-6">
          <?php for ($i = 1; $i <= $pages; $i++):
            $qs = http_build_query(array_filter(array_merge($_GET, ['page' => $i]), fn ($v) => $v !== '' && $v !== null)); ?>
            <a class="btn btn-sm <?= $i === $page ? 'btn-primary' : 'btn-secondary' ?>" href="?<?= $qs ?>"><?= $i ?></a>
          <?php endfor; ?>
        </div>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>
</div></main>

<script src="/assets/js/main.js"></script>
</body></html>
