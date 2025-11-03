<?php
$page_title = 'Data Booking';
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
                    <h1>Data Booking Servis</h1>
                    <p>Kelola semua pemesanan servis dari pelanggan dengan mudah dan efisien</p>
                    <div class="welcome-time">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Total: 48 Booking</span>
                    </div>
                </div>
            </div>

            <!-- Stats Summary -->
            <div class="booking-stats">
                <div class="stat-item">
                    <div class="stat-icon pending">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-number">8</div>
                        <div class="stat-label">Menunggu</div>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon confirmed">
                        <i class="fas fa-check"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-number">15</div>
                        <div class="stat-label">Dikonfirmasi</div>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon completed">
                        <i class="fas fa-check-double"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-number">23</div>
                        <div class="stat-label">Selesai</div>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon cancelled">
                        <i class="fas fa-times"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-number">2</div>
                        <div class="stat-label">Dibatalkan</div>
                    </div>
                </div>
            </div>

            <!-- Filter and Search -->
            <div class="table-controls">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchInput" placeholder="Cari nama, layanan, atau tanggal...">
                </div>
                <div class="filter-controls">
                    <select id="statusFilter">
                        <option value="">Semua Status</option>
                        <option value="menunggu">Menunggu</option>
                        <option value="dikonfirmasi">Dikonfirmasi</option>
                        <option value="selesai">Selesai</option>
                        <option value="dibatalkan">Dibatalkan</option>
                    </select>
                    <select id="layananFilter">
                        <option value="">Semua Layanan</option>
                        <option value="ganti-oli">Ganti Oli</option>
                        <option value="tune-up">Tune Up</option>
                        <option value="servis-rem">Servis Rem</option>
                        <option value="kelistrikan">Kelistrikan</option>
                        <option value="servis-ac">Servis AC</option>
                    </select>
                </div>
            </div>

            <!-- Booking Table -->
            <div class="table-container">
                <div class="table-wrapper">
                    <table class="booking-table" id="bookingTable">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Nama Pelanggan</th>
                                <th>Kontak</th>
                                <th>Jenis Kendaraan</th>
                                <th>Layanan</th>
                                <th>Tanggal & Jam</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr data-status="menunggu" data-layanan="ganti-oli">
                                <td>#001</td>
                                <td>
                                    <div class="customer-info">
                                        <div class="customer-name">Ahmad Wijaya</div>
                                        <div class="customer-email">ahmad.wijaya@email.com</div>
                                    </div>
                                </td>
                                <td>0812-3456-7890</td>
                                <td><span class="vehicle-type">Mobil</span></td>
                                <td><span class="service-type">Ganti Oli</span></td>
                                <td>
                                    <div class="datetime-info">
                                        <div class="date">25 Des 2024</div>
                                        <div class="time">14:00 WIB</div>
                                    </div>
                                </td>
                                <td>
                                    <select class="status-select" onchange="updateStatus(this, '#001')">
                                        <option value="menunggu" selected>Menunggu</option>
                                        <option value="dikonfirmasi">Dikonfirmasi</option>
                                        <option value="selesai">Selesai</option>
                                        <option value="dibatalkan">Dibatalkan</option>
                                    </select>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-action view" onclick="viewBooking('#001')" title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn-action edit" onclick="editBooking('#001')" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn-action delete" onclick="deleteBooking('#001')" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr data-status="dikonfirmasi" data-layanan="tune-up">
                                <td>#002</td>
                                <td>
                                    <div class="customer-info">
                                        <div class="customer-name">Siti Nurhaliza</div>
                                        <div class="customer-email">siti.nur@gmail.com</div>
                                    </div>
                                </td>
                                <td>0821-9876-5432</td>
                                <td><span class="vehicle-type">Motor</span></td>
                                <td><span class="service-type">Tune Up</span></td>
                                <td>
                                    <div class="datetime-info">
                                        <div class="date">25 Des 2024</div>
                                        <div class="time">16:00 WIB</div>
                                    </div>
                                </td>
                                <td>
                                    <select class="status-select" onchange="updateStatus(this, '#002')">
                                        <option value="menunggu">Menunggu</option>
                                        <option value="dikonfirmasi" selected>Dikonfirmasi</option>
                                        <option value="selesai">Selesai</option>
                                        <option value="dibatalkan">Dibatalkan</option>
                                    </select>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-action view" onclick="viewBooking('#002')" title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn-action edit" onclick="editBooking('#002')" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn-action delete" onclick="deleteBooking('#002')" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr data-status="selesai" data-layanan="servis-rem">
                                <td>#003</td>
                                <td>
                                    <div class="customer-info">
                                        <div class="customer-name">Budi Santoso</div>
                                        <div class="customer-email">budi.santoso@yahoo.com</div>
                                    </div>
                                </td>
                                <td>0856-1234-5678</td>
                                <td><span class="vehicle-type">Mobil</span></td>
                                <td><span class="service-type">Servis Rem</span></td>
                                <td>
                                    <div class="datetime-info">
                                        <div class="date">24 Des 2024</div>
                                        <div class="time">09:00 WIB</div>
                                    </div>
                                </td>
                                <td>
                                    <select class="status-select" onchange="updateStatus(this, '#003')">
                                        <option value="menunggu">Menunggu</option>
                                        <option value="dikonfirmasi">Dikonfirmasi</option>
                                        <option value="selesai" selected>Selesai</option>
                                        <option value="dibatalkan">Dibatalkan</option>
                                    </select>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-action view" onclick="viewBooking('#003')" title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn-action edit" onclick="editBooking('#003')" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn-action delete" onclick="deleteBooking('#003')" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr data-status="menunggu" data-layanan="kelistrikan">
                                <td>#004</td>
                                <td>
                                    <div class="customer-info">
                                        <div class="customer-name">Rina Dewi</div>
                                        <div class="customer-email">rina.dewi@outlook.com</div>
                                    </div>
                                </td>
                                <td>0877-8899-0011</td>
                                <td><span class="vehicle-type">Motor</span></td>
                                <td><span class="service-type">Kelistrikan</span></td>
                                <td>
                                    <div class="datetime-info">
                                        <div class="date">26 Des 2024</div>
                                        <div class="time">11:00 WIB</div>
                                    </div>
                                </td>
                                <td>
                                    <select class="status-select" onchange="updateStatus(this, '#004')">
                                        <option value="menunggu" selected>Menunggu</option>
                                        <option value="dikonfirmasi">Dikonfirmasi</option>
                                        <option value="selesai">Selesai</option>
                                        <option value="dibatalkan">Dibatalkan</option>
                                    </select>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-action view" onclick="viewBooking('#004')" title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn-action edit" onclick="editBooking('#004')" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn-action delete" onclick="deleteBooking('#004')" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr data-status="dikonfirmasi" data-layanan="servis-ac">
                                <td>#005</td>
                                <td>
                                    <div class="customer-info">
                                        <div class="customer-name">Joko Prasetyo</div>
                                        <div class="customer-email">joko.prasetyo@gmail.com</div>
                                    </div>
                                </td>
                                <td>0813-5555-4444</td>
                                <td><span class="vehicle-type">Mobil</span></td>
                                <td><span class="service-type">Servis AC</span></td>
                                <td>
                                    <div class="datetime-info">
                                        <div class="date">26 Des 2024</div>
                                        <div class="time">15:00 WIB</div>
                                    </div>
                                </td>
                                <td>
                                    <select class="status-select" onchange="updateStatus(this, '#005')">
                                        <option value="menunggu">Menunggu</option>
                                        <option value="dikonfirmasi" selected>Dikonfirmasi</option>
                                        <option value="selesai">Selesai</option>
                                        <option value="dibatalkan">Dibatalkan</option>
                                    </select>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-action view" onclick="viewBooking('#005')" title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn-action edit" onclick="editBooking('#005')" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn-action delete" onclick="deleteBooking('#005')" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <div class="pagination-container">
                <div class="pagination-info">
                    Menampilkan 1-5 dari 12 data
                </div>
                <div class="pagination">
                    <button class="page-btn" disabled>
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button class="page-btn active">1</button>
                    <button class="page-btn">2</button>
                    <button class="page-btn">3</button>
                    <button class="page-btn">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>

        </div>
    </main>

    <!-- Scripts -->
    <script>
        // Mobile menu toggle functionality - Fixed
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Booking page: DOM loaded, initializing mobile menu toggle');
            
            const sidebarToggle = document.getElementById('sidebarToggle');
            const mobileMenu = document.getElementById('mobileMenu');
            
            if (sidebarToggle && mobileMenu) {
                sidebarToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    // Only toggle mobile menu on small screens
                    if (window.innerWidth <= 768) {
                        console.log('Booking page: Mobile menu toggle clicked');
                        mobileMenu.classList.toggle('active');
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
            }
        });
        
        // Enhanced sidebar toggle for booking page - Mobile only
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Booking page: DOM loaded, initializing mobile-only sidebar toggle');
            
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const body = document.body;
            
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    // Only allow toggle on mobile screens
                    if (window.innerWidth <= 768) {
                        console.log('Booking page: Mobile sidebar toggle clicked');
                        body.classList.toggle('sidebar-collapsed');
                        console.log('Booking page: Sidebar collapsed:', body.classList.contains('sidebar-collapsed'));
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
                    // Mobile: hide sidebar by default
                    body.classList.add('sidebar-collapsed');
                } else {
                    // Tablet/Desktop: always show sidebar
                    body.classList.remove('sidebar-collapsed');
                }
            }
            
            handleResize();
            
            let resizeTimeout;
            window.addEventListener('resize', function() {
                clearTimeout(resizeTimeout);
                resizeTimeout = setTimeout(handleResize, 150);
            });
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

        // Update status function
        function updateStatus(selectElement, bookingId) {
            const newStatus = selectElement.value;
            const row = selectElement.closest('tr');
            
            // Update row data attribute
            row.setAttribute('data-status', newStatus);
            
            // Update status select styling
            selectElement.className = 'status-select status-' + newStatus;
            
            // Show notification
            showNotification(`Status booking ${bookingId} berhasil diubah ke "${getStatusText(newStatus)}"`);
        }

        function getStatusText(status) {
            const statusMap = {
                'menunggu': 'Menunggu',
                'dikonfirmasi': 'Dikonfirmasi', 
                'selesai': 'Selesai',
                'dibatalkan': 'Dibatalkan'
            };
            return statusMap[status] || status;
        }

        // Action functions
        function viewBooking(id) {
            alert(`Melihat detail booking ${id}`);
        }

        function editBooking(id) {
            alert(`Edit booking ${id}`);
        }

        function deleteBooking(id) {
            if (confirm(`Apakah Anda yakin ingin menghapus booking ${id}?`)) {
                const row = document.querySelector(`tr:has(td:first-child:contains("${id}"))`);
                if (row) {
                    row.remove();
                    showNotification(`Booking ${id} berhasil dihapus`, 'error');
                }
            }
        }

        function refreshData() {
            showNotification('Data berhasil direfresh');
        }

        function exportData() {
            showNotification('Data berhasil diexport');
        }

        // Search and filter functionality
        document.getElementById('searchInput').addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('#bookingTable tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        document.getElementById('statusFilter').addEventListener('change', function() {
            const filterValue = this.value;
            const rows = document.querySelectorAll('#bookingTable tbody tr');
            
            rows.forEach(row => {
                const status = row.getAttribute('data-status');
                if (!filterValue || status === filterValue) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        document.getElementById('layananFilter').addEventListener('change', function() {
            const filterValue = this.value;
            const rows = document.querySelectorAll('#bookingTable tbody tr');
            
            rows.forEach(row => {
                const layanan = row.getAttribute('data-layanan');
                if (!filterValue || layanan === filterValue) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Notification function
        function showNotification(message, type = 'success') {
            const notification = document.createElement('div');
            notification.className = `notification notification-${type}`;
            notification.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check' : 'exclamation'}-circle"></i>
                <span>${message}</span>
            `;
            
            notification.style.cssText = `
                position: fixed;
                top: 90px;
                right: 20px;
                background: ${type === 'success' ? '#10b981' : '#ef4444'};
                color: white;
                padding: 1rem 1.5rem;
                border-radius: 8px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                z-index: 9999;
                opacity: 0;
                transform: translateX(100%);
                transition: all 0.3s ease;
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.opacity = '1';
                notification.style.transform = 'translateX(0)';
            }, 100);
            
            setTimeout(() => {
                notification.style.opacity = '0';
                notification.style.transform = 'translateX(100%)';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }

        // Initialize status select styling
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.status-select').forEach(select => {
                const status = select.value;
                select.className = 'status-select status-' + status;
            });
        });
    </script>

</body>
</html>
