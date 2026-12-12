<?php
// Mengambil module dan action dari URL.
$moduleAktif = $_GET['module'] ?? 'landing';
$halamanAktif = $_GET['action'] ?? 'home';
// Menentukan menu aktif.
$menuAktif = function ($halaman) use ($halamanAktif, $moduleAktif) {
    return $moduleAktif === 'landing' && $halamanAktif === $halaman
        ? 'active'
        : '';
};
// Menu dokter aktif untuk halaman daftar dan detail dokter.
$menuDokterAktif = (
    $moduleAktif === 'landing' &&
    in_array($halamanAktif, ['daftardokter', 'detildokter'])
) ? 'active' : '';
// Menu obat aktif untuk halaman daftar obat.
$menuObatAktif = (
    $moduleAktif === 'landing' &&
    in_array($halamanAktif, ['daftarobat', 'detilobat'])
) ? 'active' : '';
// Status tombol login.
$loginAktif = (
    $moduleAktif === 'auth' &&
    $halamanAktif === 'login'
) ? 'active' : '';
?>
<style>
.main-header.navbar{position:sticky;top:0;z-index:1030;min-height:68px;padding:9px 0;background:rgba(255,255,255,0.94)!important;border:0;border-bottom:1px solid rgba(16,185,129,0.18);box-shadow:0 5px 24px rgba(15,23,42,0.07)!important;backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px)}
.main-header .navbar-brand{display:inline-flex;align-items:center;gap:9px;margin-right:22px;padding:4px 10px 4px 0;transition:transform .25s ease}
.main-header .navbar-brand:hover{transform:translateY(-1px)}
.main-header .brand-image{width:38px;height:38px;margin:0;object-fit:contain;border-radius:11px}
.main-header .brand-text{font-size:19px;letter-spacing:1px;line-height:1}
.main-header .navbar-nav{gap:5px}
.main-header .navbar-nav .nav-link{position:relative;display:flex;align-items:center;justify-content:center;gap:7px;padding:10px 13px!important;border:1px solid transparent;border-radius:10px;color:#475569!important;font-size:13px;font-weight:600;white-space:nowrap;transition:all .22s ease}
.main-header .navbar-nav .nav-link i{font-size:14px;transition:transform .22s ease}
.main-header .navbar-nav .nav-link:hover{color:#047857!important;background:linear-gradient(135deg,rgba(16,185,129,.12),rgba(20,184,166,.07));border-color:rgba(16,185,129,.20);box-shadow:0 4px 13px rgba(16,185,129,.10);transform:translateY(-2px)}
.main-header .navbar-nav .nav-link:hover i{transform:scale(1.12)}
.main-header .navbar-nav .nav-link.active{color:#ffffff!important;background:linear-gradient(135deg,#059669,#0f766e);border-color:transparent;box-shadow:0 4px 13px rgba(5,150,105,.24)}
.main-header .navbar-nav .nav-link.active::after{content:"";position:absolute;left:18%;right:18%;bottom:3px;height:2px;border-radius:10px;background:rgba(255,255,255,.85)}
.main-header .navbar-nav .nav-link.active:hover{color:#ffffff!important;background:linear-gradient(135deg,#047857,#115e59);box-shadow:0 6px 18px rgba(5,150,105,.30)}
.main-header .navbar-nav .nav-link:active{transform:scale(.96)}
.main-header .nav-login{display:inline-flex!important;align-items:center;justify-content:center;gap:7px;padding:10px 14px!important;border:1px solid transparent!important;border-radius:10px!important;color:#ffffff!important;font-size:12px!important;font-weight:700!important;letter-spacing:.1px;box-shadow:0 4px 10px rgba(15,23,42,.10);transition:all .22s ease!important;text-decoration:none!important}
.main-header .nav-login,.main-header .nav-login i,.main-header .nav-login span{color:#ffffff!important;opacity:1!important}
.main-header .nav-login:hover{color:#ffffff!important;transform:translateY(-2px);filter:brightness(1.08)}
.main-header .nav-login:active{transform:scale(.96)}
.main-header .nav-login-user{background:linear-gradient(135deg,#334155,#0f172a)!important;border-color:#334155!important;box-shadow:0 4px 12px rgba(15,23,42,.18)}
.main-header .nav-login-user:hover{background:linear-gradient(135deg,#475569,#1e293b)!important;box-shadow:0 8px 22px rgba(15,23,42,.27)!important}
.main-header .nav-login.active{filter:brightness(.88);box-shadow:0 0 0 3px rgba(16,185,129,.16),0 7px 20px rgba(15,23,42,.18)!important}
.main-header .navbar-nav .nav-item-login{display:flex;align-items:center;margin-left:5px}
.main-header .nav-login:focus-visible{outline:3px solid rgba(16,185,129,.35);outline-offset:3px}
.main-header .navbar-toggler{padding:7px 10px;border:1px solid #d1fae5;border-radius:9px;outline:none;box-shadow:none}
.main-header .navbar-toggler:hover,.main-header .navbar-toggler:focus{background:#ecfdf5;border-color:#6ee7b7}
@media (max-width:1199.98px){.main-header .navbar-brand{margin-right:12px}.main-header .navbar-nav{gap:3px}.main-header .navbar-nav .nav-link{padding:9px 10px!important;font-size:12px}.main-header .nav-login{padding:9px 10px!important;font-size:11px!important}}
@media (max-width:991.98px){.main-header.navbar{padding:8px 0}.main-header .navbar-collapse{margin-top:12px;padding:10px;background:rgba(255,255,255,.98);border:1px solid #d1fae5;border-radius:14px;box-shadow:0 12px 28px rgba(15,23,42,.09)}.main-header .navbar-nav{gap:5px}.main-header .navbar-nav .nav-link{justify-content:flex-start;padding:11px 13px!important;font-size:13px}.main-header .navbar-nav .nav-link.active::after{left:auto;right:12px;bottom:50%;width:5px;height:5px;border-radius:50%;transform:translateY(50%)}.main-header .navbar-nav.ms-auto{margin-top:9px;padding-top:10px;border-top:1px solid #e2e8f0}.main-header .navbar-nav .nav-item-login{margin:4px 0}.main-header .nav-login{width:100%;justify-content:flex-start;padding:11px 13px!important;font-size:12px!important}}
@media (prefers-reduced-motion:reduce){.main-header *,.main-header *::before,.main-header *::after{transition:none!important;animation:none!important}}
</style>
<!-- =========================================
     NAVBAR KLINIK ALYA
========================================= -->
<nav class="main-header navbar navbar-expand-lg navbar-white navbar-light">
    <div class="container-fluid px-3 px-lg-4">
        <!-- BRAND -->
        <a href="index.php?module=landing&action=home"
           class="navbar-brand">
            <img
                src="assets/images/logo.png"
                alt="Logo Klinikalya"
                class="brand-image">
            <span class="brand-text fw-bold">
                <span class="text-success">KLINIK</span>
                <span class="text-dark">ALYA</span>
            </span>
        </a>
        <!-- TOGGLE MOBILE -->
        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarCollapse"
            aria-controls="navbarCollapse"
            aria-expanded="false"
            aria-label="Buka atau tutup menu navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <!-- =====================================
                 MENU UTAMA
            ====================================== -->
            <ul class="navbar-nav">
                <!-- BERANDA -->
                <li class="nav-item">
                    <a href="index.php?module=landing&action=home"
                       class="nav-link <?= $menuAktif('home') ?>">
                        <i class="bi bi-house-door-fill"></i>
                        Beranda
                    </a>
                </li>
                <!-- DOKTER -->
                <li class="nav-item">
                    <a href="index.php?module=landing&action=daftardokter"
                       class="nav-link <?= $menuDokterAktif ?>">
                        <i class="bi bi-person-badge-fill"></i>
                        Dokter
                    </a>
                </li>
                <!-- OBAT -->
                <li class="nav-item">
                    <a href="index.php?module=landing&action=daftarobat"
                       class="nav-link <?= $menuObatAktif ?>">
                        <i class="bi bi-capsule"></i>
                        Obat
                    </a>
                </li>
                <!-- TENTANG -->
                <li class="nav-item">
                    <a href="index.php?module=landing&action=tentang"
                       class="nav-link <?= $menuAktif('tentang') ?>">
                        <i class="bi bi-info-circle-fill"></i>
                        Tentang
                    </a>
                </li>
                <!-- KONTAK -->
                <li class="nav-item">
                    <a href="index.php?module=landing&action=kontak"
                       class="nav-link <?= $menuAktif('kontak') ?>">
                        <i class="bi bi-headset"></i>
                        Kontak
                    </a>
                </li>
            </ul>
            <!-- =====================================
                 LOGIN USER
            ====================================== -->
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item nav-item-login">
                    <a href="index.php?module=auth&action=login"
                       class="nav-link nav-login nav-login-user <?= $loginAktif ?>">
                        <i class="bi bi-person-lock"></i>
                        <span>Login User</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
