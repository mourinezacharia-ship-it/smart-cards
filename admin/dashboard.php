<?php
require_once __DIR__ . '/../includes/config.php';
requireLogin();

// Check if user is admin
if (!isAdmin()) {
    redirect(SITE_URL . '/dashboard.php', 'Huruhusiwi kufikia ukurasa huu', 'error');
}

$uid = $_SESSION['user_id'];

// Get stats
$stats = db()->query("SELECT
    (SELECT COUNT(*) FROM cards) as total_cards,
    (SELECT COUNT(*) FROM cards WHERE status='pending') as pending_cards,
    (SELECT COUNT(*) FROM cards WHERE status='approved') as approved_cards,
    (SELECT COUNT(*) FROM cards WHERE status='sent') as sent_cards,
    (SELECT COUNT(*) FROM users WHERE role='user') as total_users,
    (SELECT COUNT(*) FROM guests) as total_guests
")->fetch();

// Get recent pending cards
$pending = db()->query("SELECT c.*, u.full_name as user_name, t.name as tpl_name, t.category 
    FROM cards c 
    JOIN users u ON c.user_id = u.id 
    JOIN card_templates t ON c.template_id = t.id 
    WHERE c.status='pending' 
    ORDER BY c.created_at DESC LIMIT 10")->fetchAll();

// Get recent notifications
$notifs = db()->prepare("SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC LIMIT 10");
$notifs->execute([$uid]);
$notifications = $notifs->fetchAll();

// Mark notifications as read
db()->prepare("UPDATE notifications SET is_read=1 WHERE user_id=?")->execute([$uid]);

$page_title = 'Admin Dashboard — ' . SITE_NAME;
include __DIR__ . '/includes/header.php';
?>
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="mb-1" style="font-family:'Playfair Display',serif;">Habari, <?= sanitize(explode(' ', $user['full_name'])[0]) ?>! 👋</h3>
            <p class="text-muted mb-0">Karibu kwenye dashibodi ya msimamizi</p>
        </div>
        <a href="<?= SITE_URL ?>/admin/pending-cards.php" class="btn btn-gold">
            <i class="fas fa-clock me-2"></i>Kadi Zinazosubiri (<?= $stats['pending_cards'] ?>)
        </a>
    </div>

    <?= flash() ?>

    <!-- Stats -->
    <div class="row g-3 mb-4">
        <?php $st_data = [
            ['Jumla ya Kadi','fa-layer-group',$stats['total_cards'],'#1a237e','#e8eaf6'],
            ['Zinasubiri','fa-clock',$stats['pending_cards'],'#f57f17','#fff9c4'],
            ['Zimeidhinishwa','fa-check-circle',$stats['approved_cards'],'#2e7d32','#e8f5e9'],
            ['Zimetumwa','fa-paper-plane',$stats['sent_cards'],'#1565c0','#e3f2fd'],
            ['Watumiaji','fa-users',$stats['total_users'],'#6a1b9a','#f3e5f5'],
            ['Wageni','fa-user-friends',$stats['total_guests'],'#00695c','#e0f2f1'],
        ];
        foreach($st_data as [$label,$icon,$val,$color,$bg]): ?>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="stat-card" style="background:<?= $bg ?>;">
                <p style="color:<?= $color ?>; font-weight:600; margin-bottom:0;"><?= $label ?></p>
                <h3 style="color:<?= $color ?>;"><?= $val ?? 0 ?></h3>
                <div class="stat-icon"><i class="fas <?= $icon ?>"></i></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="row g-4">
        <!-- Pending Cards -->
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center py-3">
                    <span><i class="fas fa-clock me-2" style="color:#f57f17;"></i>Kadi Zinazosubiri Idhini</span>
                    <a href="<?= SITE_URL ?>/admin/pending-cards.php" class="btn btn-sm btn-outline-secondary">Zote</a>
                </div>
                <div class="card-body p-0">
                    <?php if ($pending): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Kichwa</th>
                                    <th>Mtumiaji</th>
                                    <th>Aina</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($pending as $p): ?>
                                <tr>
                                    <td><?= sanitize($p['title']) ?></td>
                                    <td><?= sanitize($p['user_name']) ?></td>
                                    <td><span class="category-badge <?= $p['category'] ?>-badge"><?= categoryIcon($p['category']) ?> <?= categoryLabel($p['category']) ?></span></td>
                                    <td>
                                        <a href="<?= SITE_URL ?>/admin/review-card.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-gold">
                                            <i class="fas fa-eye me-1"></i>Kagua
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-5 text-muted">
                        <div style="font-size:3rem;">✅</div>
                        <p class="mt-2">Hakuna kadi zinazosubiri idhini</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Recent Notifications -->
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center py-3">
                    <span><i class="fas fa-bell me-2" style="color:#7c3aed;"></i>Arifa za Hivi Karibuni</span>
                    <a href="<?= SITE_URL ?>/admin/notifications.php" class="btn btn-sm btn-outline-secondary">Zote</a>
                </div>
                <div class="card-body">
                    <?php if ($notifications): ?>
                        <?php foreach($notifications as $n): ?>
                        <div class="d-flex gap-2 mb-3 p-2 rounded <?= !$n['is_read'] ? 'bg-light' : '' ?>">
                            <div style="width:8px; height:8px; border-radius:50%; background:#7c3aed; margin-top:6px; flex-shrink:0;"></div>
                            <div>
                                <div class="fw-bold small"><?= sanitize($n['title']) ?></div>
                                <div class="text-muted small"><?= sanitize($n['message']) ?></div>
                                <div class="text-muted" style="font-size:0.75rem;"><?= date('d M Y H:i', strtotime($n['created_at'])) ?></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-bell-slash fa-2x mb-2"></i>
                            <p class="small">Hakuna arifa</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>