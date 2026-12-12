<?php
$judul = 'Tambah Pasien';
$zona = 'user';
require_once __DIR__ . '/../component/header.php';
$flash = getFlash();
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
                    <i class="bi bi-person-plus text-primary me-2"></i>
                    Tambah Pasien
                </h4>
                <p>Tambahkan data pasien baru KlinikAhmadi.</p>
            </div>
            <!-- =====================================
                 FORM DATA PASIEN
            ====================================== -->
            <div class="card form-card">
                <div class="card-header">
                    <i class="bi bi-person-vcard text-primary me-2"></i>
                    Data Profil Pasien
                </div>
                <div class="card-body">
                    <form
                        action="index.php?module=pasien&action=store"
                        method="POST"
                        enctype="multipart/form-data"
                        id="formPasien"
                    >
                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars(csrfToken()) ?>"
                        >
                        <div class="row g-3">
                            <!-- Nama Pasien -->
                            <div class="col-md-6">
                                <label for="namapasien" class="form-label">
                                    Nama Lengkap <span class="required">*</span>
                                </label>
                                <input
                                    type="text"
                                    name="namapasien"
                                    id="namapasien"
                                    class="form-control"
                                    maxlength="100"
                                    placeholder="Masukkan nama lengkap pasien"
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
                                    placeholder="Contoh: 081234567890"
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
                                    placeholder="Masukkan alamat pasien"
                                ></textarea>
                            </div>
                            <!-- Foto Pasien -->
                            <div class="col-md-6">
                                <label for="foto" class="form-label">
                                    Foto Pasien
                                </label>
                                <input
                                    type="file"
                                    name="foto"
                                    id="foto"
                                    class="form-control"
                                    accept=".jpg,.jpeg,.png,.webp"
                                >
                                <div class="form-text">
                                    Format JPG, JPEG, PNG, atau WEBP.
                                    Maksimal 2 MB.
                                </div>
                                <div class="mt-3">
                                    <div
                                        id="previewKosong"
                                        class="photo-placeholder"
                                    >
                                        <i class="bi bi-image fs-2 mb-1"></i>
                                        Preview foto pasien
                                    </div>
                                    <img
                                        src=""
                                        id="previewFoto"
                                        class="photo-preview d-none"
                                        alt="Preview foto pasien"
                                    >
                                </div>
                            </div>
                        </div>
                        <hr class="my-4">
                        <div class="d-flex justify-content-between flex-wrap gap-2">
                            <a
                                href="index.php?module=pasien&action=index"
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
                                Simpan Data Pasien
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
    // PREVIEW FOTO PASIEN
    // =========================================
    const inputFoto = document.getElementById('foto');
    const previewFoto = document.getElementById('previewFoto');
    const previewKosong = document.getElementById('previewKosong');
    inputFoto.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) {
            previewFoto.src = '';
            previewFoto.classList.add('d-none');
            previewKosong.classList.remove('d-none');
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
            previewFoto.src = '';
            previewFoto.classList.add('d-none');
            previewKosong.classList.remove('d-none');
            return;
        }
        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB.');
            this.value = '';
            previewFoto.src = '';
            previewFoto.classList.add('d-none');
            previewKosong.classList.remove('d-none');
            return;
        }
        const reader = new FileReader();
        reader.onload = function (event) {
            previewFoto.src = event.target.result;
            previewFoto.classList.remove('d-none');
            previewKosong.classList.add('d-none');
        };
        reader.readAsDataURL(file);
    });
});
</script>
<?php require_once __DIR__ . '/../component/footerjs.php'; ?>
