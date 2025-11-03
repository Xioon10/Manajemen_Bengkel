<?php
$page_title = 'Kontak';
include 'includes/header.php';
?>

<main>
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <div class="page-header-content">
                <h1>Hubungi Kami</h1>
                <p>Dapatkan informasi lebih lanjut atau konsultasi gratis seputar perawatan kendaraan Anda</p>
                <!-- <nav class="breadcrumb">
                    <a href="index.php">Beranda</a> > <span>Kontak</span>
                </nav> -->
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="container">
            <div class="contact-content">
                <!-- Contact Info -->
                <div class="contact-info">
                    <div class="contact-header">
                        <h2>Informasi Kontak</h2>
                        <p>Jangan ragu untuk menghubungi kami. Tim profesional kami siap membantu Anda.</p>
                    </div>

                    <div class="contact-items">
                        <!-- Alamat -->
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="contact-details">
                                <h3>Alamat Bengkel</h3>
                                <p>Jl. Raya Bengkel No. 123<br>
                                Kota, Provinsi<br>
                                Indonesia</p>
                            </div>
                        </div>

                        <!-- Telepon -->
                        <!-- <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="contact-details">
                                <h3>Telepon</h3>
                                <p><a href="tel:+622112345678">0812-3456-7890</a></p>
                                <small>Senin - Sabtu: 08:00 - 17:00 WIB</small>
                            </div>
                        </div> -->

                        <!-- WhatsApp -->
                        <div class="contact-item">
                            <div class="contact-icon whatsapp">
                                <i class="fab fa-whatsapp"></i>
                            </div>
                            <div class="contact-details">
                                <h3>WhatsApp</h3>
                                <p><a href="https://wa.me/6281234567890" target="_blank">0812-3456-7890</a></p>
                                <small>Tersedia 24 jam untuk konsultasi</small>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="contact-details">
                                <h3>Email</h3>
                                <p><a href="mailto:info@bengkelprima.com">info@bengkelprima.com</a></p>
                                <small>Respon dalam 24 jam</small>
                            </div>
                        </div>
                    </div>

                    <!-- Operating Hours -->
                    <div class="operating-hours">
                        <h3><i class="fas fa-clock"></i> Jam Operasional</h3>
                        <div class="hours-grid">
                            <div class="day-hours">
                                <span class="day">Senin - Jumat</span>
                                <span class="time">08:00 - 17:00 WIB</span>
                            </div>
                            <div class="day-hours">
                                <span class="day">Sabtu</span>
                                <span class="time">08:00 - 16:00 WIB</span>
                            </div>
                            <div class="day-hours">
                                <span class="day">Minggu</span>
                                <span class="time">09:00 - 15:00 WIB</span>
                            </div>
                            <div class="day-hours holiday">
                                <span class="day">Hari Libur</span>
                                <span class="time">Tutup</span>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Contact Buttons -->
                    <div class="quick-contact">
                        <h3>Hubungi Sekarang</h3>
                        <div class="contact-buttons">
                            <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-whatsapp">
                                <i class="fab fa-whatsapp"></i> Chat WhatsApp
                            <!-- </a>
                            <a href="tel:+622112345678" class="btn btn-phone">
                                <i class="fas fa-phone"></i> Telepon Langsung
                            </a> -->
                            <a href="booking.php" class="btn btn-primary">
                                <i class="fas fa-calendar-alt"></i> Booking Online
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Map Section -->
                <div class="map-section">
                    <div class="map-header">
                        <h3>Lokasi Bengkel</h3>
                        <p>Temukan bengkel kami dengan mudah</p>
                    </div>
                    
                    <div class="map-container">
                        <!-- Google Maps Embed - Ganti dengan koordinat lokasi sebenarnya -->
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d9183.369863204509!2d108.2195789319932!3d-7.349690503407492!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f5765c64bb1f9%3A0xd8b04746f0f62ad4!2sSiliwangi%20University%20-%20Campus%201!5e1!3m2!1sen!2sid!4v1761369052749!5m2!1sen!2sid"
                            width="100%" 
                            height="400" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                    
                    <div class="map-info">
                        <div class="direction-info">
                            <h4><i class="fas fa-route"></i> Petunjuk Arah</h4>
                            <ul>
                                <li>Dari Blok M: 15 menit berkendara</li>
                                <li>Dari Senayan: 10 menit berkendara</li>
                                <li>Dekat dengan halte TransJakarta Kebayoran</li>
                                <li>Parkir luas tersedia</li>
                            </ul>
                        </div>
                        
                        <a href="https://maps.app.goo.gl/N851MHurRUxdbdfDA" target="_blank" class="btn btn-outline">
                            <i class="fas fa-external-link-alt"></i> Buka di Google Maps
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form Section -->
    <!-- <section class="contact-form-section">
        <div class="container">
            <div class="form-wrapper">
                <div class="form-header">
                    <h2>Kirim Pesan</h2>
                    <p>Ada pertanyaan? Kirimkan pesan kepada kami dan akan kami balas secepatnya</p>
                </div>
                
                <form id="contactForm" class="contact-form" novalidate>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="contact_nama">Nama Lengkap <span class="required">*</span></label>
                            <input type="text" id="contact_nama" name="nama" required>
                            <div class="error-message"></div>
                        </div>
                        
                        <div class="form-group">
                            <label for="contact_telepon">Nomor Telepon <span class="required">*</span></label>
                            <input type="tel" id="contact_telepon" name="telepon" required>
                            <div class="error-message"></div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="contact_email">Email <span class="required">*</span></label>
                        <input type="email" id="contact_email" name="email" required>
                        <div class="error-message"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="contact_subject">Subjek</label>
                        <select id="contact_subject" name="subject">
                            <option value="">Pilih subjek</option>
                            <option value="konsultasi">Konsultasi Umum</option>
                            <option value="booking">Pertanyaan Booking</option>
                            <option value="layanan">Informasi Layanan</option>
                            <option value="keluhan">Keluhan/Saran</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="contact_pesan">Pesan <span class="required">*</span></label>
                        <textarea id="contact_pesan" name="pesan" rows="5" placeholder="Tuliskan pesan Anda..." required></textarea>
                        <div class="error-message"></div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary btn-large">
                            <i class="fas fa-paper-plane"></i> Kirim Pesan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section> -->
</main>

<?php include 'includes/footer.php'; ?>

<script src="assets/js/main.js"></script>
<script>
// Contact form validation
document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Clear previous errors
    clearContactErrors();
    
    let isValid = true;
    const form = this;
    
    // Validate nama
    const nama = form.nama.value.trim();
    if (!nama) {
        showContactError('contact_nama', 'Nama harus diisi');
        isValid = false;
    }
    
    // Validate telepon
    const telepon = form.telepon.value.trim();
    const phonePattern = /^(\+62|62|0)[0-9]{8,13}$/;
    if (!telepon) {
        showContactError('contact_telepon', 'Nomor telepon harus diisi');
        isValid = false;
    } else if (!phonePattern.test(telepon)) {
        showContactError('contact_telepon', 'Format nomor telepon tidak valid');
        isValid = false;
    }
    
    // Validate email
    const email = form.email.value.trim();
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!email) {
        showContactError('contact_email', 'Email harus diisi');
        isValid = false;
    } else if (!emailPattern.test(email)) {
        showContactError('contact_email', 'Format email tidak valid');
        isValid = false;
    }
    
    // Validate pesan
    const pesan = form.pesan.value.trim();
    if (!pesan) {
        showContactError('contact_pesan', 'Pesan harus diisi');
        isValid = false;
    }
    
    if (isValid) {
        // Show success message
        alert('Terima kasih! Pesan Anda telah terkirim. Kami akan merespon secepatnya.');
        form.reset();
    }
});

function showContactError(fieldId, message) {
    const field = document.getElementById(fieldId);
    const errorDiv = field.parentNode.querySelector('.error-message');
    field.classList.add('error');
    errorDiv.textContent = message;
    errorDiv.style.display = 'block';
}

function clearContactErrors() {
    const errorFields = document.querySelectorAll('#contactForm .error');
    const errorMessages = document.querySelectorAll('#contactForm .error-message');
    
    errorFields.forEach(field => field.classList.remove('error'));
    errorMessages.forEach(msg => {
        msg.style.display = 'none';
        msg.textContent = '';
    });
}
</script>

</body>
</html>
