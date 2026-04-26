<?php
require __DIR__ . '/_boot.php';
$u = require_login();

use App\Models\Profile;
$userId = (int) $u['id'];

$student = $u['role'] === 'student' ? Profile::getStudent($userId) : null;
$teacher = $u['role'] === 'teacher' ? Profile::getTeacher($userId) : null;

$skills          = Profile::getMulti('user_project_skill',    'user_id', 'skill',            $userId);
$projInterests   = Profile::getMulti('user_project_interest', 'user_id', 'project_interest', $userId);
$thesisInterests = Profile::getMulti('user_thesis_interest',  'user_id', 'thesis_interest',  $userId);
$prevWork        = Profile::getMulti('user_previous_work',    'user_id', 'previous_work',    $userId);
$tProj   = $teacher ? Profile::getMulti('teacher_project_interest', 'id', 'project_interest', $userId) : [];
$tThesis = $teacher ? Profile::getMulti('teacher_thesis_interest',  'id', 'thesis_interest',  $userId) : [];
$tSlots  = $teacher ? Profile::getMulti('teacher_thesis_slot',      'id', 'thesis_slot',      $userId) : [];

render_head('Profile');
?>
<?php render_nav(); render_flash(); ?>

<main><div class="container section">
  <div data-profile-view>
    <div class="profile-header mb-5">
      <div class="avatar avatar-xl color-<?= avatar_color($userId) ?>"><?= e(initials((string) $u['full_name'])) ?></div>
      <div class="info">
        <div class="flex items-center gap-3 flex-wrap">
          <h1><?= e((string) $u['full_name']) ?></h1>
          <span class="badge badge-accent"><?= e(ucfirst((string) $u['role'])) ?></span>
        </div>
        <div class="role-meta">
          <?php if ($student): ?>
            <span><?= e((string) $student['dept']) ?> · <?= $student['undergrad_flag'] ? 'Undergrad' : 'Postgrad' ?></span>
            <span><?= e((string) ($student['semester'] ?? '')) ?></span>
            <span>CGPA <?= e((string) ($student['cgpa'] ?? '—')) ?></span>
          <?php elseif ($teacher): ?>
            <span><?= e((string) $teacher['dept']) ?></span>
            <span>Consultation: <?= e((string) ($teacher['consultation_time'] ?? '—')) ?></span>
          <?php endif; ?>
          <span><?= e((string) $u['email']) ?></span>
        </div>
      </div>
      <div>
        <button class="btn btn-secondary" data-profile-edit>Edit profile</button>
      </div>
    </div>

    <div class="grid" style="grid-template-columns: 2fr 1fr; gap: var(--sp-5);">
      <div class="flex flex-col gap-4">
        <?php if ($student): ?>
          <div class="card"><h3 style="font-size: var(--fs-lg);">Skills</h3>
            <?= $skills ? '<div class="tag-list">' . implode('', array_map(fn ($s) => '<span class="tag">' . e($s) . '</span>', $skills)) . '</div>' : '<p class="muted text-sm">No skills added yet.</p>' ?></div>
          <div class="card"><h3 style="font-size: var(--fs-lg);">Project interests</h3>
            <?= $projInterests ? '<div class="tag-list">' . implode('', array_map(fn ($s) => '<span class="tag">' . e($s) . '</span>', $projInterests)) . '</div>' : '<p class="muted text-sm">No interests yet.</p>' ?></div>
          <div class="card"><h3 style="font-size: var(--fs-lg);">Thesis interests</h3>
            <?= $thesisInterests ? '<div class="tag-list">' . implode('', array_map(fn ($s) => '<span class="tag">' . e($s) . '</span>', $thesisInterests)) . '</div>' : '<p class="muted text-sm">No interests yet.</p>' ?></div>
          <div class="card"><h3 style="font-size: var(--fs-lg);">Previous work</h3>
            <?php if ($prevWork): ?><ul style="margin:0; padding-left: var(--sp-4); color: var(--c-text-soft); font-size: var(--fs-sm);"><?php foreach ($prevWork as $w): ?><li><?= e($w) ?></li><?php endforeach; ?></ul><?php else: ?><p class="muted text-sm">No previous work added yet.</p><?php endif; ?></div>
        <?php elseif ($teacher): ?>
          <div class="card"><h3 style="font-size: var(--fs-lg);">Project interests</h3>
            <?= $tProj ? '<div class="tag-list">' . implode('', array_map(fn ($s) => '<span class="tag">' . e($s) . '</span>', $tProj)) . '</div>' : '<p class="muted text-sm">None yet.</p>' ?></div>
          <div class="card"><h3 style="font-size: var(--fs-lg);">Thesis interests</h3>
            <?= $tThesis ? '<div class="tag-list">' . implode('', array_map(fn ($s) => '<span class="tag">' . e($s) . '</span>', $tThesis)) . '</div>' : '<p class="muted text-sm">None yet.</p>' ?></div>
          <div class="card"><h3 style="font-size: var(--fs-lg);">Available thesis slots</h3>
            <?= $tSlots ? '<div class="tag-list">' . implode('', array_map(fn ($s) => '<span class="tag">' . e($s) . '</span>', $tSlots)) . '</div>' : '<p class="muted text-sm">No slots posted.</p>' ?></div>
        <?php endif; ?>
      </div>

      <div class="flex flex-col gap-4">
        <div class="card">
          <h3 style="font-size: var(--fs-lg);">Account</h3>
          <p class="text-sm muted">Joined <?= e(date('M Y', strtotime((string) $u['created_at']))) ?> · Email verified.</p>
          <form action="/logout" method="POST" style="margin:0;">
            <?= csrf_field() ?>
            <button class="btn btn-ghost btn-sm" style="color: var(--c-error); padding-left:0;" type="submit">Sign out</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Edit form -->
  <div data-profile-form style="display:none;">
    <div class="page-header">
      <div><h1>Edit profile</h1><p class="subtitle">Update your details, skills, and interests.</p></div>
      <div class="flex gap-2">
        <button class="btn btn-secondary" data-profile-cancel>Cancel</button>
        <button class="btn btn-primary" form="profile-form" type="submit">Save changes</button>
      </div>
    </div>

    <form id="profile-form" action="/profile/update" method="POST" data-validate class="grid" style="grid-template-columns: 2fr 1fr; gap: var(--sp-5);">
      <?= csrf_field() ?>

      <div class="flex flex-col gap-4">
        <div class="card">
          <h3 style="font-size: var(--fs-lg);">Basics</h3>
          <div class="form-grid">
            <div class="form-row"><label class="label">Full name</label><input class="input" name="full_name" value="<?= e((string) $u['full_name']) ?>"></div>
            <div class="form-row"><label class="label">Email</label><input class="input" type="email" value="<?= e((string) $u['email']) ?>" disabled></div>
          </div>
          <?php if ($student): ?>
            <div class="form-grid">
              <div class="form-row"><label class="label">Department</label><input class="input" name="dept" value="<?= e((string) $student['dept']) ?>"></div>
              <div class="form-row"><label class="label">Semester</label><input class="input" name="semester" value="<?= e((string) ($student['semester'] ?? '')) ?>"></div>
            </div>
            <div class="form-grid">
              <div class="form-row"><label class="label">CGPA</label><input class="input" name="cgpa" type="number" min="0" max="4" step="0.01" value="<?= e((string) ($student['cgpa'] ?? '')) ?>"></div>
              <div class="form-row"><label class="label">Student ID</label><input class="input" name="student_id" value="<?= e((string) $student['student_id']) ?>"></div>
            </div>
            <div class="form-grid">
              <div class="form-row"><label class="label">Thesis starting time</label><input class="input" name="thesis_starting_time" value="<?= e((string) ($student['thesis_starting_time'] ?? '')) ?>"></div>
              <div class="form-row"><label class="label">Project starting time</label><input class="input" name="project_starting_time" value="<?= e((string) ($student['project_starting_time'] ?? '')) ?>"></div>
            </div>
            <div class="form-row"><label class="label">Preferable coding language</label><input class="input" name="preferable_coding_language" value="<?= e((string) ($student['preferable_coding_language'] ?? '')) ?>"></div>
          <?php elseif ($teacher): ?>
            <div class="form-grid">
              <div class="form-row"><label class="label">Department</label><input class="input" name="dept" value="<?= e((string) $teacher['dept']) ?>"></div>
              <div class="form-row"><label class="label">Consultation time</label><input class="input" name="consultation_time" value="<?= e((string) ($teacher['consultation_time'] ?? '')) ?>"></div>
            </div>
          <?php endif; ?>
        </div>

        <div class="card">
          <h3 style="font-size: var(--fs-lg);">Tags</h3>
          <?php if ($student): ?>
            <div class="form-row"><label class="label">Skills</label>
              <div class="tag-input" data-tag-input>
                <?php foreach ($skills as $t): ?><span class="tag tag-removable"><?= e($t) ?><button class="tag-x" type="button">×</button></span><?php endforeach; ?>
                <input type="text" placeholder="Add a skill"><input type="hidden" name="skills" value="<?= e(implode(',', $skills)) ?>">
              </div></div>
            <div class="form-row"><label class="label">Project interests</label>
              <div class="tag-input" data-tag-input>
                <?php foreach ($projInterests as $t): ?><span class="tag tag-removable"><?= e($t) ?><button class="tag-x" type="button">×</button></span><?php endforeach; ?>
                <input type="text" placeholder="Add a project interest"><input type="hidden" name="project_interests" value="<?= e(implode(',', $projInterests)) ?>">
              </div></div>
            <div class="form-row"><label class="label">Thesis interests</label>
              <div class="tag-input" data-tag-input>
                <?php foreach ($thesisInterests as $t): ?><span class="tag tag-removable"><?= e($t) ?><button class="tag-x" type="button">×</button></span><?php endforeach; ?>
                <input type="text" placeholder="Add a thesis interest"><input type="hidden" name="thesis_interests" value="<?= e(implode(',', $thesisInterests)) ?>">
              </div></div>
            <div class="form-row"><label class="label">Previous work</label>
              <div class="tag-input" data-tag-input>
                <?php foreach ($prevWork as $t): ?><span class="tag tag-removable"><?= e($t) ?><button class="tag-x" type="button">×</button></span><?php endforeach; ?>
                <input type="text" placeholder="Project, paper or course"><input type="hidden" name="previous_works" value="<?= e(implode(',', $prevWork)) ?>">
              </div></div>
          <?php elseif ($teacher): ?>
            <div class="form-row"><label class="label">Project interests</label>
              <div class="tag-input" data-tag-input>
                <?php foreach ($tProj as $t): ?><span class="tag tag-removable"><?= e($t) ?><button class="tag-x" type="button">×</button></span><?php endforeach; ?>
                <input type="text" placeholder="Add a project interest"><input type="hidden" name="t_project_interests" value="<?= e(implode(',', $tProj)) ?>">
              </div></div>
            <div class="form-row"><label class="label">Thesis interests</label>
              <div class="tag-input" data-tag-input>
                <?php foreach ($tThesis as $t): ?><span class="tag tag-removable"><?= e($t) ?><button class="tag-x" type="button">×</button></span><?php endforeach; ?>
                <input type="text" placeholder="Add a thesis interest"><input type="hidden" name="t_thesis_interests" value="<?= e(implode(',', $tThesis)) ?>">
              </div></div>
            <div class="form-row"><label class="label">Available thesis slots</label>
              <div class="tag-input" data-tag-input>
                <?php foreach ($tSlots as $t): ?><span class="tag tag-removable"><?= e($t) ?><button class="tag-x" type="button">×</button></span><?php endforeach; ?>
                <input type="text" placeholder="e.g. ML for healthcare (1 slot)"><input type="hidden" name="t_thesis_slots" value="<?= e(implode(',', $tSlots)) ?>">
              </div></div>
          <?php endif; ?>
        </div>
      </div>

      <?php if ($student): ?>
      <div class="flex flex-col gap-4">
        <div class="card">
          <h3 style="font-size: var(--fs-lg);">Programme</h3>
          <label class="radio mb-2"><input type="radio" name="level" value="undergrad" <?= $student['undergrad_flag'] ? 'checked' : '' ?>> Undergrad</label><br>
          <label class="radio"><input type="radio" name="level" value="postgrad" <?= $student['postgrad_flag'] ? 'checked' : '' ?>> Postgrad</label>
        </div>
      </div>
      <?php endif; ?>
    </form>
  </div>
</div></main>

<script src="/assets/js/main.js"></script>
</body></html>
