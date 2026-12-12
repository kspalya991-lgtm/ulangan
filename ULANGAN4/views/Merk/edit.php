<?php
$judul = 'Edit Merk';
$zona = 'user';
require_once __DIR__ . '/../component/header.php';
$flash = getFlash();
// Mengambil data merk dari controller
$dataMerk = $dataMerk ?? [];
if (!is_array($dataMerk)) {
    $dataMerk = [];
}
// Mengambil merk yang akan diedit
$merk = $merk ?? $dataedit ?? [];
if (is_object($merk)) {
    $merk = (array) $merk;
}
$idmerk = (int) ($merk['idmerk'] ?? 0);
$namamerk = $merk['namamerk'] ?? '';
$total = count($dataMerk);
?>
<style>
body{background:#f4f6f9}
.dashboard-layout{display:flex;min-height:100vh}
.dashboard-main{flex:1;min-width:0}
.dashboard-content{padding:25px}
.page-heading{margin-bottom:22px}
.page-heading h4{font-weight:700;color:#333;margin-bottom:5px}
.page-heading p{color:#888;font-size:13px;margin-bottom:0}
.stat-card,.form-card,.data-card{border:none;border-radius:12px;box-shadow:0 3px 12px rgba(0,0,0,.06);margin-bottom:22px}
.stat-card .card-body{padding:18px 20px}
.stat-icon{width:45px;height:45px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:21px}
.form-card .card-header,.data-card .card-header{background:white;border-bottom:1px solid #eee;padding:17px 20px;font-weight:600}
.form-card .card-body,.data-card .card-body{padding:20px}
.form-label{font-size:13px;font-weight:600;color:#444}
.form-control{font-size:13px}
.form-text{font-size:11px}
.table{font-size:13px}
.table th{white-space:nowrap;background:#f8f9fa}
.table td{vertical-align:middle}
.required{color:#dc3545}
@media (max-width:768px){.dashboard-content{padding:15px}.form-card .card-body,.data-card .card-body{padding:15px}}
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
                 HEADER HALAMAN
            ====================================== -->
            <div class="page-heading">
                <h4>
                    <i class="bi bi-tags-fill text-primary me-2"></i>
                    Data Merk Obat
                </h4>
                <p>Kelola dan perbarui data merk obat KlinikAhmadi.</p>
            </div>
            <!-- =====================================
                 STATISTIK MERK
            ====================================== -->
            <div class="row">
                <div class="col-md-4">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="text-muted small">
                                        Total Merk
                                    </div>
                                    <h4 class="fw-bold mb-0">
                                        <?= $total ?>
                                    </h4>
                                </div>
                                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                                    <i class="bi bi-tags-fill"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- =====================================
                 FORM EDIT DAN DAFTAR MERK
            ====================================== -->
            <div class="row">
                <!-- KOLOM KIRI: FORM EDIT MERK -->
                <div class="col-lg-4">
                    <div class="card form-card">
                        <div class="card-header">
                            <i class="bi bi-pencil-square text-warning me-2"></i>
                            Edit Merk
                        </div>
                        <div class="card-body">
                            <form
                                action="index.php?module=merk&action=update"
                                method="POST"
                                id="formMerk"
                            >
                                <input
                                    type="hidden"
                                    name="csrf_token"
                                    value="<?= htmlspecialchars(csrfToken()) ?>"
                                >
                                <input
                                    type="hidden"
                                    name="idmerk"
                                    value="<?= $idmerk ?>"
                                >
                                <div class="mb-3">
                                    <label for="namamerk" class="form-label">
                                        Nama Merk <span class="required">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        name="namamerk"
                                        id="namamerk"
                                        class="form-control form-control-sm"
                                        value="<?= htmlspecialchars($namamerk) ?>"
                                        placeholder="Masukkan nama merk"
                                        maxlength="100"
                                        required
                                    >
                                </div>
                                <div class="alert alert-light border mt-3 mb-3 small">
                                    <i class="bi bi-info-circle text-primary me-1"></i>
                                    ID Merk:
                                    <strong><?= $idmerk ?></strong>
                                </div>
                                <div class="d-flex justify-content-between gap-2">
                                    <a
                                        href="index.php?module=merk&action=index"
                                        class="btn btn-secondary btn-sm"
                                    >
                                        <i class="bi bi-arrow-left me-1"></i>
                                        Batal
                                    </a>
                                    <button
                                        type="submit"
                                        class="btn btn-primary btn-sm"
                                    >
                                        <i class="bi bi-save me-1"></i>
                                        Update
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- KOLOM KANAN: DAFTAR MERK -->
                <div class="col-lg-8">
                    <div class="card data-card">
                        <div class="card-header">
                            <i class="bi bi-list-ul text-primary me-2"></i>
                            Daftar Merk Obat
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table
                                    id="tableMerk"
                                    class="table table-bordered table-hover table-striped table-sm align-middle"
                                >
                                    <thead>
                                        <tr>
                                            <th width="8%" class="text-center">No</th>
                                            <th>Nama Merk</th>
                                            <th width="20%" class="text-center">Jumlah Obat</th>
                                            <th width="20%" class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $no = 1;
                                        if ($total > 0):
                                            foreach ($dataMerk as $data):
                                                if (is_object($data)) {
                                                    $data = (array) $data;
                                                }
                                                $idmerkItem = (int) ($data['idmerk'] ?? 0);
                                                $namamerkItem = $data['namamerk'] ?? '';
                                                $jumlahobat = (int) ($data['jumlahobat'] ?? 0);
                                        ?>
                                            <tr>
                                                <td class="text-center">
                                                    <?= $no++ ?>
                                                </td>
                                                <td>
                                                    <i class="bi bi-tag-fill text-primary me-1"></i>
                                                    <?= htmlspecialchars($namamerkItem) ?>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-info">
                                                        <?= $jumlahobat ?> Obat
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <!-- DETAIL -->
                                                    <a
                                                        href="index.php?module=merk&action=show&id=<?= $idmerk ?>"
                                                        class="btn btn-info btn-sm text-white"
                                                        title="Detail"
                                                    >
                                                        <i class="bi bi-eye-fill"></i>
                                                    </a>
                                                    <!-- EDIT -->
                                                    <a
                                                        href="index.php?module=merk&action=edit&id=<?= $idmerk ?>"
                                                        class="btn btn-warning btn-sm"
                                                        title="Edit"
                                                    >
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>
                                                    <!-- HAPUS -->
                                                    <form
                                                        action="index.php?module=merk&action=delete"
                                                        method="POST"
                                                        class="d-inline"
                                                        onsubmit="return confirm('Yakin ingin menghapus merk ini?')"
                                                    >
                                                        <input
                                                            type="hidden"
                                                            name="csrf_token"
                                                            value="<?= htmlspecialchars(csrfToken()) ?>"
                                                        >
                                                        <input
                                                            type="hidden"
                                                            name="idmerk"
                                                            value="<?= $idmerk ?>"
                                                        >
                                                        <button
                                                            type="submit"
                                                            class="btn btn-danger btn-sm"
                                                            title="Hapus"
                                                        >
                                                            <i class="bi bi-trash-fill"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php
                                            endforeach;
                                        else:
                                        ?>
                                            <tr>
                                                <td colspan="4" class="text-center text-muted py-4">
                                                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                                    Belum ada data merk obat.
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php require_once __DIR__ . '/../component/user/footer.php'; ?>
    </div>
</div>
<?php require_once __DIR__ . '/../component/footerjs.php'; ?>
