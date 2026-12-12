<?php
$judul = 'Beranda Klinikalya';
$zona = 'public';
require_once __DIR__ . '/../component/header.php';
require_once __DIR__ . '/../component/landing/navbar.php';
$flash = getFlash();
?>
<!-- =====================================================
     KONTEN HALAMAN LOGIN
===================================================== -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center align-items-center">
            <div class="col-12 col-md-8 col-lg-5">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <!-- HEADER LOGIN -->
                    <div class="card-header bg-primary text-white text-center py-4 border-0">
                        <div class="mb-3">
                            <i class="bi bi-hospital display-3"></i>
                        </div>
                        <h3 class="fw-bold mb-2">
                            Selamat Datang
                        </h3>
                        <p class="mb-0">
                            Klinikalya
                        </p>
                        <small>
                            Silakan login untuk melanjutkan.
                        </small>
                    </div>
                    <!-- BODY LOGIN -->
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <h4 class="fw-bold">
                                Login Pengguna
                            </h4>
                            <p class="text-muted mb-0">
                                Masukkan username dan password Anda.
                            </p>
                        </div>
                        <!-- PESAN NOTIFIKASI -->
                        <?php if ($flash): ?>
                            <div class="alert alert-<?= htmlspecialchars($flash['type']); ?> alert-dismissible fade show"
                                 role="alert">
                                <?= htmlspecialchars($flash['message']); ?>
                                <button type="button"
                                        class="btn-close"
                                        data-bs-dismiss="alert"
                                        aria-label="Close">
                                </button>
                            </div>
                        <?php endif; ?>
                        <!-- FORM LOGIN -->
                        <form action="index.php?module=auth&action=login"
                              method="POST">
                            <!-- TOKEN CSRF -->
                            <input type="hidden"
                                   name="csrf_token"
                                   value="<?= htmlspecialchars(csrfToken()); ?>">
                            <!-- USERNAME -->
                            <div class="mb-3">
                                <label for="username" class="form-label fw-semibold">
                                    Username
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="bi bi-person"></i>
                                    </span>
                                    <input type="text"
                                           name="username"
                                           id="username"
                                           class="form-control"
                                           placeholder="Masukkan username"
                                           autocomplete="username"
                                           required>
                                </div>
                            </div>
                            <!-- PASSWORD -->
                            <div class="mb-4">
                                <label for="password" class="form-label fw-semibold">
                                    Password
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="bi bi-lock"></i>
                                    </span>
                                    <input type="password"
                                           name="password"
                                           id="password"
                                           class="form-control"
                                           placeholder="Masukkan password"
                                           autocomplete="current-password"
                                           required>
                                </div>
                            </div>
                            <!-- TOMBOL LOGIN -->
                            <div class="d-grid">
                                <button type="submit"
                                        class="btn btn-primary btn-lg">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>
                                    Login
                                </button>
                            </div>
                        </form>
                        <hr class="my-4">
                        <div class="text-center">
                            <a href="index.php?module=landing&action=home"
                               class="text-decoration-none">
                                <i class="bi bi-arrow-left me-1"></i>
                                Kembali ke Beranda
                            </a>
                        </div>
                    </div>
                </div>
                <p class="text-center text-muted small mt-4">
                    &copy; <?= date('Y'); ?> Klinikalya.
                    Seluruh hak cipta dilindungi.
                </p>
            </div>
        </div>
    </div>
</section>
<?php
require_once __DIR__ . '/../component/landing/footer.php';
require_once __DIR__ . '/../component/footerjs.php';
?>
