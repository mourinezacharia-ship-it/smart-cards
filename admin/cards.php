<?php
require_once __DIR__ . '/../includes/config.php';
requireAdmin();

$filter = $_GET['status'] ?? 'all';
$search = trim($_GET['q'] ?? '');
$sql = "SELECT c.*, u.full_name, t.name as tpl_name, t.category,
    (SELECT COUNT(*) FROM guests WHERE card_id=c.id) as guest_count
    FROM cards c 
    JOIN users u ON c.user_id = u.id 
    JOIN card_templates t ON c.template_id = t.id 
    WHERE 1=1";
$params = [];
if ($filter !== 'all') { 
    $sql .= " AND c.status=?"; 
    $params[] = $filter; 
}
if ($search) { 
    $sql .= " AND (c.title LIKE ? OR u.full_name LIKE ?)"; 
    $params[] = "%$search%"; 
    $params[] = "%$search%"; 
}
$sql .= " ORDER BY c.created_at DESC";
$stmt = db()->prepare($sql); 
$stmt->execute($params);
$cards = $stmt->fetchAll();

$page_title = 'Simamia Kadi — ' . SITE_NAME;
include __DIR__ . '/includes/header.php';

$cls = ['pending'=>'badge-pending','approved'=>'badge-approved','rejected'=>'badge-rejected','sent'=>'badge-sent'];
$lbl = ['pending'=>'Inasubiri','approved'=>'Imeidhinishwa','rejected'=>'Imekataliwa','sent'=>'Imetumwa'];
?>
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="<?= SITE_URL ?>/admin/dashboard.php" class="btn btn-sm btn-outline-secondary me-2">
                <i class="fas fa-arrow-left me-1"></i>Rudi
            </a>
            <h4 style="font-family:'Playfair Display',serif; display:inline-block;">
                <i class="fas fa-tasks me-2"></i>Simamia Kadi
            </h4>
        </div>
        <a href="<?= SITE_URL ?>/admin/pending-cards.php" class="btn btn-gold">
            <i class="fas fa-clock me-2"></i>Zinazosubiri
        </a>
    </div>

    <?= flash() ?>

    <!-- Filters -->
    <div class="row g-3 mb-4">
        <div class="col-md-7">
            <form class="d-flex gap-2" method="GET">
                <input type="hidden" name="status" value="<?= $filter ?>">
                <input type="text" name="q" class="form-control" placeholder="Tafuta kadi au mtumiaji..." value="<?= sanitize($search) ?>">
                <button type="submit" class="btn btn-gold px-4"><i class="fas fa-search"></i></button>
                <?php if ($search): ?>
                    <a href="?status=<?= $filter ?>" class="btn btn-outline-secondary">Futa</a>
                <?php endif; ?>
            </form>
        </div>
        <div class="col-md-5">
            <div class="d-flex gap-2 flex-wrap">
                <?php foreach(['all'=>'Zote','pending'=>'Zinasubiri','approved'=>'Zilizoidhinishwa','rejected'=>'Zilizokataliwa','sent'=>'Zilizotumwa'] as $v=>$l): ?>
                    <a href="?status=<?= $v ?>&q=<?= urlencode($search) ?>" 
                       class="btn btn-sm <?= $filter===$v ? 'btn-gold' : 'btn-outline-secondary' ?>">
                        <?= $l ?>
                    </a>
                <?php endforeach; ?>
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
                            <th>Mtumiaji</th>
                            <th>Kichwa</th>
                            <th>Aina</th>
                            <th>Wageni</th>
                            <th>Hali</th>
                            <th>Tarehe</th>
                            <th>Kitendo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$cards): ?>
                            <tr><td colspan="7" class="text-center py-4 text-muted">Hakuna kadi zilizopatikana</td></tr>
                        <?php else: ?>
                            <?php foreach($cards as $c): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold small"><?= sanitize($c['full_name']) ?></div>
                                </td>
                                <td><?= sanitize($c['title']) ?></td>
                                <td><span class="category-badge <?= $c['category'] ?>-badge"><?= categoryIcon($c['category']) ?> <?= categoryLabel($c['category']) ?></span></td>
                                <td><i class="fas fa-users text-muted me-1"></i><?= $c['guest_count'] ?></td>
                                <td><span class="badge <?= $cls[$c['status']] ?>"><?= $lbl[$c['status']] ?></span></td>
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