<?php
require_once __DIR__ . '/../includes/config.php';
requireAdmin();

// Create settings table if it doesn't exist
try {
    db()->exec("CREATE TABLE IF NOT EXISTS settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        setting_key VARCHAR(100) NOT NULL UNIQUE,
        setting_value TEXT,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
} catch (PDOException $e) {
    // If table creation fails, show error
    redirect(SITE_URL . '/admin/dashboard.php', 'Hitilafu ya database: ' . $e->getMessage(), 'error');
}

// Insert default settings if table is empty
$check = db()->query("SELECT COUNT(*) FROM settings")->fetchColumn();
if ($check == 0) {
    $defaults = [
        'site_name' => SITE_NAME,
        'site_description' => 'Mfumo wa Kadi Janja',
        'site_email' => 'info@smartcardtz.com',
        'site_phone' => '+255 700 000 000',
        'site_address' => 'Dar es Salaam, Tanzania',
    ];
    $stmt = db()->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)");
    foreach ($defaults as $key => $value) {
        $stmt->execute([$key, $value]);
    }
}

// Handle settings update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $settings = [
        'site_name' => trim($_POST['site_name'] ?? ''),
        'site_description' => trim($_POST['site_description'] ?? ''),
        'site_email' => trim($_POST['site_email'] ?? ''),
        'site_phone' => trim($_POST['site_phone'] ?? ''),
        'site_address' => trim($_POST['site_address'] ?? ''),
    ];

    $errors = [];
    if (empty($settings['site_name'])) $errors[] = 'Jina la tovuti linahitajika';
    if (!empty($settings['site_email']) && !filter_var($settings['site_email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Barua pepe si sahihi';
    }

    if (empty($errors)) {
        foreach ($settings as $key => $value) {
            $stmt = db()->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) 
                ON DUPLICATE KEY UPDATE setting_value = ?");
            $stmt->execute([$key, $value, $value]);
        }
        redirect(SITE_URL . '/admin/settings.php', 'Mipangilio imesasishwa kikamilifu!', 'success');
    } else {
        redirect(SITE_URL . '/admin/settings.php', implode('<br>', $errors), 'error');
    }
}

// Load current settings
$settings = [];
$stmt = db()->query("SELECT setting_key, setting_value FROM settings");
while ($row = $stmt->fetch()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

$page_title = 'Mipangilio — ' . SITE_NAME;
include __DIR__ . '/includes/header.php';
?>
<div class="container-fluid px-0">
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="<?= SITE_URL ?>/admin/dashboard.php" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>Rudi
        </a>
        <h4 style="font-family:'Playfair Display',serif; margin:0;">
            <i class="fas fa-cog me-2"></i>Mipangilio ya Mfumo
        </h4>
    </div>

    <?= flash() ?>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card p-4">
                <form method="POST">
                    <h6 class="fw-bold mb-3"><i class="fas fa-info-circle me-2" style="color:#7c3aed;"></i>Maelezo ya Tovuti</h6>
                    <div class="mb-3">
                        <label class="form-label">Jina la Tovuti *</label>
                        <input type="text" name="site_name" class="form-control" value="<?= htmlspecialchars($settings['site_name'] ?? SITE_NAME) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Maelezo Mafupi</label>
                        <textarea name="site_description" class="form-control" rows="3"><?= htmlspecialchars($settings['site_description'] ?? '') ?></textarea>
                    </div>
                    <hr>
                    <h6 class="fw-bold mb-3"><i class="fas fa-address-card me-2" style="color:#7c3aed;"></i>Mawasiliano</h6>
                    <div class="mb-3">
                        <label class="form-label">Barua Pepe ya Tovuti</label>
                        <input type="email" name="site_email" class="form-control" value="<?= htmlspecialchars($settings['site_email'] ?? '') ?>" placeholder="info@mfano.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nambari ya Simu</label>
                        <input type="tel" name="site_phone" class="form-control" value="<?= htmlspecialchars($settings['site_phone'] ?? '') ?>" placeholder="+255 700 000 000">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Anwani</label>
                        <textarea name="site_address" class="form-control" rows="2"><?= htmlspecialchars($settings['site_address'] ?? '') ?></textarea>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-gold"><i class="fas fa-save me-2"></i>Hifadhi Mipangilio</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card p-4">
                <h6 class="fw-bold mb-3"><i class="fas fa-info-circle me-2" style="color:#7c3aed;"></i>Taarifa za Mfumo</h6>
                <div class="mb-2">
                    <small class="text-muted">Toleo</small>
                    <p class="fw-bold mb-0">1.0.0</p>
                </div>
                <div class="mb-2">
                    <small class="text-muted">PHP Version</small>
                    <p class="fw-bold mb-0"><?= phpversion() ?></p>
                </div>
                <div class="mb-2">
                    <small class="text-muted">Database</small>
                    <p class="fw-bold mb-0">MySQL <?= db()->getAttribute(PDO::ATTR_SERVER_VERSION) ?></p>
                </div>
                <hr>
                <div>
                    <small class="text-muted">Watumiaji Waliosajiliwa</small>
                    <p class="fw-bold mb-0"><?= db()->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn() ?></p>
                </div>
                <div>
                    <small class="text-muted">Jumla ya Kadi</small>
                    <p class="fw-bold mb-0"><?= db()->query("SELECT COUNT(*) FROM cards")->fetchColumn() ?></p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>