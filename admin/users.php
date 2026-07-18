<?php
require_once __DIR__ . '/../includes/config.php';
requireAdmin();

// Handle POST actions (Add, Edit, Delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Add new user
    if ($action === 'add') {
        $full_name = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? 'user';

        $errors = [];
        if (!$full_name) $errors[] = 'Jina kamili linahitajika';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Barua pepe si sahihi';
        if (strlen($password) < 6) $errors[] = 'Nywila lazima iwe angalau herufi 6';

        if (empty($errors)) {
            // Check if email exists
            $check = db()->prepare("SELECT id FROM users WHERE email = ?");
            $check->execute([$email]);
            if ($check->fetch()) {
                redirect(SITE_URL . '/admin/users.php', 'Barua pepe hii tayari ipo', 'error');
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = db()->prepare("INSERT INTO users (full_name, email, phone, password, role) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$full_name, $email, $phone, $hash, $role]);
                redirect(SITE_URL . '/admin/users.php', 'Mtumiaji ameongezwa kikamilifu!', 'success');
            }
        } else {
            $msg = implode('<br>', $errors);
            redirect(SITE_URL . '/admin/users.php', $msg, 'error');
        }
    }

    // Edit user
    if ($action === 'edit') {
        $id = (int)($_POST['id'] ?? 0);
        $full_name = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? 'user';

        $errors = [];
        if (!$full_name) $errors[] = 'Jina kamili linahitajika';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Barua pepe si sahihi';
        if (!empty($password) && strlen($password) < 6) $errors[] = 'Nywila lazima iwe angalau herufi 6';

        if (empty($errors)) {
            // Check if email exists for another user
            $check = db()->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $check->execute([$email, $id]);
            if ($check->fetch()) {
                redirect(SITE_URL . '/admin/users.php', 'Barua pepe hii tayari inatumiwa na mtumiaji mwingine', 'error');
            } else {
                // Don't allow admin to change their own role/delete themselves
                if ($id == $_SESSION['user_id'] && $role !== 'admin') {
                    redirect(SITE_URL . '/admin/users.php', 'Huwezi kubadilisha nafasi yako mwenyewe', 'error');
                }
                $sql = "UPDATE users SET full_name = ?, email = ?, phone = ?, role = ?";
                $params = [$full_name, $email, $phone, $role];
                if (!empty($password)) {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $sql .= ", password = ?";
                    $params[] = $hash;
                }
                $sql .= " WHERE id = ?";
                $params[] = $id;
                $stmt = db()->prepare($sql);
                $stmt->execute($params);
                redirect(SITE_URL . '/admin/users.php', 'Mtumiaji amesasishwa!', 'success');
            }
        } else {
            $msg = implode('<br>', $errors);
            redirect(SITE_URL . '/admin/users.php', $msg, 'error');
        }
    }

    // Delete user
    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        
        // Don't allow admin to delete themselves
        if ($id == $_SESSION['user_id']) {
            redirect(SITE_URL . '/admin/users.php', 'Huwezi kujifuta mwenyewe!', 'error');
        }
        
        // Check if user has cards
        $check = db()->prepare("SELECT COUNT(*) FROM cards WHERE user_id = ?");
        $check->execute([$id]);
        $used = $check->fetchColumn();
        
        if ($used > 0) {
            redirect(SITE_URL . '/admin/users.php', 'Haiwezi kufuta mtumiaji ambaye ana ' . $used . ' kadi', 'error');
        } else {
            $stmt = db()->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$id]);
            redirect(SITE_URL . '/admin/users.php', 'Mtumiaji amefutwa!', 'success');
        }
    }
}

// Fetch all users (except admin? No, show all)
$users = db()->query("SELECT u.*, 
    (SELECT COUNT(*) FROM cards WHERE user_id=u.id) as card_count
    FROM users u ORDER BY u.created_at DESC")->fetchAll();

$page_title = 'Watumiaji — ' . SITE_NAME;
include __DIR__ . '/includes/header.php';

$roles = ['user' => 'Mtumiaji', 'admin' => 'Msimamizi'];
?>
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="<?= SITE_URL ?>/admin/dashboard.php" class="btn btn-sm btn-outline-secondary me-2">
                <i class="fas fa-arrow-left me-1"></i>Rudi
            </a>
            <h4 style="font-family:'Playfair Display',serif; display:inline-block;">
                <i class="fas fa-users me-2"></i>Watumiaji
            </h4>
        </div>
        <button class="btn btn-gold" data-bs-toggle="modal" data-bs-target="#userModal" onclick="resetUserForm()">
            <i class="fas fa-user-plus me-2"></i>Ongeza Mtumiaji
        </button>
    </div>

    <?= flash() ?>

    <!-- Summary -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stat-card" style="background:#e8eaf6;">
                <p style="color:#1a237e; font-weight:600;">Jumla ya Watumiaji</p>
                <h3 style="color:#1a237e;"><?= count($users) ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <?php 
            $admins = array_filter($users, function($u) { return $u['role'] === 'admin'; });
            ?>
            <div class="stat-card" style="background:#f3e5f5;">
                <p style="color:#6a1b9a; font-weight:600;">Wasimamizi</p>
                <h3 style="color:#6a1b9a;"><?= count($admins) ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <?php 
            $regular = array_filter($users, function($u) { return $u['role'] === 'user'; });
            ?>
            <div class="stat-card" style="background:#e0f7fa;">
                <p style="color:#00695c; font-weight:600;">Watumiaji</p>
                <h3 style="color:#00695c;"><?= count($regular) ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <?php 
            $total_cards = array_sum(array_column($users, 'card_count'));
            ?>
            <div class="stat-card" style="background:#fff9c4;">
                <p style="color:#f57f17; font-weight:600;">Jumla ya Kadi</p>
                <h3 style="color:#f57f17;"><?= $total_cards ?></h3>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Jina</th>
                            <th>Barua Pepe</th>
                            <th>Simu</th>
                            <th>Nafasi</th>
                            <th>Kadi</th>
                            <th>Alijiunga</th>
                            <th>Vitendo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$users): ?>
                            <tr><td colspan="8" class="text-center py-4 text-muted">Hakuna watumiaji waliopatikana</td></tr>
                        <?php else: ?>
                            <?php foreach($users as $i => $u): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div style="width:32px;height:32px;background:linear-gradient(135deg,#1e3a8a,#7c3aed);color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:0.8rem;">
                                            <?= strtoupper(substr($u['full_name'], 0, 1)) ?>
                                        </div>
                                        <span class="fw-bold small"><?= sanitize($u['full_name']) ?></span>
                                    </div>
                                </td>
                                <td class="small"><?= sanitize($u['email']) ?></td>
                                <td class="small"><?= sanitize($u['phone'] ?? '—') ?></td>
                                <td>
                                    <span class="badge <?= $u['role'] === 'admin' ? 'bg-danger' : 'bg-primary' ?>">
                                        <?= $u['role'] === 'admin' ? '👑 Admin' : '👤 Mtumiaji' ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="<?= SITE_URL ?>/admin/cards.php?q=<?= urlencode($u['full_name']) ?>" class="text-decoration-none">
                                        <?= $u['card_count'] ?> kadi
                                    </a>
                                </td>
                                <td><small><?= date('d M Y', strtotime($u['created_at'])) ?></small></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" onclick="editUser(<?= htmlspecialchars(json_encode($u)) ?>)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <?php if ($u['id'] != $_SESSION['user_id']): ?>
                                        <form method="POST" class="d-inline" onsubmit="return confirm('Una hakika unataka kumfuta mtumiaji huyu? Kadi zake zote zitaathirika.')">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal for Add/Edit User -->
<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" id="userForm">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="id" id="editUserId" value="">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle"><i class="fas fa-user-plus me-2"></i>Ongeza Mtumiaji</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Jina Kamili *</label>
                        <input type="text" name="full_name" id="editFullName" class="form-control" placeholder="Jina na Ukoo" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Barua Pepe *</label>
                        <input type="email" name="email" id="editEmail" class="form-control" placeholder="wewe@mfano.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nambari ya Simu</label>
                        <input type="tel" name="phone" id="editPhone" class="form-control" placeholder="+255 700 000 000">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nywila <?= isset($_POST['action']) && $_POST['action'] === 'edit' ? '(Acha tupu kama hutaki kubadilisha)' : '*' ?></label>
                        <input type="password" name="password" id="editPassword" class="form-control" placeholder="<?= isset($_POST['action']) && $_POST['action'] === 'edit' ? 'Acha tupu kama hutaki kubadilisha' : 'Angalau herufi 6' ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nafasi</label>
                        <select name="role" id="editRole" class="form-select">
                            <option value="user">👤 Mtumiaji</option>
                            <option value="admin">👑 Msimamizi</option>
                        </select>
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
    function resetUserForm() {
        document.getElementById('formAction').value = 'add';
        document.getElementById('editUserId').value = '';
        document.getElementById('modalTitle').innerHTML = '<i class="fas fa-user-plus me-2"></i>Ongeza Mtumiaji';
        document.getElementById('submitBtn').innerHTML = '<i class="fas fa-save me-2"></i>Hifadhi';
        document.getElementById('userForm').reset();
        document.getElementById('editFullName').value = '';
        document.getElementById('editEmail').value = '';
        document.getElementById('editPhone').value = '';
        document.getElementById('editPassword').value = '';
        document.getElementById('editRole').value = 'user';
        document.getElementById('editPassword').placeholder = 'Angalau herufi 6';
    }

    // Edit user - fill modal with data
    function editUser(data) {
        resetUserForm();
        document.getElementById('formAction').value = 'edit';
        document.getElementById('editUserId').value = data.id;
        document.getElementById('modalTitle').innerHTML = '<i class="fas fa-user-edit me-2"></i>Hariri Mtumiaji';
        document.getElementById('submitBtn').innerHTML = '<i class="fas fa-save me-2"></i>Sasisha';
        document.getElementById('editFullName').value = data.full_name;
        document.getElementById('editEmail').value = data.email;
        document.getElementById('editPhone').value = data.phone || '';
        document.getElementById('editRole').value = data.role;
        document.getElementById('editPassword').placeholder = 'Acha tupu kama hutaki kubadilisha';
        document.getElementById('editPassword').value = '';
        // Show modal
        new bootstrap.Modal(document.getElementById('userModal')).show();
    }
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>