<?php
$judul = 'Detail Kategori';
$zona = 'user';
require_once __DIR__ . '/../component/header.php';
$flash = getFlash();
// Mengambil data dari controller
$kategori = $kategori ?? [];
$dataObat = $dataObat ?? [];
if (is_object($kategori)) {
    $kategori = (array) $kategori;
}
$idkategori = (int) ($kategori['idkategori'] ?? 0);
$namakategori = $kategori['namakategori'] ?? '-';
$jumlahobat = (int) ($kategori['jumlahobat'] ?? 0);
// Mengubah objek hasil query menjadi array
$dataObat = array_map(
    static fn($item) => is_object($item) ? (array) $item : $item,
    $dataObat
);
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
.profile-placeholder{width:180px;height:180px;border-radius:12px;display:flex;align-items:center;justify-content:center;margin:0 auto 18px;background:#e8f0fe;color:#0d6efd;font-size:65px;font-weight:700}
.profile-name{font-size:18px;font-weight:700;color:#333;margin-bottom:5px}
.profile-description{font-size:12px;color:#0d6efd;margin-bottom:10px}
.profile-id{font-size:12px;color:#999;margin-bottom:18px}
.detail-item{padding:13px 0;border-bottom:1px solid #f0f0f0}
.detail-item:last-child{border-bottom:none}
.detail-label{font-size:12px;color:#999;margin-bottom:5px}
.detail-value{font-size:13px;color:#444;font-weight:500;overflow-wrap:anywhere}
.history-card{border:none;border-radius:12px;box-shadow:0 3px 12px rgba(0,0,0,.05);margin-bottom:22px}
.history-card .card-header{background:white;border-bottom:1px solid #eee;padding:17px 20px;font-weight:600}
.history-card .card-body{padding:20px}
.table-history{font-size:12px;vertical-align:middle;margin-bottom:0}
.table-history thead th{background:#f8f9fa;color:#666;font-weight:600;padding:12px;white-space:nowrap}
.table-history tbody td{padding:12px;color:#555}
.empty-history{text-align:center;padding:30px 15px!important;color:#999!important}
.empty-history i{display:block;font-size:30px;margin-bottom:8px}
.history-count{font-size:11px;background:#e8f0fe;color:#0d6efd;padding:4px 9px;border-radius:20px;margin-left:5px}
@media (max-width:768px){.dashboard-content{padding:15px}.detail-card .card-body,.history-card .card-body{padding:16px}}
</style>
<div class="dashboard-layout">
    <?php require_once __DIR__ . '/../component/user/sidebar.php'; ?>
    <div class="dashboard-main">
        <?php require_once __DIR__ . '/../component/user/navbar.php'; ?>
        <div class="dashboard-content">
            <?php if ($flash): ?>
                <div class="alert alert-<?= htmlspecialchars($flash['type']) ?> alert-dismissible fade show small">
                    <?= htmlspecialchars($flash['message']) ?>
                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>
                </div>
            <?php endif; ?>
            <!-- =====================================
                 HEADING HALAMAN
            ====================================== -->
            <div class="page-heading">
                <h4>
                    <i class="bi bi-grid-fill text-primary me-2"></i>
                    Detail Kategori Obat
                </h4>
                <p>
                    Informasi kategori dan daftar obat yang menggunakan kategori ini.
                </p>
            </div>
            <!-- =====================================
                 PROFIL DAN INFORMASI KATEGORI
            ====================================== -->
            <div class="row g-3 mb-2">
                <!-- PROFIL KATEGORI -->
                <div class="col-lg-4">
                    <div class="card detail-card">
                        <div class="card-header">
                            <i class="bi bi-bookmark-star text-primary me-2"></i>
                            Profil Kategori
                        </div>
                        <div class="card-body profile-card">
                            <div class="profile-placeholder">
                                <i class="bi bi-grid-fill"></i>
                            </div>
                            <div class="profile-name">
                                <?= htmlspecialchars($namakategori) ?>
                            </div>
                            <div class="profile-description">
                                <i class="bi bi-capsule me-1"></i>
                                Kategori Obat
                            </div>
                            <div class="profile-id">
                                ID Kategori: #<?= $idkategori ?>
                            </div>
                            <a
                                href="index.php?module=kategori&action=edit&id=<?= $idkategori ?>"
                                class="btn btn-primary btn-sm w-100"
                            >
                                <i class="bi bi-pencil-square me-1"></i>
                                Edit Data Kategori
                            </a>
                        </div>
                    </div>
                </div>
                <!-- INFORMASI KATEGORI -->
                <div class="col-lg-8">
                    <div class="card detail-card">
                        <div class="card-header">
                            <i class="bi bi-info-circle text-primary me-2"></i>
                            Informasi Kategori
                        </div>
                        <div class="card-body">
                            <div class="detail-item">
                                <div class="detail-label">
                                    Nama Kategori
                                </div>
                                <div class="detail-value">
                                    <?= htmlspecialchars($namakategori) ?>
                                </div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">
                                    ID Kategori
                                </div>
                                <div class="detail-value">
                                    #<?= $idkategori ?>
                                </div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">
                                    Jumlah Obat
                                </div>
                                <div class="detail-value">
                                    <span class="badge bg-primary">
                                        <?= $jumlahobat ?> Obat
                                    </span>
                                </div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">
                                    Status Penggunaan
                                </div>
                                <div class="detail-value">
                                    <?php if ($jumlahobat > 0): ?>
                                        <span class="badge bg-success-subtle text-success">
                                            Digunakan oleh data obat
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary-subtle text-secondary">
                                            Belum digunakan
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- =====================================
                 DAFTAR OBAT BERDASARKAN KATEGORI
            ====================================== -->
            <div class="card history-card">
                <div class="card-header">
                    <i class="bi bi-capsule text-primary me-2"></i>
                    Daftar Obat
                    <span class="history-count">
                        <?= count($dataObat) ?> obat
                    </span>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-history">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Obat</th>
                                    <th>Merk</th>
                                    <th>Harga</th>
                                    <th>Tanggal Stok</th>
                                    <th>Stok</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($dataObat)): ?>
                                    <?php foreach ($dataObat as $no => $row): ?>
                                        <tr>
                                            <td>
                                                <?= $no + 1 ?>
                                            </td>
                                            <td>
                                                <span class="fw-semibold">
                                                    <?= htmlspecialchars($row['namaobat'] ?? '-') ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars($row['namamerk'] ?? '-') ?>
                                            </td>
                                            <td>
                                                Rp <?= number_format(
                                                    (int) ($row['harga'] ?? 0),
                                                    0,
                                                    ',',
                                                    '.'
                                                ) ?>
                                            </td>
                                            <td>
                                                <?= !empty($row['tanggalstok'])
                                                    ? date('d-m-Y', strtotime($row['tanggalstok']))
                                                    : '-' ?>
                                            </td>
                                            <td>
                                                <span class="badge bg-info-subtle text-info">
                                                    <?= (int) ($row['stok'] ?? 0) ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="empty-history">
                                            <i class="bi bi-inbox"></i>
                                            Belum ada obat yang menggunakan kategori ini.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- =====================================
                 TOMBOL KEMBALI
            ====================================== -->
            <div class="d-flex justify-content-start mb-3">
                <a
                    href="index.php?module=kategori&action=index"
                    class="btn btn-secondary btn-sm"
                >
                    <i class="bi bi-arrow-left me-1"></i>
                    Kembali ke Data Kategori
                </a>
            </div>
        </div>
        <?php require_once __DIR__ . '/../component/user/footer.php'; ?>
    </div>
</div>
<?php require_once __DIR__ . '/../component/footerjs.php'; ?>
