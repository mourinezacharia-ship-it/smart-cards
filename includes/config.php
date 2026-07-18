<?php
// includes/config.php
date_default_timezone_set('Africa/Dar_es_Salaam');

define('DB_HOST', 'localhost');
define('DB_PORT', '3306'); // Badilisha port hapa kama MySQL inatumia port nyingine (mfano: 3305)
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'smart_cards_db');
define('SITE_NAME', 'SmartCard TZ');
define('SITE_URL', 'http://localhost/smart-cards');
define('UPLOAD_DIR', __DIR__ . '/../assets/uploads/');
define('UPLOAD_URL', SITE_URL . '/assets/uploads/');

// SMTP Configuration for PHPMailer
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'husseinali2334@gmail.com');
define('SMTP_PASSWORD', 'zsvefncodsldbmnk');
define('SMTP_FROM_EMAIL', 'husseinali2334@gmail.com');
define('SMTP_FROM_NAME', 'SMART-CARDS TANZANIA');

session_start();

function db() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            // Database connection failed
            die('<div style="padding:20px;background:#fee;color:#c33;font-family:sans-serif;">
                <h3>Database Connection Error</h3>
                <p><strong>Error:</strong> ' . $e->getMessage() . '</p>
                <p><strong>Solution:</strong></p>
                <ul>
                    <li>Hakikisha MySQL/MariaDB imewashwa (XAMPP Control Panel)</li>
                    <li>Hakikisha database "' . DB_NAME . '" inaexist</li>
                    <li>Hakikisha port ' . DB_PORT . ' haijatumika na program nyingine</li>
                    <li>Kama unatumia XAMPP, washa MySQL kutoka XAMPP Control Panel</li>
                </ul>
                <p><small>Host: ' . DB_HOST . ' | User: ' . DB_USER . ' | Database: ' . DB_NAME . '</small></p>
            </div>');
        }
    }
    return $pdo;
}

function isLoggedIn() { return isset($_SESSION['user_id']); }
function isAdmin() { return isset($_SESSION['role']) && $_SESSION['role'] === 'admin'; }
function requireLogin() {
    if (!isLoggedIn()) { header('Location: ' . SITE_URL . '/login.php'); exit; }
}
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) { header('Location: ' . SITE_URL . '/dashboard.php'); exit; }
}
function currentUser() {
    if (!isLoggedIn()) return null;
    $stmt = db()->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}
function redirect($url, $msg = '', $type = 'success') {
    if ($msg) $_SESSION['flash'] = ['msg' => $msg, 'type' => $type];
    header("Location: $url"); exit;
}
function flash() {
    if (isset($_SESSION['flash'])) {
        $f = $_SESSION['flash']; unset($_SESSION['flash']);
        $cls = $f['type'] === 'success' ? 'alert-success' : ($f['type'] === 'error' ? 'alert-danger' : 'alert-warning');
        return "<div class='alert $cls alert-dismissible fade show' role='alert'>{$f['msg']}<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    }
    return '';
}
function sanitize($s) { return htmlspecialchars(trim($s), ENT_QUOTES, 'UTF-8'); }
function unreadNotifs($uid) {
    $s = db()->prepare("SELECT COUNT(*) FROM notifications WHERE user_id=? AND is_read=0");
    $s->execute([$uid]); return $s->fetchColumn();
}
function renderCard($template_html, $card, $template) {
    $vars = [
        '{{title}}' => sanitize($card['title']),
        '{{message}}' => nl2br(sanitize($card['message'])),
        '{{event_date}}' => $card['event_date'] ? date('d F Y', strtotime($card['event_date'])) : '',
        '{{event_time}}' => $card['event_time'] ? date('g:i A', strtotime($card['event_time'])) : '',
        '{{venue}}' => sanitize($card['venue'] ?? ''),
        '{{bg_color}}' => $card['custom_color'] ?? $template['background_color'],
        '{{accent}}' => $template['accent_color'],
        '{{font}}' => $card['custom_font'] ?? $template['font_family'],
    ];
    return str_replace(array_keys($vars), array_values($vars), $template_html);
}
function categoryLabel($cat) {
    $labels = ['graduation'=>'Graduation','wedding'=>'Wedding','birthday'=>'Birthday',
               'anniversary'=>'Anniversary','baby_shower'=>'Baby Shower','funeral'=>'Funeral','other'=>'Other'];
    return $labels[$cat] ?? ucfirst($cat);
}
function categoryIcon($cat) {
    $icons = ['graduation'=>'🎓','wedding'=>'💍','birthday'=>'🎂',
              'anniversary'=>'💫','baby_shower'=>'🍼','funeral'=>'🕊️','other'=>'🎴'];
    return $icons[$cat] ?? '🎴';
}

// ========== PASSWORD RESET FUNCTIONS ==========

function generateToken($length = 64) {
    return bin2hex(random_bytes($length));
}

function sendEmail($to, $subject, $htmlBody, $altBody = '') {
    require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
    require_once __DIR__ . '/PHPMailer/src/SMTP.php';
    require_once __DIR__ . '/PHPMailer/src/Exception.php';
    
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    
    try {
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = SMTP_PORT;
        
        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        $mail->addAddress($to);
        $mail->addReplyTo(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $htmlBody;
        $mail->AltBody = $altBody ?: strip_tags($htmlBody);
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Email sending failed: " . $mail->ErrorInfo);
        return false;
    }
}

// ========== OTP FUNCTIONS ==========

function generateOTP($length = 6) {
    return str_pad(random_int(0, pow(10, $length) - 1), $length, '0', STR_PAD_LEFT);
}

function sendOTPEmail($to, $name, $otp) {
    $subject = 'Msimbo wa Uthibitishaji - ' . SITE_NAME;
    $body = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; background: #f9fafb; border-radius: 12px; }
                .header { background: linear-gradient(135deg, #0f172a, #1e3a8a, #7c3aed); color: #fff; padding: 20px; text-align: center; border-radius: 12px 12px 0 0; }
                .content { padding: 30px; background: #ffffff; border-radius: 0 0 12px 12px; }
                .otp-box { background: #f3f4f6; padding: 20px; text-align: center; border-radius: 12px; margin: 20px 0; font-size: 2rem; font-weight: bold; letter-spacing: 8px; color: #1e3a8a; }
                .footer { text-align: center; color: #6b7280; font-size: 0.85rem; padding: 20px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2 style='margin:0;'>✅ Uthibitishaji wa Akaunti</h2>
                </div>
                <div class='content'>
                    <h3>Habari, " . sanitize($name) . "!</h3>
                    <p>Karibu kwenye <strong>" . SITE_NAME . "</strong>. Ili kuanza kutumia akaunti yako, tafadhali thibitisha kwa kuingiza msimbo wa OTP uliopokea.</p>
                    <div class='otp-box'>" . $otp . "</div>
                    <p>Msimbo huu ni halali kwa muda wa dakika 5 tu.</p>
                    <p>Kama hukujisajili, tafadhali puuza barua hii.</p>
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " " . SITE_NAME . " - Mfumo wa Kadi Janja</p>
                </div>
            </div>
        </body>
        </html>
    ";
    $altBody = "Habari " . $name . ",\n\n"
        . "Karibu kwenye " . SITE_NAME . ". Msimbo wako wa uthibitishaji ni: " . $otp . "\n\n"
        . "Msimbo huu ni halali kwa muda wa dakika 5 tu.\n\n"
        . "© " . date('Y') . " " . SITE_NAME;
    
    return sendEmail($to, $subject, $body, $altBody);
}