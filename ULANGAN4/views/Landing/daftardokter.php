<?php
$judul = 'Daftar Dokter - Klinikalya';
$zona = 'public';
require_once __DIR__ . '/../component/header.php';
require_once __DIR__ . '/../component/landing/navbar.php';
?>
<style>
.page-hero{background:linear-gradient(120deg,#0d6efd,#084298);color:white;padding:35px;border-radius:12px;margin-bottom:30px}
.page-hero h1{font-size:27px;font-weight:700}
.page-hero p{font-size:13px;line-height:1.8;margin-bottom:0}
.section-title{font-size:20px;font-weight:700;margin-bottom:5px}
.section-subtitle{color:#6c757d;margin-bottom:20px;font-size:14px}
.info-card{border:0;border-radius:10px;box-shadow:0 2px 10px rgba(0,0,0,.07);height:100%;transition:.2s}
.info-card:hover{transform:translateY(-4px);box-shadow:0 5px 16px rgba(0,0,0,.12)}
.doctor-photo,.doctor-placeholder{width:100%;height:210px;border-radius:8px;background:#f1f3f5}
.doctor-photo{object-fit:cover}
.doctor-placeholder{color:#adb5bd}
.doctor-name{font-size:15px;font-weight:700;margin-bottom:5px}
.doctor-specialist{font-size:13px;color:#6c757d;margin-bottom:15px}
.section-space{margin-bottom:35px}
@media (max-width:576px){.page-hero{padding:25px 20px}.page-hero h1{font-size:23px}.doctor-photo,.doctor-placeholder{height:155px}.doctor-name{font-size:13px}.doctor-specialist{font-size:12px}}
</style>
<div class="container-fluid px-3 px-md-4 py-4">
    <!-- HERO SECTION -->
    <section class="page-hero">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-light text-primary mb-3">
                    <i class="bi bi-person-badge"></i>
                    Tenaga Medis Klinikalya
                </span>
                <h1>Daftar Dokter Kami</h1>
                <p>
                    Kenali dokter profesional yang siap memberikan
                    pelayanan dan pemeriksaan kesehatan di Klinikalya.
                    Temukan informasi dokter sesuai bidang spesialisasinya.
                </p>
            </div>
            <div class="col-lg-4 text-center mt-3 mt-lg-0">
                <i class="bi bi-people-fill"
                   style="font-size: 100px; opacity: .9;"></i>
            </div>
        </div>
    </section>
    <!-- DAFTAR DOKTER -->
    <section class="section-space">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 class="section-title">Dokter Klinikalya</h2>
                <p class="section-subtitle mb-0">
                    Informasi seluruh dokter yang tersedia.
                </p>
            </div>
            <a href="index.php?module=landing&action=home"
               class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i>
                Beranda
            </a>
        </div>
        <div class="row g-3">
            <?php if (!empty($dokter)): ?>
                <?php foreach ($dokter as $row): ?>
                    <div class="col-6 col-md-3">
                        <div class="card info-card p-2">
                            <!-- FOTO DOKTER -->
                            <?php if (!empty($row['foto'])): ?>
                                <img
                                    src="assets/images/dokter/<?= htmlspecialchars(basename($row['foto'])) ?>"
                                    class="doctor-photo"
                                    alt="<?= htmlspecialchars($row['namadokter']) ?>"
                                >
                            <?php else: ?>
                                <div class="doctor-placeholder d-flex align-items-center justify-content-center">
                                    <i class="bi bi-person-circle"
                                       style="font-size: 65px;"></i>
                                </div>
                            <?php endif; ?>
                            <!-- INFORMASI DOKTER -->
                            <div class="card-body px-2 pb-2">
                                <h6 class="doctor-name">
                                    <?= htmlspecialchars($row['namadokter']) ?>
                                </h6>
                                <p class="doctor-specialist">
                                    <i class="bi bi-award text-primary"></i>
                                    <?= htmlspecialchars($row['spesialis'] ?? '-') ?>
                                </p>
                                <a
                                    href="index.php?module=landing&action=detildokter&id=<?= (int) $row['iddokter'] ?>"
                                    class="btn btn-primary btn-sm w-100"
                                >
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
                        <i class="bi bi-info-circle"></i>
                        Belum ada data dokter yang tersedia.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <!-- CALL TO ACTION -->
    <section class="bg-primary text-white rounded-3 p-4 text-center mb-4">
        <h4 class="fw-bold">
            Butuh Informasi Lebih Lanjut?
        </h4>
        <p class="mb-3">
            Hubungi Klinikalya untuk mendapatkan informasi
            mengenai layanan dan jadwal pemeriksaan dokter.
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
