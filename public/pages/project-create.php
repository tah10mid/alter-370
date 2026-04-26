<?php
require __DIR__ . '/_boot.php';
$u = require_login();

// supervisor list (teachers only)
$teachers = db()->query('SELECT t.user_id AS id, u.full_name FROM teacher t JOIN user u ON u.id = t.user_id ORDER BY u.full_name')->fetchAll();

render_head('Post a new project');
?>
<?php render_nav(); render_flash(); ?>

<main><div class="container container-sm section">
  <div class="page-header">
    <div><h1>Post a new project</h1><p class="subtitle">Tell the community what you're building.</p></div>
  </div>

  <form action="/projects/create" method="POST" data-validate class="flex flex-col gap-4">
    <?= csrf_field() ?>

    <div class="card">
      <h3 style="font-size: var(--fs-lg);">Type</h3>
      <div class="toggle-group">
        <label class="toggle-card">
          <input type="radio" name="type" value="thesis" <?= $u['role'] === 'teacher' ? 'checked' : '' ?>>
          <span class="toggle-title">Thesis</span>
          <span class="toggle-desc">Long-form research with a faculty supervisor.</span>
        </label>
        <label class="toggle-card">
          <input type="radio" name="type" value="project" <?= $u['role'] === 'teacher' ? '' : 'checked' ?>>
          <span class="toggle-title">Project</span>
          <span class="toggle-desc">Course / open-source project with teammates.</span>
        </label>
      </div>
    </div>

    <div class="card">
      <h3 style="font-size: var(--fs-lg);">Basics</h3>
      <div class="form-row"><label class="label">Title <span class="req">*</span></label><input class="input" name="title" required></div>
      <div class="form-row"><label class="label">Description <span class="req">*</span></label><textarea class="textarea" name="description" required minlength="100" data-autogrow style="min-height:180px;"></textarea><span class="help">100+ characters.</span></div>
      <div class="form-grid">
        <div class="form-row">
          <label class="label">Department</label>
          <select class="select" name="dept">
            <?php foreach (['Computer Science','Electrical Engineering','Mechanical Engineering','Mathematics','Other'] as $d): ?>
              <option><?= e($d) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-row">
          <label class="label">Supervisor</label>
          <select class="select" name="supervisor_id">
            <option value="">No supervisor (yet)</option>
            <?php foreach ($teachers as $t): ?>
              <option value="<?= (int) $t['id'] ?>"><?= e((string) $t['full_name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
    </div>

    <div class="card">
      <h3 style="font-size: var(--fs-lg);">Team &amp; skills</h3>
      <div class="form-grid">
        <div class="form-row"><label class="label">Open slots</label><input class="input" name="slots" type="number" min="1" max="10" value="3"></div>
        <div class="form-row"><label class="label">Starts</label><input class="input" name="start_at" placeholder="e.g. Fall 2026"></div>
      </div>
      <div class="form-row"><label class="label">Required skills</label>
        <div class="tag-input" data-tag-input><input type="text" placeholder="e.g. Python, PyTorch"><input type="hidden" name="skills" value=""></div>
      </div>
    </div>

    <div class="flex justify-between items-center">
      <a href="/pages/my-projects.php" class="btn btn-ghost">Cancel</a>
      <div class="flex gap-2">
        <button type="submit" name="status" value="draft" class="btn btn-secondary">Save as draft</button>
        <button type="submit" name="status" value="published" class="btn btn-primary">Publish</button>
      </div>
    </div>
  </form>
</div></main>

<script src="/assets/js/main.js"></script>
</body></html>
