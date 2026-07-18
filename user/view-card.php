<?php
require_once __DIR__ . '/../includes/config.php';
requireLogin();

$cid = (int)($_GET['id'] ?? 0);
if (!$cid) {
    redirect(SITE_URL . '/user/my-cards.php', 'Tafadhali chagua kadi', 'error');
}

$stmt = db()->prepare("SELECT c.*, t.*, t.name as tpl_name FROM cards c 
    JOIN card_templates t ON c.template_id = t.id 
    WHERE c.id = ?");
$stmt->execute([$cid]);
$c = $stmt->fetch();

if (!$c || ($c['user_id'] != $_SESSION['user_id'] && !isAdmin())) {
    redirect(SITE_URL . '/user/my-cards.php', 'Kadi haipatikani', 'error');
}

$guests = db()->prepare("SELECT * FROM guests WHERE card_id=? ORDER BY name");
$guests->execute([$cid]);
$guests = $guests->fetchAll();

$page_title = sanitize($c['title']) . ' — ' . SITE_NAME;
include __DIR__ . '/includes/header.php';

$status_cls = ['pending'=>'badge-pending','approved'=>'badge-approved','rejected'=>'badge-rejected','sent'=>'badge-sent'];
$status_lbl = ['pending'=>'Inasubiri Idhini','approved'=>'Imeidhinishwa','rejected'=>'Imekataliwa','sent'=>'Imetumwa'];
$rsvp_cls = ['pending'=>'text-muted','accepted'=>'text-success','declined'=>'text-danger'];
$rsvp_lbl = ['pending'=>'⏳ Inasubiri','accepted'=>'✅ Amekubali','declined'=>'❌ Amekataa'];
?>
<div class="container-fluid px-0">
    <!-- Header -->
    <div class="d-flex align-items-center gap-3 mb-4 flex-wrap">
        <a href="<?= SITE_URL ?>/user/my-cards.php" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>Rudi
        </a>
        <h4 class="mb-0 flex-grow-1" style="font-family:'Playfair Display',serif;"><?= sanitize($c['title']) ?></h4>
        <span class="badge fs-6 <?= $status_cls[$c['status']] ?>"><?= $status_lbl[$c['status']] ?></span>
        <?php if ($c['status'] === 'approved'): ?>
            <button class="btn btn-sm btn-outline-secondary" id="printCard">
                <i class="fas fa-print me-1"></i>Chapisha
            </button>
        <?php endif; ?>
    </div>

    <?= flash() ?>

    <?php if ($c['admin_note'] && $c['status'] === 'rejected'): ?>
        <div class="alert alert-danger mb-4">
            <strong><i class="fas fa-times-circle me-2"></i>Sababu ya Kukataliwa:</strong> 
            <?= sanitize($c['admin_note']) ?>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Card Preview -->
        <div class="col-lg-7">
            <div class="card p-3">
                <h6 class="fw-bold mb-3">
                    <i class="fas fa-palette me-2" style="color:#7c3aed;"></i>Kadi Yako
                </h6>
                <div id="card-preview-full" style="background:<?= $c['background_color'] ?? '#ffffff' ?>; border-radius:12px; padding:1rem;">
                    <?= renderCard($c['template_html'], $c, $c) ?>
                </div>
            </div>
        </div>

        <!-- Details & Guests -->
        <div class="col-lg-5">
            <!-- Details -->
            <div class="card mb-3 p-3">
                <h6 class="fw-bold mb-3">
                    <i class="fas fa-info-circle me-2" style="color:#7c3aed;"></i>Maelezo
                </h6>
                <table class="table table-sm table-borderless">
                    <tr><th style="width:35%;">Aina</th>
                        <td><?= categoryIcon($c['category']) ?> <?= categoryLabel($c['category']) ?></td></tr>
                    <tr><th>Template</th><td><?= sanitize($c['tpl_name']) ?></td></tr>
                    <?php if ($c['event_date']): ?>
                        <tr><th>Tarehe</th><td><?= date('d M Y', strtotime($c['event_date'])) ?></td></tr>
                    <?php endif; ?>
                    <?php if ($c['event_time']): ?>
                        <tr><th>Wakati</th><td><?= date('g:i A', strtotime($c['event_time'])) ?></td></tr>
                    <?php endif; ?>
                    <?php if ($c['venue']): ?>
                        <tr><th>Mahali</th><td><?= sanitize($c['venue']) ?></td></tr>
                    <?php endif; ?>
                    <?php if ($c['extra_details']): ?>
                        <tr><th>Maelezo Mengine</th><td><?= nl2br(sanitize($c['extra_details'])) ?></td></tr>
                    <?php endif; ?>
                    <tr><th>Ilitengenezwa</th><td><?= date('d M Y, H:i', strtotime($c['created_at'])) ?></td></tr>
                </table>
            </div>

            <!-- Guests -->
            <div class="card p-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-users me-2" style="color:#7c3aed;"></i>Waalikwa (<?= count($guests) ?>)
                    </h6>
                    <?php if ($c['status'] === 'approved'): ?>
                        <a href="<?= SITE_URL ?>/user/guests.php?card_id=<?= $c['id'] ?>" class="btn btn-sm btn-gold">
                            <i class="fas fa-user-plus me-1"></i>Simamia
                        </a>
                    <?php endif; ?>
                </div>
                
                <?php if ($guests): ?>
                    <div style="max-height:250px; overflow-y:auto;">
                        <?php foreach($guests as $g): ?>
                        <div class="guest-row d-flex justify-content-between align-items-start py-2 border-bottom">
                            <div>
                                <div class="fw-bold small"><?= sanitize($g['name']) ?></div>
                                <div class="text-muted" style="font-size:0.78rem;"><?= sanitize($g['email']) ?></div>
                            </div>
                            <span class="small <?= $rsvp_cls[$g['rsvp_status']] ?>">
                                <?= $rsvp_lbl[$g['rsvp_status']] ?>
                            </span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted small text-center py-3">Hakuna waalikwa bado</p>
                <?php endif; ?>
                
                <?php
                $acc = count(array_filter($guests, function($g) { return $g['rsvp_status'] === 'accepted'; }));
                $dec = count(array_filter($guests, function($g) { return $g['rsvp_status'] === 'declined'; }));
                $pending = count($guests) - $acc - $dec;
                if (count($guests) > 0): ?>
                    <div class="mt-2 pt-2 border-top d-flex gap-3 small text-muted flex-wrap">
                        <span class="text-success">✅ <?= $acc ?> wamekubali</span>
                        <span class="text-danger">❌ <?= $dec ?> wamekataa</span>
                        <span>⏳ <?= $pending ?> wanasubiri</span>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Print button
    const printBtn = document.getElementById('printCard');
    if (printBtn) {
        printBtn.addEventListener('click', function() {
            const preview = document.getElementById('card-preview-full');
            const win = window.open('', '_blank');
            win.document.write(`
                <html>
                <head>
                    <title><?= sanitize($c['title']) ?></title>
                    <style>
                        body { 
                            display: flex; 
                            justify-content: center; 
                            align-items: center; 
                            min-height: 100vh; 
                            margin: 0; 
                            background: #f0f0f0;
                            font-family: 'Inter', sans-serif;
                        }
                        .card-container {
                            background: #ffffff;
                            padding: 30px;
                            border-radius: 16px;
                            box-shadow: 0 8px 30px rgba(0,0,0,0.1);
                            max-width: 600px;
                            width: 100%;
                        }
                        .card-container * {
                            max-width: 100%;
                        }
                        @media print {
                            body { background: #fff; }
                            .card-container { box-shadow: none; padding: 0; }
                        }
                    </style>
                </head>
                <body>
                    <div class="card-container">
                        ${preview.innerHTML}
                    </div>
                    <script>
                        window.onload = function() { 
                            window.print(); 
                        };
                    <\/script>
                </body>
                </html>
            `);
            win.document.close();
        });
    }
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>