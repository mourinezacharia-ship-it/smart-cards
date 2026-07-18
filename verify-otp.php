<?php
require_once 'includes/config.php';

// If already logged in, redirect to dashboard
if (isLoggedIn()) {
    redirect(isAdmin() ? SITE_URL . '/admin/dashboard.php' : SITE_URL . '/dashboard.php');
}

$user_id = $_SESSION['otp_user_id'] ?? 0;
if (!$user_id) {
    redirect(SITE_URL . '/register.php', 'Tafadhali jisajili kwanza.', 'error');
}

// Get user
$stmt = db()->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
if (!$user) {
    redirect(SITE_URL . '/register.php', 'Mtumiaji hapatikani. Tafadhali jisajili tena.', 'error');
}

// If already verified, just redirect to login
if ($user['is_verified'] == 1) {
    unset($_SESSION['otp_user_id']);
    redirect(SITE_URL . '/login.php', 'Akaunti yako imethibitishwa tayari. Tafadhali ingia.', 'success');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $otp = trim($_POST['otp'] ?? '');
    
    if (empty($otp)) {
        $error = 'Tafadhali ingiza msimbo wa OTP';
    } else {
        // Check if OTP matches
        $stmt = db()->prepare("SELECT * FROM users WHERE id = ? AND otp = ?");
        $stmt->execute([$user_id, $otp]);
        $valid = $stmt->fetch();
        
        if ($valid) {
            // Check if expired
            $now = time();
            if ($valid['otp_expires'] < $now) {
                $error = 'Msimbo wa OTP umekataa muda wake (dakika 5). Tafadhali tumia tena.';
            } else {
                // Mark as verified
                db()->prepare("UPDATE users SET is_verified = 1, otp = NULL, otp_expires = NULL WHERE id = ?")->execute([$user_id]);
                
                // Clear session
                unset($_SESSION['otp_user_id']);
                
                // Redirect to login page
                redirect(SITE_URL . '/login.php', 'Akaunti yako imethibitishwa kikamilifu! Tafadhali ingia.', 'success');
            }
        } else {
            $error = 'Msimbo wa OTP si sahihi. Tafadhali hakiki na ujaribu tena.';
        }
    }
}

$page_title = 'Thibitisha Akaunti - ' . SITE_NAME;
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
     <link rel="icon" href="assets/img/favacon.png">
    <title><?= $page_title ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    <style>
        body { font-family: 'Inter', sans-serif; background: #f3f4f6; }
        .gradient-bg { background: linear-gradient(135deg, #0a2472 0%, #a21caf 100%); }
        .alert-custom { border-radius: 12px; padding: 12px 16px; margin-bottom: 1rem; }
        .alert-danger { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .back-arrow {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #1e3a8a;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s;
        }
        .back-arrow:hover {
            color: #7c3aed;
            transform: translateX(-3px);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl overflow-hidden">
        <div class="gradient-bg p-6 text-center">
            <div class="text-4xl mb-2">✅</div>
            <h1 class="text-2xl font-bold text-white">Thibitisha Akaunti</h1>
            <p class="text-white/70 text-sm">Ingiza msimbo uliopokea kwenye barua pepe yako</p>
        </div>
        <div class="p-6">
            <?php if ($error): ?>
                <div class="alert-custom alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert-custom alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>
            
            <div class="text-center mb-4">
                <p class="text-sm text-gray-600">Msimbo umetumwa kwa:</p>
                <p class="font-semibold text-gray-800"><?= sanitize($user['email']) ?></p>
                <p class="text-xs text-gray-400 mt-1">Msimbo ni halali kwa dakika 5</p>
            </div>
            
            <form method="POST" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Msimbo wa OTP</label>
                    <input type="text" name="otp" required maxlength="6"
                           class="w-full px-4 py-3 text-center text-2xl tracking-widest border border-gray-300 rounded-xl focus:ring-2 focus:ring-brand-blue focus:border-transparent transition"
                           placeholder="000000">
                </div>
                <button type="submit"
                        class="w-full py-3 px-4 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold rounded-xl shadow-lg transition duration-300">
                    Thibitisha Akaunti
                </button>
            </form>
            
            <div class="text-center mt-4 text-sm">
                <a href="<?= SITE_URL ?>/register.php" class="text-brand-blue hover:text-indigo-500">Sajili tena</a>
                <span class="text-gray-300 mx-2">|</span>
                <a href="<?= SITE_URL ?>/resend-otp.php" class="text-brand-blue hover:text-indigo-500">Tuma OTP tena</a>
            </div>
            
            <div class="text-center mt-3">
                <a href="<?= SITE_URL ?>/login.php" class="text-sm text-gray-500 hover:text-gray-700">
                    Rudi kwenye kuingia
                </a>
            </div>
        </div>
    </div>
</body>
</html>