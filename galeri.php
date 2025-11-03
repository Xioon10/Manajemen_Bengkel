<?php
$page_title = 'Galeri';
include 'includes/header.php';
?>

<main>
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <div class="page-header-content">
                <h1>Galeri Bengkel</h1>
                <p>Lihat fasilitas dan suasana bengkel kami yang modern dan profesional</p>
                <!-- <nav class="breadcrumb">
                    <a href="index.php">Beranda</a> > <span>Galeri</span>
                </nav> -->
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="gallery-section">
        <div class="container">
            <!-- Gallery Filter -->
            <div class="gallery-filter">
                <button class="filter-btn active" data-filter="all">Semua</button>
                <button class="filter-btn" data-filter="interior">Interior</button>
                <button class="filter-btn" data-filter="eksterior">Eksterior</button>
                <button class="filter-btn" data-filter="peralatan">Peralatan</button>
                <button class="filter-btn" data-filter="tim">Tim Kerja</button>
            </div>

            <!-- Gallery Grid -->
            <div class="gallery-grid">
                <!-- Interior Photos -->
                <div class="gallery-item" data-category="interior">
                    <img src="https://images.pexels.com/photos/5835262/pexels-photo-5835262.jpeg?auto=compress&cs=tinysrgb&w=500" alt="Ruang Servis Interior" loading="lazy">
                    <div class="gallery-overlay">
                        <div class="overlay-content">
                            <h3>Ruang Servis</h3>
                            <p>Area servis yang luas dan nyaman</p>
                            <button class="view-btn" onclick="openLightbox('https://images.pexels.com/photos/5835262/pexels-photo-5835262.jpeg?auto=compress&cs=tinysrgb&w=1200', 'Ruang Servis')">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="gallery-item" data-category="interior">
                    <img src="https://images.pexels.com/photos/4488654/pexels-photo-4488654.jpeg?auto=compress&cs=tinysrgb&w=500" alt="Ruang Tunggu" loading="lazy">
                    <div class="gallery-overlay">
                        <div class="overlay-content">
                            <h3>Ruang Tunggu</h3>
                            <p>Ruang tunggu yang nyaman untuk pelanggan</p>
                            <button class="view-btn" onclick="openLightbox('https://images.pexels.com/photos/4488654/pexels-photo-4488654.jpeg?auto=compress&cs=tinysrgb&w=1200', 'Ruang Tunggu')">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="gallery-item" data-category="interior">
                    <img src="https://images.pexels.com/photos/6870318/pexels-photo-6870318.jpeg?auto=compress&cs=tinysrgb&w=500" alt="Area Konsultasi" loading="lazy">
                    <div class="gallery-overlay">
                        <div class="overlay-content">
                            <h3>Area Konsultasi</h3>
                            <p>Tempat konsultasi dengan teknisi ahli</p>
                            <button class="view-btn" onclick="openLightbox('https://images.pexels.com/photos/6870318/pexels-photo-6870318.jpeg?auto=compress&cs=tinysrgb&w=1200', 'Area Konsultasi')">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Eksterior Photos -->
                <div class="gallery-item" data-category="eksterior">
                    <img src="https://images.pexels.com/photos/5662836/pexels-photo-5662836.jpeg?auto=compress&cs=tinysrgb&w=500" alt="Tampak Depan Bengkel" loading="lazy">
                    <div class="gallery-overlay">
                        <div class="overlay-content">
                            <h3>Tampak Depan</h3>
                            <p>Fasad modern bengkel kami</p>
                            <button class="view-btn" onclick="openLightbox('https://images.pexels.com/photos/5662836/pexels-photo-5662836.jpeg?auto=compress&cs=tinysrgb&w=1200', 'Tampak Depan Bengkel')">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="gallery-item" data-category="eksterior">
                    <img src="https://images.pexels.com/photos/13065690/pexels-photo-13065690.jpeg?auto=compress&cs=tinysrgb&w=500" alt="Area Parkir" loading="lazy">
                    <div class="gallery-overlay">
                        <div class="overlay-content">
                            <h3>Area Parkir</h3>
                            <p>Parkir yang luas dan aman</p>
                            <button class="view-btn" onclick="openLightbox('https://images.pexels.com/photos/13065690/pexels-photo-13065690.jpeg?auto=compress&cs=tinysrgb&w=1200', 'Area Parkir')">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="gallery-item" data-category="eksterior">
                    <img src="https://images.pexels.com/photos/6870270/pexels-photo-6870270.jpeg?auto=compress&cs=tinysrgb&w=500" alt="Pintu Masuk" loading="lazy">
                    <div class="gallery-overlay">
                        <div class="overlay-content">
                            <h3>Pintu Masuk</h3>
                            <p>Akses masuk yang mudah dijangkau</p>
                            <button class="view-btn" onclick="openLightbox('https://images.pexels.com/photos/6870270/pexels-photo-6870270.jpeg?auto=compress&cs=tinysrgb&w=1200', 'Pintu Masuk')">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Peralatan Photos -->
                <div class="gallery-item" data-category="peralatan">
                    <img src="https://images.pexels.com/photos/4488663/pexels-photo-4488663.jpeg?auto=compress&cs=tinysrgb&w=500" alt="Diagnostic Tools" loading="lazy">
                    <div class="gallery-overlay">
                        <div class="overlay-content">
                            <h3>Peralatan Diagnostic</h3>
                            <p>Teknologi terdepan untuk diagnosis</p>
                            <button class="view-btn" onclick="openLightbox('https://images.pexels.com/photos/4488663/pexels-photo-4488663.jpeg?auto=compress&cs=tinysrgb&w=1200', 'Diagnostic Tools')">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="gallery-item" data-category="peralatan">
                    <img src="https://images.pexels.com/photos/5835608/pexels-photo-5835608.jpeg?auto=compress&cs=tinysrgb&w=500" alt="Lift Hidrolik" loading="lazy">
                    <div class="gallery-overlay">
                        <div class="overlay-content">
                            <h3>Lift Hidrolik</h3>
                            <p>Perangkat angkat kendaraan modern</p>
                            <button class="view-btn" onclick="openLightbox('https://images.pexels.com/photos/5835608/pexels-photo-5835608.jpeg?auto=compress&cs=tinysrgb&w=1200', 'Lift Hidrolik')">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="gallery-item" data-category="peralatan">
                    <img src="https://images.pexels.com/photos/4488659/pexels-photo-4488659.jpeg?auto=compress&cs=tinysrgb&w=500" alt="Tool Set" loading="lazy">
                    <div class="gallery-overlay">
                        <div class="overlay-content">
                            <h3>Peralatan Lengkap</h3>
                            <p>Set peralatan servis berkualitas tinggi</p>
                            <button class="view-btn" onclick="openLightbox('https://images.pexels.com/photos/4488659/pexels-photo-4488659.jpeg?auto=compress&cs=tinysrgb&w=1200', 'Tool Set')">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Tim Kerja Photos -->
                <div class="gallery-item" data-category="tim">
                    <img src="https://images.pexels.com/photos/4489702/pexels-photo-4489702.jpeg?auto=compress&cs=tinysrgb&w=500" alt="Tim Teknisi" loading="lazy">
                    <div class="gallery-overlay">
                        <div class="overlay-content">
                            <h3>Tim Teknisi Ahli</h3>
                            <p>Teknisi berpengalaman dan profesional</p>
                            <button class="view-btn" onclick="openLightbox('https://images.pexels.com/photos/4489702/pexels-photo-4489702.jpeg?auto=compress&cs=tinysrgb&w=1200', 'Tim Teknisi')">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="gallery-item" data-category="tim">
                    <img src="https://images.pexels.com/photos/4488652/pexels-photo-4488652.jpeg?auto=compress&cs=tinysrgb&w=500" alt="Proses Servis" loading="lazy">
                    <div class="gallery-overlay">
                        <div class="overlay-content">
                            <h3>Proses Servis</h3>
                            <p>Teknisi bekerja dengan teliti</p>
                            <button class="view-btn" onclick="openLightbox('https://images.pexels.com/photos/4488652/pexels-photo-4488652.jpeg?auto=compress&cs=tinysrgb&w=1200', 'Proses Servis')">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="gallery-item" data-category="tim">
                    <img src="https://images.pexels.com/photos/6870315/pexels-photo-6870315.jpeg?auto=compress&cs=tinysrgb&w=500" alt="Konsultasi Teknis" loading="lazy">
                    <div class="gallery-overlay">
                        <div class="overlay-content">
                            <h3>Konsultasi Teknis</h3>
                            <p>Diskusi dengan pelanggan</p>
                            <button class="view-btn" onclick="openLightbox('https://images.pexels.com/photos/6870315/pexels-photo-6870315.jpeg?auto=compress&cs=tinysrgb&w=1200', 'Konsultasi Teknis')">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- Lightbox Modal -->
<div id="lightbox" class="lightbox">
    <div class="lightbox-content">
        <span class="lightbox-close" onclick="closeLightbox()">&times;</span>
        <img id="lightbox-img" src="" alt="">
        <div class="lightbox-caption">
            <h3 id="lightbox-title"></h3>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script src="assets/js/main.js"></script>
<script>
// Gallery Filter
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const galleryItems = document.querySelectorAll('.gallery-item');

    filterButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove active class from all buttons
            filterButtons.forEach(button => button.classList.remove('active'));
            // Add active class to clicked button
            this.classList.add('active');

            const filter = this.getAttribute('data-filter');

            galleryItems.forEach(item => {
                if (filter === 'all' || item.getAttribute('data-category') === filter) {
                    item.style.display = 'block';
                    setTimeout(() => {
                        item.style.opacity = '1';
                        item.style.transform = 'scale(1)';
                    }, 10);
                } else {
                    item.style.opacity = '0';
                    item.style.transform = 'scale(0.8)';
                    setTimeout(() => {
                        item.style.display = 'none';
                    }, 300);
                }
            });
        });
    });
});

// Lightbox Functions
function openLightbox(imageSrc, title) {
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    const lightboxTitle = document.getElementById('lightbox-title');
    
    lightboxImg.src = imageSrc;
    lightboxTitle.textContent = title;
    lightbox.style.display = 'flex';
    
    // Prevent body scroll
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    const lightbox = document.getElementById('lightbox');
    lightbox.style.display = 'none';
    
    // Restore body scroll
    document.body.style.overflow = 'auto';
}

// Close lightbox when clicking outside image
document.getElementById('lightbox').addEventListener('click', function(e) {
    if (e.target === this) {
        closeLightbox();
    }
});

// Close lightbox with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeLightbox();
    }
});
</script>

</body>
</html>
