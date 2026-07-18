<?php
require_once __DIR__ . '/../includes/config.php';
requireAdmin();

// Handle POST actions (Add, Edit, Delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Add new template
    if ($action === 'add') {
        $name = trim($_POST['name'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $background_color = trim($_POST['background_color'] ?? '#ffffff');
        $accent_color = trim($_POST['accent_color'] ?? '#1e3a8a');
        $font_family = trim($_POST['font_family'] ?? 'Inter');
        $template_html = trim($_POST['template_html'] ?? '');
        $is_active = isset($_POST['is_active']) ? 1 : 0;

        if ($name && $category && $template_html) {
            $stmt = db()->prepare("INSERT INTO card_templates 
                (name, category, background_color, accent_color, font_family, template_html, is_active) 
                VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $category, $background_color, $accent_color, $font_family, $template_html, $is_active]);
            redirect(SITE_URL . '/admin/templates.php', 'Template imeongezwa kikamilifu!', 'success');
        } else {
            redirect(SITE_URL . '/admin/templates.php', 'Tafadhali jaza sehemu zote muhimu (Jina, Aina, HTML)', 'error');
        }
    }

    // Edit template
    if ($action === 'edit') {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $background_color = trim($_POST['background_color'] ?? '#ffffff');
        $accent_color = trim($_POST['accent_color'] ?? '#1e3a8a');
        $font_family = trim($_POST['font_family'] ?? 'Inter');
        $template_html = trim($_POST['template_html'] ?? '');
        $is_active = isset($_POST['is_active']) ? 1 : 0;

        if ($id && $name && $category && $template_html) {
            $stmt = db()->prepare("UPDATE card_templates SET 
                name=?, category=?, background_color=?, accent_color=?, font_family=?, template_html=?, is_active=?
                WHERE id=?");
            $stmt->execute([$name, $category, $background_color, $accent_color, $font_family, $template_html, $is_active, $id]);
            redirect(SITE_URL . '/admin/templates.php', 'Template imesasishwa!', 'success');
        } else {
            redirect(SITE_URL . '/admin/templates.php', 'Tafadhali jaza sehemu zote muhimu', 'error');
        }
    }

    // Delete template
    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        // Check if template is used in any cards
        $check = db()->prepare("SELECT COUNT(*) FROM cards WHERE template_id = ?");
        $check->execute([$id]);
        $used = $check->fetchColumn();
        if ($used > 0) {
            redirect(SITE_URL . '/admin/templates.php', 'Haiwezi kufuta template inayotumika kwenye kadi ('.$used.' kadi)', 'error');
        } else {
            $stmt = db()->prepare("DELETE FROM card_templates WHERE id = ?");
            $stmt->execute([$id]);
            redirect(SITE_URL . '/admin/templates.php', 'Template imefutwa!', 'success');
        }
    }
}

// Toggle active/inactive via GET
if (isset($_GET['toggle'])) {
    $tid = (int)$_GET['toggle'];
    db()->prepare("UPDATE card_templates SET is_active = NOT is_active WHERE id=?")->execute([$tid]);
    redirect(SITE_URL . '/admin/templates.php', 'Hali ya template imebadilishwa', 'success');
}

// Fetch all templates
$templates = db()->query("SELECT *, 
    (SELECT COUNT(*) FROM cards WHERE template_id=card_templates.id) as use_count 
    FROM card_templates ORDER BY category, name")->fetchAll();

$page_title = 'Templates — ' . SITE_NAME;
include __DIR__ . '/includes/header.php';

// Define categories for dropdown
$categories = ['graduation', 'wedding', 'birthday', 'anniversary', 'baby_shower', 'other'];
$category_labels = [
    'graduation' => 'Graduation',
    'wedding' => 'Harusi',
    'birthday' => 'Siku ya Kuzaliwa',
    'anniversary' => 'Anniversary',
    'baby_shower' => 'Baby Shower',
    'other' => 'Nyingine'
];
$category_icons = [
    'graduation' => '🎓',
    'wedding' => '💍',
    'birthday' => '🎂',
    'anniversary' => '💫',
    'baby_shower' => '🍼',
    'other' => '🎴'
];
?>
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="<?= SITE_URL ?>/admin/dashboard.php" class="btn btn-sm btn-outline-secondary me-2">
                <i class="fas fa-arrow-left me-1"></i>Rudi
            </a>
            <h4 style="font-family:'Playfair Display',serif; display:inline-block;">
                <i class="fas fa-palette me-2"></i>Simamia Templates
            </h4>
        </div>
        <button class="btn btn-gold" data-bs-toggle="modal" data-bs-target="#templateModal" onclick="resetForm()">
            <i class="fas fa-plus me-2"></i>Ongeza Template
        </button>
    </div>

    <?= flash() ?>

    <!-- Filter -->
    <div class="d-flex gap-2 mb-4 flex-wrap">
        <button type="button" class="btn btn-sm btn-gold cat-filter" data-cat="all">Zote (<?= count($templates) ?>)</button>
        <?php
        $cats_used = array_unique(array_column($templates, 'category'));
        foreach ($cats_used as $cat):
            $cnt = count(array_filter($templates, function($t) use ($cat) { return $t['category'] === $cat; }));
        ?>
        <button type="button" class="btn btn-sm btn-outline-secondary cat-filter" data-cat="<?= $cat ?>">
            <?= categoryIcon($cat) ?> <?= categoryLabel($cat) ?> (<?= $cnt ?>)
        </button>
        <?php endforeach; ?>
    </div>

    <!-- Templates Grid -->
    <div class="row g-4">
        <?php foreach ($templates as $t): ?>
            <div class="col-md-4 col-lg-3 template-item" data-cat="<?= $t['category'] ?>">
                <div class="card h-100 <?= !$t['is_active'] ? 'opacity-50' : '' ?>">
                    <div class="template-preview" style="background:<?= $t['background_color'] ?>; border-radius:16px 16px 0 0; height:120px; display:flex; align-items:center; justify-content:center;">
                        <span style="font-size:3rem;"><?= categoryIcon($t['category']) ?></span>
                    </div>
                    <div class="card-body p-3">
                        <h6 class="fw-bold mb-1"><?= sanitize($t['name']) ?></h6>
                        <span class="category-badge <?= $t['category'] ?>-badge mb-2 d-inline-block"><?= categoryLabel($t['category']) ?></span>
                        <div class="d-flex gap-2 text-muted small">
                            <span><i class="fas fa-layer-group me-1"></i><?= $t['use_count'] ?> matumizi</span>
                            <span style="color:<?= $t['accent_color'] ?>;">■ <?= $t['accent_color'] ?></span>
                        </div>
                        <div class="mt-2">
                            <span class="badge <?= $t['is_active'] ? 'bg-success' : 'bg-secondary' ?>">
                                <?= $t['is_active'] ? 'Hai' : 'Imezimwa' ?>
                            </span>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent d-flex gap-2">
                        <a href="?toggle=<?= $t['id'] ?>" class="btn btn-sm <?= $t['is_active'] ? 'btn-outline-danger' : 'btn-outline-success' ?> flex-fill">
                            <?= $t['is_active'] ? 'Zima' : 'Washa' ?>
                        </a>
                        <button class="btn btn-sm btn-outline-primary" onclick="editTemplate(<?= htmlspecialchars(json_encode($t)) ?>)">
                            <i class="fas fa-edit"></i>
                        </button>
                        <form method="POST" class="d-inline" onsubmit="return confirm('Una hakika unataka kufuta template hii?')">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $t['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Modal for Add/Edit -->
<div class="modal fade" id="templateModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" id="templateForm">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="id" id="editId" value="">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle"><i class="fas fa-plus me-2"></i>Ongeza Template</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Jina la Template *</label>
                                <input type="text" name="name" id="editName" class="form-control" placeholder="Mfano: Karibu Harusi" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Aina *</label>
                                <select name="category" id="editCategory" class="form-select" required>
                                    <option value="">Chagua Aina</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= $cat ?>"><?= $category_icons[$cat] ?> <?= $category_labels[$cat] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Rangi ya Mandharinyuma</label>
                                <input type="color" name="background_color" id="editBackground" class="form-control form-control-color" value="#ffffff" style="height:44px;">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Rangi ya Kukazia (accent)</label>
                                <input type="color" name="accent_color" id="editAccent" class="form-control form-control-color" value="#1e3a8a" style="height:44px;">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Fonti</label>
                                <select name="font_family" id="editFont" class="form-select">
                                    <option value="Inter">Inter</option>
                                    <option value="Playfair Display">Playfair Display</option>
                                    <option value="Dancing Script">Dancing Script</option>
                                    <option value="Georgia">Georgia</option>
                                    <option value="Times New Roman">Times New Roman</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Imeamilishwa?</label>
                                <div class="form-check">
                                    <input type="checkbox" name="is_active" id="editActive" class="form-check-input" value="1" checked>
                                    <label class="form-check-label" for="editActive">Ndiyo, amilisha</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">HTML ya Template *</label>
                        <textarea name="template_html" id="editHtml" class="form-control" rows="6" placeholder="Andika HTML ya template yako hapa..." required></textarea>
                        <small class="text-muted">Tumia variable {{title}}, {{message}}, {{event_date}}, {{event_time}}, {{venue}}, {{custom_color}} kwenye HTML yako.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Ghairi</button>
                    <button type="submit" class="btn btn-gold" id="submitBtn"><i class="fas fa-save me-2"></i>Hifadhi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Reset form for adding
    function resetForm() {
        document.getElementById('formAction').value = 'add';
        document.getElementById('editId').value = '';
        document.getElementById('modalTitle').innerHTML = '<i class="fas fa-plus me-2"></i>Ongeza Template';
        document.getElementById('submitBtn').innerHTML = '<i class="fas fa-save me-2"></i>Hifadhi';
        document.getElementById('templateForm').reset();
        document.getElementById('editBackground').value = '#ffffff';
        document.getElementById('editAccent').value = '#1e3a8a';
        document.getElementById('editActive').checked = true;
        document.getElementById('editHtml').value = '';
        document.getElementById('editName').value = '';
        document.getElementById('editCategory').value = '';
    }

    // Edit template - fill modal with data
    function editTemplate(data) {
        resetForm();
        document.getElementById('formAction').value = 'edit';
        document.getElementById('editId').value = data.id;
        document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit me-2"></i>Hariri Template';
        document.getElementById('submitBtn').innerHTML = '<i class="fas fa-save me-2"></i>Sasisha';
        document.getElementById('editName').value = data.name;
        document.getElementById('editCategory').value = data.category;
        document.getElementById('editBackground').value = data.background_color || '#ffffff';
        document.getElementById('editAccent').value = data.accent_color || '#1e3a8a';
        document.getElementById('editFont').value = data.font_family || 'Inter';
        document.getElementById('editActive').checked = data.is_active == 1;
        document.getElementById('editHtml').value = data.template_html || '';
        // Show modal
        new bootstrap.Modal(document.getElementById('templateModal')).show();
    }

    // Category filter
    document.querySelectorAll('.cat-filter').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.cat-filter').forEach(b => b.classList.remove('btn-gold'));
            document.querySelectorAll('.cat-filter').forEach(b => b.classList.add('btn-outline-secondary'));
            this.classList.remove('btn-outline-secondary');
            this.classList.add('btn-gold');
            const cat = this.dataset.cat;
            document.querySelectorAll('.template-item').forEach(item => {
                if (cat === 'all' || item.dataset.cat === cat) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>