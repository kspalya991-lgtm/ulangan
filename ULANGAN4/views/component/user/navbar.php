<?php
$moduleAktif = strtolower(trim($_GET['module'] ?? 'dashboard'));
$actionAktif = trim($_GET['action'] ?? 'index');
$namaUser = $_SESSION['namauser'] ?? 'Administrator';
$fotoUser = trim((string) ($_SESSION['foto'] ?? ''));

$isKunjunganAktif = $moduleAktif === 'kunjungan';
$aksiLaporanHarian = ['laporanharian', 'cetaklaporanharian'];
$aksiLaporanBulanan = ['laporanbulanan', 'cetaklaporanbulanan'];
$aksiLaporanTahunan = ['laporantahunan', 'cetaklaporantahunan'];
$isLaporanAktif = $moduleAktif === 'laporan' && in_array($actionAktif, array_merge($aksiLaporanHarian, $aksiLaporanBulanan, $aksiLaporanTahunan), true);
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary px-3 shadow-sm">
    <a class="navbar-brand fw-bold d-flex align-items-center gap-2 me-3" href="index.php?module=dashboard">
        <i class="bi bi-hospital"></i>
        <span>RumahSakitalya</span>
    </a>

    <button class="navbar-toggler border-0"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarUserQuickMenu"
            aria-controls="navbarUserQuickMenu"
            aria-expanded="false"
            aria-label="Toggle menu navigasi">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarUserQuickMenu">
        <ul class="navbar-nav align-items-lg-center gap-2 me-auto">
            <li class="nav-item">
                <a class="nav-link d-inline-flex align-items-center gap-1 px-2.5 py-1 rounded-2 fw-bold text-dark <?= $isKunjunganAktif ? 'border border-dark shadow-sm' : '' ?>"
                style="background-color: #cfe8ff; font-size: 0.875rem;"
                href="index.php?module=kunjungan&action=index">
                    <i class="bi bi-clipboard2-pulse"></i>
                    <span>Kunjungan</span>
                </a>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle d-inline-flex align-items-center gap-1 px-2.5 py-1 rounded-2 fw-bold text-dark <?= $isLaporanAktif ? 'border border-dark shadow-sm' : '' ?>"
                style="background-color: #cfe8ff; font-size: 0.875rem;"
                href="#"
                role="button"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                    <i class="bi bi-file-earmark-bar-graph"></i>
                    <span>Laporan</span>
                </a>
                <ul class="dropdown-menu shadow-sm border-0 mt-1">
                    <li>
                        <a class="dropdown-item <?= ($moduleAktif === 'laporan' && in_array($actionAktif, $aksiLaporanHarian, true)) ? 'active fw-semibold' : '' ?>"
                        href="index.php?module=laporan&action=laporanharian">
                            <i class="bi bi-calendar-day me-1"></i>
                            Laporan Harian
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item <?= ($moduleAktif === 'laporan' && in_array($actionAktif, $aksiLaporanBulanan, true)) ? 'active fw-semibold' : '' ?>"
                        href="index.php?module=laporan&action=laporanbulanan">
                            <i class="bi bi-calendar-month me-1"></i>
                            Laporan Bulanan
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item <?= ($moduleAktif === 'laporan' && in_array($actionAktif, $aksiLaporanTahunan, true)) ? 'active fw-semibold' : '' ?>"
                        href="index.php?module=laporan&action=laporantahunan">
                            <i class="bi bi-graph-up me-1"></i>
                            Laporan Tahunan
                        </a>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <a class="dropdown-item <?= ($moduleAktif === 'laporan' && in_array($actionAktif, ['laporanobat', 'cetaklaporanobat'], true)) ? 'active fw-semibold' : '' ?>"
                        href="index.php?module=laporan&action=laporanobat">
                            <i class="bi bi-capsule me-1"></i>
                            Laporan Obat
                        </a>
                    </li>
                </ul>
            </li>
        </ul>

        <div class="d-flex align-items-center gap-2 text-white mt-2 mt-lg-0">
            <?php if ($fotoUser !== ''): ?>
                <img src="assets/images/user/<?= htmlspecialchars(basename($fotoUser)); ?>"
                     class="rounded-circle"
                     width="30"
                     height="30"
                     style="object-fit:cover;"
                     alt="Foto user">
            <?php else: ?>
                <i class="bi bi-person-circle fs-5"></i>
            <?php endif; ?>

            <span><?= htmlspecialchars($namaUser); ?></span>

            <form method="POST" action="index.php?module=auth&action=logout" class="m-0 ms-2">
                <input type="hidden"
                       name="csrf_token"
                       value="<?= htmlspecialchars(csrfToken()); ?>">
                <button type="submit" class="btn btn-sm btn-light">
                    <i class="bi bi-box-arrow-right"></i>
                    Logout
                </button>
            </form>
        </div>
    </div>
</nav>
