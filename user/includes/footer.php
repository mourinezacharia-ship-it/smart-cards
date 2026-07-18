    </main>
</div> <!-- /user-wrapper -->

<!-- Bottom Navigation (mobile) -->
<nav class="bottom-nav" id="bottomNav">
    <a href="<?= SITE_URL ?>/user/dashboard.php" class="active"><i class="fas fa-home"></i><span>Nyumbani</span></a>
    <a href="<?= SITE_URL ?>/user/create-card.php"><i class="fas fa-plus-circle"></i><span>Kadi</span></a>
    <a href="<?= SITE_URL ?>/user/my-cards.php"><i class="fas fa-layer-group"></i><span>Kadi Zangu</span></a>
    <a href="<?= SITE_URL ?>/user/notifications.php"><i class="fas fa-bell"></i><span>Arifa</span></a>
    <a href="<?= SITE_URL ?>/user/profile.php"><i class="fas fa-user"></i><span>Profaili</span></a>
</nav>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Toggle sidebar on mobile
    const toggleBtn = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('userSidebar');
    const overlay = document.getElementById('sidebarOverlay');

    function toggleSidebar() {
        sidebar.classList.toggle('open');
        overlay.classList.toggle('show');
    }

    if (toggleBtn) {
        toggleBtn.addEventListener('click', toggleSidebar);
    }
    if (overlay) {
        overlay.addEventListener('click', toggleSidebar);
    }

    // Close sidebar when clicking a link on mobile
    document.querySelectorAll('.user-sidebar .nav-link').forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth <= 768) {
                sidebar.classList.remove('open');
                overlay.classList.remove('show');
            }
        });
    });

    // Highlight active nav item
    const currentPath = window.location.pathname;
    document.querySelectorAll('.bottom-nav a, .user-sidebar .nav-link').forEach(link => {
        const href = link.getAttribute('href');
        if (href && currentPath.endsWith(href)) {
            link.classList.add('active');
        } else {
            link.classList.remove('active');
        }
    });
</script>
</body>
</html>