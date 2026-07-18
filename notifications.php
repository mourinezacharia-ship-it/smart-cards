<?php
require_once 'includes/config.php';
requireLogin();
$uid = $_SESSION['user_id'];

// Mark all as read
db()->prepare("UPDATE notifications SET is_read=1 WHERE user_id=?")->execute([$uid]);

$notifs = db()->prepare("SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC");
$notifs->execute([$uid]); $notifs = $notifs->fetchAll();

$page_title = 'Arifa — ' . SITE_NAME;
include 'includes/header.php';
?>
<div class="container py-4">
  <h4 style="font-family:'Playfair Display',serif;" class="mb-4"><i class="fas fa-bell me-2"></i>Arifa Zangu</h4>
  <?php if (!$notifs): ?>
    <div class="text-center py-5 text-muted">
      <i class="fas fa-bell-slash fa-3x mb-3"></i>
      <p>Hakuna arifa bado</p>
    </div>
  <?php else: ?>
    <div class="card">
      <?php foreach($notifs as $n): ?>
      <div class="p-3 border-bottom">
        <div class="d-flex gap-3">
          <div style="width:42px;height:42px;background:var(--accent);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <i class="fas fa-bell text-white"></i>
          </div>
          <div>
            <div class="fw-bold"><?= sanitize($n['title']) ?></div>
            <div class="text-muted small"><?= sanitize($n['message']) ?></div>
            <div class="text-muted" style="font-size:0.75rem; margin-top:4px;">
              <i class="fas fa-clock me-1"></i><?= date('d M Y, H:i', strtotime($n['created_at'])) ?>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>
