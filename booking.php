<?php
$page_title = 'Booking Servis';
include 'includes/header.php';
?>

<main>
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <div class="page-header-content">
                <h1>Booking Servis Online</h1>
                <p>Reservasi layanan servis kendaraan Anda dengan mudah dan praktis</p>
                <!-- <nav class="breadcrumb">
                    <a href="index.php">Beranda</a> > <span>Booking</span>
                </nav> -->
            </div>
        </div>
    </section>

    <!-- Booking Form Section -->
    <section class="booking-section">
        <div class="container">
            <div class="booking-content">
                <!-- Form Section -->
                <div class="booking-form-wrapper">
                    <div class="form-header">
                        <h2>Form Pemesanan</h2>
                        <p>Isi data berikut untuk melakukan pemesanan servis</p>
                    </div>

                    <form id="bookingForm" class="booking-form" novalidate>
                        <!-- Nama Pelanggan -->
                        <div class="form-group">
                            <label for="nama">Nama Lengkap <span class="required">*</span></label>
                            <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap Anda" required>
                            <div class="error-message"></div>
                        </div>

                        <!-- Nomor Telepon -->
                        <div class="form-group">
                            <label for="telepon">Nomor Telepon <span class="required">*</span></label>
                            <input type="tel" id="telepon" name="telepon" placeholder="Contoh: 08123456789" required>
                            <div class="error-message"></div>
                        </div>

                        <!-- Email -->
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" placeholder="Contoh: nama@email.com">
                            <div class="error-message"></div>
                        </div>

                        <!-- Jenis Kendaraan -->
                        <div class="form-group">
                            <label for="jenis_kendaraan">Jenis Kendaraan <span class="required">*</span></label>
                            <select id="jenis_kendaraan" name="jenis_kendaraan" required>
                                <option value="">Pilih jenis kendaraan</option>
                                <option value="mobil">Mobil</option>
                                <option value="motor">Motor</option>
                                <option value="truk">Truk</option>
                                <option value="bus">Bus</option>
                            </select>
                            <div class="error-message"></div>
                        </div>

                        <!-- Jenis Layanan -->
                        <div class="form-group">
                            <label for="jenis_layanan">Jenis Layanan <span class="required">*</span></label>
                            <select id="jenis_layanan" name="jenis_layanan" required>
                                <option value="">Pilih jenis layanan</option>
                                <option value="tune-up">Tune Up</option>
                                <option value="ganti-oli">Ganti Oli</option>
                                <option value="servis-rem">Servis Rem</option>
                                <option value="kelistrikan">Kelistrikan</option>
                                <option value="servis-ac">Servis AC</option>
                                <option value="spooring-balancing">Spooring Balancing</option>
                                <option value="cuci-steam">Cuci Steam</option>
                                <option value="lainnya">Layanan Lainnya</option>
                            </select>
                            <div class="error-message"></div>
                        </div>

                        <!-- Tanggal Servis -->
                        <div class="form-group">
                            <label for="tanggal_servis">Tanggal Servis <span class="required">*</span></label>
                            <input type="date" id="tanggal_servis" name="tanggal_servis" required>
                            <div class="error-message"></div>
                        </div>

                        <!-- Jam Servis -->
                        <div class="form-group">
                            <label for="jam_servis">Jam Servis <span class="required">*</span></label>
                            <select id="jam_servis" name="jam_servis" required>
                                <option value="">Pilih jam servis</option>
                                <option value="08:00">08:00 WIB</option>
                                <option value="09:00">09:00 WIB</option>
                                <option value="10:00">10:00 WIB</option>
                                <option value="11:00">11:00 WIB</option>
                                <option value="13:00">13:00 WIB</option>
                                <option value="14:00">14:00 WIB</option>
                                <option value="15:00">15:00 WIB</option>
                                <option value="16:00">16:00 WIB</option>
                            </select>
                            <div class="error-message"></div>
                        </div>

                        <!-- Keterangan Tambahan -->
                        <div class="form-group">
                            <label for="keterangan">Keterangan Tambahan</label>
                            <textarea id="keterangan" name="keterangan" rows="4" placeholder="Jelaskan keluhan atau permintaan khusus Anda (opsional)"></textarea>
                            <div class="error-message"></div>
                        </div>

                        <!-- Submit Button -->
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary btn-large">
                                <i class="fas fa-paper-plane"></i> Kirim Pemesanan
                            </button>
                            <button type="reset" class="btn btn-secondary btn-large">
                                <i class="fas fa-undo"></i> Reset Form
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Info Section -->
                <div class="booking-info">
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-info-circle"></i>
                        </div>
                        <h3>Informasi Penting</h3>
                        <ul>
                            <li>Konfirmasi booking akan dikirim melalui WhatsApp/SMS</li>
                            <li>Datang 15 menit sebelum jam yang dipilih</li>
                            <li>Bawa surat kendaraan dan KTP</li>
                            <li>Pembayaran bisa cash atau non-tunai</li>
                        </ul>
                    </div>

                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h3>Jam Operasional</h3>
                        <div class="schedule">
                            <p><strong>Senin - Sabtu:</strong><br>08:00 - 17:00 WIB</p>
                            <p><strong>Minggu:</strong><br>09:00 - 15:00 WIB</p>
                        </div>
                    </div>

                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <h3>Hubungi Kami</h3>
                        <div class="contact-info">
                            <p><i class="fas fa-phone-alt"></i> (021) 1234-5678</p>
                            <p><i class="fab fa-whatsapp"></i> 0812-3456-7890</p>
                            <p><i class="fas fa-envelope"></i> info@bengkelprima.com</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>

<!-- Success Modal -->
<div id="successModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-check-circle"></i> Pemesanan Berhasil!</h3>
        </div>
        <div class="modal-body">
            <p>Terima kasih! Pemesanan servis Anda telah berhasil dikirim.</p>
            <p>Tim kami akan segera menghubungi Anda untuk konfirmasi dalam waktu maksimal 1 jam.</p>
        </div>
        <div class="modal-footer">
            <button class="btn btn-primary" onclick="closeModal()">OK, Mengerti</button>
        </div>
    </div>
</div>

<script src="assets/js/main.js"></script>
<script>
// Set minimum date to today
document.addEventListener('DOMContentLoaded', function() {
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('tanggal_servis').setAttribute('min', today);
});

// Form validation
document.getElementById('bookingForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Reset previous errors
    clearErrors();
    
    let isValid = true;
    const form = this;
    
    // Validate nama
    const nama = form.nama.value.trim();
    if (!nama) {
        showError('nama', 'Nama lengkap harus diisi');
        isValid = false;
    } else if (nama.length < 3) {
        showError('nama', 'Nama minimal 3 karakter');
        isValid = false;
    }
    
    // Validate telepon
    const telepon = form.telepon.value.trim();
    const phonePattern = /^(\+62|62|0)[0-9]{8,13}$/;
    if (!telepon) {
        showError('telepon', 'Nomor telepon harus diisi');
        isValid = false;
    } else if (!phonePattern.test(telepon)) {
        showError('telepon', 'Format nomor telepon tidak valid');
        isValid = false;
    }
    
    // Validate email (if filled)
    const email = form.email.value.trim();
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (email && !emailPattern.test(email)) {
        showError('email', 'Format email tidak valid');
        isValid = false;
    }
    
    // Validate jenis kendaraan
    if (!form.jenis_kendaraan.value) {
        showError('jenis_kendaraan', 'Pilih jenis kendaraan');
        isValid = false;
    }
    
    // Validate jenis layanan
    if (!form.jenis_layanan.value) {
        showError('jenis_layanan', 'Pilih jenis layanan');
        isValid = false;
    }
    
    // Validate tanggal servis
    const tanggalServis = form.tanggal_servis.value;
    if (!tanggalServis) {
        showError('tanggal_servis', 'Pilih tanggal servis');
        isValid = false;
    } else {
        const selectedDate = new Date(tanggalServis);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        
        if (selectedDate < today) {
            showError('tanggal_servis', 'Tanggal tidak boleh kurang dari hari ini');
            isValid = false;
        }
    }
    
    // Validate jam servis
    if (!form.jam_servis.value) {
        showError('jam_servis', 'Pilih jam servis');
        isValid = false;
    }
    
    if (isValid) {
        // Show success modal
        showSuccessModal();
        // Reset form
        form.reset();
    }
});

function showError(fieldName, message) {
    const field = document.getElementById(fieldName);
    const errorDiv = field.parentNode.querySelector('.error-message');
    field.classList.add('error');
    errorDiv.textContent = message;
    errorDiv.style.display = 'block';
}

function clearErrors() {
    const errorFields = document.querySelectorAll('.error');
    const errorMessages = document.querySelectorAll('.error-message');
    
    errorFields.forEach(field => field.classList.remove('error'));
    errorMessages.forEach(msg => {
        msg.style.display = 'none';
        msg.textContent = '';
    });
}

function showSuccessModal() {
    document.getElementById('successModal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('successModal').style.display = 'none';
}

// Close modal when clicking outside
window.addEventListener('click', function(e) {
    const modal = document.getElementById('successModal');
    if (e.target === modal) {
        closeModal();
    }
});

// Reset button functionality
document.querySelector('button[type="reset"]').addEventListener('click', function() {
    clearErrors();
});
</script>

</body>
</html>
