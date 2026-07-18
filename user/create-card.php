<?php
require_once __DIR__ . '/../includes/config.php';
requireLogin();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tid = (int)($_POST['template_id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $event_date = $_POST['event_date'] ?? null;
    $event_time = $_POST['event_time'] ?? null;
    $venue = trim($_POST['venue'] ?? '');
    $custom_color = $_POST['custom_color'] ?? null;
    $extra = trim($_POST['extra_details'] ?? '');
    $guests_data = $_POST['guests'] ?? [];

    if (!$tid || !$title || !$message) {
        redirect(SITE_URL . '/user/create-card.php', 'Tafadhali jaza sehemu zote zinazohitajika', 'error');
    }

    // Save card
    $stmt = db()->prepare("INSERT INTO cards (user_id,template_id,title,message,event_date,event_time,venue,custom_color,extra_details)
        VALUES (?,?,?,?,?,?,?,?,?)");
    $stmt->execute([$_SESSION['user_id'], $tid, $title, $message,
        $event_date ?: null, $event_time ?: null, $venue, $custom_color ?: null, $extra]);
    $card_id = db()->lastInsertId();

    // Save guests
    $gstmt = db()->prepare("INSERT INTO guests (card_id,name,email,phone) VALUES (?,?,?,?)");
    foreach ($guests_data as $g) {
        $gname = trim($g['name'] ?? '');
        $gemail = trim($g['email'] ?? '');
        if ($gname && filter_var($gemail, FILTER_VALIDATE_EMAIL)) {
            $gstmt->execute([$card_id, $gname, $gemail, trim($g['phone'] ?? '')]);
        }
    }

    // Notify admin
    $admins = db()->query("SELECT id FROM users WHERE role='admin'")->fetchAll();
    $anstmt = db()->prepare("INSERT INTO notifications (user_id,title,message) VALUES (?,?,?)");
    foreach ($admins as $adm) {
        $anstmt->execute([$adm['id'], 'Kadi Mpya Inasubiri', "Mtumiaji ametuma kadi '$title' kwa idhini."]);
    }

    redirect(SITE_URL . '/user/my-cards.php', 'Kadi yako imetumwa kwa idhini ya admin!', 'success');
}

// Get templates
$templates = db()->query("SELECT * FROM card_templates WHERE is_active=1 ORDER BY category, name")->fetchAll();
$cats = [];
foreach ($templates as $t) $cats[$t['category']][] = $t;

$page_title = 'Tengeneza Kadi — ' . SITE_NAME;
include __DIR__ . '/includes/header.php';
?>

<div class="container-fluid px-0">
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="<?= SITE_URL ?>/user/dashboard.php" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left"></i></a>
        <h4 class="mb-0" style="font-family:'Playfair Display',serif;">Tengeneza Kadi Mpya</h4>
    </div>

    <!-- Steps nav -->
    <div class="steps-nav mb-4 d-flex flex-wrap gap-2">
        <div class="step-dot active" id="step1-dot">1 · Chagua Template</div>
        <div class="step-dot" id="step2-dot">2 · Andika Kadi</div>
        <div class="step-dot" id="step3-dot">3 · Ongeza Wageni</div>
        <div class="step-dot" id="step4-dot">4 · Thibitisha & Tuma</div>
    </div>

    <form method="POST" id="cardForm">
        <input type="hidden" name="template_id" id="template_id" value="" required>

        <!-- Step 1: Choose Template -->
        <div class="step-section" id="step1">
            <div class="mb-3">
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary cat-filter active" data-cat="all">Zote</button>
                    <?php foreach (array_keys($cats) as $cat): ?>
                        <button type="button" class="btn btn-sm btn-outline-secondary cat-filter" data-cat="<?= $cat ?>">
                            <?= categoryIcon($cat) ?> <?= categoryLabel($cat) ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="row g-3">
                <?php foreach ($templates as $t): ?>
                    <div class="col-6 col-md-4 col-lg-3 template-item" data-cat="<?= $t['category'] ?>">
                        <div class="card template-card p-2 h-100"
                             data-id="<?= $t['id'] ?>"
                             data-html="<?= urlencode($t['template_html']) ?>"
                             data-bg="<?= $t['background_color'] ?>"
                             data-accent="<?= $t['accent_color'] ?>"
                             data-font="<?= htmlspecialchars($t['font_family']) ?>"
                             data-name="<?= sanitize($t['name']) ?>">
                            <div class="template-preview" style="background:<?= $t['background_color'] ?>; min-height:80px; display:flex; align-items:center; justify-content:center; border-radius:8px;">
                                <span style="font-size:2rem;"><?= categoryIcon($t['category']) ?></span>
                            </div>
                            <div class="p-2 text-center">
                                <div class="fw-bold small mb-1"><?= sanitize($t['name']) ?></div>
                                <span class="category-badge <?= $t['category'] ?>-badge"><?= categoryLabel($t['category']) ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="text-end mt-3">
                <button type="button" class="btn btn-gold" onclick="nextStep(2)">Endelea <i class="fas fa-arrow-right ms-2"></i></button>
            </div>
        </div>

        <!-- Step 2: Write Card -->
        <div class="step-section d-none" id="step2">
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="card p-4">
                        <h6 class="fw-bold mb-3"><i class="fas fa-edit me-2 text-accent"></i>Maelezo ya Kadi</h6>
                        <div class="mb-3">
                            <label class="form-label">Kichwa cha Kadi *</label>
                            <input type="text" name="title" id="title" class="form-control" placeholder="mf: Karibu Sherehe ya Harusi ya Ali na Fatuma" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Ujumbe *</label>
                            <textarea name="message" id="message" class="form-control" rows="5" placeholder="Andika ujumbe wako wa moyoni hapa..." required></textarea>
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label">Tarehe ya Tukio</label>
                                <input type="date" name="event_date" id="event_date" class="form-control">
                            </div>
                            <div class="col-6">
                                <label class="form-label">Wakati</label>
                                <input type="time" name="event_time" id="event_time" class="form-control">
                            </div>
                        </div>
                        <div class="mb-3 mt-2">
                            <label class="form-label">Mahali pa Tukio</label>
                            <input type="text" name="venue" id="venue" class="form-control" placeholder="mf: Hoteli ya Arusha, Chumba cha Dhahabu">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Rangi ya Mandhari (hiari)</label>
                            <input type="color" name="custom_color" id="custom_color" class="form-control form-control-color" style="height:44px;" value="#1e3a8a">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Maelezo Mengine</label>
                            <textarea name="extra_details" id="extra_details" class="form-control" rows="2" placeholder="Dress code, parking, nk..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card p-3 h-100">
                        <h6 class="fw-bold mb-3"><i class="fas fa-eye me-2 text-accent"></i>Hakiki Kadi</h6>
                        <div id="card-preview" class="card-preview-box" style="min-height:200px; border:1px dashed #dee2e6; border-radius:12px; padding:1.5rem; background:#f8f9fa; transition: all 0.3s ease;">
                            <p class="text-muted text-center small">Chagua template kwanza 👈</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-between mt-3">
                <button type="button" class="btn btn-outline-secondary" onclick="nextStep(1)"><i class="fas fa-arrow-left me-2"></i>Rudi</button>
                <button type="button" class="btn btn-gold" onclick="nextStep(3)">Endelea <i class="fas fa-arrow-right ms-2"></i></button>
            </div>
        </div>

        <!-- Step 3: Add Guests -->
        <div class="step-section d-none" id="step3">
            <div class="card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0"><i class="fas fa-users me-2 text-accent"></i>Ongeza Waalikwa</h6>
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="addGuestBtn">
                        <i class="fas fa-plus me-1"></i>Ongeza Mwingine
                    </button>
                </div>
                <p class="text-muted small mb-3">Waalikwa watapata kadi yako moja kwa moja kwenye akaunti zao</p>
                <div id="guestsContainer">
                    <div class="row g-2 mb-2 guest-row-wrap">
                        <div class="col-md-4"><input class="form-control" name="guests[0][name]" placeholder="Jina la Mwalikajiwa" required></div>
                        <div class="col-md-4"><input class="form-control" type="email" name="guests[0][email]" placeholder="Barua pepe" required></div>
                        <div class="col-md-4"><input class="form-control" name="guests[0][phone]" placeholder="Nambari ya simu (hiari)"></div>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-between mt-3">
                <button type="button" class="btn btn-outline-secondary" onclick="nextStep(2)"><i class="fas fa-arrow-left me-2"></i>Rudi</button>
                <button type="button" class="btn btn-gold" onclick="nextStep(4)">Thibitisha <i class="fas fa-arrow-right ms-2"></i></button>
            </div>
        </div>

        <!-- Step 4: Confirm -->
        <div class="step-section d-none" id="step4">
            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="card p-4">
                        <h6 class="fw-bold mb-3"><i class="fas fa-check-double me-2 text-accent"></i>Thibitisha Maelezo</h6>
                        <table class="table table-sm">
                            <tr><th width="35%">Template</th><td id="confirm-tpl">—</td></tr>
                            <tr><th>Kichwa</th><td id="confirm-title">—</td></tr>
                            <tr><th>Tarehe</th><td id="confirm-date">—</td></tr>
                            <tr><th>Mahali</th><td id="confirm-venue">—</td></tr>
                            <tr><th>Waalikwa</th><td id="confirm-guests">—</td></tr>
                        </table>
                        <div class="alert" style="background:#fff3cd; color:#856404; border-radius:10px;">
                            <i class="fas fa-info-circle me-2"></i>
                            Kadi yako itapitiwa na admin kabla ya kutumwa kwa wageni. Kawaida inachukua masaa 1-24.
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="card p-3">
                        <h6 class="fw-bold mb-3">Hakiki ya Mwisho</h6>
                        <div id="card-preview-final" class="card-preview-box" style="font-size:0.8rem; min-height:150px; border:1px dashed #dee2e6; border-radius:12px; padding:1rem;"></div>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-between mt-3">
                <button type="button" class="btn btn-outline-secondary" onclick="nextStep(3)"><i class="fas fa-arrow-left me-2"></i>Rudi</button>
                <button type="submit" class="btn btn-gold px-5"><i class="fas fa-paper-plane me-2"></i>Tuma kwa Idhini</button>
            </div>
        </div>

    </form>
</div>

<script>
    let currentStep = 1;
    let selectedTemplateData = null;

    // ============ STEP 1: Template Selection ============
    document.querySelectorAll('.template-card').forEach(card => {
        card.addEventListener('click', function() {
            document.querySelectorAll('.template-card').forEach(c => c.classList.remove('selected'));
            this.classList.add('selected');
            document.getElementById('template_id').value = this.dataset.id;
            
            // Store template data for preview
            selectedTemplateData = {
                id: this.dataset.id,
                name: this.dataset.name,
                bg: this.dataset.bg || '#ffffff',
                accent: this.dataset.accent || '#1e3a8a',
                font: this.dataset.font || 'Inter',
                html: this.dataset.html || ''
            };
            
            // Update preview in step 2
            updatePreview();
            
            // Auto move to step 2 after selection
            if (document.getElementById('template_id').value) {
                nextStep(2);
            }
        });
    });

    // ============ STEP 2: Live Preview ============
    function updatePreview() {
        const preview = document.getElementById('card-preview');
        if (!selectedTemplateData) {
            preview.innerHTML = `<p class="text-muted text-center small">Chagua template kwanza 👈</p>`;
            return;
        }

        const title = document.getElementById('title').value || 'Kichwa cha Kadi';
        const message = document.getElementById('message').value || 'Ujumbe wako hapa...';
        const event_date = document.getElementById('event_date').value || 'Tarehe haijachaguliwa';
        const event_time = document.getElementById('event_time').value || '';
        const venue = document.getElementById('venue').value || 'Mahali haijatajwa';
        const custom_color = document.getElementById('custom_color').value || selectedTemplateData.accent;
        const extra = document.getElementById('extra_details').value || '';

        const bg = selectedTemplateData.bg;
        const accent = custom_color || selectedTemplateData.accent;
        const font = selectedTemplateData.font || 'Inter';

        // Simple preview HTML
        let previewHTML = `
            <div style="background:${bg}; padding:1.5rem; border-radius:12px; font-family:${font}; color:#1e293b;">
                <h5 style="color:${accent}; font-weight:700; margin-bottom:0.5rem;">${title}</h5>
                <p style="font-size:0.95rem; margin-bottom:0.5rem; white-space:pre-wrap;">${message}</p>
                <hr style="border-color:${accent}30;">
                <div style="font-size:0.85rem;">
                    <p class="mb-1"><strong>Tarehe:</strong> ${event_date} ${event_time ? ' - ' + event_time : ''}</p>
                    <p class="mb-1"><strong>Mahali:</strong> ${venue}</p>
                    ${extra ? `<p class="mb-1"><strong>Maelezo Mengine:</strong> ${extra}</p>` : ''}
                </div>
                <div style="margin-top:0.75rem; font-size:0.75rem; color:#94a3b8; border-top:1px dashed ${accent}30; padding-top:0.5rem;">
                    Template: ${selectedTemplateData.name}
                </div>
            </div>
        `;

        preview.innerHTML = previewHTML;
        preview.style.background = '#ffffff';
        preview.style.border = '1px solid #e2e8f0';
        preview.style.borderRadius = '12px';
        preview.style.padding = '0';
        preview.style.overflow = 'hidden';
    }

    // Live preview event listeners
    document.addEventListener('DOMContentLoaded', function() {
        const inputs = ['title', 'message', 'event_date', 'event_time', 'venue', 'custom_color', 'extra_details'];
        inputs.forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                el.addEventListener('input', updatePreview);
                el.addEventListener('change', updatePreview);
            }
        });
    });

    // ============ STEP NAVIGATION ============
    function nextStep(n) {
        if (n === 2 && !document.getElementById('template_id').value) {
            alert('Tafadhali chagua template kwanza');
            return;
        }
        if (n === 3 && (!document.getElementById('title').value || !document.getElementById('message').value)) {
            alert('Tafadhali jaza kichwa na ujumbe');
            return;
        }
        document.querySelectorAll('.step-section').forEach(s => s.classList.add('d-none'));
        document.getElementById('step' + n).classList.remove('d-none');
        document.querySelectorAll('.step-dot').forEach((d, i) => {
            d.className = 'step-dot';
            if (i + 1 < n) d.classList.add('done');
            else if (i + 1 === n) d.classList.add('active');
        });
        currentStep = n;
        if (n === 4) populateConfirm();
        if (n === 2) updatePreview();
    }

    function populateConfirm() {
        const sel = document.querySelector('.template-card.selected');
        document.getElementById('confirm-tpl').textContent = sel ? sel.dataset.name : '—';
        document.getElementById('confirm-title').textContent = document.getElementById('title').value || '—';
        document.getElementById('confirm-date').textContent = document.getElementById('event_date').value || '—';
        document.getElementById('confirm-venue').textContent = document.getElementById('venue').value || '—';
        const gCnt = document.querySelectorAll('#guestsContainer .guest-row-wrap').length;
        document.getElementById('confirm-guests').textContent = gCnt + ' mwalikajiwa';
        // Copy preview to final
        const previewContent = document.getElementById('card-preview').innerHTML;
        document.getElementById('card-preview-final').innerHTML = previewContent;
        document.getElementById('card-preview-final').style.background = '#ffffff';
        document.getElementById('card-preview-final').style.border = '1px solid #e2e8f0';
        document.getElementById('card-preview-final').style.borderRadius = '12px';
        document.getElementById('card-preview-final').style.padding = '0';
        document.getElementById('card-preview-final').style.overflow = 'hidden';
    }

    // ============ Category Filter ============
    document.querySelectorAll('.cat-filter').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.cat-filter').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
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

    // ============ Add Guest ============
    let guestIndex = 1;
    document.getElementById('addGuestBtn').addEventListener('click', function() {
        const container = document.getElementById('guestsContainer');
        const row = document.createElement('div');
        row.className = 'row g-2 mb-2 guest-row-wrap';
        row.innerHTML = `
            <div class="col-md-4"><input class="form-control" name="guests[${guestIndex}][name]" placeholder="Jina la Mwalikajiwa" required></div>
            <div class="col-md-4"><input class="form-control" type="email" name="guests[${guestIndex}][email]" placeholder="Barua pepe" required></div>
            <div class="col-md-4 d-flex gap-2">
                <input class="form-control" name="guests[${guestIndex}][phone]" placeholder="Nambari ya simu (hiari)">
                <button type="button" class="btn btn-sm btn-outline-danger remove-guest"><i class="fas fa-times"></i></button>
            </div>
        `;
        container.appendChild(row);
        guestIndex++;
        row.querySelector('.remove-guest').addEventListener('click', function() {
            if (container.querySelectorAll('.guest-row-wrap').length > 1) {
                row.remove();
            } else {
                alert('Lazima kuwe na angalau mwalikajiwa mmoja');
            }
        });
    });

    // ============ Initial Load ============
    document.addEventListener('DOMContentLoaded', function() {
        nextStep(1);
        // Auto-set today's date
        const today = new Date().toISOString().split('T')[0];
        const dateInput = document.getElementById('event_date');
        if (dateInput && !dateInput.value) {
            dateInput.value = today;
        }
    });
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>