<?php
require __DIR__ . '/_boot.php';
if (current_user()) redirect('/pages/dashboard-student.php');
$old = json_decode((string) flash('form'), true) ?: [];
render_head('Create account');
?>
<?php render_nav(); render_flash(); ?>

<main>
  <div class="auth-shell">
    <div class="auth-card wide">
      <h1>Create your account</h1>
      <p class="auth-sub">It's free, takes about two minutes, and your university email is all you need.</p>

      <form action="/register" method="POST" data-validate>
        <?= csrf_field() ?>

        <div class="form-row">
          <label class="label">I am a <span class="req">*</span></label>
          <div class="toggle-group">
            <label class="toggle-card">
              <input type="radio" name="role" value="student" <?= ($old['role'] ?? 'student') === 'student' ? 'checked' : '' ?>>
              <span class="toggle-title">Student</span>
              <span class="toggle-desc">Looking for a thesis topic, supervisor, or teammates.</span>
            </label>
            <label class="toggle-card">
              <input type="radio" name="role" value="teacher" <?= ($old['role'] ?? '') === 'teacher' ? 'checked' : '' ?>>
              <span class="toggle-title">Teacher</span>
              <span class="toggle-desc">Supervising theses, mentoring projects, or posting slots.</span>
            </label>
          </div>
        </div>

        <div class="form-grid">
          <div class="form-row">
            <label class="label" for="full_name">Full name <span class="req">*</span></label>
            <input class="input" id="full_name" name="full_name" type="text" required value="<?= e($old['full_name'] ?? '') ?>">
          </div>
          <div class="form-row">
            <label class="label" for="email">University email <span class="req">*</span></label>
            <input class="input" id="email" name="email" type="email" required value="<?= e($old['email'] ?? '') ?>">
          </div>
        </div>

        <div class="form-grid">
          <div class="form-row">
            <label class="label" for="password">Password <span class="req">*</span></label>
            <input class="input" id="password" name="password" type="password" required minlength="8">
            <span class="help">8+ characters.</span>
          </div>
          <div class="form-row">
            <label class="label" for="password_confirm">Confirm password <span class="req">*</span></label>
            <input class="input" id="password_confirm" name="password_confirm" type="password" required data-match-password="#password">
          </div>
        </div>

        <div class="form-row">
          <label class="label" for="dept">Department <span class="req">*</span></label>
          <select class="select" id="dept" name="dept" required>
            <option value="">Choose your department</option>
            <?php foreach (['Computer Science','Electrical Engineering','Mechanical Engineering','Civil Engineering','Mathematics','Physics','Chemistry','Biology','Economics','Business','Architecture','Linguistics'] as $d): ?>
              <option <?= ($old['dept'] ?? '') === $d ? 'selected' : '' ?>><?= e($d) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div data-role-fields="student" <?= ($old['role'] ?? 'student') === 'student' ? '' : 'style="display:none;"' ?>>
          <div class="divider"></div>
          <h4>Student details</h4>
          <div class="form-grid">
            <div class="form-row"><label class="label">Student ID <span class="req">*</span></label><input class="input" name="student_id" value="<?= e($old['student_id'] ?? '') ?>"></div>
            <div class="form-row"><label class="label">CGPA</label><input class="input" name="cgpa" type="number" min="0" max="4" step="0.01" value="<?= e($old['cgpa'] ?? '') ?>"></div>
          </div>
          <div class="form-grid">
            <div class="form-row"><label class="label">Current semester</label><input class="input" name="semester" value="<?= e($old['semester'] ?? '') ?>"></div>
            <div class="form-row">
              <label class="label">Programme</label>
              <div class="flex gap-3">
                <label class="radio"><input type="radio" name="level" value="undergrad" <?= ($old['level'] ?? 'undergrad') === 'undergrad' ? 'checked' : '' ?>> Undergrad</label>
                <label class="radio"><input type="radio" name="level" value="postgrad"  <?= ($old['level'] ?? '') === 'postgrad' ? 'checked' : '' ?>> Postgrad</label>
              </div>
            </div>
          </div>
          <div class="form-grid">
            <div class="form-row"><label class="label">Thesis starting time</label><input class="input" name="thesis_starting_time" value="<?= e($old['thesis_starting_time'] ?? '') ?>"></div>
            <div class="form-row"><label class="label">Project starting time</label><input class="input" name="project_starting_time" value="<?= e($old['project_starting_time'] ?? '') ?>"></div>
          </div>
          <div class="form-row"><label class="label">Preferable coding language</label><input class="input" name="preferable_coding_language" value="<?= e($old['preferable_coding_language'] ?? '') ?>"></div>
          <div class="form-row"><label class="label">Skills</label><div class="tag-input" data-tag-input><input type="text" placeholder="Add a skill"><input type="hidden" name="skills" value=""></div></div>
          <div class="form-row"><label class="label">Project interests</label><div class="tag-input" data-tag-input><input type="text" placeholder="Add a project interest"><input type="hidden" name="project_interests" value=""></div></div>
          <div class="form-row"><label class="label">Thesis interests</label><div class="tag-input" data-tag-input><input type="text" placeholder="Add a thesis interest"><input type="hidden" name="thesis_interests" value=""></div></div>
          <div class="form-row"><label class="label">Previous work</label><div class="tag-input" data-tag-input><input type="text" placeholder="Project, paper or course"><input type="hidden" name="previous_works" value=""></div></div>
        </div>

        <div data-role-fields="teacher" <?= ($old['role'] ?? '') === 'teacher' ? '' : 'style="display:none;"' ?>>
          <div class="divider"></div>
          <h4>Teacher details</h4>
          <div class="form-row"><label class="label">Consultation time</label><input class="input" name="consultation_time" value="<?= e($old['consultation_time'] ?? '') ?>" placeholder="e.g. Tue & Thu, 2-4 PM"></div>
          <div class="form-row"><label class="label">Project interests</label><div class="tag-input" data-tag-input><input type="text" placeholder="Add a project interest"><input type="hidden" name="t_project_interests" value=""></div></div>
          <div class="form-row"><label class="label">Thesis interests</label><div class="tag-input" data-tag-input><input type="text" placeholder="Add a thesis interest"><input type="hidden" name="t_thesis_interests" value=""></div></div>
          <div class="form-row"><label class="label">Available thesis slots</label><div class="tag-input" data-tag-input><input type="text" placeholder="e.g. ML for healthcare (1 slot)"><input type="hidden" name="t_thesis_slots" value=""></div></div>
        </div>

        <div class="divider"></div>

        <label class="checkbox mb-4">
          <input type="checkbox" name="terms" required>
          <span>I agree to the <a href="#">Terms</a> and <a href="#">Privacy Policy</a>.</span>
        </label>

        <button class="btn btn-primary btn-block btn-lg" type="submit">Create account</button>
      </form>

      <div class="auth-foot">Already a member? <a href="/pages/login.php"><strong>Log in</strong></a></div>
    </div>
  </div>
</main>

<script src="/assets/js/main.js"></script>
</body></html>
