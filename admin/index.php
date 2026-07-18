<?php
require_once '../includes/config.php';
requireAdmin();

$stats = db()->query("SELECT
    (SELECT COUNT(*) FROM cards) as total_cards,
    (SELECT COUNT(*) FROM cards WHERE status='pending') as pending,
    (SELECT COUNT(*) FROM cards WHERE status='approved') as approved,
    (SELECT COUNT(*) FROM cards WHERE status='sent') as sent,
    (SELECT COUNT(*) FROM users WHERE role='user') as total_users,
    (SELECT COUNT(*) FROM guests) as total_guests
")->fetch();

$pending_cards = db()->query("SELECT c.*, u.full_name, u.email, t.name as tpl_name, t.category,
    (SELECT COUNT(*) FROM guests WHERE card_id=c.id) as guest_count
    FROM cards c JOIN users u ON c.user_id=u.id JOIN card_templates t ON c.template_id=t.id
    WHERE c.status='pending' ORDER BY c.created_at ASC LIMIT 8")->fetchAll();

$recent_cards = db()->query("SELECT c.*, u.full_name, t.name as tpl_name, t.category
    FROM cards c JOIN users u ON c.user_id=u.id JOIN card_templates t ON c.template_id=t.id
    ORDER BY c.created_at DESC LIMIT 5")->fetchAll();

$page_title = 'Admin Dashboard — ' . SITE_NAME;
include '../includes/header.php';
?>
<div class="container-fluid py-4">
  <div class="row">
    <!-- Sidebar -->
    <div class="col-lg-2 d-none d-lg-block">
      <div class="admin-sidebar rounded">
        <p class="text-muted small px-2 mb-2 fw-bold">MENU</p>
        <nav class="nav flex-column">
          <a class="nav-link active" href="index.php"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
          <a class="nav-link" href="cards.php"><i class="fas fa-tasks me-2"></i>Simamia Kadi</a>
          <a class="nav-link" href="templates.php"><i class="fas fa-palette me-2"></i>Templates</a>
          <a class="nav-link" href="users.php"><i class="fas fa-users me-2"></i>Watumiaji</a>
          <a class="nav-link" href="guests.php"><i class="fas fa-user-friends me-2"></i>Waalikwa</a>
          <hr style="border-color:rgba(255,255,255,0.1);">
          <a class="nav-link text-danger" href="../logout.php"><i class="fas fa-sign-out-alt me-2"></i>Toka</a>
        </nav>
      </div>
    </div>

    <!-- Main Content -->
    <div class="col-lg-10">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 style="font-family:'Playfair Display',serif;">Admin Dashboard</h4>
        <a href="templates.php" class="btn btn-gold btn-sm"><i class="fas fa-plus me-1"></i>Template Mpya</a>
      </div>

      <?= flash() ?>

      <!-- Stats -->
      <div class="row g-3 mb-4">
        <?php $st = [
          ['Kadi Zote','fas fa-layer-group',$stats['total_cards'],'#1a237e','#e8eaf6'],
          ['Zinasubiri','fas fa-clock',$stats['pending'],'#f57f17','#fff9c4'],
          ['Zilizoidhinishwa','fas fa-check-circle',$stats['approved'],'#2e7d32','#e8f5e9'],
          ['Watumiaji','fas fa-users',$stats['total_users'],'#6a1b9a','#f3e5f5'],
          ['Wageni Wote','fas fa-user-friends',$stats['total_guests'],'#00695c','#e0f2f1'],
          ['Zilizotumwa','fas fa-paper-plane',$stats['sent'],'#1565c0','#e3f2fd'],
        ];
        foreach($st as [$label,$icon,$val,$color,$bg]): ?>
        <div class="col-6 col-md-4 col-xl-2">
          <div class="stat-card" style="background:<?= $bg ?>;">
            <p style="color:<?= $color ?>; font-size:0.78rem;"><?= $label ?></p>
            <h3 style="color:<?= $color ?>;"><?= $val ?></h3>
            <div class="stat-icon"><i class="<?= $icon ?>"></i></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- Pending cards -->
      <?php if ($pending_cards): ?>
      <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center py-3">
          <span><i class="fas fa-clock me-2"></i>Kadi Zinazosubiri Idhini (<?= count($pending_cards) ?>)</span>
          <a href="cards.php?status=pending" class="btn btn-sm btn-outline-light">Zote</a>
        </div>
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead><tr><th>Mtumiaji</th><th>Kichwa</th><th>Aina</th><th>Wageni</th><th>Tarehe</th><th>Kitendo</th></tr></thead>
            <tbody>
              <?php foreach($pending_cards as $c): ?>
              <tr>
                <td>
                  <div class="fw-bold small"><?= sanitize($c['full_name']) ?></div>
                  <small class="text-muted"><?= sanitize($c['email']) ?></small>
                </td>
                <td><?= sanitize($c['title']) ?></td>
                <td><?= categoryIcon($c['category']) ?> <?= categoryLabel($c['category']) ?></td>
                <td><i class="fas fa-users me-1 text-muted"></i><?= $c['guest_count'] ?></td>
                <td><small><?= date('d M Y', strtotime($c['created_at'])) ?></small></td>
                <td>
                  <a href="review-card.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-gold">Kagua</a>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
      <?php endif; ?>

      <!-- Recent -->
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center py-3">
          <span><i class="fas fa-history me-2"></i>Kadi za Hivi Karibuni</span>
          <a href="cards.php" class="btn btn-sm btn-outline-light">Zote</a>
        </div>
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead><tr><th>Mtumiaji</th><th>Kichwa</th><th>Aina</th><th>Hali</th><th>Tarehe</th><th></th></tr></thead>
            <tbody>
              <?php
              $cls = ['pending'=>'badge-pending','approved'=>'badge-approved','rejected'=>'badge-rejected','sent'=>'badge-sent'];
              $lbl = ['pending'=>'Inasubiri','approved'=>'Imeidhinishwa','rejected'=>'Imekataliwa','sent'=>'Imetumwa'];
              foreach($recent_cards as $c): ?>
              <tr>
                <td class="small"><?= sanitize($c['full_name']) ?></td>
                <td><?= sanitize($c['title']) ?></td>
                <td><?= categoryIcon($c['category']) ?> <small><?= categoryLabel($c['category']) ?></small></td>
                <td><span class="badge <?= $cls[$c['status']] ?>"><?= $lbl[$c['status']] ?></span></td>
                <td><small><?= date('d M Y', strtotime($c['created_at'])) ?></small></td>
                <td><a href="review-card.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="fas fa-eye"></i></a></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include '../includes/footer.php'; ?>
