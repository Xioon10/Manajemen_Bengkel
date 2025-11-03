<?php
$page_title = 'Admin Dashboard';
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
            
            <!-- Welcome Section -->
            <div class="welcome-section">
                <div class="welcome-content">
                    <h1>Selamat Datang, Administrator!</h1>
                    <p>Kelola website Bengkel Prima Service dengan mudah dari dashboard ini</p>
                    <div class="welcome-time">
                        <i class="fas fa-clock"></i>
                        <span id="currentTime"></span>
                    </div>
                </div>
                <div class="welcome-actions">
                    <a href="../index.php" class="btn-quick-action" target="_blank">
                        <i class="fas fa-external-link-alt"></i>
                        <span>Lihat Website</span>
                    </a>
                </div>
            </div>

            <!-- Statistics Overview -->
            <div class="stats-overview">
                <div class="stats-grid">
                    <div class="stat-card primary">
                        <div class="stat-header">
                            <div class="stat-icon">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <div class="stat-trend up">
                                <i class="fas fa-arrow-up"></i>
                                <span>+15%</span>
                            </div>
                        </div>
                        <div class="stat-content">
                            <h3>Booking Hari Ini</h3>
                            <div class="stat-number">12</div>
                            <p>3 pending, 9 confirmed</p>
                        </div>
                    </div>

                    <div class="stat-card success">
                        <div class="stat-header">
                            <div class="stat-icon">
                                <i class="fas fa-calendar"></i>
                            </div>
                            <div class="stat-trend up">
                                <i class="fas fa-arrow-up"></i>
                                <span>+8%</span>
                            </div>
                        </div>
                        <div class="stat-content">
                            <h3>Total Booking</h3>
                            <div class="stat-number">87</div>
                            <p>Bulan ini</p>
                        </div>
                    </div>

                    <div class="stat-card info">
                        <div class="stat-header">
                            <div class="stat-icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="stat-trend up">
                                <i class="fas fa-arrow-up"></i>
                                <span>+12%</span>
                            </div>
                        </div>
                        <div class="stat-content">
                            <h3>Servis Selesai</h3>
                            <div class="stat-number">65</div>
                            <p>Bulan ini</p>
                        </div>
                    </div>

                    <div class="stat-card warning">
                        <div class="stat-header">
                            <div class="stat-icon">
                                <i class="fas fa-star"></i>
                            </div>
                            <div class="stat-trend stable">
                                <i class="fas fa-minus"></i>
                                <span>4.8</span>
                            </div>
                        </div>
                        <div class="stat-content">
                            <h3>Rating Kepuasan</h3>
                            <div class="stat-number">4.8</div>
                            <p>Dari 5.0</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dashboard Grid -->
            <div class="dashboard-grid">
                
                <!-- Recent Activity -->
                <div class="dashboard-card full-width">
                    <div class="card-header">
                        <h3>Booking Terbaru</h3>
                        <div class="card-actions">
                            <button class="btn-icon"><i class="fas fa-sync-alt"></i></button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="activity-list">
                            <div class="activity-item">
                                <div class="activity-icon booking">
                                    <i class="fas fa-calendar-plus"></i>
                                </div>
                                <div class="activity-content">
                                    <h4>Ahmad Wijaya</h4>
                                    <p>Ganti Oli - Mobil</p>
                                    <span class="activity-time">Besok, 14:00 WIB</span>
                                </div>
                            </div>
                            
                            <div class="activity-item">
                                <div class="activity-icon booking">
                                    <i class="fas fa-calendar-check"></i>
                                </div>
                                <div class="activity-content">
                                    <h4>Siti Nurhaliza</h4>
                                    <p>Tune Up - Motor</p>
                                    <span class="activity-time">Hari ini, 16:00 WIB</span>
                                </div>
                            </div>
                            
                            <div class="activity-item">
                                <div class="activity-icon booking">
                                    <i class="fas fa-wrench"></i>
                                </div>
                                <div class="activity-content">
                                    <h4>Budi Santoso</h4>
                                    <p>Servis Rem - Mobil</p>
                                    <span class="activity-time">Kemarin, Selesai</span>
                                </div>
                            </div>
                            
                            <div class="activity-item">
                                <div class="activity-icon booking">
                                    <i class="fas fa-calendar-alt"></i>
                                </div>
                                <div class="activity-content">
                                    <h4>Rina Dewi</h4>
                                    <p>Kelistrikan - Motor</p>
                                    <span class="activity-time">Lusa, 11:00 WIB</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- System Status -->
                <!-- <div class="dashboard-card full-width">
                    <div class="card-header">
                        <h3>Ringkasan Sistem</h3>
                        <div class="status-indicator online">
                            <span class="status-dot"></span>
                            <span>Sistem Online</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="system-metrics">
                            <div class="metric-item">
                                <div class="metric-label">Total Booking Bulan Ini</div>
                                <div class="metric-value">87 <span class="metric-change positive">+12%</span></div>
                                <div class="metric-bar">
                                    <div class="metric-progress" style="width: 87%"></div>
                                </div>
                            </div>
                            
                            <div class="metric-item">
                                <div class="metric-label">Layanan Terpopuler</div>
                                <div class="metric-value">Ganti Oli <span class="metric-change">45 booking</span></div>
                                <div class="metric-bar">
                                    <div class="metric-progress" style="width: 65%"></div>
                                </div>
                            </div>
                            
                            <div class="metric-item">
                                <div class="metric-label">Rating Kepuasan Pelanggan</div>
                                <div class="metric-value">4.8/5.0 <span class="metric-change positive">+0.2</span></div>
                                <div class="metric-bar">
                                    <div class="metric-progress" style="width: 96%"></div>
                                </div>
                            </div>
                            
                            <div class="metric-item">
                                <div class="metric-label">Waktu Respon Rata-rata</div>
                                <div class="metric-value">< 1 jam <span class="metric-change positive">-15 min</span></div>
                                <div class="metric-bar">
                                    <div class="metric-progress" style="width: 85%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> -->
            </div>

        </div>
    </main>

    <!-- Scripts -->
    <script>
        // Mobile menu toggle functionality - Fixed
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM loaded, initializing mobile menu toggle');
            
            const sidebarToggle = document.getElementById('sidebarToggle');
            const mobileMenu = document.getElementById('mobileMenu');
            
            console.log('Mobile elements found:', {
                toggle: !!sidebarToggle,
                menu: !!mobileMenu
            });
            
            if (sidebarToggle && mobileMenu) {
                sidebarToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    // Only toggle mobile menu on small screens
                    if (window.innerWidth <= 768) {
                        console.log('Mobile menu toggle clicked');
                        mobileMenu.classList.toggle('active');
                        console.log('Mobile menu active:', mobileMenu.classList.contains('active'));
                    }
                });
                
                // Close mobile menu when clicking outside
                document.addEventListener('click', function(e) {
                    if (!e.target.closest('.admin-navbar')) {
                        mobileMenu.classList.remove('active');
                    }
                });
                
                // Close mobile menu when clicking on menu items
                const mobileMenuLinks = mobileMenu.querySelectorAll('a');
                mobileMenuLinks.forEach(link => {
                    link.addEventListener('click', function() {
                        mobileMenu.classList.remove('active');
                    });
                });
            } else {
                console.error('Mobile menu elements not found');
            }
        });
        
        // Enhanced sidebar toggle - Mobile only
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM loaded, initializing mobile-only sidebar toggle');
            
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const body = document.body;
            
            console.log('Elements found:', {
                toggle: !!sidebarToggle,
                sidebar: !!sidebar, 
                overlay: !!overlay
            });
            
            // Only add toggle functionality on mobile
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    // Only allow toggle on mobile screens
                    if (window.innerWidth <= 768) {
                        console.log('Mobile sidebar toggle clicked');
                        body.classList.toggle('sidebar-collapsed');
                        console.log('Sidebar collapsed:', body.classList.contains('sidebar-collapsed'));
                    }
                });
            }
            
            // Close sidebar when clicking overlay (mobile only)
            if (overlay) {
                overlay.addEventListener('click', function() {
                    if (window.innerWidth <= 768) {
                        body.classList.add('sidebar-collapsed');
                    }
                });
            }
            
            // Enhanced window resize handler
            function handleResize() {
                const width = window.innerWidth;
                
                if (width <= 768) {
                    // Mobile: hide sidebar by default, enable toggle
                    body.classList.add('sidebar-collapsed');
                } else {
                    // Tablet/Desktop: always show sidebar, disable toggle
                    body.classList.remove('sidebar-collapsed');
                }
            }
            
            // Initial resize check
            handleResize();
            
            // Listen for resize events with debounce
            let resizeTimeout;
            window.addEventListener('resize', function() {
                clearTimeout(resizeTimeout);
                resizeTimeout = setTimeout(handleResize, 150);
            });
        });
        
        // Real-time clock
        function updateTime() {
            const now = new Date();
            const options = { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            };
            const timeElement = document.getElementById('currentTime');
            if (timeElement) {
                timeElement.textContent = now.toLocaleDateString('id-ID', options);
            }
        }
        
        // Update time immediately and then every minute
        updateTime();
        setInterval(updateTime, 60000);
        
        // Dropdown functionality
        document.addEventListener('DOMContentLoaded', function() {
            const dropdowns = document.querySelectorAll('.dropdown');
            dropdowns.forEach(dropdown => {
                dropdown.addEventListener('click', function(e) {
                    e.stopPropagation();
                    
                    // Close other dropdowns
                    dropdowns.forEach(other => {
                        if (other !== this) {
                            other.classList.remove('active');
                        }
                    });
                    
                    this.classList.toggle('active');
                });
            });
            
            // Close dropdown when clicking outside
            document.addEventListener('click', function() {
                dropdowns.forEach(dropdown => {
                    dropdown.classList.remove('active');
                });
            });
        });
        
        // Animate stats on page load
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(() => {
                const statNumbers = document.querySelectorAll('.stat-number');
                statNumbers.forEach(stat => {
                    const finalNumber = parseInt(stat.textContent);
                    let currentNumber = 0;
                    const increment = finalNumber / 20;
                    
                    const timer = setInterval(() => {
                        currentNumber += increment;
                        if (currentNumber >= finalNumber) {
                            stat.textContent = finalNumber;
                            clearInterval(timer);
                        } else {
                            stat.textContent = Math.floor(currentNumber);
                        }
                    }, 50);
                });
            }, 500);
        });
    </script>

</body>
</html>
