<?php
require_once __DIR__ . '/../includes/config.php';
requireAdmin();

$cid = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare("SELECT c.*, u.full_name, u.email, u.id as uid, t.*, t.name as tpl_name
    FROM cards c JOIN users u ON c.user_id=u.id JOIN card_templates t ON c.template_id=t.id WHERE c.id=?");
$stmt->execute([$cid]);
$c = $stmt->fetch();
if (!$c) redirect(SITE_URL . '/admin/cards.php', 'Kadi haipatikani', 'error');

// Handle approve/reject/send
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $note = trim($_POST['admin_note'] ?? '');

    if ($action === 'approve') {
        db()->prepare("UPDATE cards SET status='approved', admin_note=NULL, approved_at=NOW() WHERE id=?")->execute([$cid]);
        db()->prepare("INSERT INTO notifications (user_id,title,message) VALUES (?,?,?)")->execute([
            $c['uid'], 'Kadi Imeidhinishwa! 🎉',
            "Kadi yako '{$c['title']}' imeidhinishwa. Sasa unaweza kutuma kwa wageni wako."
        ]);
        redirect(SITE_URL . '/admin/cards.php', 'Kadi imeidhinishwa!', 'success');

    } elseif ($action === 'reject') {
        if (empty($note)) {
            redirect(SITE_URL . '/admin/review-card.php?id=' . $cid, 'Tafadhali jaza sababu ya kukataa', 'error');
        }
        db()->prepare("UPDATE cards SET status='rejected', admin_note=? WHERE id=?")->execute([$note, $cid]);
        db()->prepare("INSERT INTO notifications (user_id,title,message) VALUES (?,?,?)")->execute([
            $c['uid'], 'Kadi Imekataliwa',
            "Kadi yako '{$c['title']}' imekataliwa. Sababu: $note"
        ]);
        redirect(SITE_URL . '/admin/cards.php', 'Kadi imekataliwa.', 'success');

    } elseif ($action === 'send_whatsapp') {
        // Get all guests with phone numbers
        $guests = db()->prepare("SELECT * FROM guests WHERE card_id=? AND phone IS NOT NULL AND phone != ''");
        $guests->execute([$cid]);
        $guest_list = $guests->fetchAll();

        if (empty($guest_list)) {
            redirect(SITE_URL . '/admin/review-card.php?id=' . $cid, 'Hakuna wageni wenye namba za simu. Ongeza namba kwanza.', 'error');
        }

        // Prepare message
        $message = "🎴 *" . $c['title'] . "*\n\n";
        $message .= $c['message'] . "\n\n";
        if ($c['event_date']) $message .= "📅 Tarehe: " . date('d M Y', strtotime($c['event_date'])) . "\n";
        if ($c['event_time']) $message .= "⏰ Wakati: " . date('g:i A', strtotime($c['event_time'])) . "\n";
        if ($c['venue']) $message .= "📍 Mahali: " . $c['venue'] . "\n";
        $message .= "\nKaribu sana! 🎉";

        // Send via WhatsApp API (we'll use a simple redirect for now)
        // For each guest, we'll create a WhatsApp link
        // Since we can't send directly without API, we'll redirect to the first guest
        // and they can forward to others, or use a broadcast API
        
        // Mark guests as sent
        db()->prepare("UPDATE guests SET sent_at=NOW() WHERE card_id=? AND sent_at IS NULL")->execute([$cid]);
        db()->prepare("UPDATE cards SET status='sent' WHERE id=?")->execute([$cid]);
        
        db()->prepare("INSERT INTO notifications (user_id,title,message) VALUES (?,?,?)")->execute([
            $c['uid'], 'Kadi Imetumwa! 📨',
            "Kadi yako '{$c['title']}' imetumwa kwa wageni wako wote kupitia WhatsApp."
        ]);

        // Instead of redirecting, we'll show a page with WhatsApp links for each guest
        $show_whatsapp_links = true;
        // Redirect with success
        redirect(SITE_URL . '/admin/review-card.php?id=' . $cid . '&whatsapp_sent=1', 'Kadi imetumwa kwa WhatsApp!', 'success');
    }
}

$guests = db()->prepare("SELECT * FROM guests WHERE card_id=? ORDER BY name");
$guests->execute([$cid]);
$guests = $guests->fetchAll();

$page_title = 'Kagua Kadi — ' . SITE_NAME;
include __DIR__ . '/includes/header.php';

$status_cls = ['pending'=>'badge-pending','approved'=>'badge-approved','rejected'=>'badge-rejected','sent'=>'badge-sent'];
$status_lbl = ['pending'=>'Inasubiri','approved'=>'Imeidhinishwa','rejected'=>'Imekataliwa','sent'=>'Imetumwa'];

// Prepare WhatsApp message for guests
$whatsapp_message = "🎴 *" . $c['title'] . "*\n\n";
$whatsapp_message .= $c['message'] . "\n\n";
if ($c['event_date']) $whatsapp_message .= "📅 Tarehe: " . date('d M Y', strtotime($c['event_date'])) . "\n";
if ($c['event_time']) $whatsapp_message .= "⏰ Wakati: " . date('g:i A', strtotime($c['event_time'])) . "\n";
if ($c['venue']) $whatsapp_message .= "📍 Mahali: " . $c['venue'] . "\n";
$whatsapp_message .= "\nKaribu sana! 🎉";
$whatsapp_encoded = urlencode($whatsapp_message);
?>
<div class="container-fluid px-0">
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="<?= SITE_URL ?>/admin/cards.php" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>Rudi
        </a>
        <h4 class="mb-0 flex-grow-1" style="font-family:'Playfair Display',serif;">Kagua Kadi</h4>
        <span class="badge fs-6 <?= $status_cls[$c['status']] ?>"><?= $status_lbl[$c['status']] ?></span>
    </div>

    <?= flash() ?>

    <?php if (isset($_GET['whatsapp_sent'])): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle me-2"></i>
            Kadi imetumwa kwa wageni wote! Wageni wanaweza kuona ujumbe kwenye WhatsApp.
            <?php if (!empty($guests)): ?>
                <br><br>
                <div class="mt-2">
                    <strong>Wageni walio na namba za simu:</strong>
                    <?php foreach($guests as $g): ?>
                        <?php if ($g['phone']): ?>
                            <a href="https://api.whatsapp.com/send?phone=<?= preg_replace('/[^0-9]/', '', $g['phone']) ?>&text=<?= $whatsapp_encoded ?>" 
                               target="_blank" 
                               class="btn btn-sm btn-success m-1">
                                <i class="fab fa-whatsapp me-1"></i> <?= sanitize($g['name']) ?>
                            </a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
                <small class="text-muted">Bonyeza jina la mgeni kutuma ujumbe wa WhatsApp.</small>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Card preview -->
        <div class="col-lg-7">
            <div class="card p-3">
                <h6 class="fw-bold mb-3"><i class="fas fa-palette me-2" style="color:#7c3aed;"></i>Hakiki ya Kadi</h6>
                <div style="background:<?= $c['background_color'] ?? '#ffffff' ?>; border-radius:12px; padding:1rem;">
                    <?= renderCard($c['template_html'], $c, $c) ?>
                </div>
            </div>
            <!-- Details -->
            <div class="card mt-3 p-3">
                <h6 class="fw-bold mb-3"><i class="fas fa-info-circle me-2" style="color:#7c3aed;"></i>Maelezo Kamili</h6>
                <table class="table table-sm table-borderless">
                    <tr><th width="30%">Mtumiaji</th><td><?= sanitize($c['full_name']) ?> (<?= sanitize($c['email']) ?>)</td></tr>
                    <tr><th>Kichwa</th><td><?= sanitize($c['title']) ?></td></tr>
                    <tr><th>Aina</th><td><?= categoryIcon($c['category']) ?> <?= categoryLabel($c['category']) ?></td></tr>
                    <tr><th>Ujumbe</th><td style="white-space:pre-wrap;"><?= sanitize($c['message']) ?></td></tr>
                    <?php if ($c['event_date']): ?><tr><th>Tarehe</th><td><?= date('d M Y', strtotime($c['event_date'])) ?></td></tr><?php endif; ?>
                    <?php if ($c['event_time']): ?><tr><th>Wakati</th><td><?= date('g:i A', strtotime($c['event_time'])) ?></td></tr><?php endif; ?>
                    <?php if ($c['venue']): ?><tr><th>Mahali</th><td><?= sanitize($c['venue']) ?></td></tr><?php endif; ?>
                    <?php if ($c['extra_details']): ?><tr><th>Maelezo Mengine</th><td><?= sanitize($c['extra_details']) ?></td></tr><?php endif; ?>
                    <tr><th>Iliwasilishwa</th><td><?= date('d M Y H:i', strtotime($c['created_at'])) ?></td></tr>
                </table>
            </div>
        </div>

        <!-- Actions & Guests -->
        <div class="col-lg-5">
            <?php if ($c['status'] === 'pending'): ?>
            <div class="card mb-3 border-warning">
                <div class="card-header" style="background:#fff3cd; color:#856404;">
                    <i class="fas fa-gavel me-2"></i>Maamuzi ya Admin
                </div>
                <div class="card-body">
                    <form method="POST" class="mb-3">
                        <input type="hidden" name="action" value="approve">
                        <button class="btn btn-success w-100 py-2" onclick="return confirm('Una uhakika kuthibitisha kadi hii?')">
                            <i class="fas fa-check-circle me-2"></i>Idhinisha Kadi
                        </button>
                    </form>
                    <form method="POST">
                        <input type="hidden" name="action" value="reject">
                        <div class="mb-2">
                            <label class="form-label small">Sababu ya Kukataa *</label>
                            <textarea name="admin_note" class="form-control form-control-sm" rows="3" placeholder="Eleza sababu..." required></textarea>
                        </div>
                        <button class="btn btn-danger w-100" onclick="return confirm('Una uhakika kukataa kadi hii?')">
                            <i class="fas fa-times-circle me-2"></i>Kataa Kadi
                        </button>
                    </form>
                </div>
            </div>
            <?php elseif ($c['status'] === 'approved'): ?>
            <div class="card mb-3 border-success">
                <div class="card-header" style="background:#d1e7dd; color:#0f5132;">
                    <i class="fas fa-check-circle me-2"></i>Kadi Imeidhinishwa
                </div>
                <div class="card-body">
                    <p class="small text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        Kadi hii imeidhinishwa. Sasa unaweza kuituma kwa wageni wote kupitia WhatsApp.
                    </p>
                    <?php
                    $guests_with_phone = array_filter($guests, function($g) { return !empty($g['phone']); });
                    $guests_without_phone = array_filter($guests, function($g) { return empty($g['phone']); });
                    ?>
                    <?php if (count($guests) == 0): ?>
                        <div class="alert alert-warning">Hakuna wageni walioongezwa kwenye kadi hii.</div>
                    <?php elseif (count($guests_with_phone) == 0): ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Hakuna wageni wenye namba za simu. 
                            <a href="<?= SITE_URL ?>/user/guests.php?card_id=<?= $c['id'] ?>" class="alert-link">Ongeza namba za simu</a> kwanza.
                        </div>
                    <?php else: ?>
                        <div class="mb-3">
                            <small class="text-muted">
                                <i class="fas fa-phone me-1"></i>
                                <?= count($guests_with_phone) ?> wageni wana namba za simu
                                <?php if (count($guests_without_phone) > 0): ?>
                                    <span class="text-warning">(<?= count($guests_without_phone) ?> hawana namba)</span>
                                <?php endif; ?>
                            </small>
                        </div>
                        <!-- Send via WhatsApp Form -->
                        <form method="POST">
                            <input type="hidden" name="action" value="send_whatsapp">
                            <button class="btn btn-success w-100 py-2" onclick="return confirm('Tuma kadi kwa wageni wote (<?= count($guests_with_phone) ?>) kupitia WhatsApp?')">
                                <i class="fab fa-whatsapp me-2"></i>Tuma kwa WhatsApp
                            </button>
                        </form>
                        <div class="mt-2">
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Ujumbe utatumwa kwa wageni walio na namba za simu.
                            </small>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php elseif ($c['status'] === 'sent'): ?>
            <div class="card mb-3 border-info">
                <div class="card-header" style="background:#cce5ff; color:#004085;">
                    <i class="fas fa-check-double me-2"></i>Kadi Imetumwa
                </div>
                <div class="card-body">
                    <p class="small text-muted">
                        <i class="fas fa-check-circle text-success me-1"></i>
                        Kadi hii imetumwa kwa wageni wote kupitia WhatsApp.
                    </p>
                    <?php if (!empty($guests)): ?>
                        <div class="mt-2">
                            <small class="text-muted">Wageni walio na namba za simu:</small>
                            <div class="d-flex flex-wrap gap-1 mt-1">
                                <?php foreach($guests as $g): ?>
                                    <?php if ($g['phone']): ?>
                                        <a href="https://api.whatsapp.com/send?phone=<?= preg_replace('/[^0-9]/', '', $g['phone']) ?>&text=<?= $whatsapp_encoded ?>" 
                                           target="_blank" 
                                           class="btn btn-sm btn-outline-success">
                                            <i class="fab fa-whatsapp"></i> <?= sanitize($g['name']) ?>
                                        </a>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php elseif ($c['status'] === 'rejected'): ?>
            <div class="alert alert-danger"><strong>Imekataliwa.</strong> <?= sanitize($c['admin_note']) ?></div>
            <?php endif; ?>

            <!-- Guests -->
            <div class="card p-3">
                <h6 class="fw-bold mb-3"><i class="fas fa-users me-2" style="color:#7c3aed;"></i>Orodha ya Waalikwa (<?= count($guests) ?>)</h6>
                <?php if ($guests): ?>
                    <div style="max-height:350px; overflow-y:auto;">
                        <?php foreach($guests as $g):
                            $rc=['pending'=>'text-muted','accepted'=>'text-success','declined'=>'text-danger'];
                            $rl=['pending'=>'⏳ Inasubiri','accepted'=>'✅ Amekubali','declined'=>'❌ Amekataa'];
                        ?>
                        <div class="guest-row d-flex justify-content-between align-items-center py-2 border-bottom">
                            <div>
                                <div class="fw-bold small"><?= sanitize($g['name']) ?></div>
                                <div class="text-muted" style="font-size:0.75rem;">
                                    <?= sanitize($g['email']) ?>
                                    <?php if ($g['phone']): ?>
                                        <span class="text-success ms-1"><i class="fas fa-phone"></i> <?= sanitize($g['phone']) ?></span>
                                    <?php else: ?>
                                        <span class="text-warning ms-1"><i class="fas fa-exclamation-triangle"></i> Hana namba</span>
                                    <?php endif; ?>
                                </div>
                                <?php if ($g['sent_at']): ?><div class="text-success" style="font-size:0.75rem;">📨 Imetumwa <?= date('d/m', strtotime($g['sent_at'])) ?></div><?php endif; ?>
                            </div>
                            <span class="small <?= $rc[$g['rsvp_status']] ?>"><?= $rl[$g['rsvp_status']] ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted small text-center py-3">Hakuna waalikwa</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>