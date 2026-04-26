<?php require __DIR__ . '/_boot.php'; render_head('Find your thesis, supervisor & team'); ?>
<a href="#main" class="skip-link">Skip to content</a>
<?php render_nav(); render_flash(); ?>

<main id="main">
  <section class="hero">
    <div class="container">
      <h1>Find your <em>thesis</em>, supervisor &amp; team — all in one place.</h1>
      <p class="hero-sub">A purpose-built workspace for students and faculty. Discover open theses, propose projects, build teams, and message supervisors without losing the thread in email.</p>
      <div class="hero-cta">
        <a href="/pages/register.php" class="btn btn-primary btn-lg">
          Create your account
          <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </a>
        <a href="/pages/browse.php" class="btn btn-secondary btn-lg">Browse openings</a>
      </div>
      <div class="hero-meta">
        <span>Free for students</span><span class="dot">•</span>
        <span>University-verified</span><span class="dot">•</span>
        <span>Built for thesis season</span>
      </div>
    </div>
  </section>

  <section class="section" id="how">
    <div class="container">
      <div class="text-center mb-6">
        <h2 class="serif" style="font-weight: 500; max-width: 26ch; margin: 0 auto var(--sp-3); font-size: var(--fs-3xl);">
          Three things that used to take a semester. Now they take an afternoon.
        </h2>
      </div>
      <div class="grid grid-3">
        <div class="feature-card"><div class="feature-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></div><h3>Find a thesis supervisor</h3><p class="muted text-sm">Filter by department, research interest, and available slots.</p></div>
        <div class="feature-card"><div class="feature-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg></div><h3>Find teammates</h3><p class="muted text-sm">Match by stack, semester, and interests. Send a join request, get accepted, start building.</p></div>
        <div class="feature-card"><div class="feature-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></div><h3>Browse open projects</h3><p class="muted text-sm">See live projects looking for collaborators. Read descriptions and message the owner.</p></div>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="cta">
        <h2>Ready to find your match?</h2>
        <p>Start your profile in under two minutes.</p>
        <a href="/pages/register.php" class="btn btn-secondary btn-lg" style="background: white; color: var(--c-accent);">Create my account</a>
      </div>
    </div>
  </section>
</main>

<footer class="footer">
  <div class="container">
    <div class="footer-bottom" style="border:0; margin:0;">
      <span>© <?= date('Y') ?> ThesisFinder. All rights reserved.</span>
      <span class="text-sm">Made with care for the academic community.</span>
    </div>
  </div>
</footer>

<script src="/assets/js/main.js"></script>
</body></html>
