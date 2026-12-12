<?php
$judul = 'Tambah Pengguna';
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
                    Tambah Pengguna
                </h4>
                <p>Tambahkan akun pengguna baru Sistem Informasi Klinikalya.</p>
            </div>
            <div class="card form-card">
                <div class="card-header">
                    <i class="bi bi-person-vcard text-primary me-2"></i>
                    Form Tambah Pengguna
                </div>
                <div class="card-body">
                    <form
                        action="index.php?module=user&action=store"
                        method="POST"
                        enctype="multipart/form-data"
                        id="formUser"
                    >
                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars(csrfToken()) ?>"
                        >
                        <div class="row g-3">
                            <!-- Nama Pengguna -->
                            <div class="col-md-6">
                                <label for="namauser" class="form-label">
                                    Nama Lengkap <span class="required">*</span>
                                </label>
                                <input
                                    type="text"
                                    name="namauser"
                                    id="namauser"
                                    class="form-control"
                                    maxlength="100"
                                    placeholder="Masukkan nama lengkap"
                                    required
                                >
                            </div>
                            <!-- Username -->
                            <div class="col-md-6">
                                <label for="username" class="form-label">
                                    Username <span class="required">*</span>
                                </label>
                                <input
                                    type="text"
                                    name="username"
                                    id="username"
                                    class="form-control"
                                    maxlength="50"
                                    placeholder="Masukkan username"
                                    required
                                >
                                <div class="form-text">
                                    Username digunakan untuk login.
                                </div>
                            </div>
                            <!-- Alamat -->
                            <div class="col-md-6">
                                <label for="alamat" class="form-label">
                                    Alamat <span class="required">*</span>
                                </label>
                                <input
                                    type="text"
                                    name="alamat"
                                    id="alamat"
                                    class="form-control"
                                    maxlength="100"
                                    placeholder="Masukkan alamat"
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
                                    placeholder="Masukkan nomor HP"
                                >
                            </div>
                            <!-- Foto Pengguna -->
                            <div class="col-md-6">
                                <label for="foto" class="form-label">
                                    Foto Pengguna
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
                            </div>
                            <!-- Preview Foto -->
                            <div class="col-md-6">
                                <label class="form-label d-block">
                                    Preview Foto Pengguna
                                </label>
                                <div
                                    id="previewKosong"
                                    class="photo-placeholder"
                                >
                                    <i class="bi bi-image fs-2 mb-1"></i>
                                    Belum ada foto dipilih
                                </div>
                                <img
                                    src=""
                                    id="previewFoto"
                                    class="photo-preview d-none"
                                    alt="Preview foto pengguna"
                                >
                            </div>
                            <!-- Password -->
                            <div class="col-md-6">
                                <label for="password" class="form-label">
                                    Password <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <input
                                        type="password"
                                        name="password"
                                        id="password"
                                        class="form-control"
                                        minlength="8"
                                        placeholder="Minimal 8 karakter"
                                        required
                                    >
                                    <button
                                        class="btn btn-outline-secondary toggle-password"
                                        type="button"
                                        data-target="password"
                                        aria-label="Lihat password"
                                    >
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <!-- Konfirmasi Password -->
                            <div class="col-md-6">
                                <label for="konfirmasi_password" class="form-label">
                                    Konfirmasi Password <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <input
                                        type="password"
                                        name="konfirmasi_password"
                                        id="konfirmasi_password"
                                        class="form-control"
                                        minlength="8"
                                        placeholder="Ulangi password baru"
                                        required
                                    >
                                    <button
                                        class="btn btn-outline-secondary toggle-password"
                                        type="button"
                                        data-target="konfirmasi_password"
                                        aria-label="Lihat konfirmasi password"
                                    >
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                <div id="passwordFeedback" class="form-text"></div>
                            </div>
                        </div>
                        <hr class="my-4">
                        <div class="d-flex justify-content-between flex-wrap gap-2">
                            <a
                                href="index.php?module=user&action=index"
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
                                Simpan Pengguna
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
    // PREVIEW FOTO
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
    // =========================================
    // TOMBOL LIHAT / SEMBUNYIKAN PASSWORD
    // =========================================
    const tombolMata = document.querySelectorAll('.toggle-password');
    tombolMata.forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            const targetId = this.getAttribute('data-target');
            const inputPassword = document.getElementById(targetId);
            const ikon = this.querySelector('i');
            if (inputPassword.type === 'password') {
                inputPassword.type = 'text';
                ikon.classList.remove('bi-eye');
                ikon.classList.add('bi-eye-slash');
                this.setAttribute('aria-label', 'Sembunyikan password');
            } else {
                inputPassword.type = 'password';
                ikon.classList.remove('bi-eye-slash');
                ikon.classList.add('bi-eye');
                this.setAttribute('aria-label', 'Lihat password');
            }
        });
    });
    // =========================================
    // VALIDASI PASSWORD
    // =========================================
    const form = document.getElementById('formUser');
    const password = document.getElementById('password');
    const konfirmasi = document.getElementById('konfirmasi_password');
    const feedback = document.getElementById('passwordFeedback');
    function cekPassword() {
        if (konfirmasi.value === '') {
            feedback.textContent = '';
            konfirmasi.setCustomValidity('');
            return;
        }
        if (password.value !== konfirmasi.value) {
            feedback.textContent = 'Konfirmasi password tidak sama.';
            feedback.className = 'form-text text-danger';
            konfirmasi.setCustomValidity('Konfirmasi password tidak sama.');
        } else {
            feedback.textContent = 'Password sudah sesuai.';
            feedback.className = 'form-text text-success';
            konfirmasi.setCustomValidity('');
        }
    }
    password.addEventListener('input', cekPassword);
    konfirmasi.addEventListener('input', cekPassword);
    form.addEventListener('submit', function (event) {
        cekPassword();
        if (!form.checkValidity()) {
            event.preventDefault();
            form.reportValidity();
        }
    });
});
</script>
<?php require_once __DIR__ . '/../component/footerjs.php'; ?>
