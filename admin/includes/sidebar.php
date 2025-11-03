<?php
// Get current page name
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!-- Sidebar Navigation - Desktop Only -->
<aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <i class="fas fa-wrench"></i>
            <span>Admin Panel</span>
        </div>
    </div>
    
    <nav class="sidebar-menu">
        <ul class="menu-list">
            <li class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                <a href="dashboard.php">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="<?php echo $current_page == 'booking.php' ? 'active' : ''; ?>">
                <a href="booking.php">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Data Booking</span>
                </a>
            </li>
            <li class="<?php echo $current_page == 'profile.php' ? 'active' : ''; ?>">
                <a href="profile.php">
                    <i class="fas fa-user-cog"></i>
                    <span>Profil Admin</span>
                </a>
            </li>
        </ul>
    </nav>

    <!-- Sidebar Footer -->
    <div class="sidebar-footer">
        <div class="footer-info">
            <div class="status-info">
                <span class="status-dot online"></span>
                <span class="status-text">System Online</span>
            </div>
            <div class="admin-info">
                <small>Logged in as <strong>Administrator</strong></small>
            </div>
        </div>
    </div>
</aside>

<!-- Sidebar Overlay for mobile -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>
