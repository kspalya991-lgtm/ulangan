<?php
$judul = 'Data Obat';
$zona = 'user';
require_once __DIR__ . '/../component/header.php';
$flash = getFlash();
$dataObat = $dataObat ?? [];
$statistik = $statistik ?? [];
$totalObat = (int) ($statistik['total_obat'] ?? count($dataObat));
$totalFoto = (int) ($statistik['total_foto'] ?? 0);
$tanpaFoto = (int) ($statistik['tanpa_foto'] ?? ($totalObat - $totalFoto));
$totalStok = (int) ($statistik['total_stok'] ?? 0);
?>
<style>
body{background:#f4f6f9}
.dashboard-layout{display:flex;min-height:100vh}
.dashboard-main{flex:1;min-width:0}
.dashboard-content{padding:25px}
.page-heading{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:15px;margin-bottom:22px}
.page-heading h4{font-weight:700;color:#333;margin-bottom:5px}
.page-heading p{color:#888;font-size:13px;margin-bottom:0}
.stat-card{border:none;border-radius:12px;box-shadow:0 3px 12px rgba(0,0,0,.05);height:100%}
.stat-card .card-body{padding:20px;display:flex;align-items:center;gap:15px}
.stat-icon{width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:21px;flex-shrink:0}
.stat-label{color:#888;font-size:12px;margin-bottom:4px}
.stat-value{color:#333;font-size:23px;font-weight:700;margin-bottom:0}
.data-card{border:none;border-radius:12px;box-shadow:0 3px 12px rgba(0,0,0,.05);margin-top:22px}
.data-card .card-header{background:white;border-bottom:1px solid #eee;padding:17px 20px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px}
.data-card .card-header h6{font-weight:700;margin:0;color:#333}
.data-card .card-body{padding:20px}
.search-box{max-width:280px}
.search-box .form-control{font-size:12px}
.table-obat{font-size:12px;vertical-align:middle;margin-bottom:0}
.table-obat thead th{background:#f8f9fa;color:#666;font-weight:600;border-bottom:1px solid #eee;padding:13px 12px;white-space:nowrap}
.table-obat tbody td{padding:12px;color:#555}
.obat-info{display:flex;align-items:center;gap:10px;min-width:180px}
.obat-avatar,.obat-initial{width:42px;height:42px;border-radius:8px;flex-shrink:0}
.obat-avatar{object-fit:cover;border:1px solid #eee}
.obat-initial{display:flex;align-items:center;justify-content:center;background:#e8f0fe;color:#0d6efd;font-weight:700;font-size:17px}
.obat-name{font-weight:600;color:#333;margin-bottom:3px}
.obat-id{font-size:10px;color:#999}
.obat-price{font-weight:600;color:#198754;white-space:nowrap}
.stock-badge{font-size:11px;padding:5px 9px}
.btn-action{width:29px;height:29px;display:inline-flex;align-items:center;justify-content:center;border-radius:6px;font-size:12px;padding:0}
.empty-data{text-align:center;padding:35px 15px!important;color:#999!important}
.empty-data i{display:block;font-size:35px;margin-bottom:8px}
@media (max-width:768px){.dashboard-content{padding:15px}.data-card .card-body{padding:12px}.page-heading{align-items:flex-start}}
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
                <div>
                    <h4>
                        <i class="bi bi-capsule text-primary me-2"></i>
                        Data Obat
                    </h4>
                    <p>Kelola data obat KlinikAhmadi.</p>
                </div>
                <a
                    href="index.php?module=obat&action=create"
                    class="btn btn-primary btn-sm"
                >
                    <i class="bi bi-plus-circle me-1"></i>
                    Tambah Obat
                </a>
            </div>
            <!-- =====================================
                 STATISTIK OBAT
            ====================================== -->
            <div class="row g-3">
                <div class="col-md-3">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="stat-icon bg-primary-subtle text-primary">
                                <i class="bi bi-capsule"></i>
                            </div>
                            <div>
                                <p class="stat-label">Total Obat</p>
                                <h5 class="stat-value">
                                    <?= number_format($totalObat) ?>
                                </h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="stat-icon bg-success-subtle text-success">
                                <i class="bi bi-image"></i>
                            </div>
                            <div>
                                <p class="stat-label">Obat dengan Foto</p>
                                <h5 class="stat-value">
                                    <?= number_format($totalFoto) ?>
                                </h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="stat-icon bg-warning-subtle text-warning">
                                <i class="bi bi-image-alt"></i>
                            </div>
                            <div>
                                <p class="stat-label">Obat Tanpa Foto</p>
                                <h5 class="stat-value">
                                    <?= number_format($tanpaFoto) ?>
                                </h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="stat-icon bg-info-subtle text-info">
                                <i class="bi bi-box-seam"></i>
                            </div>
                            <div>
                                <p class="stat-label">Total Stok</p>
                                <h5 class="stat-value">
                                    <?= number_format($totalStok) ?>
                                </h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- =====================================
                 TABEL DATA OBAT
            ====================================== -->
            <div class="card data-card">
                <div class="card-header">
                    <h6>
                        <i class="bi bi-table text-primary me-2"></i>
                        Daftar Obat
                    </h6>
                    <div class="search-box">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white">
                                <i class="bi bi-search text-muted"></i>
                            </span>
                            <input
                                type="text"
                                id="searchObat"
                                class="form-control"
                                placeholder="Cari nama obat, merk, kategori..."
                            >
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-obat" id="tableObat">
                            <thead>
                                <tr>
                                    <th width="50">No.</th>
                                    <th>Obat</th>
                                    <th>Merk</th>
                                    <th>Kategori</th>
                                    <th>Harga</th>
                                    <th>Tanggal Stok</th>
                                    <th>Stok</th>
                                    <th width="135" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($dataObat)): ?>
                                    <?php $no = 1; ?>
                                    <?php foreach ($dataObat as $row): ?>
                                        <?php
                                        if (is_object($row)) {
                                            $row = (array) $row;
                                        }
                                        $id = (int) ($row['idobat'] ?? 0);
                                        $nama = $row['namaobat'] ?? '-';
                                        $foto = $row['foto'] ?? '';
                                        $merk = $row['namamerk'] ?? '-';
                                        $kategori = $row['namakategori'] ?? '-';
                                        $harga = (int) ($row['harga'] ?? 0);
                                        $tanggalstok = $row['tanggalstok'] ?? '';
                                        $stok = (int) ($row['stok'] ?? 0);
                                        $inisial = function_exists('mb_substr')
                                            ? mb_strtoupper(mb_substr($nama, 0, 1))
                                            : strtoupper(substr($nama, 0, 1));
                                        ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td>
                                                <div class="obat-info">
                                                    <?php if (!empty($foto)): ?>
                                                        <img
                                                            src="assets/images/obat/<?= htmlspecialchars(basename($foto)) ?>"
                                                            class="obat-avatar"
                                                            alt="Foto obat"
                                                        >
                                                    <?php else: ?>
                                                        <div class="obat-initial">
                                                            <?= htmlspecialchars($inisial) ?>
                                                        </div>
                                                    <?php endif; ?>
                                                    <div>
                                                        <div class="obat-name">
                                                            <?= htmlspecialchars($nama) ?>
                                                        </div>
                                                        <div class="obat-id">
                                                            ID Obat: #<?= $id ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars($merk) ?>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars($kategori) ?>
                                            </td>
                                            <td>
                                                <span class="obat-price">
                                                    Rp <?= number_format($harga, 0, ',', '.') ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?= !empty($tanggalstok)
                                                    ? htmlspecialchars(date('d-m-Y', strtotime($tanggalstok)))
                                                    : '<span class="text-muted">-</span>' ?>
                                            </td>
                                            <td>
                                                <?php if ($stok <= 0): ?>
                                                    <span class="badge bg-danger-subtle text-danger stock-badge">
                                                        Habis
                                                    </span>
                                                <?php elseif ($stok <= 10): ?>
                                                    <span class="badge bg-warning-subtle text-warning stock-badge">
                                                        <?= number_format($stok) ?> unit
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-success-subtle text-success stock-badge">
                                                        <?= number_format($stok) ?> unit
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center gap-1">
                                                    <!-- Detail -->
                                                    <a
                                                        href="index.php?module=obat&action=show&id=<?= $id ?>"
                                                        class="btn btn-outline-info btn-action"
                                                        title="Detail Obat"
                                                    >
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    <!-- Edit -->
                                                    <a
                                                        href="index.php?module=obat&action=edit&id=<?= $id ?>"
                                                        class="btn btn-outline-primary btn-action"
                                                        title="Edit Obat"
                                                    >
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <!-- Hapus -->
                                                    <form
                                                        action="index.php?module=obat&action=delete"
                                                        method="POST"
                                                        class="d-inline"
                                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus obat ini?')"
                                                    >
                                                        <input
                                                            type="hidden"
                                                            name="csrf_token"
                                                            value="<?= htmlspecialchars(csrfToken()) ?>"
                                                        >
                                                        <input
                                                            type="hidden"
                                                            name="idobat"
                                                            value="<?= $id ?>"
                                                        >
                                                        <button
                                                            type="submit"
                                                            class="btn btn-outline-danger btn-action"
                                                            title="Hapus Obat"
                                                        >
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="empty-data">
                                            <i class="bi bi-capsule"></i>
                                            Belum ada data obat.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                        <div
                            id="hasilPencarianKosong"
                            class="text-center text-muted small py-4 d-none"
                        >
                            <i class="bi bi-search fs-4 d-block mb-2"></i>
                            Data obat yang dicari tidak ditemukan.
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php require_once __DIR__ . '/../component/user/footer.php'; ?>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // =========================================
    // PENCARIAN DATA OBAT
    // =========================================
    const inputCari = document.getElementById('searchObat');
    const tabel = document.getElementById('tableObat');
    const baris = tabel.querySelectorAll('tbody tr');
    const hasilKosong = document.getElementById('hasilPencarianKosong');
    inputCari.addEventListener('input', function () {
        const kataKunci = this.value.toLowerCase().trim();
        let jumlahTampil = 0;
        baris.forEach(function (row) {
            const teks = row.innerText.toLowerCase();
            if (teks.includes(kataKunci)) {
                row.style.display = '';
                jumlahTampil++;
            } else {
                row.style.display = 'none';
            }
        });
        hasilKosong.classList.toggle(
            'd-none',
            jumlahTampil > 0 || baris.length === 0
        );
    });
});
</script>
<?php require_once __DIR__ . '/../component/footerjs.php'; ?>
