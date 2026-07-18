<?php
require_once __DIR__ . '/../includes/config.php';
requireAdmin(); // Inahakikisha ni admin pekee

$uid = $_SESSION['user_id'];

// Mark all as read
db()->prepare("UPDATE notifications SET is_read=1 WHERE user_id=?")->execute([$uid]);

$notifs = db()->prepare("SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC");
$notifs->execute([$uid]);
$notifs = $notifs->fetchAll();

$page_title = 'Arifa za Admin — ' . SITE_NAME;
include __DIR__ . '/includes/header.php';
?>
<div class="container-fluid px-0">
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="<?= SITE_URL ?>/admin/dashboard.php" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>Rudi
        </a>
        <h4 style="font-family:'Playfair Display',serif; margin:0;">
            <i class="fas fa-bell me-2"></i>Arifa za Admin
        </h4>
        <span class="badge bg-primary" style="border-radius:50px;"><?= count($notifs) ?> arifa</span>
    </div>

    <?= flash() ?>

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
                    <div style="width:42px;height:42px;background:linear-gradient(135deg,#1e3a8a,#7c3aed);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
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
<?php include __DIR__ . '/includes/footer.php'; ?>