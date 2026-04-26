<?php
require __DIR__ . '/_boot.php';
if (current_user()) redirect('/pages/dashboard-student.php');
render_head('Log in');
?>
<?php render_nav(); render_flash(); ?>

<main>
  <div class="auth-shell">
    <div class="auth-card">
      <h1>Welcome back</h1>
      <p class="auth-sub">Log in to your ThesisFinder account.</p>

      <form action="/login" method="POST" data-validate>
        <?= csrf_field() ?>
        <div class="form-row">
          <label class="label" for="email">University email <span class="req">*</span></label>
          <div class="input-group">
            <svg class="icon-leading" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            <input class="input" id="email" name="email" type="email" required autocomplete="email" placeholder="you@university.edu">
          </div>
        </div>
        <div class="form-row">
          <div class="flex justify-between items-center">
            <label class="label" for="password">Password <span class="req">*</span></label>
            <a href="#" class="text-xs">Forgot password?</a>
          </div>
          <div class="input-group">
            <svg class="icon-leading" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            <input class="input" id="password" name="password" type="password" required autocomplete="current-password" placeholder="Enter your password">
          </div>
        </div>
        <label class="checkbox mb-4">
          <input type="checkbox" name="remember" value="1">
          <span>Keep me signed in for 30 days</span>
        </label>
        <button class="btn btn-primary btn-block btn-lg" type="submit">Log in</button>
      </form>

      <div class="auth-foot">
        Don't have an account? <a href="/pages/register.php"><strong>Sign up free</strong></a>
      </div>
    </div>
  </div>
</main>

<script src="/assets/js/main.js"></script>
</body></html>
