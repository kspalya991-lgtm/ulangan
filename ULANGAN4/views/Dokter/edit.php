<?php
$judul = 'Edit Dokter';
$zona = 'user';
require_once __DIR__ . '/../component/header.php';
$flash = getFlash();
// Mengambil data dokter dari controller
$dokter = $dataDokter ?? $dokter ?? [];
if (is_object($dokter)) {
    $dokter = (array) $dokter;
}
$iddokter = (int) ($dokter['iddokter'] ?? 0);
$namadokter = $dokter['namadokter'] ?? '';
$spesialis = $dokter['spesialis'] ?? '';
$nohp = $dokter['nohp'] ?? '';
$alamat = $dokter['alamat'] ?? '';
$fotoLama = $dokter['foto'] ?? '';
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
.form-control{font-size:13px}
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
                    Edit Dokter
                </h4>
                <p>Perbarui informasi data dokter KlinikAhmadi.</p>
            </div>
            <!-- =====================================
                 FORM DATA DOKTER
            ====================================== -->
            <div class="card form-card">
                <div class="card-header">
                    <i class="bi bi-person-vcard text-primary me-2"></i>
                    Data Profil Dokter
                </div>
                <div class="card-body">
                    <form
                        action="index.php?module=dokter&action=update"
                        method="POST"
                        enctype="multipart/form-data"
                        id="formDokter"
                    >
                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars(csrfToken()) ?>"
                        >
                        <input
                            type="hidden"
                            name="iddokter"
                            value="<?= $iddokter ?>"
                        >
                        <div class="row g-3">
                            <!-- Nama Dokter -->
                            <div class="col-md-6">
                                <label for="namadokter" class="form-label">
                                    Nama Lengkap <span class="required">*</span>
                                </label>
                                <input
                                    type="text"
                                    name="namadokter"
                                    id="namadokter"
                                    class="form-control"
                                    maxlength="100"
                                    value="<?= htmlspecialchars($namadokter) ?>"
                                    required
                                >
                            </div>
                            <!-- Spesialis -->
                            <div class="col-md-6">
                                <label for="spesialis" class="form-label">
                                    Spesialis <span class="required">*</span>
                                </label>
                                <input
                                    type="text"
                                    name="spesialis"
                                    id="spesialis"
                                    class="form-control"
                                    maxlength="100"
                                    value="<?= htmlspecialchars($spesialis) ?>"
                                    required
                                >
                            </div>
                            <!-- Nomor HP -->
                            <div class="col-md-6">
                                <label for="nohp" class="form-label">
                                    Nomor HP
                                </label>
                                <input
                                    type="text"
                                    name="nohp"
                                    id="nohp"
                                    class="form-control"
                                    maxlength="15"
                                    value="<?= htmlspecialchars($nohp) ?>"
                                >
                            </div>
                            <!-- Alamat -->
                            <div class="col-md-6">
                                <label for="alamat" class="form-label">
                                    Alamat
                                </label>
                                <textarea
                                    name="alamat"
                                    id="alamat"
                                    class="form-control"
                                    rows="3"
                                ><?= htmlspecialchars($alamat) ?></textarea>
                            </div>
                            <!-- Foto Dokter -->
                            <div class="col-md-6">
                                <label for="foto" class="form-label">
                                    Foto Dokter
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
                                    Preview Foto Dokter
                                </label>
                                <div class="preview-container">
                                    <!-- Foto Lama -->
                                    <div class="preview-item">
                                        <span class="preview-title">
                                            Foto Saat Ini
                                        </span>
                                        <?php if (!empty($fotoLama)): ?>
                                            <img
                                                src="assets/images/dokter/<?= htmlspecialchars(basename($fotoLama)) ?>"
                                                id="previewFotoLama"
                                                class="photo-preview"
                                                alt="Foto lama dokter"
                                            >
                                        <?php else: ?>
                                            <div
                                                id="previewFotoLama"
                                                class="photo-placeholder"
                                            >
                                                <i class="bi bi-person-circle fs-2 mb-1"></i>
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
                                href="index.php?module=dokter&action=index"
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
                                Simpan Perubahan Dokter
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
