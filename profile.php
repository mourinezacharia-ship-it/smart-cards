<?php
require_once 'includes/config.php';
requireLogin();
$user = currentUser();
$errors = []; $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $pass = $_POST['new_password'] ?? '';
    $pass2 = $_POST['confirm_password'] ?? '';

    if (!$name) $errors[] = 'Jina linahitajika';
    if ($pass && strlen($pass) < 6) $errors[] = 'Nywila mpya lazima iwe angalau herufi 6';
    if ($pass && $pass !== $pass2) $errors[] = 'Nywila hazifanani';

    if (!$errors) {
        if ($pass) {
            db()->prepare("UPDATE users SET full_name=?, phone=?, password=? WHERE id=?")->execute([$name,$phone,password_hash($pass,PASSWORD_DEFAULT),$user['id']]);
        } else {
            db()->prepare("UPDATE users SET full_name=?, phone=? WHERE id=?")->execute([$name,$phone,$user['id']]);
        }
        redirect(SITE_URL.'/profile.php', 'Profaili imesasishwa!', 'success');
    }
}

$page_title = 'Profaili — ' . SITE_NAME;
include 'includes/header.php';
?>
<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-md-7 col-lg-5">
      <h4 style="font-family:'Playfair Display',serif;" class="mb-4">Profaili Yangu</h4>
      <?= flash() ?>
      <?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach($errors as $e) echo "<li>$e</li>"; ?></ul></div><?php endif; ?>
      <div class="card p-4">
        <div class="text-center mb-4">
          <div style="width:80px;height:80px;background:var(--accent);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:2rem;font-weight:700;color:var(--primary);margin:0 auto;">
            <?= strtoupper(substr($user['full_name'],0,1)) ?>
          </div>
          <div class="mt-2 fw-bold"><?= sanitize($user['full_name']) ?></div>
          <div class="text-muted small"><?= sanitize($user['email']) ?></div>
          <span class="badge bg-secondary mt-1"><?= $user['role'] === 'admin' ? 'Admin' : 'Mtumiaji' ?></span>
        </div>
        <form method="POST">
          <div class="mb-3">
            <label class="form-label">Jina Kamili *</label>
            <input type="text" name="full_name" class="form-control" value="<?= sanitize($user['full_name']) ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Barua Pepe</label>
            <input type="email" class="form-control" value="<?= sanitize($user['email']) ?>" disabled>
          </div>
          <div class="mb-3">
            <label class="form-label">Nambari ya Simu</label>
            <input type="tel" name="phone" class="form-control" value="<?= sanitize($user['phone'] ?? '') ?>">
          </div>
          <hr>
          <p class="small text-muted">Acha wazi kama hutabadilisha nywila</p>
          <div class="mb-3">
            <label class="form-label">Nywila Mpya</label>
            <input type="password" name="new_password" class="form-control" placeholder="Nywila mpya">
          </div>
          <div class="mb-4">
            <label class="form-label">Thibitisha Nywila</label>
            <input type="password" name="confirm_password" class="form-control" placeholder="Rudia nywila">
          </div>
          <button type="submit" class="btn btn-gold w-100">Hifadhi Mabadiliko</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
