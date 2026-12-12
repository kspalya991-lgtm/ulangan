<?php
$judul = 'Beranda Klinikalya';
$zona = 'public';
require_once __DIR__ . '/../component/header.php';
require_once __DIR__ . '/../component/landing/navbar.php';
?>
<style>
.hero{background:linear-gradient(120deg,#0d6efd,#084298);color:white;padding:65px 35px;border-radius:12px;margin-bottom:25px}
.hero h1{font-size:30px;font-weight:700}
.hero p{font-size:13px;max-width:650px;line-height:1.8}
.section-title{font-size:20px;font-weight:700;margin-bottom:5px}
.section-subtitle{color:#6c757d;margin-bottom:20px}
.info-card{border:0;border-radius:10px;box-shadow:0 2px 10px rgba(0,0,0,.07);height:100%;transition:.2s}
.info-card:hover{transform:translateY(-4px)}
.doctor-photo{width:100%;height:190px;object-fit:cover;background:#f1f3f5;border-radius:8px}
.medicine-photo{width:100%;height:155px;object-fit:contain;background:#f8f9fa;border-radius:8px;padding:10px}
.service-icon{font-size:30px;color:#0d6efd;margin-bottom:12px}
.service-card{border:1px solid #e9ecef;border-radius:10px;padding:20px;height:100%;background:white}
.section-space{margin-bottom:40px}
.price{color:#198754;font-weight:700}
@media (max-width:576px){.hero{padding:35px 20px}.hero h1{font-size:23px}}
</style>
<div class="container-fluid px-3 px-md-4 py-4">
    <!-- HERO SECTION -->
    <section class="hero">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-light text-primary mb-3">
                    <i class="bi bi-heart-pulse-fill"></i>
                    Selamat Datang di Klinikalya
                </span>
                <h1>
                    Kesehatan Anda,<br>
                    Prioritas Kami
                </h1>
                <p>
                    Klinikalya menyediakan layanan pemeriksaan kesehatan
                    dengan dukungan tenaga medis profesional dan pelayanan
                    yang ramah untuk masyarakat.
                </p>
                <a href="index.php?module=landing&action=daftardokter"
                   class="btn btn-light text-primary fw-semibold me-2">
                    <i class="bi bi-person-badge"></i>
                    Lihat Dokter
                </a>
                <a href="index.php?module=landing&action=daftarobat"
                   class="btn btn-outline-light fw-semibold">
                    <i class="bi bi-capsule"></i>
                    Daftar Obat
                </a>
            </div>
            <div class="col-lg-4 text-center mt-4 mt-lg-0">
                <i class="bi bi-hospital"
                   style="font-size: 130px; opacity: .9;"></i>
            </div>
        </div>
    </section>
    <!-- LAYANAN KLINIK -->
    <section class="section-space">
        <div class="text-center mb-4">
            <h2 class="section-title">Layanan Klinik</h2>
            <p class="section-subtitle">
                Berbagai layanan untuk mendukung kesehatan Anda.
            </p>
        </div>
        <div class="row g-3">
            <div class="col-md-4">
                <div class="service-card text-center">
                    <div class="service-icon">
                        <i class="bi bi-person-heart"></i>
                    </div>
                    <h6 class="fw-bold">Pemeriksaan Kesehatan</h6>
                    <p class="text-muted mb-0">
                        Layanan pemeriksaan kesehatan oleh dokter
                        sesuai jadwal praktik.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="service-card text-center">
                    <div class="service-icon">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <h6 class="fw-bold">Pendaftaran Checkup</h6>
                    <p class="text-muted mb-0">
                        Kemudahan mengajukan pendaftaran pemeriksaan
                        kesehatan di Klinikalya.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="service-card text-center">
                    <div class="service-icon">
                        <i class="bi bi-capsule-pill"></i>
                    </div>
                    <h6 class="fw-bold">Informasi Obat</h6>
                    <p class="text-muted mb-0">
                        Informasi berbagai jenis obat yang tersedia
                        di Klinikalya.
                    </p>
                </div>
            </div>
        </div>
    </section>
    <!-- DAFTAR DOKTER -->
    <section class="section-space">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 class="section-title">Dokter Kami</h2>
                <p class="section-subtitle mb-0">
                    Kenali dokter yang melayani pemeriksaan.
                </p>
            </div>
            <a href="index.php?module=landing&action=daftardokter"
               class="btn btn-outline-primary btn-sm">
                Lihat Semua
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <div class="row g-3">
            <?php if (!empty($dokter)): ?>
                <?php foreach ($dokter as $row): ?>
                    <div class="col-6 col-md-3">
                        <div class="card info-card p-2">
                            <?php if (!empty($row['foto'])): ?>
                                <img
                                    src="assets/images/dokter/<?= htmlspecialchars(basename($row['foto'])) ?>"
                                    class="doctor-photo"
                                    alt="<?= htmlspecialchars($row['namadokter']) ?>"
                                >
                            <?php else: ?>
                                <div class="doctor-photo d-flex align-items-center justify-content-center">
                                    <i class="bi bi-person-circle text-secondary"
                                       style="font-size: 65px;"></i>
                                </div>
                            <?php endif; ?>
                            <div class="card-body px-2 pb-2">
                                <h6 class="fw-bold mb-1">
                                    <?= htmlspecialchars($row['namadokter']) ?>
                                </h6>
                                <p class="text-muted mb-2">
                                    <?= htmlspecialchars($row['spesialis']) ?>
                                </p>
                                <a href="index.php?module=landing&action=detildokter&id=<?= (int) $row['iddokter'] ?>"
                                   class="btn btn-primary btn-sm w-100">
                                    <i class="bi bi-eye"></i>
                                    Detail Dokter
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        Belum ada data dokter yang tersedia.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <!-- DAFTAR OBAT -->
    <section class="section-space">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 class="section-title">Informasi Obat</h2>
                <p class="section-subtitle mb-0">
                    Lihat informasi obat yang tersedia.
                </p>
            </div>
            <a href="index.php?module=landing&action=daftarobat"
               class="btn btn-outline-primary btn-sm">
                Lihat Semua
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <div class="row g-3">
            <?php if (!empty($obat)): ?>
                <?php foreach ($obat as $row): ?>
                    <div class="col-6 col-md-3">
                        <div class="card info-card p-2">
                            <?php if (!empty($row['foto'])): ?>
                                <img
                                    src="assets/images/obat/<?= htmlspecialchars(basename($row['foto'])) ?>"
                                    class="medicine-photo"
                                    alt="<?= htmlspecialchars($row['namaobat']) ?>"
                                >
                            <?php else: ?>
                                <div class="medicine-photo d-flex align-items-center justify-content-center">
                                    <i class="bi bi-capsule text-secondary"
                                       style="font-size: 60px;"></i>
                                </div>
                            <?php endif; ?>
                            <div class="card-body px-2 pb-2">
                                <h6 class="fw-bold mb-1">
                                    <?= htmlspecialchars($row['namaobat']) ?>
                                </h6>
                                <p class="text-muted mb-1">
                                    <?= htmlspecialchars($row['namamerk'] ?? '-') ?>
                                </p>
                                <p class="price mb-0">
                                    Rp <?= number_format((float) $row['harga'], 0, ',', '.') ?>
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        Belum ada data obat yang tersedia.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <!-- CALL TO ACTION -->
    <section class="bg-primary text-white rounded-3 p-4 text-center mb-4">
        <h4 class="fw-bold">Butuh Informasi Lebih Lanjut?</h4>
        <p class="mb-3">
            Hubungi Klinikalya untuk mendapatkan informasi
            mengenai layanan dan jadwal pemeriksaan.
        </p>
        <a href="index.php?module=landing&action=kontak"
           class="btn btn-light text-primary fw-semibold">
            <i class="bi bi-telephone"></i>
            Hubungi Kami
        </a>
    </section>
</div>
<?php
require_once __DIR__ . '/../component/landing/footer.php';
require_once __DIR__ . '/../component/footerjs.php';
?>
