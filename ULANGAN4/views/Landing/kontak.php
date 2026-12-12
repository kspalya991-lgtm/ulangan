<?php
$judul = 'Kontak - Klinikalya';
$zona = 'public';
require_once __DIR__ . '/../component/header.php';
require_once __DIR__ . '/../component/landing/navbar.php';
?>
<style>
.hero{background:linear-gradient(120deg,#0d6efd,#084298);color:white;padding:55px 30px;border-radius:12px;margin-bottom:30px}
.section-title{font-weight:700;color:#084298}
.section-subtitle{color:#6c757d}
.contact-card{border:none;border-radius:12px;box-shadow:0 4px 15px rgba(0,0,0,0.07);height:100%;transition:transform .2s ease}
.contact-card:hover{transform:translateY(-5px)}
.contact-icon{width:60px;height:60px;border-radius:12px;background:#e7f1ff;color:#0d6efd;display:flex;align-items:center;justify-content:center;font-size:27px;margin-bottom:15px}
.contact-section{margin-bottom:35px}
.contact-info{color:#495057;line-height:1.8}
.contact-banner{background:#f1f6ff;border-radius:12px;padding:30px}
</style>
<div class="container-fluid px-3 px-md-4 py-4">
    <!-- HERO -->
    <section class="hero text-center">
        <h2 class="fw-bold mb-3">
            <i class="bi bi-headset me-2"></i>
            Hubungi Kami
        </h2>
        <p class="mb-0">
            Kami siap membantu Anda mendapatkan informasi
            dan pelayanan kesehatan terbaik.
        </p>
    </section>
    <!-- INFORMASI KONTAK -->
    <section class="contact-section">
        <div class="text-center mb-4">
            <h3 class="section-title">Informasi Kontak</h3>
            <p class="section-subtitle">
                Silakan hubungi Klinikalya melalui informasi berikut.
            </p>
        </div>
        <div class="row g-4">
            <!-- ALAMAT -->
            <div class="col-12 col-md-6 col-lg-3">
                <div class="card contact-card p-4">
                    <div class="contact-icon">
                        <i class="bi bi-geo-alt"></i>
                    </div>
                    <h5 class="fw-bold">Alamat</h5>
                    <p class="contact-info mb-0">
                        Jl. Contoh No. 123<br>
                        Kota Anda
                    </p>
                </div>
            </div>
            <!-- TELEPON -->
            <div class="col-12 col-md-6 col-lg-3">
                <div class="card contact-card p-4">
                    <div class="contact-icon">
                        <i class="bi bi-telephone"></i>
                    </div>
                    <h5 class="fw-bold">Telepon</h5>
                    <p class="contact-info mb-0">
                        0812-3456-7890
                    </p>
                </div>
            </div>
            <!-- EMAIL -->
            <div class="col-12 col-md-6 col-lg-3">
                <div class="card contact-card p-4">
                    <div class="contact-icon">
                        <i class="bi bi-envelope"></i>
                    </div>
                    <h5 class="fw-bold">Email</h5>
                    <p class="contact-info mb-0">
                        info@klinikalya.com
                    </p>
                </div>
            </div>
            <!-- JAM OPERASIONAL -->
            <div class="col-12 col-md-6 col-lg-3">
                <div class="card contact-card p-4">
                    <div class="contact-icon">
                        <i class="bi bi-clock"></i>
                    </div>
                    <h5 class="fw-bold">Jam Operasional</h5>
                    <p class="contact-info mb-0">
                        Senin - Sabtu<br>
                        08.00 - 20.00 WIB
                    </p>
                </div>
            </div>
        </div>
    </section>
    <!-- INFORMASI PELAYANAN -->
    <section class="contact-banner text-center">
        <h4 class="section-title mb-3">
            <i class="bi bi-heart-pulse me-2"></i>
            Kami Siap Melayani Anda
        </h4>
        <p class="text-muted mb-0">
            Kesehatan dan kenyamanan pasien merupakan prioritas kami.
            Jangan ragu untuk menghubungi Klinikalya apabila
            membutuhkan informasi lebih lanjut mengenai layanan klinik.
        </p>
    </section>
</div>
<?php
require_once __DIR__ . '/../component/landing/footer.php';
require_once __DIR__ . '/../component/footerjs.php';
?>