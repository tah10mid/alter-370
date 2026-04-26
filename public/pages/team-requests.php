<?php
require __DIR__ . '/_boot.php';
$u = require_login();

use App\Models\TeamRequest;

$incoming = TeamRequest::incomingFor((int) $u['id']);
$outgoing = TeamRequest::outgoingFor((int) $u['id']);
$archive  = array_filter(array_merge($incoming, $outgoing), fn ($r) => in_array($r['status'] ?? 'pending', ['rejected','cancelled'], true));

$activeIncoming = array_values(array_filter($incoming, fn ($r) => ($r['status'] ?? 'pending') === 'pending'));
$activeOutgoing = array_values(array_filter($outgoing, fn ($r) => ($r['status'] ?? 'pending') !== 'rejected' && ($r['status'] ?? 'pending') !== 'cancelled'));

$initialTab = $_GET['tab'] ?? 'incoming';

render_head('Team requests');
?>
<?php render_nav('requests'); render_flash(); ?>

<main><div class="container section">
  <div class="page-header">
    <div><h1>Team requests</h1><p class="subtitle">Manage incoming and outgoing join requests.</p></div>
  </div>

  <div data-tabs>
    <div class="tabs">
      <button class="tab <?= $initialTab === 'incoming' ? 'active' : '' ?>" data-tab="incoming">Incoming (<?= count($activeIncoming) ?>)</button>
      <button class="tab <?= $initialTab === 'outgoing' ? 'active' : '' ?>" data-tab="outgoing">Outgoing (<?= count($activeOutgoing) ?>)</button>
      <button class="tab <?= $initialTab === 'archive'  ? 'active' : '' ?>" data-tab="archive">Archive (<?= count($archive) ?>)</button>
    </div>

    <div data-tab-panel="incoming" <?= $initialTab !== 'incoming' ? 'style="display:none;"' : '' ?>>
      <?php if (!$activeIncoming): ?>
        <div class="card empty-state"><h4>Nothing waiting on you</h4><p>You have no pending incoming requests.</p></div>
      <?php else: foreach ($activeIncoming as $r): ?>
        <div class="card mb-3">
          <div class="flex gap-4 items-start">
            <div class="avatar color-<?= avatar_color((int) $r['requester_id']) ?>"><?= e(initials((string) $r['requester_name'])) ?></div>
            <div style="flex:1; min-width:0;">
              <div class="flex items-center gap-2 flex-wrap">
                <strong><?= e((string) $r['requester_name']) ?></strong>
                <span class="badge badge-warn">Pending · <?= e(time_ago((string) $r['requested_at'])) ?></span>
              </div>
              <p class="text-sm muted mt-2 mb-2">For: <a href="/pages/project-detail.php?id=<?= (int) $r['project_id'] ?>"><strong><?= e((string) $r['project_title']) ?></strong></a></p>
              <p class="text-sm">"<?= e((string) $r['note']) ?>"</p>
            </div>
            <form action="/team-requests/status" method="POST" class="flex flex-col gap-2" style="flex-shrink:0;">
              <?= csrf_field() ?>
              <input type="hidden" name="request_id" value="<?= (int) $r['request_id'] ?>">
              <button name="action" value="accept" class="btn btn-sm btn-success">Accept</button>
              <a href="/pages/messages.php?peer=<?= (int) $r['requester_id'] ?>" class="btn btn-sm btn-secondary">Message</a>
              <button name="action" value="reject" class="btn btn-sm btn-ghost" style="color: var(--c-error);">Decline</button>
            </form>
          </div>
        </div>
      <?php endforeach; endif; ?>
    </div>

    <div data-tab-panel="outgoing" <?= $initialTab !== 'outgoing' ? 'style="display:none;"' : '' ?>>
      <?php if (!$activeOutgoing): ?>
        <div class="card empty-state"><h4>No outgoing requests</h4><p><a href="/pages/browse.php">Browse</a> projects to send a request.</p></div>
      <?php else: foreach ($activeOutgoing as $r): ?>
        <div class="card mb-3">
          <div class="flex justify-between items-center gap-3">
            <div>
              <strong><?= e((string) $r['project_title']) ?></strong>
              <p class="text-xs muted m-0">Sent <?= e(time_ago((string) $r['requested_at'])) ?></p>
            </div>
            <div class="flex gap-2 items-center">
              <span class="badge <?= ['pending'=>'badge-warn','accepted'=>'badge-success'][$r['status'] ?? 'pending'] ?? 'badge' ?>"><?= e((string) ($r['status'] ?? 'pending')) ?></span>
              <?php if (($r['status'] ?? 'pending') === 'pending'): ?>
                <form action="/team-requests/status" method="POST" style="margin:0;">
                  <?= csrf_field() ?>
                  <input type="hidden" name="request_id" value="<?= (int) $r['request_id'] ?>">
                  <button name="action" value="cancel" class="btn btn-secondary btn-sm">Cancel</button>
                </form>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; endif; ?>
    </div>

    <div data-tab-panel="archive" <?= $initialTab !== 'archive' ? 'style="display:none;"' : '' ?>>
      <?php if (!$archive): ?>
        <div class="card empty-state"><h4>Nothing archived yet</h4><p>Closed and rejected requests will appear here.</p></div>
      <?php else: foreach ($archive as $r): ?>
        <div class="card mb-2">
          <div class="flex justify-between items-center gap-3">
            <div>
              <strong><?= e((string) $r['project_title']) ?></strong>
              <p class="text-xs muted m-0"><?= e(time_ago((string) $r['requested_at'])) ?></p>
            </div>
            <span class="badge badge-error"><?= e((string) ($r['status'] ?? '')) ?></span>
          </div>
        </div>
      <?php endforeach; endif; ?>
    </div>
  </div>
</div></main>

<script src="/assets/js/main.js"></script>
</body></html>
