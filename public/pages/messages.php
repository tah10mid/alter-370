<?php
require __DIR__ . '/_boot.php';
$u = require_login();

use App\Models\Message;
use App\Models\User;

$conversations = Message::conversationsFor((int) $u['id']);

$peerId = isset($_GET['peer']) ? (int) $_GET['peer'] : 0;
if ($peerId === 0 && $conversations) {
    $peerId = (int) $conversations[0]['peer_id'];
}
$peer = $peerId ? User::findById($peerId) : null;
$thread = $peer ? Message::thread((int) $u['id'], $peerId) : [];
if ($peer) Message::markRead((int) $u['id'], $peerId);

render_head('Messages');
?>
<?php render_nav('messages'); render_flash(); ?>

<main><div class="container section">
  <div class="page-header"><h1>Messages</h1></div>

  <div class="messenger">
    <div class="conv-list">
      <div class="conv-search">
        <div class="input-group">
          <svg class="icon-leading" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          <input class="input" type="search" placeholder="Search conversations">
        </div>
      </div>
      <?php if (!$conversations): ?>
        <div class="empty-state" style="padding: var(--sp-5);">
          <h4>No conversations</h4>
          <p>Send a join request to start a chat.</p>
        </div>
      <?php else: foreach ($conversations as $c): ?>
        <a href="/pages/messages.php?peer=<?= (int) $c['peer_id'] ?>" class="conv-item <?= $peerId === (int) $c['peer_id'] ? 'active' : '' ?>" style="text-decoration:none; color:inherit;">
          <div class="avatar avatar-sm color-<?= avatar_color((int) $c['peer_id']) ?>"><?= e(initials((string) $c['peer_name'])) ?></div>
          <div class="conv-meta">
            <div class="flex justify-between gap-2">
              <span class="conv-name"><?= e((string) $c['peer_name']) ?></span>
              <span class="conv-time"><?= e(time_ago((string) $c['last_at'])) ?></span>
            </div>
            <div class="conv-preview"><?= e(mb_substr((string) $c['last_content'], 0, 80)) ?></div>
          </div>
          <?php if ((int) $c['unread'] > 0): ?><span class="badge badge-accent"><?= (int) $c['unread'] ?></span><?php endif; ?>
        </a>
      <?php endforeach; endif; ?>
    </div>

    <div class="thread">
      <?php if (!$peer): ?>
        <div class="empty-state" style="margin: auto; padding: var(--sp-7);">
          <div class="empty-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></div>
          <h4>Pick a conversation</h4>
          <p>Or start one by joining a project.</p>
        </div>
      <?php else: ?>
        <div class="thread-header">
          <div class="avatar avatar-sm color-<?= avatar_color((int) $peer['id']) ?>"><?= e(initials((string) $peer['full_name'])) ?></div>
          <div style="flex:1;">
            <div class="text-bold"><?= e((string) $peer['full_name']) ?></div>
            <div class="text-xs muted"><?= e((string) $peer['email']) ?></div>
          </div>
        </div>

        <div class="thread-body">
          <?php if (!$thread): ?>
            <p class="muted text-sm text-center">No messages yet — say hello.</p>
          <?php else: foreach ($thread as $m): ?>
            <div class="bubble <?= (int) $m['sender_id'] === (int) $u['id'] ? 'me' : 'them' ?>">
              <?= nl2br(e((string) $m['content'])) ?>
              <span class="time"><?= e(date('M j · g:i A', strtotime((string) $m['sent_at']))) ?></span>
            </div>
          <?php endforeach; endif; ?>
        </div>

        <form class="thread-input" action="/messages/send" method="POST" data-validate>
          <?= csrf_field() ?>
          <input type="hidden" name="receiver_id" value="<?= (int) $peer['id'] ?>">
          <textarea name="content" class="textarea" placeholder="Write a message…" required style="min-height: 44px;" data-autogrow></textarea>
          <button class="btn btn-primary" type="submit">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
            Send
          </button>
        </form>
      <?php endif; ?>
    </div>
  </div>
</div></main>

<script src="/assets/js/main.js"></script>
</body></html>
