<?php
// includes/header.php
$user = isLoggedIn() ? currentUser() : null;
$notif_count = $user ? unreadNotifs($user['id']) : 0;
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? SITE_NAME ?></title>
    
    <link rel="icon" href="assets/img/favacon.png">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Dancing+Script:wght@400;700&family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        /* ===== FONTS ===== */
        .font-playfair { font-family: 'Playfair Display', serif; }
        .font-dancing { font-family: 'Dancing Script', cursive; }
        
        /* ===== BRAND GRADIENT ===== */
        .brand-gradient {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #7c3aed 100%);
        }
        
        /* ===== NAVBAR ===== */
        .navbar-custom {
            background: #ffffff !important; /* NYEUPE KABISA */
            border-bottom: 2px solid #e2e8f0 !important;
            box-shadow: 0 2px 20px rgba(0,0,0,0.04) !important;
            padding: 0.75rem 0 !important;
        }
        .navbar-custom .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-weight: 900;
            font-size: 1.4rem;
            color: #1e3a8a !important;
        }
        .navbar-custom .navbar-brand .brand-icon {
            font-size: 1.6rem;
            margin-right: 0.3rem;
        }
        
        /* ===== NAV LINKS – RANGI NYEUSI DHABI ===== */
        .navbar-custom .nav-link {
            font-weight: 500 !important;
            color: #0f172a !important; /* Nyeusi kabisa */
            padding: 0.5rem 1rem !important;
            border-radius: 50px !important;
            transition: all 0.3s ease !important;
        }
        .navbar-custom .nav-link:hover {
            color: #1e3a8a !important;
            background: rgba(30, 58, 138, 0.08) !important;
        }
        .navbar-custom .nav-link.active {
            color: #1e3a8a !important;
            font-weight: 600 !important;
        }
        .navbar-custom .nav-link i {
            margin-right: 0.3rem;
        }
        
        /* ===== BUTTON ZA INGIA NA JIANDIKISHE – ZINAONEKANA WAZI ===== */
        .btn-login-header {
            border: 2px solid #1e3a8a !important;
            color: #1e3a8a !important;
            background: #ffffff !important; /* NYEUPE */
            border-radius: 50px !important;
            padding: 0.5rem 1.8rem !important;
            font-weight: 600 !important;
            font-size: 0.9rem !important;
            transition: all 0.3s ease !important;
            text-decoration: none !important;
            display: inline-block !important;
        }
        .btn-login-header:hover {
            background: #1e3a8a !important;
            color: #ffffff !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 4px 15px rgba(30, 58, 138, 0.2) !important;
        }
        
        .btn-register-header {
            background: linear-gradient(135deg, #1e3a8a, #7c3aed) !important;
            color: #ffffff !important;
            border: none !important;
            border-radius: 50px !important;
            padding: 0.5rem 1.8rem !important;
            font-weight: 600 !important;
            font-size: 0.9rem !important;
            box-shadow: 0 4px 15px rgba(124, 58, 237, 0.25) !important;
            transition: all 0.3s ease !important;
            text-decoration: none !important;
            display: inline-block !important;
        }
        .btn-register-header:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 8px 25px rgba(124, 58, 237, 0.35) !important;
            color: #ffffff !important;
        }
        
        /* ===== AVATAR ===== */
        .avatar-circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, #1e3a8a, #7c3aed);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #fff;
            font-size: 0.9rem;
        }
        .badge-notif {
            position: absolute;
            top: -4px;
            right: -4px;
            background: #ef4444;
            font-size: 0.6rem;
            padding: 0.2rem 0.5rem;
            border-radius: 50px;
            min-width: 18px;
            text-align: center;
        }
        
        /* ===== DROPDOWN ===== */
        .dropdown-menu {
            border: none !important;
            border-radius: 12px !important;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08) !important;
            padding: 0.5rem 0 !important;
        }
        .dropdown-item {
            padding: 0.6rem 1.2rem !important;
            font-weight: 500 !important;
            transition: all 0.2s !important;
            color: #0f172a !important;
        }
        .dropdown-item:hover {
            background: rgba(30, 58, 138, 0.06) !important;
            color: #1e3a8a !important;
        }
        .dropdown-item i {
            width: 20px;
            text-align: center;
        }
        
        /* ===== RESPONSIVE ===== */
        @media (max-width: 991.98px) {
            .navbar-custom .navbar-collapse {
                padding-top: 1rem !important;
                border-top: 1px solid #e2e8f0 !important;
                margin-top: 0.5rem !important;
            }
            .navbar-custom .nav-link {
                padding: 0.6rem 1rem !important;
            }
            .btn-login-header,
            .btn-register-header {
                width: 100% !important;
                text-align: center !important;
                margin: 0.25rem 0 !important;
            }
        }
    </style>
</head>
<body>

<!-- ================================ -->
<!-- NAVBAR -->
<!-- ================================ -->
<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container">
        <!-- Brand -->
        <a class="navbar-brand" href="<?= SITE_URL ?>">
            <span class="brand-icon">🎴</span> <?= SITE_NAME ?>
        </a>
        
        <!-- Toggler -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <!-- Nav Links -->
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
                
                <!-- ===== LOGGED IN ===== -->
                <?php if ($user): ?>
                    
                    <!-- Admin Links -->
                    <?php if (isAdmin()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= SITE_URL ?>/admin/dashboard.php">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= SITE_URL ?>/admin/cards.php">
                                <i class="fas fa-tasks"></i> Kadi
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= SITE_URL ?>/admin/templates.php">
                                <i class="fas fa-palette"></i> Templates
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= SITE_URL ?>/admin/users.php">
                                <i class="fas fa-users"></i> Watumiaji
                            </a>
                        </li>
                    
                    <!-- User Links -->
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= SITE_URL ?>/user/dashboard.php">
                                <i class="fas fa-home"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= SITE_URL ?>/user/create-card.php">
                                <i class="fas fa-plus-circle"></i> Kadi Mpya
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= SITE_URL ?>/user/my-cards.php">
                                <i class="fas fa-layer-group"></i> Kadi Zangu
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <!-- Notifications -->
                    <li class="nav-item">
                        <a class="nav-link position-relative" href="<?= SITE_URL ?>/notifications.php">
                            <i class="fas fa-bell"></i>
                            <?php if ($notif_count > 0): ?>
                                <span class="badge-notif"><?= $notif_count ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    
                    <!-- Profile Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                            <span class="avatar-circle"><?= strtoupper(substr($user['full_name'], 0, 1)) ?></span>
                            <span class="d-none d-lg-inline fw-bold small text-dark">
                                <?= explode(' ', $user['full_name'])[0] ?>
                            </span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow">
                            <li>
                                <h6 class="dropdown-header fw-bold"><?= sanitize($user['full_name']) ?></h6>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="<?= SITE_URL ?>/profile.php">
                                    <i class="fas fa-user"></i> Profaili
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="<?= SITE_URL ?>/settings.php">
                                    <i class="fas fa-cog"></i> Mipangilio
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="<?= SITE_URL ?>/logout.php">
                                    <i class="fas fa-sign-out-alt"></i> Toka
                                </a>
                            </li>
                        </ul>
                    </li>
                
                <!-- ===== LOGGED OUT – BUTTON ZA INGIA NA JIANDIKISHE ZINAONEKANA WAZI ===== -->
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= SITE_URL ?>/index.php">Nyumbani</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= SITE_URL ?>/templates.php">Templates</a>
                    </li>
                    
                    <!-- BUTTON YA INGIA - NYEUPE, MPAKA BLAU, MAANDISHI BLAU -->
                    <li class="nav-item">
                        <a class="btn-login-header" href="<?= SITE_URL ?>/login.php">
                            <i class="fas fa-sign-in-alt me-1"></i> Ingia
                        </a>
                    </li>
                    
                    <!-- BUTTON YA JIANDIKISHE - GRADIENT BLAU-ZAA -->
                    <li class="nav-item">
                        <a class="btn-register-header" href="<?= SITE_URL ?>/register.php">
                            <i class="fas fa-user-plus me-1"></i> Jiandikishe
                        </a>
                    </li>
                <?php endif; ?>
                
            </ul>
        </div>
    </div>
</nav>

<!-- ================================ -->
<!-- MAIN CONTENT STARTS HERE -->
<!-- ================================ -->
<main class="flex-grow-1">
    <?php if ($flash = flash()): ?>
        <div class="container py-2">
            <?= $flash ?>
        </div>
    <?php endif; ?>