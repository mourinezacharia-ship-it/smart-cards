<?php
require_once __DIR__ . '/../includes/config.php';
requireLogin();

$user = currentUser();
$uid = $user['id'];
$errors = [];
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    // Validation
    if (empty($full_name)) {
        $errors[] = 'Jina kamili linahitajika';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Barua pepe si sahihi';
    } else {
        // Check if email is taken by another user
        $stmt = db()->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->execute([$email, $uid]);
        if ($stmt->fetch()) {
            $errors[] = 'Barua pepe hii tayari inatumiwa na mtumiaji mwingine';
        }
    }
    if (!empty($password) && strlen($password) < 6) {
        $errors[] = 'Nywila lazima iwe angalau herufi 6';
    }
    if (!empty($password) && $password !== $password_confirm) {
        $errors[] = 'Nywila hazifanani';
    }

    if (empty($errors)) {
        // Update basic info
        $sql = "UPDATE users SET full_name = ?, email = ?, phone = ?";
        $params = [$full_name, $email, $phone];
        if (!empty($password)) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $sql .= ", password = ?";
            $params[] = $hash;
        }
        $sql .= " WHERE id = ?";
        $params[] = $uid;
        $stmt = db()->prepare($sql);
        $stmt->execute($params);

        // Update session name if changed
        $_SESSION['user_name'] = $full_name; // optional, but we can refresh user data

        redirect(SITE_URL . '/user/profile.php', 'Profaili imesasishwa kikamilifu!', 'success');
    }
}

$page_title = 'Profaili Yangu — ' . SITE_NAME;
include __DIR__ . '/includes/header.php';
?>
<div class="container-fluid px-0">
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="<?= SITE_URL ?>/user/dashboard.php" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>Rudi
        </a>
        <h4 style="font-family:'Playfair Display',serif; margin:0;">
            <i class="fas fa-user-cog me-2"></i>Profaili Yangu
        </h4>
    </div>

    <?= flash() ?>

    <?php if ($errors): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Avatar / Profile Picture -->
        <div class="col-md-4">
            <div class="card text-center p-4">
                <div style="width:120px; height:120px; border-radius:50%; background:linear-gradient(135deg,#1e3a8a,#7c3aed); display:flex; align-items:center; justify-content:center; margin:0 auto 1rem; font-size:3rem; color:#fff; font-weight:700; box-shadow:0 8px 25px rgba(124,58,237,0.3);">
                    <?= strtoupper(substr($user['full_name'], 0, 1)) ?>
                </div>
                <h5 class="fw-bold mb-1"><?= sanitize($user['full_name']) ?></h5>
                <p class="text-muted small"><?= sanitize($user['email']) ?></p>
                <span class="badge bg-primary" style="border-radius:50px;"><?= ucfirst($user['role']) ?></span>
                <p class="text-muted small mt-3">
                    <i class="fas fa-calendar-alt me-1"></i> Akaunti imefunguliwa: <?= date('d M Y', strtotime($user['created_at'])) ?>
                </p>
            </div>
        </div>

        <!-- Edit Form -->
        <div class="col-md-8">
            <div class="card p-4">
                <h5 class="fw-bold mb-3"><i class="fas fa-edit me-2" style="color:#7c3aed;"></i>Hariri Maelezo</h5>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Jina Kamili *</label>
                        <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($user['full_name']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Barua Pepe *</label>
                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nambari ya Simu</label>
                        <input type="tel" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" placeholder="+255 700 000 000">
                    </div>
                    <hr>
                    <h6 class="fw-bold mb-3" style="color:#1e3a8a;">Badilisha Nywila (hiari)</h6>
                    <div class="mb-3">
                        <label class="form-label">Nywila Mpya</label>
                        <input type="password" name="password" class="form-control" placeholder="Acha tupu kama hutaki kubadilisha">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Thibitisha Nywila Mpya</label>
                        <input type="password" name="password_confirm" class="form-control" placeholder="Rudia nywila mpya">
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-gold"><i class="fas fa-save me-2"></i>Hifadhi Mabadiliko</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>