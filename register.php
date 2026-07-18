<?php
require_once 'includes/config.php';
if (isLoggedIn()) redirect(SITE_URL . '/dashboard.php');

$errors = [];
$success = false;
$user_id = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $pass = $_POST['password'] ?? '';
    $pass2 = $_POST['password2'] ?? '';

    if (!$name) $errors[] = 'Jina kamili linahitajika';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Barua pepe si sahihi';
    if (strlen($pass) < 6) $errors[] = 'Nywila lazima iwe angalau herufi 6';
    if ($pass !== $pass2) $errors[] = 'Nywila hazifanani';

    if (!$errors) {
        $stmt = db()->prepare("SELECT id FROM users WHERE email=?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'Barua pepe hii tayari ipo';
        } else {
            $otp = generateOTP(6);
            $otp_expires = time() + 300;
            
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = db()->prepare("INSERT INTO users (full_name, email, phone, password, otp, otp_expires, is_verified) 
                VALUES (?, ?, ?, ?, ?, ?, 0)");
            $stmt->execute([$name, $email, $phone, $hash, $otp, $otp_expires]);
            $user_id = db()->lastInsertId();
            
            if (sendOTPEmail($email, $name, $otp)) {
                $_SESSION['otp_user_id'] = $user_id;
                redirect(SITE_URL . '/verify-otp.php', 'Msimbo wa OTP umetumwa kwenye barua pepe yako.', 'success');
            } else {
                db()->prepare("DELETE FROM users WHERE id = ?")->execute([$user_id]);
                $errors[] = 'Kuna tatizo la kutumia barua pepe. Jaribu tena.';
            }
        }
    }
}

$page_title = 'Jiandikishe - ' . SITE_NAME;
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title><?= $page_title ?></title>
    <link rel="icon" href="assets/img/favacon.png">
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand-blue': '#1e3a8a',
                        'brand-gradient-start': '#0f172a',
                        'brand-gradient-end': '#7c3aed',
                    }
                }
            }
        }
    </script>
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
        .back-arrow:hover { color: #7c3aed; transform: translateX(-3px); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 md:p-0">
    <main class="w-full max-w-6xl bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col md:flex-row min-h-[85vh]">
        <!-- Left panel - picha sawa na login -->
        <section class="hidden md:flex md:w-1/2 gradient-bg p-12 flex-col justify-between relative overflow-hidden">
            <div class="absolute top-10 right-10 opacity-20">
                <div class="grid grid-cols-4 gap-2">
                    <?php for ($i=0; $i<8; $i++): ?>
                        <div class="w-1.5 h-1.5 bg-white rounded-full"></div>
                    <?php endfor; ?>
                </div>
            </div>
            <div class="relative z-10">
                <div class="flex items-center space-x-3 mb-16">
                    <div class="bg-white/20 p-2 rounded-xl backdrop-blur-sm">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-white text-2xl font-bold leading-none">Smart Card</h1>
                        <p class="text-white/80 text-sm">Mfumo wa Usimamizi</p>
                    </div>
                </div>
                <div class="max-w-md">
                    <h2 class="text-white text-4xl lg:text-5xl font-bold mb-6 leading-tight">Tengeneza. Simamia. Chapisha. Zote Sehemu Moja.</h2>
                    <p class="text-white/80 text-lg leading-relaxed">Mfumo wa Usimamizi wa Kadi Janja unakusaidia kutengeneza, kusimamia na kuchapisha kadi za kitaalamu kwa urahisi na ufanisi wa hali ya juu.</p>
                </div>
            </div>
            <div class="relative mt-auto h-64 flex items-center justify-center">
                <img alt="Kadi Janja Mockup" class="w-full object-contain transform -rotate-6 hover:rotate-0 transition-transform duration-500 scale-125 origin-bottom-left" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDYKyTJedUu6O98NnDdcMxRTiarqmG9v6u4abRqtfAGWS09aA16sFrgu6GyzhObobEjGLOES2FCM_QYHmjCCSLRMBRpIjQSccOOSlC7GaK5HLKpfhaabirTwm4MdYnbIaccJw_sKWjQcSw6t3Q_d8057bA7abZx3R0ZFvEe8X9fpNzcQlWUubzh8kguKlTUV-Y4xSPjC1EQKUljRqvjAAfxbc93pP6l48JX4-I4ji1cwaRWakvOL1YQN6Ywrr07LpDpYw" style="mask-image: linear-gradient(to top, rgba(0,0,0,1) 60%, rgba(0,0,0,0) 100%);"/>
            </div>
        </section>

        <!-- Right panel - registration form (compact) -->
        <section class="w-full md:w-1/2 flex items-center justify-center p-6 md:p-10 bg-white relative">
            <a href="index.php" class="back-arrow absolute top-4 left-4 md:top-6 md:left-6 text-sm">
                <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Rudi
            </a>
            <div class="w-full max-w-sm">
                <div class="text-center mb-5">
                    <h2 class="text-2xl font-bold text-gray-900">Fungua Akaunti</h2>
                    <p class="text-gray-500 text-sm">Jiandikishe kwa <?= SITE_NAME ?></p>
                </div>

                <?php if ($errors): ?>
                    <div class="alert-custom alert-danger">
                        <ul class="mb-0 list-disc pl-4 text-sm"><?php foreach($errors as $e) echo "<li>$e</li>"; ?></ul>
                    </div>
                <?php endif; ?>
                <?= flash() ?>

                <form method="POST" class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jina Kamili *</label>
                        <input type="text" name="full_name" required
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-blue focus:border-transparent transition"
                               placeholder="Jina lako kamili"
                               value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>" autofocus>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Barua Pepe *</label>
                        <input type="email" name="email" required
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-blue focus:border-transparent transition"
                               placeholder="wewe@mfano.com"
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nambari ya Simu</label>
                        <input type="tel" name="phone"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-blue focus:border-transparent transition"
                               placeholder="+255 700 000 000"
                               value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nywila *</label>
                        <input type="password" name="password" required
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-blue focus:border-transparent transition"
                               placeholder="Angalau herufi 6">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Thibitisha Nywila *</label>
                        <input type="password" name="password2" required
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-blue focus:border-transparent transition"
                               placeholder="Rudia nywila">
                    </div>
                    <button type="submit"
                            class="w-full py-2.5 px-4 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold rounded-xl shadow-lg transition duration-300">
                        Jiandikishe Sasa
                    </button>
                </form>

                <div class="text-center mt-4 text-sm">
                    <p class="text-gray-600">
                        Una akaunti tayari?
                        <a class="font-semibold text-brand-blue hover:text-indigo-500 underline" href="login.php">Ingia hapa</a>
                    </p>
                </div>
            </div>
        </section>
    </main>
</body>
</html>