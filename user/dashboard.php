<?php
require_once __DIR__ . '/../includes/config.php';
requireLogin();
$user = currentUser();
$uid = $user['id'];

$my_cards = db()->prepare("SELECT c.*, t.name as tpl_name, t.category,
    (SELECT COUNT(*) FROM guests WHERE card_id=c.id) as guest_count
    FROM cards c JOIN card_templates t ON c.template_id=t.id
    WHERE c.user_id=? ORDER BY c.created_at DESC LIMIT 5");
$my_cards->execute([$uid]);
$cards = $my_cards->fetchAll();

$stats = db()->prepare("SELECT
    COUNT(*) as total,
    SUM(status='pending') as pending,
    SUM(status='approved') as approved,
    SUM(status='sent') as sent
    FROM cards WHERE user_id=?");
$stats->execute([$uid]);
$s = $stats->fetch();

$notifs = db()->prepare("SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC LIMIT 5");
$notifs->execute([$uid]);
$notifications = $notifs->fetchAll();

$page_title = 'Dashboard — ' . SITE_NAME;
include __DIR__ . '/includes/header.php'; // hii tayari ina sidebar
?>

<!-- Dashboard Content -->
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="mb-1" style="font-family:'Playfair Display',serif;">Habari, <?= sanitize(explode(' ',$user['full_name'])[0]) ?>! 👋</h3>
            <p class="text-muted mb-0">Karibu kwenye dashibodi yako</p>
        </div>
        <a href="<?= SITE_URL ?>/user/create-card.php" class="btn btn-gold" style="background:linear-gradient(135deg,#1e3a8a,#7c3aed); color:#fff; border:none; border-radius:50px; padding:0.5rem 1.5rem; box-shadow:0 4px 12px rgba(124,58,237,0.3);">
            <i class="fas fa-plus me-2"></i>Kadi Mpya
        </a>
    </div>

    <?= flash() ?>

    <!-- Stats -->
    <div class="row g-3 mb-4">
        <?php $st_data = [
            ['Kadi Zote','fa-layer-group',$s['total'],'#1a237e','#e8eaf6'],
            ['Zinasubiri','fa-clock',$s['pending'],'#f57f17','#fff9c4'],
            ['Zilizoidhinishwa','fa-check-circle',$s['approved'],'#2e7d32','#e8f5e9'],
            ['Zilizotumwa','fa-paper-plane',$s['sent'],'#1565c0','#e3f2fd'],
        ];
        foreach($st_data as [$label,$icon,$val,$color,$bg]): ?>
        <div class="col-6 col-md-3">
            <div class="stat-card" style="background:<?= $bg ?>;">
                <p style="color:<?= $color ?>; font-weight:600; margin-bottom:0;"><?= $label ?></p>
                <h3 style="color:<?= $color ?>;"><?= $val ?? 0 ?></h3>
                <div class="stat-icon"><i class="fas <?= $icon ?>"></i></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="row g-4">
        <!-- Recent Cards -->
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center py-3">
                    <span><i class="fas fa-layer-group me-2"></i>Kadi Zangu za Hivi Karibuni</span>
                    <a href="<?= SITE_URL ?>/user/my-cards.php" class="btn btn-sm btn-outline-secondary">Zote</a>
                </div>
                <div class="card-body p-0">
                    <?php if ($cards): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead><tr><th>Kichwa</th><th>Aina</th><th>Wageni</th><th>Hali</th><th></th></tr></thead>
                            <tbody>
                                <?php foreach($cards as $c): ?>
                                <tr>
                                    <td><?= sanitize($c['title']) ?></td>
                                    <td><span class="category-badge <?= $c['category'] ?>-badge"><?= categoryIcon($c['category']) ?> <?= categoryLabel($c['category']) ?></span></td>
                                    <td><i class="fas fa-users text-muted me-1"></i><?= $c['guest_count'] ?></td>
                                    <td>
                                        <?php $cls = ['pending'=>'badge-pending','approved'=>'badge-approved','rejected'=>'badge-rejected','sent'=>'badge-sent'];
                                        $lbl = ['pending'=>'Inasubiri','approved'=>'Imeidhinishwa','rejected'=>'Imekataliwa','sent'=>'Imetumwa']; ?>
                                        <span class="badge <?= $cls[$c['status']] ?>"><?= $lbl[$c['status']] ?></span>
                                    </td>
                                    <td><a href="<?= SITE_URL ?>/user/view-card.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="fas fa-eye"></i></a></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-5 text-muted">
                        <div style="font-size:3rem;">🎴</div>
                        <p class="mt-2">Bado hujatengeneza kadi yoyote</p>
                        <a href="<?= SITE_URL ?>/user/create-card.php" class="btn btn-gold" style="background:linear-gradient(135deg,#1e3a8a,#7c3aed); color:#fff; border:none; border-radius:50px; padding:0.5rem 1.5rem;">Tengeneza Kadi ya Kwanza</a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Notifications -->
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center py-3">
                    <span><i class="fas fa-bell me-2"></i>Arifa</span>
                    <a href="<?= SITE_URL ?>/notifications.php" class="btn btn-sm btn-outline-secondary">Zote</a>
                </div>
                <div class="card-body">
                    <?php if ($notifications): ?>
                        <?php foreach($notifications as $n): ?>
                        <div class="d-flex gap-2 mb-3 p-2 rounded <?= !$n['is_read'] ? 'bg-light' : '' ?>">
                            <div style="width:8px; height:8px; border-radius:50%; background:<?= !$n['is_read'] ? '#7c3aed' : '#ccc' ?>; margin-top:6px; flex-shrink:0;"></div>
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