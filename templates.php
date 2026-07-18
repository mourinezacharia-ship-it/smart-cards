<?php
require_once 'includes/config.php';
$cat = $_GET['cat'] ?? 'all';
$sql = "SELECT * FROM card_templates WHERE is_active=1";
$params = [];
if ($cat !== 'all') { $sql .= " AND category=?"; $params[] = $cat; }
$sql .= " ORDER BY category, name";
$stmt = db()->prepare($sql); $stmt->execute($params);
$templates = $stmt->fetchAll();

$page_title = 'Templates — ' . SITE_NAME;
include 'includes/header.php';
?>
<div class="container py-5">
  <div class="text-center mb-5">
    <h2 style="font-family:'Playfair Display',serif;">Templates za Kadi</h2>
    <p class="text-muted">Chagua template inayokufaa kwa tukio lako</p>
  </div>

  <!-- Filter buttons -->
  <div class="d-flex flex-wrap gap-2 justify-content-center mb-5">
    <a href="?cat=all" class="btn btn-sm <?= $cat==='all' ? 'btn-gold' : 'btn-outline-secondary' ?>">Zote</a>
    <?php foreach(['graduation','wedding','birthday','anniversary','baby_shower','other'] as $c): ?>
      <a href="?cat=<?= $c ?>" class="btn btn-sm <?= $cat===$c ? 'btn-gold' : 'btn-outline-secondary' ?>">
        <?= categoryIcon($c) ?> <?= categoryLabel($c) ?>
      </a>
    <?php endforeach; ?>
  </div>

  <div class="row g-4">
    <?php foreach($templates as $t): ?>
    <div class="col-md-4 col-lg-3">
      <div class="card h-100">
        <div style="height:160px; background:<?= $t['background_color'] ?>; border-radius:16px 16px 0 0; display:flex; align-items:center; justify-content:center; font-size:4rem;">
          <?= categoryIcon($t['category']) ?>
        </div>
        <div class="card-body text-center p-3">
          <h6 class="fw-bold mb-1"><?= sanitize($t['name']) ?></h6>
          <span class="category-badge <?= $t['category'] ?>-badge"><?= categoryLabel($t['category']) ?></span>
        </div>
        <div class="card-footer bg-transparent text-center pb-3">
          <?php if (isLoggedIn()): ?>
            <a href="user/create-card.php" class="btn btn-sm btn-gold">Tumia Template Hii</a>
          <?php else: ?>
            <a href="register.php" class="btn btn-sm btn-gold">Jiandikishe Kutumia</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
