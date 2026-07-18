<?php
require_once __DIR__ . '/../includes/config.php';
requireLogin();
$uid = $_SESSION['user_id'];

$filter = $_GET['status'] ?? 'all';
$sql = "SELECT c.*, t.name as tpl_name, t.category, t.template_html, t.background_color, t.accent_color, t.font_family,
    (SELECT COUNT(*) FROM guests WHERE card_id=c.id) as guest_count,
    (SELECT COUNT(*) FROM guests WHERE card_id=c.id AND rsvp_status='accepted') as accepted_count
    FROM cards c JOIN card_templates t ON c.template_id=t.id WHERE c.user_id=?";
$params = [$uid];
if ($filter !== 'all') { $sql .= " AND c.status=?"; $params[] = $filter; }
$sql .= " ORDER BY c.created_at DESC";
$stmt = db()->prepare($sql); $stmt->execute($params);
$cards = $stmt->fetchAll();

$page_title = 'Kadi Zangu — ' . SITE_NAME;
include __DIR__ . '/includes/header.php';
?>
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <a href="<?= SITE_URL ?>/user/dashboard.php" class="btn btn-sm btn-outline-secondary me-2"><i class="fas fa-arrow-left me-1"></i>Rudi</a>
            <h4 style="font-family:'Playfair Display',serif; display:inline-block;">Kadi Zangu</h4>
        </div>
        <a href="create-card.php" class="btn btn-gold"><i class="fas fa-plus me-2"></i>Kadi Mpya</a>
    </div>

    <?= flash() ?>

    <!-- Filter tabs -->
    <div class="d-flex gap-2 mb-4 flex-wrap">
        <?php foreach (['all'=>'Zote','pending'=>'Zinasubiri','approved'=>'Zilizoidhinishwa','rejected'=>'Zilizokataliwa','sent'=>'Zilizotumwa'] as $v=>$l): ?>
            <a href="?status=<?= $v ?>" class="btn btn-sm <?= $filter===$v ? 'btn-gold' : 'btn-outline-secondary' ?>"><?= $l ?></a>
        <?php endforeach; ?>
    </div>

    <?php if (!$cards): ?>
    <div class="text-center py-5 text-muted">
        <div style="font-size:4rem;">🎴</div>
        <h5 class="mt-3">Hakuna kadi <?= $filter!=='all' ? 'zenye hali hii' : '' ?></h5>
        <a href="create-card.php" class="btn btn-gold mt-2">Tengeneza Kadi</a>
    </div>
    <?php else: ?>
    <div class="row g-4">
        <?php foreach($cards as $c):
            $status_cls = ['pending'=>'badge-pending','approved'=>'badge-approved','rejected'=>'badge-rejected','sent'=>'badge-sent'];
            $status_lbl = ['pending'=>'Inasubiri','approved'=>'Imeidhinishwa','rejected'=>'Imekataliwa','sent'=>'Imetumwa'];
        ?>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100">
                <!-- Mini preview -->
                <div style="height:140px; overflow:hidden; border-radius:16px 16px 0 0; padding:12px; background:<?= $c['background_color'] ?>;">
                    <div style="transform:scale(0.55); transform-origin:top left; width:182%; pointer-events:none;">
                        <?= renderCard($c['template_html'], $c, $c) ?>
                    </div>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h6 class="fw-bold mb-0"><?= sanitize($c['title']) ?></h6>
                        <span class="badge <?= $status_cls[$c['status']] ?>"><?= $status_lbl[$c['status']] ?></span>
                    </div>
                    <div class="d-flex gap-3 text-muted small mb-2">
                        <span><?= categoryIcon($c['category']) ?> <?= categoryLabel($c['category']) ?></span>
                        <span><i class="fas fa-users me-1"></i><?= $c['guest_count'] ?> wageni</span>
                        <?php if ($c['guest_count'] > 0): ?>
                            <span class="text-success"><i class="fas fa-check me-1"></i><?= $c['accepted_count'] ?> wamekubali</span>
                        <?php endif; ?>
                    </div>
                    <?php if ($c['event_date']): ?>
                        <small class="text-muted"><i class="fas fa-calendar me-1"></i><?= date('d M Y', strtotime($c['event_date'])) ?></small>
                    <?php endif; ?>
                    <?php if ($c['admin_note'] && $c['status']==='rejected'): ?>
                        <div class="alert alert-danger mt-2 p-2 small"><strong>Sababu:</strong> <?= sanitize($c['admin_note']) ?></div>
                    <?php endif; ?>
                </div>
                <div class="card-footer bg-transparent d-flex gap-2">
                    <a href="view-card.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-primary flex-fill"><i class="fas fa-eye me-1"></i>Tazama</a>
                    <?php if ($c['status'] === 'approved'): ?>
                        <a href="guests.php?card_id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-success flex-fill"><i class="fas fa-users me-1"></i>Wageni</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>