<?php
require __DIR__ . '/_boot.php';
$email = flash('verify_email');
render_head('Verify your email');
?>
<?php render_nav(); render_flash(); ?>

<main>
  <div class="auth-shell">
    <div class="auth-card text-center">
      <div style="width:72px; height:72px; margin: 0 auto var(--sp-4); display:flex; align-items:center; justify-content:center; background: var(--c-accent-soft); color: var(--c-accent); border-radius: 50%;">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
      </div>
      <h1>Check your inbox</h1>
      <p class="auth-sub">
        We sent a verification link to
        <strong><?= e($email ?? 'your university email') ?></strong>.
        Click it to activate your account.
      </p>
      <div class="alert alert-info text-left mb-5" style="text-align:left;">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
        <div><h4>Didn't see it?</h4><p>Check your spam folder. Verification links expire after 24 hours.</p></div>
      </div>

      <form action="/resend-verification" method="POST" class="flex flex-col gap-3">
        <?= csrf_field() ?>
        <input type="hidden" name="email" value="<?= e($email ?? '') ?>">
        <button class="btn btn-secondary btn-block" type="submit">Resend verification email</button>
        <a href="/pages/login.php" class="btn btn-ghost btn-block">I've verified — log in</a>
      </form>
      <div class="auth-foot">Wrong email? <a href="/pages/register.php"><strong>Sign up again</strong></a></div>
    </div>
  </div>
</main>

<script src="/assets/js/main.js"></script>
</body></html>
