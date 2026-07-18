<?php
require_once __DIR__ . '/../includes/config.php';
requireLogin();

$card_id = (int)($_GET['card_id'] ?? 0);
if (!$card_id) {
    redirect(SITE_URL . '/user/my-cards.php', 'Tafadhali chagua kadi', 'error');
}

// Verify card belongs to user
$stmt = db()->prepare("SELECT c.*, t.name as tpl_name, t.category FROM cards c 
    JOIN card_templates t ON c.template_id = t.id 
    WHERE c.id = ? AND c.user_id = ?");
$stmt->execute([$card_id, $_SESSION['user_id']]);
$card = $stmt->fetch();
if (!$card) {
    redirect(SITE_URL . '/user/my-cards.php', 'Kadi haipatikani au sio yako', 'error');
}

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Add guest
    if ($action === 'add') {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');

        if ($name && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $stmt = db()->prepare("INSERT INTO guests (card_id, name, email, phone) VALUES (?, ?, ?, ?)");
            $stmt->execute([$card_id, $name, $email, $phone]);
            redirect(SITE_URL . '/user/guests.php?card_id=' . $card_id, 'Mgeni ameongezwa!', 'success');
        } else {
            redirect(SITE_URL . '/user/guests.php?card_id=' . $card_id, 'Tafadhali jaza jina na barua pepe sahihi', 'error');
        }
    }

    // Delete guest
    if ($action === 'delete') {
        $guest_id = (int)($_POST['guest_id'] ?? 0);
        $stmt = db()->prepare("DELETE FROM guests WHERE id = ? AND card_id = ?");
        $stmt->execute([$guest_id, $card_id]);
        redirect(SITE_URL . '/user/guests.php?card_id=' . $card_id, 'Mgeni amefutwa', 'success');
    }

    // Update RSVP
    if ($action === 'rsvp') {
        $guest_id = (int)($_POST['guest_id'] ?? 0);
        $status = $_POST['rsvp_status'] ?? 'pending';
        $allowed = ['pending', 'accepted', 'declined'];
        if (in_array($status, $allowed)) {
            $stmt = db()->prepare("UPDATE guests SET rsvp_status = ? WHERE id = ? AND card_id = ?");
            $stmt->execute([$status, $guest_id, $card_id]);
            redirect(SITE_URL . '/user/guests.php?card_id=' . $card_id, 'Hali ya RSVP imebadilishwa', 'success');
        }
    }
}

// Get guests - ORDER BY id DESC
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

$page_title = 'Wageni — ' . SITE_NAME;
include __DIR__ . '/includes/header.php';
?>

<!-- CSS for WhatsApp button -->
<style>
    .btn-whatsapp {
        background: #25D366;
        color: #fff;
        border: none;
        border-radius: 50px;
        padding: 0.2rem 0.8rem;
        font-size: 0.8rem;
        transition: 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .btn-whatsapp:hover {
        background: #1da851;
        color: #fff;
        transform: scale(1.05);
    }
    .btn-whatsapp i {
        font-size: 0.9rem;
    }
</style>

<div class="container-fluid px-0">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <a href="<?= SITE_URL ?>/user/my-cards.php" class="btn btn-sm btn-outline-secondary me-2">
                <i class="fas fa-arrow-left me-1"></i>Rudi
            </a>
            <h4 style="font-family:'Playfair Display',serif; display:inline-block;">
                Wageni: <?= sanitize($card['title']) ?>
            </h4>
        </div>
        <button class="btn btn-gold" data-bs-toggle="modal" data-bs-target="#addGuestModal">
            <i class="fas fa-user-plus me-2"></i>Ongeza Mgeni
        </button>
    </div>

    <?= flash() ?>

    <!-- Card Info -->
    <div class="row g-3 mb-4">
        <div class="col-12">
            <div class="card p-3">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <div class="d-flex gap-3 align-items-center">
                            <span style="font-size:2rem;"><?= categoryIcon($card['category']) ?></span>
                            <div>
                                <h6 class="mb-0 fw-bold"><?= sanitize($card['title']) ?></h6>
                                <span class="category-badge <?= $card['category'] ?>-badge">
                                    <?= categoryLabel($card['category']) ?>
                                </span>
                                <?php if ($card['event_date']): ?>
                                    <span class="text-muted ms-2"><i class="fas fa-calendar me-1"></i><?= date('d M Y', strtotime($card['event_date'])) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex gap-3 justify-content-md-end mt-2 mt-md-0 flex-wrap">
                            <div class="text-center">
                                <div class="fw-bold fs-5"><?= $stats['total'] ?? 0 ?></div>
                                <small class="text-muted">Wote</small>
                            </div>
                            <div class="text-center">
                                <div class="fw-bold fs-5 text-success"><?= $stats['accepted'] ?? 0 ?></div>
                                <small class="text-muted">Wamekubali</small>
                            </div>
                            <div class="text-center">
                                <div class="fw-bold fs-5 text-danger"><?= $stats['declined'] ?? 0 ?></div>
                                <small class="text-muted">Wamekataa</small>
                            </div>
                            <div class="text-center">
                                <div class="fw-bold fs-5 text-warning"><?= $stats['pending'] ?? 0 ?></div>
                                <small class="text-muted">Wanasubiri</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Guest List -->
    <?php if (!$guests): ?>
    <div class="text-center py-5 text-muted">
        <div style="font-size:4rem;">👥</div>
        <h5 class="mt-3">Hakuna wageni walioongezwa</h5>
        <p class="small">Anza kuongeza wageni wako kwa kubonyeza kitufe cha "Ongeza Mgeni"</p>
    </div>
    <?php else: ?>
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
                            <th>Imeongezwa</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach($guests as $g): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><strong><?= sanitize($g['name']) ?></strong></td>
                            <td><?= sanitize($g['email']) ?></td>
                            <td><?= $g['phone'] ? sanitize($g['phone']) : '—' ?></td>
                            <td>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="action" value="rsvp">
                                    <input type="hidden" name="guest_id" value="<?= $g['id'] ?>">
                                    <select name="rsvp_status" class="form-select form-select-sm" style="width:auto; display:inline-block; border-radius:50px;" onchange="this.form.submit()">
                                        <option value="pending" <?= $g['rsvp_status'] === 'pending' ? 'selected' : '' ?>>⏳ Inasubiri</option>
                                        <option value="accepted" <?= $g['rsvp_status'] === 'accepted' ? 'selected' : '' ?>>✅ Amekubali</option>
                                        <option value="declined" <?= $g['rsvp_status'] === 'declined' ? 'selected' : '' ?>>❌ Amekataa</option>
                                    </select>
                                </form>
                            </td>
                            <td><small class="text-muted">#<?= $g['id'] ?></small></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <!-- WhatsApp Button -->
                                    <?php if (!empty($g['phone'])): 
                                        // Clean phone number: remove +, spaces, dashes
                                        $phone = preg_replace('/[^0-9]/', '', $g['phone']);
                                        // If number starts with 0, replace with 255 (Tanzania)
                                        if (substr($phone, 0, 1) === '0') {
                                            $phone = '255' . substr($phone, 1);
                                        }
                                        // If number doesn't start with 255, add it
                                        if (substr($phone, 0, 3) !== '255') {
                                            $phone = '255' . $phone;
                                        }
                                        // Build WhatsApp message
                                        $message = "Habari " . sanitize($g['name']) . ",\n\n";
                                        $message .= "Karibu kwenye tukio letu: " . sanitize($card['title']) . "\n";
                                        if ($card['event_date']) {
                                            $message .= "📅 Tarehe: " . date('d M Y', strtotime($card['event_date'])) . "\n";
                                        }
                                        if ($card['event_time']) {
                                            $message .= "⏰ Wakati: " . date('g:i A', strtotime($card['event_time'])) . "\n";
                                        }
                                        if ($card['venue']) {
                                            $message .= "📍 Mahali: " . sanitize($card['venue']) . "\n";
                                        }
                                        $message .= "\nTunakusubiri kwa furaha! 🎉\n\n";
                                        $message .= "Tafadhali jibu kwa kubonyeza link hapa chini:\n";
                                        $message .= SITE_URL . "/user/view-card.php?id=" . $card_id;
                                        
                                        $whatsapp_url = "https://wa.me/" . $phone . "?text=" . urlencode($message);
                                    ?>
                                    <a href="<?= $whatsapp_url ?>" target="_blank" class="btn btn-whatsapp" title="Tuma WhatsApp">
                                        <i class="fab fa-whatsapp"></i> WhatsApp
                                    </a>
                                    <?php else: ?>
                                    <span class="text-muted small">Hakuna simu</span>
                                    <?php endif; ?>
                                    
                                    <form method="POST" class="d-inline" onsubmit="return confirm('Una hakika unataka kumfuta mgeni huyu?')">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="guest_id" value="<?= $g['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Add Guest Modal -->
<div class="modal fade" id="addGuestModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-user-plus me-2"></i>Ongeza Mgeni Mpya</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Jina Kamili *</label>
                        <input type="text" name="name" class="form-control" placeholder="Mfano: Ali Mohamed" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Barua Pepe *</label>
                        <input type="email" name="email" class="form-control" placeholder="mgeni@mfano.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nambari ya Simu <small class="text-muted">(kwa WhatsApp)</small></label>
                        <input type="tel" name="phone" class="form-control" placeholder="+255 700 000 000">
                        <small class="text-muted">Nambari lazima iwe sahihi ili kutumia WhatsApp</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Ghairi</button>
                    <button type="submit" class="btn btn-gold">Ongeza Mgeni</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>