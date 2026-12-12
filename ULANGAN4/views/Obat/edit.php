<?php
$judul = 'Edit Obat';
$zona = 'user';
require_once __DIR__ . '/../component/header.php';
$flash = getFlash();
// Mengambil data obat dari controller
$obat = $obat ?? [];
if (is_object($obat)) {
    $obat = (array) $obat;
}
$dataMerk = $dataMerk ?? [];
$dataKategori = $dataKategori ?? [];
$idobat = (int) ($obat['idobat'] ?? 0);
$idmerk = (int) ($obat['idmerk'] ?? 0);
$idkategori = (int) ($obat['idkategori'] ?? 0);
$namaobat = $obat['namaobat'] ?? '';
$harga = (int) ($obat['harga'] ?? 0);
$tanggalstok = $obat['tanggalstok'] ?? '';
$stok = (int) ($obat['stok'] ?? 0);
$fotoLama = $obat['foto'] ?? '';
?>
<style>
body{background:#f4f6f9}
.dashboard-layout{display:flex;min-height:100vh}
.dashboard-main{flex:1;min-width:0}
.dashboard-content{padding:25px}
.page-heading{margin-bottom:22px}
.page-heading h4{font-weight:700;color:#333;margin-bottom:5px}
.page-heading p{color:#888;font-size:13px;margin-bottom:0}
.form-card{border:none;border-radius:12px;box-shadow:0 3px 12px rgba(0,0,0,.06);margin-bottom:22px}
.form-card .card-header{background:white;border-bottom:1px solid #eee;padding:17px 20px;font-weight:600}
.form-card .card-body{padding:25px}
.form-label{font-size:13px;font-weight:600;color:#444}
.form-control,.form-select{font-size:13px}
.form-text{font-size:11px}
.required{color:#dc3545}
.photo-preview,.photo-placeholder{width:130px;height:130px;border-radius:10px}
.photo-preview{object-fit:cover;border:1px solid #dee2e6;background:#f8f9fa}
.photo-placeholder{border:1px dashed #adb5bd;background:#f8f9fa;display:flex;align-items:center;justify-content:center;flex-direction:column;color:#999;font-size:12px;text-align:center}
.preview-container{display:flex;flex-wrap:wrap;gap:25px}
.preview-item{display:flex;flex-direction:column;gap:8px}
.preview-title{font-size:12px;font-weight:600;color:#555}
@media (max-width:768px){.dashboard-content{padding:15px}.form-card .card-body{padding:18px}}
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
                <h4>
                    <i class="bi bi-pencil-square text-primary me-2"></i>
                    Edit Obat
                </h4>
                <p>Perbarui informasi data obat KlinikAhmadi.</p>
            </div>
            <!-- =====================================
                 FORM DATA OBAT
            ====================================== -->
            <div class="card form-card">
                <div class="card-header">
                    <i class="bi bi-capsule text-primary me-2"></i>
                    Data Obat
                </div>
                <div class="card-body">
                    <form
                        action="index.php?module=obat&action=update"
                        method="POST"
                        enctype="multipart/form-data"
                        id="formObat"
                    >
                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars(csrfToken()) ?>"
                        >
                        <input
                            type="hidden"
                            name="idobat"
                            value="<?= $idobat ?>"
                        >
                        <div class="row g-3">
                            <!-- Merk Obat -->
                            <div class="col-md-6">
                                <label for="idmerk" class="form-label">
                                    Merk Obat <span class="required">*</span>
                                </label>
                                <select
                                    name="idmerk"
                                    id="idmerk"
                                    class="form-select"
                                    required
                                >
                                    <option value="">-- Pilih Merk Obat --</option>
                                    <?php foreach ($dataMerk as $merk): ?>
                                        <?php
                                        if (is_object($merk)) {
                                            $merk = (array) $merk;
                                        }
                                        $idMerkPilihan = (int) ($merk['idmerk'] ?? 0);
                                        ?>
                                        <option
                                            value="<?= $idMerkPilihan ?>"
                                            <?= $idMerkPilihan === $idmerk ? 'selected' : '' ?>
                                        >
                                            <?= htmlspecialchars($merk['namamerk'] ?? '') ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <!-- Kategori Obat -->
                            <div class="col-md-6">
                                <label for="idkategori" class="form-label">
                                    Kategori Obat <span class="required">*</span>
                                </label>
                                <select
                                    name="idkategori"
                                    id="idkategori"
                                    class="form-select"
                                    required
                                >
                                    <option value="">-- Pilih Kategori Obat --</option>
                                    <?php foreach ($dataKategori as $kategori): ?>
                                        <?php
                                        if (is_object($kategori)) {
                                            $kategori = (array) $kategori;
                                        }
                                        $idKategoriPilihan = (int) ($kategori['idkategori'] ?? 0);
                                        ?>
                                        <option
                                            value="<?= $idKategoriPilihan ?>"
                                            <?= $idKategoriPilihan === $idkategori ? 'selected' : '' ?>
                                        >
                                            <?= htmlspecialchars($kategori['namakategori'] ?? '') ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <!-- Nama Obat -->
                            <div class="col-md-6">
                                <label for="namaobat" class="form-label">
                                    Nama Obat <span class="required">*</span>
                                </label>
                                <input
                                    type="text"
                                    name="namaobat"
                                    id="namaobat"
                                    class="form-control"
                                    maxlength="100"
                                    value="<?= htmlspecialchars($namaobat) ?>"
                                    required
                                >
                            </div>
                            <!-- Harga -->
                            <div class="col-md-6">
                                <label for="harga" class="form-label">
                                    Harga Obat <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input
                                        type="number"
                                        name="harga"
                                        id="harga"
                                        class="form-control"
                                        min="0"
                                        value="<?= $harga ?>"
                                        required
                                    >
                                </div>
                            </div>
                            <!-- Tanggal Stok -->
                            <div class="col-md-6">
                                <label for="tanggalstok" class="form-label">
                                    Tanggal Stok
                                </label>
                                <input
                                    type="date"
                                    name="tanggalstok"
                                    id="tanggalstok"
                                    class="form-control"
                                    value="<?= htmlspecialchars($tanggalstok) ?>"
                                >
                                <div class="form-text">
                                    Tanggal pencatatan stok obat.
                                </div>
                            </div>
                            <!-- Stok -->
                            <div class="col-md-6">
                                <label for="stok" class="form-label">
                                    Jumlah Stok <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <input
                                        type="number"
                                        name="stok"
                                        id="stok"
                                        class="form-control"
                                        min="0"
                                        value="<?= $stok ?>"
                                        required
                                    >
                                    <span class="input-group-text">Unit</span>
                                </div>
                            </div>
                            <!-- Foto Obat -->
                            <div class="col-md-6">
                                <label for="foto" class="form-label">
                                    Foto Obat
                                </label>
                                <input
                                    type="file"
                                    name="foto"
                                    id="foto"
                                    class="form-control"
                                    accept=".jpg,.jpeg,.png,.webp"
                                >
                                <div class="form-text">
                                    Pilih foto baru jika ingin mengganti foto lama.
                                    Format JPG, JPEG, PNG, atau WEBP.
                                    Maksimal 2 MB.
                                </div>
                            </div>
                            <!-- Preview Foto Lama dan Baru -->
                            <div class="col-md-12">
                                <label class="form-label d-block">
                                    Preview Foto Obat
                                </label>
                                <div class="preview-container">
                                    <!-- Foto Lama -->
                                    <div class="preview-item">
                                        <span class="preview-title">
                                            Foto Saat Ini
                                        </span>
                                        <?php if (!empty($fotoLama)): ?>
                                            <img
                                                src="assets/images/obat/<?= htmlspecialchars(basename($fotoLama)) ?>"
                                                id="previewFotoLama"
                                                class="photo-preview"
                                                alt="Foto lama obat"
                                            >
                                        <?php else: ?>
                                            <div
                                                id="previewFotoLama"
                                                class="photo-placeholder"
                                            >
                                                <i class="bi bi-capsule fs-2 mb-1"></i>
                                                Belum ada foto
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <!-- Foto Baru -->
                                    <div class="preview-item">
                                        <span class="preview-title">
                                            Foto Baru
                                        </span>
                                        <div
                                            id="previewBaruKosong"
                                            class="photo-placeholder"
                                        >
                                            <i class="bi bi-image fs-2 mb-1"></i>
                                            Pilih foto baru
                                        </div>
                                        <img
                                            src=""
                                            id="previewFotoBaru"
                                            class="photo-preview d-none"
                                            alt="Preview foto baru"
                                        >
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr class="my-4">
                        <div class="d-flex justify-content-between flex-wrap gap-2">
                            <a
                                href="index.php?module=obat&action=index"
                                class="btn btn-secondary btn-sm"
                            >
                                <i class="bi bi-arrow-left me-1"></i>
                                Kembali
                            </a>
                            <button
                                type="submit"
                                class="btn btn-primary btn-sm"
                            >
                                <i class="bi bi-save me-1"></i>
                                Simpan Perubahan Obat
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php require_once __DIR__ . '/../component/user/footer.php'; ?>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // =========================================
    // PREVIEW FOTO BARU
    // =========================================
    const inputFoto = document.getElementById('foto');
    const previewFotoBaru = document.getElementById('previewFotoBaru');
    const previewBaruKosong = document.getElementById('previewBaruKosong');
    inputFoto.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) {
            previewFotoBaru.src = '';
            previewFotoBaru.classList.add('d-none');
            previewBaruKosong.classList.remove('d-none');
            return;
        }
        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];
        if (!allowedTypes.includes(file.type)) {
            alert('Format foto harus JPG, PNG, atau WEBP.');
            this.value = '';
            previewFotoBaru.src = '';
            previewFotoBaru.classList.add('d-none');
            previewBaruKosong.classList.remove('d-none');
            return;
        }
        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB.');
            this.value = '';
            previewFotoBaru.src = '';
            previewFotoBaru.classList.add('d-none');
            previewBaruKosong.classList.remove('d-none');
            return;
        }
        const reader = new FileReader();
        reader.onload = function (event) {
            previewFotoBaru.src = event.target.result;
            previewFotoBaru.classList.remove('d-none');
            previewBaruKosong.classList.add('d-none');
        };
        reader.readAsDataURL(file);
    });
});
</script>
<?php require_once __DIR__ . '/../component/footerjs.php'; ?>
