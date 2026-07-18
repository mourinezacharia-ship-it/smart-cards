<?php
require_once __DIR__ . '/includes/config.php';

// If already logged in
if (isLoggedIn()) {
    redirect(isAdmin() ? SITE_URL . '/admin/dashboard.php' : SITE_URL . '/dashboard.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    
    if (empty($email)) {
        $error = 'Tafadhali ingiza barua pepe yako';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Barua pepe si sahihi';
    } else {
        $stmt = db()->prepare("SELECT id, full_name, email FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if (!$user) {
            $error = 'Barua pepe hii haijasajiliwa katika mfumo wetu';
        } else {
            // Delete old tokens
            db()->prepare("DELETE FROM password_resets WHERE user_id = ?")->execute([$user['id']]);
            
            $token = generateToken();
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            $stmt = db()->prepare("INSERT INTO password_resets (user_id, token, expires_at) VALUES (?, ?, ?)");
            $stmt->execute([$user['id'], $token, $expires]);
            
            $reset_link = SITE_URL . '/reset-password.php?token=' . $token;
            
            $subject = 'Ombi la Kubadilisha Nywila - ' . SITE_NAME;
            $body = "
                <html>
                <head>
                    <style>
                        body { font-family: Arial, sans-serif; }
                        .container { max-width: 600px; margin: 0 auto; padding: 20px; background: #f9fafb; border-radius: 12px; }
                        .header { background: linear-gradient(135deg, #0f172a, #1e3a8a, #7c3aed); color: #fff; padding: 20px; text-align: center; border-radius: 12px 12px 0 0; }
                        .content { padding: 30px; background: #ffffff; border-radius: 0 0 12px 12px; }
                        .btn { display: inline-block; padding: 12px 30px; background: linear-gradient(135deg, #1e3a8a, #7c3aed); color: #fff; text-decoration: none; border-radius: 50px; margin: 20px 0; }
                        .footer { text-align: center; color: #6b7280; font-size: 0.85rem; padding: 20px; }
                        .info { background: #f3f4f6; padding: 15px; border-radius: 8px; font-size: 0.9rem; margin: 15px 0; }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <div class='header'>
                            <h2 style='margin:0;'>🔐 Kubadilisha Nywila</h2>
                        </div>
                        <div class='content'>
                            <h3>Habari, " . sanitize($user['full_name']) . "!</h3>
                            <p>Umepokea barua hii kwa sababu umetuma ombi la kubadilisha nywila yako katika mfumo wa <strong>" . SITE_NAME . "</strong>.</p>
                            <div class='info'>
                                <p><strong>Maelezo ya ombi:</strong></p>
                                <p>• Barua pepe: " . sanitize($user['email']) . "</p>
                                <p>• Tarehe: " . date('d M Y, H:i') . "</p>
                                <p>• Kiungo kitakua halali kwa muda wa saa 1 tu</p>
                            </div>
                            <div style='text-align:center;'>
                                <a href='" . $reset_link . "' class='btn'>Bonyeza Hapa Kubadilisha Nywila</a>
                            </div>
                            <p style='margin-top:20px;'>Kama hukutuma ombi hili, tafadhali puuza barua hii. Hakuna mabadiliko yatakayofanywa kwenye akaunti yako.</p>
                            <p>Ikiwa kiungo hapo juu hakifanyi kazi, nakili na ubandike URL hii kwenye browser yako:</p>
                            <p style='background:#f3f4f6; padding:10px; border-radius:8px; word-break:break-all; font-size:0.85rem;'>" . $reset_link . "</p>
                        </div>
                        <div class='footer'>
                            <p>&copy; " . date('Y') . " " . SITE_NAME . " - Mfumo wa Kadi Janja</p>
                        </div>
                    </div>
                </body>
                </html>
            ";
            
            $altBody = "Habari " . $user['full_name'] . ",\n\n"
                . "Ombi la kubadilisha nywila limesajiliwa. Bonyeza kiungo hiki:\n" . $reset_link . "\n\n"
                . "Kiungo hiki kitakua halali kwa muda wa saa 1 tu.\n\n"
                . "Kama hukutuma ombi hili, puuza barua hii.\n\n"
                . "© " . date('Y') . " " . SITE_NAME;
            
            if (sendEmail($email, $subject, $body, $altBody)) {
                $success = 'Barua ya kubadilisha nywila imetumwa. Tafadhali angalia inbox yako.';
            } else {
                $error = 'Kuna tatizo la kutumia barua pepe. Jaribu tena au wasiliana na msimamizi.';
            }
        }
    }
}

$page_title = 'Sahau Nywila - ' . SITE_NAME;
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
            <div class="text-4xl mb-2">🔐</div>
            <h1 class="text-2xl font-bold text-white">Sahau Nywila</h1>
            <p class="text-white/70 text-sm">Tutakutumia barua pepe ya kubadilisha nywila</p>
        </div>
        <div class="p-6">
            <?php if ($error): ?>
                <div class="alert-custom alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert-custom alert-success"><?= htmlspecialchars($success) ?></div>
                <div class="text-center mt-4">
                    <a href="<?= SITE_URL ?>/login.php" class="text-blue-600 hover:text-blue-800 font-semibold">
                        Rudi kwenye kuingia
                    </a>
                </div>
            <?php else: ?>
                <form method="POST" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Barua Pepe Yako</label>
                        <input type="email" name="email" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-transparent transition"
                               placeholder="wewe@mfano.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                    </div>
                    <button type="submit"
                            class="w-full py-3 px-4 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold rounded-xl shadow-lg transition duration-300 transform hover:-translate-y-0.5">
                        Tuma Barua Pepe
                    </button>
                </form>
                
                <div class="text-center mt-4">
                    <a href="<?= SITE_URL ?>/login.php" class="text-sm text-gray-600 hover:text-blue-600">
                        Rudi kwenye kuingia
                    </a>
                </div>
                <div class="text-center mt-2">
                    <a href="<?= SITE_URL ?>/register.php" class="text-sm text-blue-600 hover:text-blue-800">
                        Huna akaunti? Jisajili
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>