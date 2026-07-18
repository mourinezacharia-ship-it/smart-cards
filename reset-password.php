<?php
require_once __DIR__ . '/includes/config.php';

// If already logged in, redirect
if (isLoggedIn()) {
    redirect(isAdmin() ? SITE_URL . '/admin/dashboard.php' : SITE_URL . '/dashboard.php');
}

$token = $_GET['token'] ?? '';
$error = '';
$success = '';

// Validate token
if (empty($token)) {
    redirect(SITE_URL . '/forgot-password.php', 'Kiungo batili. Tafadhali omba tena.', 'error');
}

// First, check if token exists
$stmt = db()->prepare("SELECT * FROM password_resets WHERE token = ?");
$stmt->execute([$token]);
$reset = $stmt->fetch();

if (!$reset) {
    // Token not found
    redirect(SITE_URL . '/forgot-password.php', 'Kiungo batili. Tafadhali omba tena.', 'error');
}

// Now check if token is expired
$now = new DateTime();
$expires = new DateTime($reset['expires_at']);
if ($now > $expires) {
    redirect(SITE_URL . '/forgot-password.php', 'Kiungo kimekataa muda wake. Tafadhali omba tena.', 'error');
}

// Check if token has been used (if column exists)
if (isset($reset['is_used']) && $reset['is_used'] == 1) {
    redirect(SITE_URL . '/forgot-password.php', 'Kiungo hiki tayari kimetumika. Tafadhali omba tena.', 'error');
}

$user_id = $reset['user_id'];
$stmt = db()->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    redirect(SITE_URL . '/forgot-password.php', 'Mtumiaji hapatikani. Tafadhali omba tena.', 'error');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    
    if (strlen($password) < 6) {
        $error = 'Nywila lazima iwe angalau herufi 6';
    } elseif ($password !== $password_confirm) {
        $error = 'Nywila hazifanani';
    } else {
        // Update password
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = db()->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->execute([$hash, $user_id]);
        
        // Mark token as used (only if column exists)
        try {
            $stmt = db()->prepare("UPDATE password_resets SET is_used = 1 WHERE id = ?");
            $stmt->execute([$reset['id']]);
        } catch (PDOException $e) {
            // Column might not exist, ignore
        }
        
        // Send notification
        $stmt = db()->prepare("INSERT INTO notifications (user_id, title, message) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, 'Nywila Imebadilishwa 🔐', 'Nywila yako imebadilishwa kikamilifu. Ikiwa hukufanya hivi, tafadhali wasiliana na msimamizi.']);
        
        redirect(SITE_URL . '/login.php', 'Nywila imebadilishwa kikamilifu! Tafadhali ingia.', 'success');
    }
}

$page_title = 'Weka Nywila Mpya - ' . SITE_NAME;
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" href="assets/img/favacon.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f3f4f6; }
        .gradient-bg { background: linear-gradient(135deg, #0a2472 0%, #a21caf 100%); }
        .alert-custom { border-radius: 12px; padding: 12px 16px; margin-bottom: 1rem; }
        .alert-danger { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl overflow-hidden">
        <div class="gradient-bg p-6 text-center">
            <div class="text-4xl mb-2">🔑</div>
            <h1 class="text-2xl font-bold text-white">Weka Nywila Mpya</h1>
            <p class="text-white/70 text-sm">Ingiza nywila yako mpya</p>
        </div>
        <div class="p-6">
            <?php if ($error): ?>
                <div class="alert-custom alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <div class="mb-4 text-sm text-gray-600">
                <p><strong>Mtumiaji:</strong> <?= sanitize($user['full_name']) ?></p>
                <p><strong>Barua Pepe:</strong> <?= sanitize($user['email']) ?></p>
                <p class="text-xs text-gray-400 mt-1">Kiungo hiki kitakua halali kwa muda uliobakia</p>
            </div>
            
            <form method="POST" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nywila Mpya *</label>
                    <input type="password" name="password" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-transparent transition"
                           placeholder="Angalau herufi 6">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Thibitisha Nywila *</label>
                    <input type="password" name="password_confirm" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-transparent transition"
                           placeholder="Rudia nywila">
                </div>
                <button type="submit"
                        class="w-full py-3 px-4 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold rounded-xl shadow-lg transition duration-300 transform hover:-translate-y-0.5">
                    Badilisha Nywila
                </button>
            </form>
            
            <div class="text-center mt-4">
                <a href="<?= SITE_URL ?>/login.php" class="text-sm text-gray-600 hover:text-blue-600">
                    <i class="fas fa-arrow-left me-1"></i> Rudi kwenye kuingia
                </a>
            </div>
        </div>
    </div>
</body>
</html>