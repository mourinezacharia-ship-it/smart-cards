<?php
require_once __DIR__ . '/../includes/config.php';
requireAdmin();

$card_id = (int)($_GET['card_id'] ?? 0);
if (!$card_id) {
    redirect(SITE_URL . '/admin/cards.php', 'Tafadhali chagua kadi', 'error');
}

// Get card info
$stmt = db()->prepare("SELECT c.*, u.full_name as user_name, t.name as tpl_name, t.category 
    FROM cards c 
    JOIN users u ON c.user_id = u.id 
    JOIN card_templates t ON c.template_id = t.id 
    WHERE c.id = ?");
$stmt->execute([$card_id]);
$card = $stmt->fetch();

if (!$card) {
    redirect(SITE_URL . '/admin/cards.php', 'Kadi haipatikani', 'error');
}

// Get guests
$stmt = db()->prepare("SELECT * FROM guests WHERE card_id = ? ORDER BY id DESC");
$stmt->execute([$card_id]);
$guests = $stmt->fetchAll();

// Get stats
$stmt = db()->prepare("SELECT 
    COUNT(*) as total,
    SUM(rsvp_status='accepted') as accepted,
    SUM(rsvp_status='declined') as declined,
    SUM(rsvp_status='pending') as pending
    FROM guests WHERE card_id = ?");
$stmt->execute([$card_id]);
$stats = $stmt->fetch();

$page_title = 'Wageni wa Kadi — ' . SITE_NAME;
include __DIR__ . '/includes/header.php';
?>
<div class="container-fluid px-0">
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="<?= SITE_URL ?>/admin/cards.php" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>Rudi
        </a>
        <h4 style="font-family:'Playfair Display',serif; margin:0;">
            Wageni: <?= sanitize($card['title']) ?>
        </h4>
        <span class="badge bg-primary"><?= $card['user_name'] ?></span>
        <?php if ($card['status'] === 'approved' && count($guests) > 0): ?>
            <a href="<?= SITE_URL ?>/admin/send-whatsapp.php?action=all&card_id=<?= $card_id ?>" 
               class="btn btn-sm btn-success ms-auto" 
               onclick="return confirm('Tuma WhatsApp kwa wageni wote (<?= count($guests) ?>)?')">
                <i class="fab fa-whatsapp me-1"></i>Tuma Wote
            </a>
        <?php endif; ?>
    </div>

    <?= flash() ?>

    <div class="row g-3 mb-4">
        <div class="col-12">
            <div class="card p-3">
                <div class="row">
                    <div class="col-md-4">
                        <small class="text-muted">Mtumiaji</small>
                        <p class="fw-bold"><?= sanitize($card['user_name']) ?></p>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted">Aina</small>
                        <p><?= categoryIcon($card['category']) ?> <?= categoryLabel($card['category']) ?></p>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted">Hali</small>
                        <p><span class="badge <?= $card['status'] === 'approved' ? 'bg-success' : 'bg-warning' ?>"><?= $card['status'] ?></span></p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <div class="text-center">
                            <div class="fw-bold fs-5"><?= $stats['total'] ?? 0 ?></div>
                            <small class="text-muted">Wote</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center text-success">
                            <div class="fw-bold fs-5"><?= $stats['accepted'] ?? 0 ?></div>
                            <small class="text-muted">Wamekubali</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center text-danger">
                            <div class="fw-bold fs-5"><?= $stats['declined'] ?? 0 ?></div>
                            <small class="text-muted">Wamekataa</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center text-warning">
                            <div class="fw-bold fs-5"><?= $stats['pending'] ?? 0 ?></div>
                            <small class="text-muted">Wanasubiri</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Jina</th>
                            <th>Barua Pepe</th>
                            <th>Simu</th>
                            <th>RSVP</th>
                            <th>Tarehe</th>
                            <th>WhatsApp</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$guests): ?>
                            <tr><td colspan="7" class="text-center py-4 text-muted">Hakuna wageni</td></tr>
                        <?php else: ?>
                            <?php $i = 1; foreach($guests as $g): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><strong><?= sanitize($g['name']) ?></strong></td>
                                <td><?= sanitize($g['email']) ?></td>
                                <td><?= $g['phone'] ? sanitize($g['phone']) : '—' ?></td>
                                <td>
                                    <?php if ($g['rsvp_status'] === 'accepted'): ?>
                                        <span class="badge bg-success">✅ Amekubali</span>
                                    <?php elseif ($g['rsvp_status'] === 'declined'): ?>
                                        <span class="badge bg-danger">❌ Amekataa</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning">⏳ Inasubiri</span>
                                    <?php endif; ?>
                                </td>
                                <td><small class="text-muted"><?= date('d M Y', strtotime($g['created_at'])) ?></small></td>
                                <td>
                                    <?php if ($card['status'] === 'approved' && !empty($g['phone'])): ?>
                                        <a href="<?= SITE_URL ?>/admin/send-whatsapp.php?action=single&guest_id=<?= $g['id'] ?>&card_id=<?= $card_id ?>" 
                                           class="btn btn-sm btn-success" target="_blank">
                                            <i class="fab fa-whatsapp"></i>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted"><small>—</small></span>
                                    <?php endif; ?>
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