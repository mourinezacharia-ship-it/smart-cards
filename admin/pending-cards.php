<?php
require_once __DIR__ . '/../includes/config.php';
requireAdmin();

// Get only pending cards
$sql = "SELECT c.*, u.full_name, t.name as tpl_name, t.category,
    (SELECT COUNT(*) FROM guests WHERE card_id=c.id) as guest_count
    FROM cards c 
    JOIN users u ON c.user_id = u.id 
    JOIN card_templates t ON c.template_id = t.id 
    WHERE c.status = 'pending'
    ORDER BY c.created_at DESC";
$stmt = db()->query($sql);
$cards = $stmt->fetchAll();

$page_title = 'Kadi Zinazosubiri — ' . SITE_NAME;
include __DIR__ . '/includes/header.php';
?>
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="<?= SITE_URL ?>/admin/dashboard.php" class="btn btn-sm btn-outline-secondary me-2">
                <i class="fas fa-arrow-left me-1"></i>Rudi
            </a>
            <h4 style="font-family:'Playfair Display',serif; display:inline-block;">
                <i class="fas fa-clock me-2" style="color:#f57f17;"></i>Kadi Zinazosubiri Idhini
            </h4>
        </div>
        <a href="<?= SITE_URL ?>/admin/cards.php" class="btn btn-outline-secondary">
            <i class="fas fa-tasks me-2"></i>Kadi Zote
        </a>
    </div>

    <?= flash() ?>

    <!-- Summary -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stat-card" style="background:#fff9c4;">
                <p style="color:#f57f17; font-weight:600;">Zinazosubiri</p>
                <h3 style="color:#f57f17;"><?= count($cards) ?></h3>
            </div>
        </div>
        <div class="col-md-9">
            <div class="card p-3">
                <p class="text-muted small mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    Kadi hizi zinahitaji idhini yako. Kagua kila kadi na ukubali au ukatae.
                </p>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Mtumiaji</th>
                            <th>Kichwa</th>
                            <th>Aina</th>
                            <th>Wageni</th>
                            <th>Tarehe</th>
                            <th>Kitendo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$cards): ?>
                            <tr><td colspan="7" class="text-center py-5">
                                <div style="font-size:3rem;">✅</div>
                                <p class="mt-2 text-muted">Hakuna kadi zinazosubiri idhini</p>
                            </td></tr>
                        <?php else: ?>
                            <?php $i = 1; foreach($cards as $c): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td>
                                    <div class="fw-bold small"><?= sanitize($c['full_name']) ?></div>
                                </td>
                                <td><?= sanitize($c['title']) ?></td>
                                <td><span class="category-badge <?= $c['category'] ?>-badge"><?= categoryIcon($c['category']) ?> <?= categoryLabel($c['category']) ?></span></td>
                                <td><i class="fas fa-users text-muted me-1"></i><?= $c['guest_count'] ?></td>
                                <td><small><?= date('d M Y', strtotime($c['created_at'])) ?></small></td>
                                <td>
                                    <a href="<?= SITE_URL ?>/admin/review-card.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-gold">
                                        <i class="fas fa-eye me-1"></i>Kagua
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>