<?php
$judul = 'Data Dokter';
$zona = 'user';
require_once __DIR__ . '/../component/header.php';
$flash = getFlash();
$dataDokter = $dataDokter ?? [];
$statistik = $statistik ?? [];
$totalDokter = (int) ($statistik['total_dokter'] ?? count($dataDokter));
$totalFoto = (int) ($statistik['total_foto'] ?? 0);
$tanpaFoto = (int) ($statistik['tanpa_foto'] ?? ($totalDokter - $totalFoto));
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
.table-dokter{font-size:12px;vertical-align:middle;margin-bottom:0}
.table-dokter thead th{background:#f8f9fa;color:#666;font-weight:600;border-bottom:1px solid #eee;padding:13px 12px;white-space:nowrap}
.table-dokter tbody td{padding:12px;color:#555}
.dokter-info{display:flex;align-items:center;gap:10px;min-width:180px}
.dokter-avatar,.dokter-initial{width:38px;height:38px;border-radius:50%;flex-shrink:0}
.dokter-avatar{object-fit:cover;border:1px solid #eee}
.dokter-initial{display:flex;align-items:center;justify-content:center;background:#e8f0fe;color:#0d6efd;font-weight:700;font-size:15px}
.dokter-name{font-weight:600;color:#333;margin-bottom:3px}
.dokter-id{font-size:10px;color:#999}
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
                        <i class="bi bi-person-badge text-primary me-2"></i>
                        Data Dokter
                    </h4>
                    <p>Kelola data dokter KlinikAhmadi.</p>
                </div>
                <a
                    href="index.php?module=dokter&action=create"
                    class="btn btn-primary btn-sm"
                >
                    <i class="bi bi-plus-circle me-1"></i>
                    Tambah Dokter
                </a>
            </div>
            <!-- =====================================
                 STATISTIK DOKTER
            ====================================== -->
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="stat-icon bg-primary-subtle text-primary">
                                <i class="bi bi-person-badge"></i>
                            </div>
                            <div>
                                <p class="stat-label">Total Dokter</p>
                                <h5 class="stat-value">
                                    <?= number_format($totalDokter) ?>
                                </h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="stat-icon bg-success-subtle text-success">
                                <i class="bi bi-image"></i>
                            </div>
                            <div>
                                <p class="stat-label">Dokter dengan Foto</p>
                                <h5 class="stat-value">
                                    <?= number_format($totalFoto) ?>
                                </h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="stat-icon bg-warning-subtle text-warning">
                                <i class="bi bi-person-x"></i>
                            </div>
                            <div>
                                <p class="stat-label">Dokter Tanpa Foto</p>
                                <h5 class="stat-value">
                                    <?= number_format($tanpaFoto) ?>
                                </h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- =====================================
                 TABEL DATA DOKTER
            ====================================== -->
            <div class="card data-card">
                <div class="card-header">
                    <h6>
                        <i class="bi bi-table text-primary me-2"></i>
                        Daftar Dokter
                    </h6>
                    <div class="search-box">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white">
                                <i class="bi bi-search text-muted"></i>
                            </span>
                            <input
                                type="text"
                                id="searchDokter"
                                class="form-control"
                                placeholder="Cari nama, spesialis, nomor HP..."
                            >
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-dokter" id="tableDokter">
                            <thead>
                                <tr>
                                    <th width="50">No.</th>
                                    <th>Dokter</th>
                                    <th>Spesialis</th>
                                    <th>No. HP</th>
                                    <th>Alamat</th>
                                    <th width="135" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($dataDokter)): ?>
                                    <?php $no = 1; ?>
                                    <?php foreach ($dataDokter as $row): ?>
                                        <?php
                                        if (is_object($row)) {
                                            $row = (array) $row;
                                        }
                                        $id = (int) ($row['iddokter'] ?? 0);
                                        $nama = $row['namadokter'] ?? '-';
                                        $foto = $row['foto'] ?? '';
                                        $inisial = function_exists('mb_substr')
                                            ? mb_strtoupper(mb_substr($nama, 0, 1))
                                            : strtoupper(substr($nama, 0, 1));
                                        ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td>
                                                <div class="dokter-info">
                                                    <?php if (!empty($foto)): ?>
                                                        <img
                                                            src="assets/images/dokter/<?= htmlspecialchars(basename($foto)) ?>"
                                                            class="dokter-avatar"
                                                            alt="Foto dokter"
                                                        >
                                                    <?php else: ?>
                                                        <div class="dokter-initial">
                                                            <?= htmlspecialchars($inisial) ?>
                                                        </div>
                                                    <?php endif; ?>
                                                    <div>
                                                        <div class="dokter-name">
                                                            <?= htmlspecialchars($nama) ?>
                                                        </div>
                                                        <div class="dokter-id">
                                                            ID Dokter: #<?= $id ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <?= !empty($row['spesialis'])
                                                    ? htmlspecialchars($row['spesialis'])
                                                    : '<span class="text-muted">-</span>' ?>
                                            </td>
                                            <td>
                                                <?= !empty($row['nohp'])
                                                    ? htmlspecialchars($row['nohp'])
                                                    : '<span class="text-muted">-</span>' ?>
                                            </td>
                                            <td>
                                                <?= !empty($row['alamat'])
                                                    ? htmlspecialchars($row['alamat'])
                                                    : '<span class="text-muted">-</span>' ?>
                                            </td>
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center gap-1">
                                                    <!-- Detail -->
                                                    <a
                                                        href="index.php?module=dokter&action=show&id=<?= $id ?>"
                                                        class="btn btn-outline-info btn-action"
                                                        title="Detail Dokter"
                                                    >
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    <!-- Edit -->
                                                    <a
                                                        href="index.php?module=dokter&action=edit&id=<?= $id ?>"
                                                        class="btn btn-outline-primary btn-action"
                                                        title="Edit Dokter"
                                                    >
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <!-- Hapus -->
                                                    <form
                                                        action="index.php?module=dokter&action=delete"
                                                        method="POST"
                                                        class="d-inline"
                                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus dokter ini?')"
                                                    >
                                                        <input
                                                            type="hidden"
                                                            name="csrf_token"
                                                            value="<?= htmlspecialchars(csrfToken()) ?>"
                                                        >
                                                        <input
                                                            type="hidden"
                                                            name="iddokter"
                                                            value="<?= $id ?>"
                                                        >
                                                        <button
                                                            type="submit"
                                                            class="btn btn-outline-danger btn-action"
                                                            title="Hapus Dokter"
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
                                        <td colspan="6" class="empty-data">
                                            <i class="bi bi-person-x"></i>
                                            Belum ada data dokter.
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
                            Data dokter yang dicari tidak ditemukan.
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
    // PENCARIAN DATA DOKTER
    // =========================================
    const inputCari = document.getElementById('searchDokter');
    const tabel = document.getElementById('tableDokter');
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
