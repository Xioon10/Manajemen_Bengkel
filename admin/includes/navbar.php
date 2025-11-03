<!-- Top Navigation Bar -->
<nav class="admin-navbar">
    <div class="navbar-content">
        <div class="navbar-left">
            <button class="sidebar-toggle" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
            <div class="navbar-brand">
                <i class="fas fa-wrench"></i>
                <span>Prima Service Admin</span>
            </div>
        </div>
        
        <div class="navbar-right">
            <div class="navbar-item">
                <i class="fas fa-bell"></i>
                <span class="notification-badge">3</span>
            </div>
            <div class="navbar-item dropdown">
                <div class="user-avatar">
                    <i class="fas fa-user-circle"></i>
                    <span>Admin</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="dropdown-menu">
                    <a href="profile.php"><i class="fas fa-user"></i> Profil</a>
                    <a href="../index.php"><i class="fas fa-globe"></i> Lihat Website</a>
                    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Mobile Menu - Only visible on mobile -->
    <div class="mobile-menu" id="mobileMenu">
        <ul class="mobile-menu-list">
            <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                <a href="dashboard.php">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'booking.php' ? 'active' : ''; ?>">
                <a href="booking.php">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Data Booking</span>
                </a>
            </li>
            <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>">
                <a href="profile.php">
                    <i class="fas fa-user-cog"></i>
                    <span>Profil Admin</span>
                </a>
            </li>
        </ul>
    </div>
</nav>
