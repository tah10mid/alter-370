<?php
require __DIR__ . '/_boot.php';
http_response_code(404);
render_head('Page not found');
?>
<?php render_nav(); ?>

<main>
  <div class="auth-shell">
    <div class="text-center" style="max-width: 460px;">
      <div style="font-family: var(--font-serif); font-size: clamp(4rem, 14vw, 8rem); line-height: 1; color: var(--c-accent); letter-spacing: -0.04em;">404</div>
      <h1 class="serif" style="font-weight: 500;">This page wandered off.</h1>
      <p class="muted">The thesis you're after may have been moved, archived, or never existed in the first place.</p>
      <div class="flex gap-3 justify-center mt-5">
        <a href="/pages/index.php" class="btn btn-primary">Go home</a>
        <a href="/pages/browse.php" class="btn btn-secondary">Browse projects</a>
      </div>
    </div>
  </div>
</main>

<script src="/assets/js/main.js"></script>
</body></html>
