<?php
require_once 'includes/config.php';
if (isLoggedIn()) {
    if (isAdmin()) redirect(SITE_URL . '/admin/dashboard.php');
    else redirect(SITE_URL . '/user/dashboard.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    $stmt = db()->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($pass, $user['password'])) {
        if ($user['is_verified'] == 0) {
            $otp = generateOTP(6);
            $otp_expires = time() + 300;
            db()->prepare("UPDATE users SET otp = ?, otp_expires = ? WHERE id = ?")
                ->execute([$otp, $otp_expires, $user['id']]);
            sendOTPEmail($user['email'], $user['full_name'], $otp);
            $_SESSION['otp_user_id'] = $user['id'];
            redirect(SITE_URL . '/verify-otp.php', 'Tafadhali thibitisha akaunti yako kwanza. Msimbo mpya wa OTP umetumwa.', 'error');
        }
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        if ($user['role'] === 'admin') {
            $dest = SITE_URL . '/admin/dashboard.php';
        } else {
            $dest = SITE_URL . '/user/dashboard.php';
        }
        redirect($dest, 'Karibu tena, ' . explode(' ', $user['full_name'])[0] . '!', 'success');
    } else {
        $error = 'Barua pepe au nywila si sahihi';
    }
}
$page_title = 'Ingia - ' . SITE_NAME;
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title><?= $page_title ?></title>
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
    <link rel="icon" href="assets/img/favacon.png">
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
        <!-- Left panel - picha sawa na registration -->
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

        <!-- Right panel - login form -->
        <section class="w-full md:w-1/2 flex items-center justify-center p-6 md:p-10 bg-white relative">
            <a href="index.php" class="back-arrow absolute top-4 left-4 md:top-6 md:left-6 text-sm">
                <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Rudi
            </a>
            <div class="w-full max-w-sm">
                <div class="text-center mb-5">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-50 rounded-full mb-4">
                        <svg class="w-8 h-8 text-brand-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">Karibu Tena!</h2>
                    <p class="text-gray-500 text-sm">Ingia ili kuendelea kwenye akaunti yako</p>
                </div>

                <?php if ($error): ?>
                    <div class="alert-custom alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <?= flash() ?>

                <form method="POST" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1" for="email">Anwani ya Barua Pepe</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
                                </svg>
                            </div>
                            <input type="email" name="email" id="email" required
                                   class="w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-blue focus:border-transparent transition"
                                   placeholder="Weka barua pepe yako"
                                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" autofocus>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1" for="password">Nenosiri</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
                                </svg>
                            </div>
                            <input type="password" name="password" id="password" required
                                   class="w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-brand-blue focus:border-transparent transition"
                                   placeholder="Weka nenosiri lako">
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-sm">
                        <div class="flex items-center">
                            <input type="checkbox" name="remember" id="remember-me"
                                   class="h-4 w-4 text-brand-blue focus:ring-brand-blue border-gray-300 rounded transition">
                            <label class="ml-2 block text-gray-700" for="remember-me">Nikumbuke</label>
                        </div>
                        <a class="font-medium text-brand-blue hover:text-indigo-500" href="forgot-password.php">Umesahau Nenosiri?</a>
                    </div>

                    <button type="submit"
                            class="w-full py-2.5 px-4 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold rounded-xl shadow-lg transition duration-300">
                        Ingia Sasa
                    </button>
                </form>

                <div class="text-center mt-4 text-sm">
                    <p class="text-gray-600">
                        Huna akaunti bado?
                        <a class="font-semibold text-brand-blue hover:text-indigo-500 underline" href="register.php">Jisajili Bure</a>
                    </p>
                </div>
            </div>
        </section>
    </main>
</body>
</html>