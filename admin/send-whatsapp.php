<?php
require_once __DIR__ . '/../includes/config.php';
requireAdmin();

$action = $_GET['action'] ?? '';
$guest_id = (int)($_GET['guest_id'] ?? 0);
$card_id = (int)($_GET['card_id'] ?? 0);

if (!$card_id && !$guest_id) {
    redirect(SITE_URL . '/admin/cards.php', 'Tafadhali chagua kadi au mgeni', 'error');
}

// Verify card exists
$card_stmt = db()->prepare("SELECT c.*, t.name as tpl_name, u.full_name as user_name 
    FROM cards c 
    JOIN card_templates t ON c.template_id = t.id 
    JOIN users u ON c.user_id = u.id
    WHERE c.id = ? AND c.status = 'approved'");
$card_stmt->execute([$card_id]);
$card = $card_stmt->fetch();

if (!$card) {
    redirect(SITE_URL . '/admin/cards.php', 'Kadi haipatikani au haijaidhinishwa', 'error');
}

// Get guest(s)
if ($action === 'single' && $guest_id > 0) {
    $stmt = db()->prepare("SELECT * FROM guests WHERE id = ? AND card_id = ?");
    $stmt->execute([$guest_id, $card_id]);
    $guests = [$stmt->fetch()];
    if (!$guests[0]) {
        redirect(SITE_URL . '/admin/guests.php?card_id=' . $card_id, 'Mgeni hapatikani', 'error');
    }
} else {
    // Send to all guests
    $stmt = db()->prepare("SELECT * FROM guests WHERE card_id = ?");
    $stmt->execute([$card_id]);
    $guests = $stmt->fetchAll();
}

// Generate card link
$card_link = SITE_URL . '/user/view-card.php?id=' . $card_id;

$sent = 0;
foreach ($guests as $guest) {
    if (!$guest || empty($guest['phone'])) continue;
    
    // Format phone number
    $phone = preg_replace('/[^0-9]/', '', $guest['phone']);
    if (substr($phone, 0, 1) === '0') {
        $phone = substr($phone, 1);
    }
    if (substr($phone, 0, 3) === '255') {
        $phone = substr($phone, 3);
    }
    $phone = '+255' . $phone;
    
    // Create message
    $message = "Habari " . $guest['name'] . ",\n\n";
    $message .= "Tunakualika kwenye " . $card['title'] . "!\n\n";
    $message .= "Tafadhali bonyeza kiungo hiki kuona kadi yako:\n";
    $message .= $card_link . "\n\n";
    $message .= "Asante!";
    
    $encoded_message = urlencode($message);
    $whatsapp_url = "https://wa.me/{$phone}?text={$encoded_message}";
    
    db()->prepare("UPDATE guests SET sent_at = NOW() WHERE id = ?")->execute([$guest['id']]);
    $sent++;
}

if ($action === 'all') {
    redirect(SITE_URL . '/admin/guests.php?card_id=' . $card_id, "Ujumbe umetumwa kwa {$sent} wageni kupitia WhatsApp!", 'success');
} else {
    header("Location: " . $whatsapp_url);
    exit;
}
?>