<?php
$page_title = 'Layanan';
include 'includes/header.php';
?>

<main>
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <div class="page-header-content">
                <h1>Layanan Kami</h1>
                <p>Berbagai layanan profesional untuk menjaga performa optimal kendaraan Anda</p>
                <!-- <nav class="breadcrumb">
                    <a href="index.php">Beranda</a> > <span>Layanan</span>
                </nav> -->
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services-section">
        <div class="container">
            <div class="services-grid">
                <!-- Tune Up -->
                <div class="service-card">
                    <div class="service-image">
                        <i class="fas fa-cogs"></i>
                    </div>
                    <div class="service-content">
                        <h3>Tune Up</h3>
                        <p class="service-description">Penyetelan mesin komprehensif untuk performa optimal, konsumsi BBM efisien, dan emisi gas buang yang rendah.</p>
                        <ul class="service-features">
                            <li>Pembersihan sistem bahan bakar</li>
                            <li>Penggantian busi dan filter</li>
                            <li>Penyetelan timing dan idle</li>
                            <li>Cek kompresi mesin</li>
                        </ul>
                        <div class="service-price">
                            <span class="price-label">Mulai dari:</span>
                            <span class="price">Rp 150.000</span>
                        </div>
                        <a href="booking.php?service=tune-up" class="btn btn-primary">Booking Sekarang</a>
                    </div>
                </div>

                <!-- Ganti Oli -->
                <div class="service-card">
                    <div class="service-image">
                        <i class="fas fa-oil-can"></i>
                    </div>
                    <div class="service-content">
                        <h3>Ganti Oli</h3>
                        <p class="service-description">Penggantian oli mesin berkualitas dengan berbagai pilihan merk terpercaya sesuai spesifikasi kendaraan Anda.</p>
                        <ul class="service-features">
                            <li>Oli mesin berbagai grade (SAE)</li>
                            <li>Filter oli original</li>
                            <li>Cek level dan kualitas oli</li>
                            <li>Garansi oli hingga 5.000 km</li>
                        </ul>
                        <div class="service-price">
                            <span class="price-label">Mulai dari:</span>
                            <span class="price">Rp 75.000</span>
                        </div>
                        <a href="booking.php?service=ganti-oli" class="btn btn-primary">Booking Sekarang</a>
                    </div>
                </div>

                <!-- Servis Rem -->
                <div class="service-card">
                    <div class="service-image">
                        <i class="fas fa-car"></i>
                    </div>
                    <div class="service-content">
                        <h3>Servis Rem</h3>
                        <p class="service-description">Perawatan dan perbaikan sistem rem untuk keamanan berkendara maksimal dengan teknologi dan spare part terkini.</p>
                        <ul class="service-features">
                            <li>Penggantian kampas rem</li>
                            <li>Cek dan isi minyak rem</li>
                            <li>Perbaikan master rem</li>
                            <li>Bleeding sistem rem</li>
                        </ul>
                        <div class="service-price">
                            <span class="price-label">Mulai dari:</span>
                            <span class="price">Rp 100.000</span>
                        </div>
                        <a href="booking.php?service=servis-rem" class="btn btn-primary">Booking Sekarang</a>
                    </div>
                </div>

                <!-- Kelistrikan -->
                <div class="service-card">
                    <div class="service-image">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <div class="service-content">
                        <h3>Kelistrikan</h3>
                        <p class="service-description">Perbaikan dan maintenance sistem kelistrikan kendaraan dengan peralatan diagnostic modern dan teknisi bersertifikat.</p>
                        <ul class="service-features">
                            <li>Perbaikan alternator dan dinamo starter</li>
                            <li>Penggantian aki dan kabel body</li>
                            <li>Perbaikan sistem lampu</li>
                            <li>Diagnostic kelistrikan ECU</li>
                        </ul>
                        <div class="service-price">
                            <span class="price-label">Mulai dari:</span>
                            <span class="price">Rp 50.000</span>
                        </div>
                        <a href="booking.php?service=kelistrikan" class="btn btn-primary">Booking Sekarang</a>
                    </div>
                </div>

                <!-- AC Mobil -->
                <div class="service-card">
                    <div class="service-image">
                        <i class="fas fa-snowflake"></i>
                    </div>
                    <div class="service-content">
                        <h3>Servis AC</h3>
                        <p class="service-description">Perawatan dan perbaikan sistem AC mobil untuk kenyamanan berkendara di segala cuaca dengan freon berkualitas.</p>
                        <ul class="service-features">
                            <li>Cuci evaporator dan kondensor</li>
                            <li>Isi freon R134a</li>
                            <li>Ganti filter cabin</li>
                            <li>Perbaikan kompresor AC</li>
                        </ul>
                        <div class="service-price">
                            <span class="price-label">Mulai dari:</span>
                            <span class="price">Rp 125.000</span>
                        </div>
                        <a href="booking.php?service=servis-ac" class="btn btn-primary">Booking Sekarang</a>
                    </div>
                </div>

                <!-- Spooring Balancing -->
                <div class="service-card">
                    <div class="service-image">
                        <i class="fas fa-circle-notch"></i>
                    </div>
                    <div class="service-content">
                        <h3>Spooring Balancing</h3>
                        <p class="service-description">Penyetelan geometri roda untuk mengurangi keausan ban, meningkatkan stabilitas, dan kenyamanan berkendara.</p>
                        <ul class="service-features">
                            <li>Spooring roda depan dan belakang</li>
                            <li>Balancing semua roda</li>
                            <li>Cek tekanan angin</li>
                            <li>Rotasi ban (jika diperlukan)</li>
                        </ul>
                        <div class="service-price">
                            <span class="price-label">Mulai dari:</span>
                            <span class="price">Rp 80.000</span>
                        </div>
                        <a href="booking.php?service=spooring-balancing" class="btn btn-primary">Booking Sekarang</a>
                    </div>
                </div>

                <!-- Cuci Steam -->
                <div class="service-card">
                    <div class="service-image">
                        <i class="fas fa-car-wash"></i>
                    </div>
                    <div class="service-content">
                        <h3>Cuci Steam</h3>
                        <p class="service-description">Pencucian kendaraan dengan teknologi steam yang ramah lingkungan, efektif membersihkan tanpa merusak cat.</p>
                        <ul class="service-features">
                            <li>Cuci exterior dengan steam</li>
                            <li>Vacuum interior lengkap</li>
                            <li>Pembersihan dashboard dan jok</li>
                            <li>Waxing untuk perlindungan cat</li>
                        </ul>
                        <div class="service-price">
                            <span class="price-label">Mulai dari:</span>
                            <span class="price">Rp 35.000</span>
                        </div>
                        <a href="booking.php?service=cuci-steam" class="btn btn-primary">Booking Sekarang</a>
                    </div>
                </div>

                <!-- Layanan Lainnya -->
                <div class="service-card service-card-special">
                    <div class="service-image">
                        <i class="fas fa-tools"></i>
                    </div>
                    <div class="service-content">
                        <h3>Layanan Lainnya</h3>
                        <p class="service-description">Berbagai layanan tambahan untuk kebutuhan perawatan kendaraan Anda yang tidak terdaftar di atas.</p>
                        <ul class="service-features">
                            <li>Ganti ban dan velg</li>
                            <li>Perbaikan knalpot</li>
                            <li>Servis transmisi</li>
                            <li>Dan layanan lainnya</li>
                        </ul>
                        <div class="service-price">
                            <span class="price-label">Konsultasi:</span>
                            <span class="price">GRATIS</span>
                        </div>
                        <a href="kontak.php" class="btn btn-outline">Konsultasi</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Info Section -->
    <section class="services-info">
        <div class="container">
            <div class="info-content">
                <h2>Mengapa Memilih Layanan Kami?</h2>
                <div class="info-grid">
                    <div class="info-item">
                        <i class="fas fa-certificate"></i>
                        <h3>Teknisi Bersertifikat</h3>
                        <p>Tim teknisi berpengalaman dengan sertifikasi resmi dan pelatihan berkelanjutan</p>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-tools"></i>
                        <h3>Peralatan Modern</h3>
                        <p>Menggunakan peralatan diagnostic dan repair tools terkini untuk hasil optimal</p>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-shield-alt"></i>
                        <h3>Garansi Resmi</h3>
                        <p>Semua layanan dilengkapi garansi resmi untuk kepuasan dan ketenangan Anda</p>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-clock"></i>
                        <h3>Pelayanan Cepat</h3>
                        <p>Pengerjaan tepat waktu dengan sistem antrian yang terorganisir dengan baik</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>

<script src="assets/js/main.js"></script>
</body>
</html>
