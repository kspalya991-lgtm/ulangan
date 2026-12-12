<?php
$judul = 'Tentang Klinikalya';
$zona = 'public';
require_once __DIR__ . '/../component/header.php';
require_once __DIR__ . '/../component/landing/navbar.php';
?>
<style>
.hero{background:linear-gradient(120deg,#0d6efd,#084298);color:white;padding:55px 30px;border-radius:12px;margin-bottom:30px}
.section-title{font-weight:700;color:#084298}
.section-subtitle{color:#6c757d}
.about-card{border:none;border-radius:12px;box-shadow:0 4px 15px rgba(0,0,0,0.07);height:100%}
.about-icon{width:65px;height:65px;border-radius:12px;background:#e7f1ff;color:#0d6efd;display:flex;align-items:center;justify-content:center;font-size:30px;margin-bottom:18px}
.about-section{margin-bottom:40px}
.about-banner{background:#f1f6ff;border-radius:12px;padding:35px}
.about-text{color:#495057;line-height:1.9;text-align:justify}
</style>
<div class="container-fluid px-3 px-md-4 py-4">
    <!-- HERO -->
    <section class="hero text-center">
        <h2 class="fw-bold mb-3">
            <i class="bi bi-hospital me-2"></i>
            Tentang Klinikalya
        </h2>
        <p class="mb-0">
            Mengenal lebih dekat Klinikalya dan komitmen kami
            dalam memberikan pelayanan kesehatan.
        </p>
    </section>
    <!-- PROFIL KLINIK -->
    <section class="about-section">
        <div class="row align-items-center g-4">
            <div class="col-12 col-lg-5">
                <div class="about-banner text-center">
                    <i class="bi bi-hospital text-primary"
                       style="font-size: 120px;"></i>
                    <h3 class="section-title mt-3">
                        Klinikalya
                    </h3>
                    <p class="text-muted mb-0">
                        Pelayanan Kesehatan untuk Semua
                    </p>
                </div>
            </div>
            <div class="col-12 col-lg-7">
                <h3 class="section-title mb-3">
                    Profil Klinik
                </h3>
                <p class="about-text">
                    Klinikalya merupakan fasilitas pelayanan kesehatan
                    yang berkomitmen memberikan pelayanan kesehatan
                    kepada masyarakat dengan mengutamakan kualitas,
                    kenyamanan, dan kepuasan pasien.
                </p>
                <p class="about-text">
                    Kami menyediakan berbagai layanan kesehatan yang
                    didukung oleh tenaga medis profesional, dokter,
                    serta ketersediaan obat-obatan untuk membantu
                    memenuhi kebutuhan kesehatan pasien.
                </p>
                <p class="about-text">
                    Melalui sistem informasi Klinikalya, kami berupaya
                    meningkatkan pengelolaan data pasien, dokter,
                    jadwal praktik, kunjungan, dan persediaan obat
                    agar pelayanan dapat berjalan lebih efektif
                    dan terorganisasi.
                </p>
            </div>
        </div>
    </section>
    <!-- VISI DAN MISI -->
    <section class="about-section">
        <div class="text-center mb-4">
            <h3 class="section-title">Visi dan Misi</h3>
            <p class="section-subtitle">
                Komitmen kami dalam memberikan pelayanan kesehatan.
            </p>
        </div>
        <div class="row g-4">
            <!-- VISI -->
            <div class="col-12 col-md-6">
                <div class="card about-card p-4">
                    <div class="about-icon">
                        <i class="bi bi-eye"></i>
                    </div>
                    <h4 class="section-title mb-3">
                        Visi
                    </h4>
                    <p class="about-text mb-0">
                        Menjadi klinik pelayanan kesehatan yang
                        profesional, terpercaya, dan mengutamakan
                        keselamatan serta kepuasan pasien.
                    </p>
                </div>
            </div>
            <!-- MISI -->
            <div class="col-12 col-md-6">
                <div class="card about-card p-4">
                    <div class="about-icon">
                        <i class="bi bi-bullseye"></i>
                    </div>
                    <h4 class="section-title mb-3">
                        Misi
                    </h4>
                    <ul class="about-text mb-0">
                        <li>
                            Memberikan pelayanan kesehatan yang
                            berkualitas dan profesional.
                        </li>
                        <li>
                            Mengutamakan keselamatan dan kenyamanan pasien.
                        </li>
                        <li>
                            Menyediakan tenaga medis yang kompeten.
                        </li>
                        <li>
                            Mengelola data dan administrasi klinik
                            secara efektif.
                        </li>
                        <li>
                            Meningkatkan kualitas pelayanan secara
                            berkelanjutan.
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- LAYANAN KLINIK -->
    <section class="about-section">
        <div class="text-center mb-4">
            <h3 class="section-title">Layanan Klinik</h3>
            <p class="section-subtitle">
                Beberapa layanan yang tersedia di Klinikalya.
            </p>
        </div>
        <div class="row g-4">
            <div class="col-12 col-md-4">
                <div class="card about-card p-4 text-center">
                    <div class="about-icon mx-auto">
                        <i class="bi bi-person-badge"></i>
                    </div>
                    <h5 class="fw-bold">Pelayanan Dokter</h5>
                    <p class="text-muted mb-0">
                        Informasi dokter dan jadwal praktik
                        untuk membantu pasien memperoleh pelayanan.
                    </p>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card about-card p-4 text-center">
                    <div class="about-icon mx-auto">
                        <i class="bi bi-capsule"></i>
                    </div>
                    <h5 class="fw-bold">Informasi Obat</h5>
                    <p class="text-muted mb-0">
                        Informasi obat, merk, kategori,
                        harga, dan ketersediaan stok.
                    </p>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card about-card p-4 text-center">
                    <div class="about-icon mx-auto">
                        <i class="bi bi-clipboard2-pulse"></i>
                    </div>
                    <h5 class="fw-bold">Pemeriksaan Kesehatan</h5>
                    <p class="text-muted mb-0">
                        Pelayanan pemeriksaan dan pengelolaan
                        kunjungan pasien.
                    </p>
                </div>
            </div>
        </div>
    </section>
    <!-- PENUTUP -->
    <section class="about-banner text-center">
        <h4 class="section-title mb-3">
            Terima Kasih Telah Mempercayai Klinikalya
        </h4>
        <p class="text-muted mb-0">
            Kami berkomitmen untuk terus meningkatkan kualitas
            pelayanan demi kesehatan dan kenyamanan masyarakat.
        </p>
    </section>
</div>
<?php
require_once __DIR__ . '/../component/landing/footer.php';
require_once __DIR__ . '/../component/footerjs.php';
?>
