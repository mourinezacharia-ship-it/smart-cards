<?php
if (!defined('SITE_URL')) require_once __DIR__ . '/../../includes/config.php';
$user = currentUser();
$notif_count = unreadNotifs($user['id']);
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="icon" href="../assets/img/favacon.png">
    <title><?= $page_title ?? 'Dashboard' ?></title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <!-- Custom User Dashboard CSS -->
    <style>
        :root {
            --brand-blue: #1e3a8a;
            --brand-purple: #7c3aed;
            --brand-gradient: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #7c3aed 100%);
            --sidebar-bg: #ffffff;
            --sidebar-width: 260px;
            --top-nav-height: 70px;
            --bottom-nav-height: 60px;
            --font-family: 'Inter', sans-serif;
            --font-size-base: 0.9rem;
            --font-weight-normal: 400;
            --font-weight-medium: 500;
            --font-weight-bold: 600;
            --text-color: #1e293b;
        }
        * { box-sizing: border-box; }
        body {
            font-family: var(--font-family);
            background: #f3f4f6;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            font-size: var(--font-size-base);
            font-weight: var(--font-weight-normal);
            color: var(--text-color);
            line-height: 1.6;
        }
        /* Top Navbar */
        .user-top-nav {
            background: var(--brand-gradient);
            padding: 0.8rem 1rem;
            position: sticky;
            top: 0;
            z-index: 1040;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            height: var(--top-nav-height);
        }
        .user-top-nav .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1.4rem;
            color: #fff !important;
        }
        .user-top-nav .nav-link {
            font-family: var(--font-family);
            font-size: var(--font-size-base);
            font-weight: var(--font-weight-medium);
            color: rgba(255,255,255,0.85) !important;
            padding: 0.4rem 0.8rem;
            border-radius: 50px;
            transition: 0.3s;
        }
        .user-top-nav .nav-link:hover {
            background: rgba(255,255,255,0.15);
            color: #fff !important;
        }
        .avatar-circle {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #fff;
            font-size: 1rem;
        }
        .badge-notif {
            position: absolute;
            top: -4px;
            right: -4px;
            background: #ef4444;
            font-size: 0.6rem;
            padding: 0.2rem 0.5rem;
            border-radius: 50px;
        }
        /* Wrapper - full height */
        .user-wrapper {
            display: flex;
            min-height: calc(100vh - var(--top-nav-height));
            align-items: stretch;
        }
        /* Sidebar (desktop) - full height with consistent font */
        .user-sidebar {
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            height: auto;
            min-height: 100%;
            position: sticky;
            top: var(--top-nav-height);
            overflow-y: auto;
            border-right: 1px solid #e2e8f0;
            padding: 1.5rem 0 2rem 0;
            transition: transform 0.3s ease;
            flex-shrink: 0;
        }
        .user-sidebar .nav-link {
            font-family: var(--font-family);
            font-size: var(--font-size-base);
            font-weight: var(--font-weight-normal); /* Sawa na maandishi ya dashibodi */
            color: var(--text-color); /* Sawa na rangi ya maandishi ya dashibodi */
            padding: 0.7rem 1.5rem;
            border-radius: 0 50px 50px 0;
            margin: 0.2rem 1rem 0.2rem 0;
            transition: 0.2s;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .user-sidebar .nav-link i {
            width: 20px;
            text-align: center;
            font-size: 1rem;
            color: #64748b;
            transition: 0.2s;
        }
        .user-sidebar .nav-link:hover {
            background: #e0e7ff;
            color: #1e3a8a;
        }
        .user-sidebar .nav-link:hover i {
            color: #1e3a8a;
        }
        .user-sidebar .nav-link.active {
            background: var(--brand-gradient);
            color: #fff !important;
            box-shadow: 0 4px 12px rgba(124, 58, 237, 0.3);
            font-weight: var(--font-weight-medium); /* Active inaweza kuwa nzito kidogo */
        }
        .user-sidebar .nav-link.active i {
            color: #fff !important;
        }
        .user-sidebar .nav-link.text-danger {
            color: #dc2626 !important;
        }
        .user-sidebar .nav-link.text-danger i {
            color: #dc2626;
        }
        .user-sidebar .nav-link.text-danger:hover {
            background: #fef2f2;
            color: #b91c1c !important;
        }
        .user-sidebar hr {
            margin: 0.5rem 1.5rem;
            border-color: #e2e8f0;
        }
        /* Sidebar header */
        .user-sidebar .sidebar-header {
            padding: 0 1.5rem 0.8rem 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 0.8rem;
        }
        .user-sidebar .sidebar-header .brand {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--text-color);
        }
        .user-sidebar .sidebar-header .brand i {
            color: var(--brand-blue);
        }
        /* Main content - fills remaining space */
        .user-main {
            flex: 1;
            padding: 1.5rem;
            min-height: 100%;
            background: #f3f4f6;
            font-family: var(--font-family);
            font-size: var(--font-size-base);
            font-weight: var(--font-weight-normal);
            color: var(--text-color);
        }
        .user-main h1, .user-main h2, .user-main h3, .user-main h4, .user-main h5 {
            font-family: 'Playfair Display', serif;
        }
        .user-main .text-muted {
            font-family: var(--font-family);
            font-size: 0.85rem;
            color: #64748b !important;
        }
        /* Bottom Navigation (mobile) - consistent font */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: var(--bottom-nav-height);
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
            display: none;
            align-items: center;
            justify-content: space-around;
            z-index: 1050;
            box-shadow: 0 -4px 12px rgba(0,0,0,0.05);
        }
        .bottom-nav a {
            font-family: var(--font-family);
            font-size: 0.65rem;
            font-weight: var(--font-weight-normal);
            color: #6b7280;
            text-align: center;
            padding: 0.3rem 0.5rem;
            text-decoration: none;
            transition: 0.2s;
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.1rem;
            border-top: 3px solid transparent;
        }
        .bottom-nav a i {
            font-size: 1.2rem;
            color: #6b7280;
            transition: 0.2s;
        }
        .bottom-nav a.active {
            color: #1e3a8a;
            border-top-color: #1e3a8a;
            font-weight: var(--font-weight-medium);
        }
        .bottom-nav a.active i {
            color: #1e3a8a;
        }
        .bottom-nav a:hover {
            color: #1e3a8a;
        }
        .bottom-nav a:hover i {
            color: #1e3a8a;
        }
        /* Toggle sidebar button (mobile) */
        .sidebar-toggle {
            background: transparent;
            border: none;
            color: #fff;
            font-size: 1.5rem;
            padding: 0 0.5rem;
        }
        /* Overlay for mobile sidebar */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.4);
            z-index: 1039;
        }
        .sidebar-overlay.show { display: block; }

        /* Responsive */
        @media (max-width: 768px) {
            .user-wrapper {
                flex-direction: column;
                min-height: calc(100vh - var(--top-nav-height) - var(--bottom-nav-height));
            }
            .user-sidebar {
                position: fixed;
                top: 0;
                left: 0;
                bottom: 0;
                transform: translateX(-100%);
                width: 280px;
                z-index: 1045;
                height: 100vh;
                border-right: none;
                box-shadow: 4px 0 20px rgba(0,0,0,0.1);
                padding-top: 4rem;
                min-height: 100vh;
            }
            .user-sidebar.open { transform: translateX(0); }
            .bottom-nav { display: flex; }
            .user-main {
                padding: 1rem;
                margin-bottom: var(--bottom-nav-height);
                min-height: calc(100vh - var(--top-nav-height) - var(--bottom-nav-height));
            }
            .user-top-nav .navbar-brand { font-size: 1.1rem; }
        }
        @media (min-width: 769px) {
            .sidebar-toggle { display: none; }
            .bottom-nav { display: none !important; }
            .user-main {
                min-height: calc(100vh - var(--top-nav-height));
            }
        }
        /* Stat cards - consistent font */
        .stat-card {
            padding: 1.2rem 1rem;
            border-radius: 1rem;
            position: relative;
            overflow: hidden;
            transition: 0.3s;
            border: 1px solid #e2e8f0;
            background: #fff;
            font-family: var(--font-family);
        }
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 8px 25px rgba(0,0,0,0.05); }
        .stat-card p {
            font-weight: var(--font-weight-medium);
            font-size: 0.85rem;
            margin-bottom: 0.2rem;
        }
        .stat-card h3 {
            font-family: 'Inter', sans-serif;
            font-weight: 700;
            margin-bottom: 0;
            font-size: 1.8rem;
        }
        .stat-card .stat-icon {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            font-size: 2.5rem;
            opacity: 0.15;
        }
        /* Badges - consistent font */
        .badge {
            font-family: var(--font-family);
            font-weight: var(--font-weight-medium);
            font-size: 0.75rem;
            padding: 0.35rem 0.7rem;
        }
        .badge-pending { background: #fff3cd; color: #856404; }
        .badge-approved { background: #d4edda; color: #155724; }
        .badge-rejected { background: #f8d7da; color: #721c24; }
        .badge-sent { background: #cce5ff; color: #004085; }
        .category-badge {
            padding: 0.25rem 0.7rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: var(--font-weight-medium);
            font-family: var(--font-family);
        }
        .graduation-badge { background: #e8eaf6; color: #1a237e; }
        .wedding-badge { background: #fce4ec; color: #880e4f; }
        .birthday-badge { background: #fff3e0; color: #e65100; }
        .anniversary-badge { background: #e0f7fa; color: #006064; }
        .baby_shower-badge { background: #f3e5f5; color: #6a1b9a; }
        .other-badge { background: #eceff1; color: #37474f; }
        /* Cards - consistent font */
        .card {
            border: none;
            border-radius: 1.2rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.04);
            font-family: var(--font-family);
        }
        .card-header {
            background: transparent;
            border-bottom: 1px solid #e2e8f0;
            font-weight: var(--font-weight-bold);
            padding: 1rem 1.25rem;
            font-size: var(--font-size-base);
            font-family: var(--font-family);
        }
        .table th {
            font-weight: var(--font-weight-bold);
            color: #475569;
            font-size: 0.85rem;
        }
        .table td {
            font-size: 0.9rem;
            font-family: var(--font-family);
        }
        /* Buttons - consistent font */
        .btn {
            font-family: var(--font-family);
            font-weight: var(--font-weight-medium);
        }
        .btn-gold {
            background: linear-gradient(135deg, #1e3a8a, #7c3aed);
            color: #fff;
            border: none;
            border-radius: 50px;
            padding: 0.5rem 1.5rem;
            box-shadow: 0 4px 12px rgba(124, 58, 237, 0.3);
            transition: 0.3s;
            font-weight: var(--font-weight-bold);
        }
        .btn-gold:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(124, 58, 237, 0.4);
            color: #fff;
        }
        .btn-outline-secondary {
            font-weight: var(--font-weight-medium);
        }
        /* Form labels - consistent */
        .form-label {
            font-weight: var(--font-weight-medium);
            font-size: 0.85rem;
            color: var(--text-color);
            font-family: var(--font-family);
        }
        .form-control {
            font-family: var(--font-family);
            font-size: var(--font-size-base);
        }
        .form-control::placeholder {
            font-family: var(--font-family);
            font-size: 0.85rem;
            color: #94a3b8;
        }
        /* Step dots - consistent */
        .step-dot {
            font-family: var(--font-family);
            font-weight: var(--font-weight-medium);
            font-size: 0.85rem;
            padding: 0.5rem 1.2rem;
            border-radius: 50px;
            background: #e2e8f0;
            color: #64748b;
            transition: 0.3s;
            cursor: default;
            display: inline-block;
        }
        .step-dot.active {
            background: var(--brand-gradient);
            color: #fff;
            box-shadow: 0 4px 12px rgba(124, 58, 237, 0.3);
        }
        .step-dot.done {
            background: #d4edda;
            color: #155724;
        }
        /* Template cards - consistent */
        .template-card {
            cursor: pointer;
            transition: 0.3s;
            border: 2px solid transparent;
            border-radius: 1rem;
            font-family: var(--font-family);
        }
        .template-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        }
        .template-card.selected {
            border-color: #7c3aed;
            box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.15);
        }
        .template-card .fw-bold {
            font-family: var(--font-family);
            font-weight: var(--font-weight-bold);
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

<!-- Top Navbar -->
<nav class="user-top-nav navbar navbar-expand">
    <div class="container-fluid px-3">
        <div class="d-flex align-items-center">
            <button class="sidebar-toggle me-2" id="sidebarToggle" aria-label="Toggle sidebar">
                <i class="fas fa-bars"></i>
            </button>
            <a class="navbar-brand" href="<?= SITE_URL ?>/user/dashboard.php">
                <i class="fas fa-id-card me-2"></i><?= SITE_NAME ?>
            </a>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="<?= SITE_URL ?>/user/notifications.php" class="nav-link position-relative">
                <i class="fas fa-bell fs-5"></i>
                <?php if ($notif_count > 0): ?>
                    <span class="badge-notif"><?= $notif_count ?></span>
                <?php endif; ?>
            </a>
            <div class="dropdown">
                <a href="#" class="nav-link d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                    <span class="avatar-circle"><?= strtoupper(substr($user['full_name'],0,1)) ?></span>
                    <span class="d-none d-md-inline"><?= explode(' ', $user['full_name'])[0] ?></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow">
                    <li><h6 class="dropdown-header" style="font-family:var(--font-family);"><?= sanitize($user['full_name']) ?></h6></li>
                    <li><a class="dropdown-item" href="<?= SITE_URL ?>/user/profile.php" style="font-family:var(--font-family);"><i class="fas fa-user me-2"></i>Profaili</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="<?= SITE_URL ?>/logout.php" style="font-family:var(--font-family);"><i class="fas fa-sign-out-alt me-2"></i>Toka</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<!-- Overlay for mobile sidebar -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Wrapper: sidebar + main content -->
<div class="user-wrapper">
    <!-- Sidebar -->
    <aside class="user-sidebar" id="userSidebar">
        <div class="sidebar-header">
            <div class="brand"><i class="fas fa-id-card me-2"></i>Menu</div>
        </div>
        <nav class="nav flex-column">
            <a href="<?= SITE_URL ?>/user/dashboard.php" class="nav-link active"><i class="fas fa-home"></i>Dashboard</a>
            <a href="<?= SITE_URL ?>/user/create-card.php" class="nav-link"><i class="fas fa-plus-circle"></i>Tengeneza Kadi</a>
            <a href="<?= SITE_URL ?>/user/my-cards.php" class="nav-link"><i class="fas fa-layer-group"></i>Kadi Zangu</a>
            <a href="<?= SITE_URL ?>/user/guests.php" class="nav-link"><i class="fas fa-users"></i>Wageni</a>
            <a href="<?= SITE_URL ?>/user/notifications.php" class="nav-link"><i class="fas fa-bell"></i>Arifa</a>
            <a href="<?= SITE_URL ?>/user/profile.php" class="nav-link"><i class="fas fa-user-cog"></i>Profaili</a>
            <hr>
            <a href="<?= SITE_URL ?>/logout.php" class="nav-link text-danger"><i class="fas fa-sign-out-alt"></i>Toka</a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="user-main">