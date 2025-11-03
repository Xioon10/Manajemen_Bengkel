<?php
$page_title = 'Profil Admin';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Bengkel Prima Service</title>
    
    <!-- CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="admin-body">
    
    <?php include 'includes/navbar.php'; ?>
    <?php include 'includes/sidebar.php'; ?>

    <!-- Main Content Area -->
    <main class="admin-main">
        <div class="main-container">
            
            <!-- Page Header -->
            <div class="welcome-section">
                <div class="welcome-content">
                    <h1>Profil Administrator</h1>
                    <p>Kelola informasi profil dan pengaturan akun administrator sistem</p>
                    <div class="welcome-time">
                        <i class="fas fa-user-shield"></i>
                        <span>Admin Aktif</span>
                    </div>
                </div>
            </div>

            <!-- Profile Content -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h3>Informasi Profil</h3>
                </div>
                <div class="card-body">
                    <p>Halaman profil admin akan segera tersedia.</p>
                </div>
            </div>

        </div>
    </main>

    <!-- Scripts -->
    <script>
        // Initialize sidebar toggle
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const body = document.body;
            
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    body.classList.toggle('sidebar-collapsed');
                });
            }
            
            if (overlay) {
                overlay.addEventListener('click', function() {
                    body.classList.remove('sidebar-collapsed');
                });
            }
            
            function handleResize() {
                if (window.innerWidth <= 768) {
                    body.classList.add('sidebar-collapsed');
                } else {
                    body.classList.remove('sidebar-collapsed');
                }
            }
            
            handleResize();
            window.addEventListener('resize', handleResize);
        });
        
        // Dropdown functionality
        document.addEventListener('DOMContentLoaded', function() {
            const dropdowns = document.querySelectorAll('.dropdown');
            dropdowns.forEach(dropdown => {
                dropdown.addEventListener('click', function(e) {
                    e.stopPropagation();
                    this.classList.toggle('active');
                });
            });
            
            document.addEventListener('click', function() {
                dropdowns.forEach(dropdown => {
                    dropdown.classList.remove('active');
                });
            });
        });
    </script>

</body>
</html>
