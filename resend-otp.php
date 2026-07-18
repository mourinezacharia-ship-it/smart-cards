<?php
require_once 'includes/config.php';

if (isLoggedIn()) {
    redirect(isAdmin() ? SITE_URL . '/admin/dashboard.php' : SITE_URL . '/dashboard.php');
}

$user_id = $_SESSION['otp_user_id'] ?? 0;
if (!$user_id) {
    redirect(SITE_URL . '/register.php', 'Tafadhali jisajili kwanza.', 'error');
}

$stmt = db()->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    redirect(SITE_URL . '/register.php', 'Mtumiaji hapatikani.', 'error');
}

if ($user['is_verified'] == 1) {
    unset($_SESSION['otp_user_id']);
    redirect(SITE_URL . '/login.php', 'Akaunti tayari imethibitishwa. Tafadhali ingia.', 'success');
}

// Generate new OTP
$otp = generateOTP(6);
$otp_expires = time() + 300; // dakika 5

db()->prepare("UPDATE users SET otp = ?, otp_expires = ? WHERE id = ?")
    ->execute([$otp, $otp_expires, $user_id]);

if (sendOTPEmail($user['email'], $user['full_name'], $otp)) {
    redirect(SITE_URL . '/verify-otp.php', 'Msimbo mpya wa OTP umetumwa kwenye barua pepe yako.', 'success');
} else {
    redirect(SITE_URL . '/verify-otp.php', 'Kuna tatizo la kutuma barua pepe. Jaribu tena.', 'error');
}