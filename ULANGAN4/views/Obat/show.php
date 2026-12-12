<?php
$judul = 'Detail Obat';
$zona = 'user';
require_once __DIR__ . '/../component/header.php';
$flash = getFlash();
// Mengambil data dari controller
$obat = $obat ?? [];
if (is_object($obat)) {
    $obat = (array) $obat;
}
$idobat = (int) ($obat['idobat'] ?? 0);
$idmerk = (int) ($obat['idmerk'] ?? 0);
$idkategori = (int) ($obat['idkategori'] ?? 0);
$namaobat = $obat['namaobat'] ?? '-';
$namamerk = $obat['namamerk'] ?? '-';
$namakategori = $obat['namakategori'] ?? '-';
$harga = (int) ($obat['harga'] ?? 0);
$tanggalstok = $obat['tanggalstok'] ?? '';
$stok = (int) ($obat['stok'] ?? 0);
$foto = $obat['foto'] ?? '';
$inisial = function_exists('mb_substr')
    ? mb_strtoupper(mb_substr($namaobat, 0, 1))
    : strtoupper(substr($namaobat, 0, 1));
?>
<style>
body{background:#f4f6f9}
.dashboard-layout{display:flex;min-height:100vh}
.dashboard-main{flex:1;min-width:0}
.dashboard-content{padding:25px}
.page-heading{margin-bottom:22px}
.page-heading h4{font-weight:700;color:#333;margin-bottom:5px}
.page-heading p{color:#888;font-size:13px;margin-bottom:0}
.detail-card{border:none;border-radius:12px;box-shadow:0 3px 12px rgba(0,0,0,.06);margin-bottom:22px;height:100%}
.detail-card .card-header{background:white;border-bottom:1px solid #eee;padding:17px 20px;font-weight:600}
.detail-card .card-body{padding:22px}
.profile-card{text-align:center}
.profile-photo{width:180px;height:180px;border-radius:12px;object-fit:cover;border:1px solid #eee;margin-bottom:18px}
.profile-placeholder{width:180px;height:180px;border-radius:12px;display:flex;align-items:center;justify-content:center;margin:0 auto 18px;background:#e8f0fe;color:#0d6efd;font-size:65px;font-weight:700}
.profile-name{font-size:18px;font-weight:700;color:#333;margin-bottom:5px}
.profile-category{font-size:12px;color:#0d6efd;margin-bottom:10px}
.profile-id{font-size:12px;color:#999;margin-bottom:18px}
.detail-item{padding:13px 0;border-bottom:1px solid #f0f0f0}
.detail-item:last-child{border-bottom:none}
.detail-label{font-size:12px;color:#999;margin-bottom:5px}
.detail-value{font-size:13px;color:#444;font-weight:500;overflow-wrap:anywhere}
.price-value{color:#198754;font-size:16px;font-weight:700}
.stock-value{display:inline-block;font-size:12px;font-weight:600;padding:6px 12px;border-radius:20px}
.info-card{border:none;border-radius:12px;box-shadow:0 3px 12px rgba(0,0,0,.05);margin-bottom:22px}
.info-card .card-header{background:white;border-bottom:1px solid #eee;padding:17px 20px;font-weight:600}
.info-card .card-body{padding:20px}
@media (max-width:768px){.dashboard-content{padding:15px}.detail-card .card-body,.info-card .card-body{padding:16px}}
</style>
<div class="dashboard-layout">
    <?php require_once __DIR__ . '/../component/user/sidebar.php'; ?>
    <div class="dashboard-main">
        <?php require_once __DIR__ . '/../component/user/navbar.php'; ?>
        <div class="dashboard-content">
            <?php if ($flash): ?>
                <div class="alert alert-<?= htmlspecialchars($flash['type']) ?> alert-dismissible fade show small">
                    <?= htmlspecialchars($flash['message']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <!-- =====================================
                 HEADING HALAMAN
            ====================================== -->
            <div class="page-heading">
                <h4>
                    <i class="bi bi-capsule text-primary me-2"></i>
                    Detail Obat
                </h4>
                <p>Informasi lengkap data obat KlinikAhmadi.</p>
            </div>
            <!-- =====================================
                 PROFIL DAN INFORMASI OBAT
            ====================================== -->
            <div class="row g-3 mb-2">
                <!-- PROFIL OBAT -->
                <div class="col-lg-4">
                    <div class="card detail-card">
                        <div class="card-header">
                            <i class="bi bi-capsule-pill text-primary me-2"></i>
                            Profil Obat
                        </div>
                        <div class="card-body profile-card">
                            <?php if (!empty($foto)): ?>
                                <img
                                    src="assets/images/obat/<?= htmlspecialchars(basename($foto)) ?>"
                                    class="profile-photo"
                                    alt="Foto obat"
                                >
                            <?php else: ?>
                                <div class="profile-placeholder">
                                    <?= htmlspecialchars($inisial) ?>
                                </div>
                            <?php endif; ?>
                            <div class="profile-name">
                                <?= htmlspecialchars($namaobat) ?>
                            </div>
                            <div class="profile-category">
                                <i class="bi bi-tags me-1"></i>
                                <?= htmlspecialchars($namakategori) ?>
                            </div>
                            <div class="profile-id">
                                ID Obat: #<?= $idobat ?>
                            </div>
                            <a
                                href="index.php?module=obat&action=edit&id=<?= $idobat ?>"
                                class="btn btn-primary btn-sm w-100"
                            >
                                <i class="bi bi-pencil-square me-1"></i>
                                Edit Data Obat
                            </a>
                        </div>
                    </div>
                </div>
                <!-- INFORMASI OBAT -->
                <div class="col-lg-8">
                    <div class="card detail-card">
                        <div class="card-header">
                            <i class="bi bi-info-circle text-primary me-2"></i>
                            Informasi Obat
                        </div>
                        <div class="card-body">
                            <div class="detail-item">
                                <div class="detail-label">
                                    Nama Obat
                                </div>
                                <div class="detail-value">
                                    <?= htmlspecialchars($namaobat) ?>
                                </div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">
                                    Merk Obat
                                </div>
                                <div class="detail-value">
                                    <?= htmlspecialchars($namamerk) ?>
                                </div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">
                                    Kategori Obat
                                </div>
                                <div class="detail-value">
                                    <?= htmlspecialchars($namakategori) ?>
                                </div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">
                                    Harga Obat
                                </div>
                                <div class="detail-value price-value">
                                    Rp <?= number_format($harga, 0, ',', '.') ?>
                                </div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">
                                    Tanggal Stok
                                </div>
                                <div class="detail-value">
                                    <?= !empty($tanggalstok)
                                        ? htmlspecialchars(date('d-m-Y', strtotime($tanggalstok)))
                                        : '<span class="text-muted">Belum diisi</span>' ?>
                                </div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">
                                    Jumlah Stok
                                </div>
                                <div class="detail-value">
                                    <?php if ($stok <= 0): ?>
                                        <span class="stock-value bg-danger-subtle text-danger">
                                            Stok Habis
                                        </span>
                                    <?php elseif ($stok <= 10): ?>
                                        <span class="stock-value bg-warning-subtle text-warning">
                                            <?= number_format($stok) ?> unit - Stok Menipis
                                        </span>
                                    <?php else: ?>
                                        <span class="stock-value bg-success-subtle text-success">
                                            <?= number_format($stok) ?> unit - Tersedia
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">
                                    ID Obat
                                </div>
                                <div class="detail-value">
                                    #<?= $idobat ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- =====================================
                 INFORMASI TAMBAHAN
            ====================================== -->
            <div class="card info-card">
                <div class="card-header">
                    <i class="bi bi-clipboard2-check text-primary me-2"></i>
                    Ringkasan Ketersediaan Obat
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="detail-label">
                                Status Ketersediaan
                            </div>
                            <div class="detail-value">
                                <?php if ($stok <= 0): ?>
                                    <span class="badge bg-danger">
                                        Tidak Tersedia
                                    </span>
                                <?php elseif ($stok <= 10): ?>
                                    <span class="badge bg-warning text-dark">
                                        Stok Menipis
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-success">
                                        Tersedia
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="detail-label">
                                Total Nilai Persediaan
                            </div>
                            <div class="detail-value price-value">
                                Rp <?= number_format($harga * $stok, 0, ',', '.') ?>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="detail-label">
                                Jumlah Stok
                            </div>
                            <div class="detail-value">
                                <?= number_format($stok) ?> unit
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- =====================================
                 TOMBOL KEMBALI
            ====================================== -->
            <div class="d-flex justify-content-start mb-3">
                <a
                    href="index.php?module=obat&action=index"
                    class="btn btn-secondary btn-sm"
                >
                    <i class="bi bi-arrow-left me-1"></i>
                    Kembali ke Data Obat
                </a>
            </div>
        </div>
        <?php require_once __DIR__ . '/../component/user/footer.php'; ?>
    </div>
</div>
<?php require_once __DIR__ . '/../component/footerjs.php'; ?>
