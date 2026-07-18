<?php
require_once __DIR__ . '/../includes/config.php';
requireLogin();

$action = $_GET['action'] ?? '';
$guest_id = (int)($_GET['guest_id'] ?? 0);
$card_id = (int)($_GET['card_id'] ?? 0);

if (!$card_id && !$guest_id) {
    redirect(SITE_URL . '/user/my-cards.php', 'Tafadhali chagua kadi au mgeni', 'error');
}

// Verify card belongs to user
$card_stmt = db()->prepare("SELECT c.*, t.name as tpl_name FROM cards c 
    JOIN card_templates t ON c.template_id = t.id 
    WHERE c.id = ? AND c.user_id = ? AND c.status = 'approved'");
$card_stmt->execute([$card_id, $_SESSION['user_id']]);
$card = $card_stmt->fetch();

if (!$card) {
    redirect(SITE_URL . '/user/my-cards.php', 'Kadi haipatikani au haijaidhinishwa', 'error');
}

// Get guest(s)
if ($action === 'single' && $guest_id > 0) {
    $stmt = db()->prepare("SELECT * FROM guests WHERE id = ? AND card_id = ?");
    $stmt->execute([$guest_id, $card_id]);
    $guests = [$stmt->fetch()];
    if (!$guests[0]) {
        redirect(SITE_URL . '/user/guests.php?card_id=' . $card_id, 'Mgeni hapatikani', 'error');
    }
} else {
    // Send to all guests
    $stmt = db()->prepare("SELECT * FROM guests WHERE card_id = ?");
    $stmt->execute([$card_id]);
    $guests = $stmt->fetchAll();
}

// Generate card link (URL to view card)
$card_link = SITE_URL . '/user/view-card.php?id=' . $card_id;

// Redirect to WhatsApp for each guest
$sent = 0;
foreach ($guests as $guest) {
    if (!$guest || empty($guest['phone'])) continue;
    
    // Format phone number - remove any non-digit characters
    $phone = preg_replace('/[^0-9]/', '', $guest['phone']);
    
    // Remove leading 0 or 255 if present, then add +255
    if (substr($phone, 0, 1) === '0') {
        $phone = substr($phone, 1);
    }
    if (substr($phone, 0, 3) === '255') {
        $phone = substr($phone, 3);
    }
    $phone = '+255' . $phone;
    
    // Create personalized message
    $message = "Habari " . $guest['name'] . ",\n\n";
    $message .= "Tunakualika kwenye " . $card['title'] . "!\n\n";
    $message .= "Tafadhali bonyeza kiungo hiki kuona kadi yako:\n";
    $message .= $card_link . "\n\n";
    $message .= "Asante!";
    
    // Encode message for URL
    $encoded_message = urlencode($message);
    
    // Redirect to WhatsApp
    $whatsapp_url = "https://wa.me/{$phone}?text={$encoded_message}";
    
    // Store that we sent to this guest
    db()->prepare("UPDATE guests SET sent_at = NOW() WHERE id = ?")->execute([$guest['id']]);
    $sent++;
}

// If sending to all, redirect back with success message
if ($action === 'all') {
    redirect(SITE_URL . '/user/guests.php?card_id=' . $card_id, "Ujumbe umetumwa kwa {$sent} wageni kupitia WhatsApp!", 'success');
} else {
    // For single, redirect to WhatsApp
    header("Location: " . $whatsapp_url);
    exit;
}
?>