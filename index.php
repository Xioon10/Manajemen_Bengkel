<?php
$page_title = 'Beranda';
include 'includes/header.php';
?>

<main>
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-overlay">
            <div class="container">
                <div class="hero-content">
                    <h1>HMR Garage</h1>
                    <h2>Solusi Terpercaya untuk Kendaraan Anda</h2>
                    <p>Melayani servis berkualitas dengan teknisi berpengalaman dan peralatan modern. Kepuasan dan keamanan kendaraan Anda adalah prioritas utama kami.</p>
                    <div class="hero-buttons">
                        <a href="booking.php" class="btn btn-primary">
                            <i class="fas fa-calendar-alt"></i> Booking Sekarang
                        </a>
                        <a href="layanan.php" class="btn btn-secondary">
                            <i class="fas fa-list"></i> Lihat Layanan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Info Cards Section -->
    <section class="info-cards">
        <div class="container">
            <div class="cards-grid">
                <div class="info-card">
                    <div class="card-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>Buka 24 Jam</h3>
                    <p>Siap melayani kapan saja Anda membutuhkan</p>
                </div>
                <div class="info-card">
                    <div class="card-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h3>Teknisi Berpengalaman</h3>
                    <p>Team ahli dengan pengalaman lebih dari 10 tahun</p>
                </div>
                <div class="info-card">
                    <div class="card-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Garansi Resmi</h3>
                    <p>Jaminan kualitas untuk setiap layanan kami</p>
                </div>
                <div class="info-card">
                    <div class="card-icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <h3>Harga Terjangkau</h3>
                    <p>Tarif kompetitif dengan kualitas terjamin</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Services Section -->
    <section class="featured-services">
        <div class="container">
            <div class="section-header">
                <h2>Layanan Unggulan Kami</h2>
                <p>Berbagai layanan profesional untuk menjaga performa optimal kendaraan Anda</p>
            </div>
            <div class="services-grid">
                <div class="service-item">
                    <div class="service-icon">
                        <i class="fas fa-oil-can"></i>
                    </div>
                    <h3>Ganti Oli</h3>
                    <p>Penggantian oli mesin berkualitas dengan berbagai merk terpercaya</p>
                </div>
                <div class="service-item">
                    <div class="service-icon">
                        <i class="fas fa-cog"></i>
                    </div>
                    <h3>Tune Up</h3>
                    <p>Penyetelan mesin untuk performa optimal dan konsumsi BBM efisien</p>
                </div>
                <div class="service-item">
                    <div class="service-icon">
                        <i class="fas fa-car"></i>
                    </div>
                    <h3>Service Rem</h3>
                    <p>Perawatan sistem rem untuk keamanan berkendara maksimal</p>
                </div>
                <div class="service-item">
                    <div class="service-icon">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h3>Kelistrikan</h3>
                    <p>Perbaikan dan maintenance sistem kelistrikan kendaraan</p>
                </div>
            </div>
            <div class="text-center">
                <a href="layanan.php" class="btn btn-outline">
                    <i class="fas fa-arrow-right"></i> Lihat Semua Layanan
                </a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section">
        <div class="container">
            <div class="about-content">
                <div class="about-text">
                    <h2>Mengapa Memilih Bengkel Prima Service?</h2>
                    <p>Dengan pengalaman lebih dari 15 tahun di bidang otomotif, kami telah melayani ribuan pelanggan dengan kepuasan tinggi. Bengkel kami dilengkapi dengan peralatan modern dan teknisi bersertifikat.</p>
                    <ul class="about-features">
                        <li><i class="fas fa-check-circle"></i> Peralatan diagnostic modern</li>
                        <li><i class="fas fa-check-circle"></i> Spare part original dan berkualitas</li>
                        <li><i class="fas fa-check-circle"></i> Sistem booking online yang mudah</li>
                        <li><i class="fas fa-check-circle"></i> Lokasi strategis dan mudah diakses</li>
                    </ul>
                    <a href="tentang.php" class="btn btn-primary">Tentang Kami</a>
                </div>
                <div class="about-image">
                    <img src="assets/img/bengkel-interior.jpg" alt="Interior Bengkel Prima Service" loading="lazy">
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>Siap Merawat Kendaraan Anda?</h2>
                <p>Jangan tunggu sampai rusak, lakukan perawatan berkala untuk performa optimal</p>
                <div class="cta-buttons">
                    <a href="booking.php" class="btn btn-primary btn-large">
                        <i class="fas fa-calendar-check"></i> Booking Sekarang
                    </a>
                    <a href="kontak.php" class="btn btn-secondary btn-large">
                        <i class="fas fa-phone"></i> Hubungi Kami
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>

<script src="assets/js/main.js"></script>
<script>
// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        document.querySelector(this.getAttribute('href')).scrollIntoView({
            behavior: 'smooth'
        });
    });
});

// Hero buttons interaction
document.addEventListener('DOMContentLoaded', function() {
    const heroButtons = document.querySelectorAll('.hero-buttons .btn');
    heroButtons.forEach(button => {
        button.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
        });
        button.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
});
</script>

</body>
</html>
