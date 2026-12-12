<?php
$judul = 'Data Pengguna';
$zona = 'user';
require_once __DIR__ . '/../component/header.php';
$flash = getFlash();
$totalUser = count($dataUser ?? []);
$totalFoto = 0;
foreach ($dataUser ?? [] as $row) {
    if (!empty($row['foto'])) {
        $totalFoto++;
    }
}
?>
<style>
body{background:#f4f6f9}
.dashboard-layout{display:flex;min-height:100vh}
.dashboard-main{flex:1;min-width:0}
.dashboard-content{padding:25px}
.page-heading{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:22px}
.page-heading h4{font-weight:700;color:#333;margin-bottom:5px}
.page-heading p{color:#888;font-size:13px;margin-bottom:0}
.stat-card,.data-card{border:none;border-radius:12px;box-shadow:0 3px 12px rgba(0,0,0,.06);height:100%}
.stat-card .card-body{padding:18px}
.stat-icon{width:42px;height:42px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:20px}
.stat-number{font-size:24px;font-weight:700;margin-bottom:2px;color:#333}
.stat-label{font-size:12px;color:#888}
.data-card .card-header{background:white;border-bottom:1px solid #eee;padding:16px 18px;font-weight:600}
.table-user{font-size:12px;margin-bottom:0}
.table-user th{background:#f8f9fa;color:#555;white-space:nowrap;font-weight:600}
.table-user td,.table-user th{padding:11px 12px;vertical-align:middle}
.user-avatar{width:38px;height:38px;border-radius:50%;object-fit:cover}
.user-initial{width:38px;height:38px;border-radius:50%;background:#e7f0ff;color:#0d6efd;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px}
.btn-action{width:29px;height:29px;display:inline-flex;align-items:center;justify-content:center;padding:0;font-size:12px}
.search-box{max-width:280px}
.empty-data{padding:30px!important;text-align:center;color:#888}
@media (max-width:768px){.dashboard-content{padding:15px}.search-box{max-width:100%;width:100%}}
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
            <div class="page-heading">
                <div>
                    <h4><i class="bi bi-people text-primary me-2"></i>Data Pengguna</h4>
                    <p>Kelola akun pengguna Sistem Informasi Klinikalya.</p>
                </div>
                <a href="index.php?module=user&action=create" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Pengguna
                </a>
            </div>
            <!-- Statistik -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-4">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="stat-icon bg-primary-subtle text-primary mb-3">
                                <i class="bi bi-people"></i>
                            </div>
                            <div class="stat-number"><?= number_format($totalUser) ?></div>
                            <div class="stat-label">Total Pengguna</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="stat-icon bg-success-subtle text-success mb-3">
                                <i class="bi bi-person-bounding-box"></i>
                            </div>
                            <div class="stat-number"><?= number_format($totalFoto) ?></div>
                            <div class="stat-label">Memiliki Foto</div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="stat-icon bg-warning-subtle text-warning mb-3">
                                <i class="bi bi-person"></i>
                            </div>
                            <div class="stat-number"><?= number_format($totalUser - $totalFoto) ?></div>
                            <div class="stat-label">Tanpa Foto</div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Tabel Pengguna -->
            <div class="card data-card">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <span><i class="bi bi-table text-primary me-2"></i>Daftar Pengguna</span>
                    <input
                        type="text"
                        id="searchUser"
                        class="form-control form-control-sm search-box"
                        placeholder="Cari nama, username, nomor HP..."
                    >
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-user" id="tableUser">
                            <thead>
                                <tr>
                                    <th width="50">No.</th>
                                    <th>Pengguna</th>
                                    <th>Username</th>
                                    <th>No. HP</th>
                                    <th>Alamat</th>
                                    <th width="125" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($dataUser)): ?>
                                    <tr>
                                        <td colspan="6" class="empty-data">
                                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                            Belum ada data pengguna.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($dataUser as $i => $row): ?>
                                        <tr>
                                            <td><?= $i + 1 ?></td>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <?php if (!empty($row['foto'])): ?>
                                                        <img
                                                            src="assets/images/user/<?= htmlspecialchars($row['foto']) ?>"
                                                            class="user-avatar"
                                                            alt="Foto pengguna"
                                                        >
                                                    <?php else: ?>
                                                        <div class="user-initial">
                                                            <?= strtoupper(substr($row['namauser'], 0, 1)) ?>
                                                        </div>
                                                    <?php endif; ?>
                                                    <div>
                                                        <div class="fw-semibold">
                                                            <?= htmlspecialchars($row['namauser']) ?>
                                                        </div>
                                                        <small class="text-muted">
                                                            ID: <?= (int) $row['iduser'] ?>
                                                        </small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><?= htmlspecialchars($row['username']) ?></td>
                                            <td><?= htmlspecialchars($row['nohp'] ?? '-') ?></td>
                                            <td>
                                                <?= htmlspecialchars($row['alamat'] ?? '-') ?>
                                            </td>
                                            <td class="text-center">
                                                <a
                                                    href="index.php?module=user&action=show&id=<?= (int) $row['iduser'] ?>"
                                                    class="btn btn-info btn-action text-white"
                                                    title="Detail"
                                                >
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a
                                                    href="index.php?module=user&action=edit&id=<?= (int) $row['iduser'] ?>"
                                                    class="btn btn-warning btn-action text-dark"
                                                    title="Edit"
                                                >
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <?php if ((int) $row['iduser'] !== (int) ($_SESSION['iduser'] ?? 0)): ?>
                                                    <form
                                                        action="index.php?module=user&action=delete"
                                                        method="POST"
                                                        class="d-inline"
                                                        onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')"
                                                    >
                                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">
                                                        <input type="hidden" name="iduser" value="<?= (int) $row['iduser'] ?>">
                                                        <button type="submit" class="btn btn-danger btn-action" title="Hapus">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <?php require_once __DIR__ . '/../component/user/footer.php'; ?>
    </div>
</div>
<script>
document.getElementById('searchUser').addEventListener('keyup', function () {
    const keyword = this.value.toLowerCase();
    document.querySelectorAll('#tableUser tbody tr').forEach(function (row) {
        row.style.display = row.innerText.toLowerCase().includes(keyword) ? '' : 'none';
    });
});
</script>
<?php require_once __DIR__ . '/../component/footerjs.php'; ?>
