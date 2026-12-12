<?php
$judul = 'Detail Jadwal Dokter';
$zona = 'user';
require_once __DIR__ . '/../component/header.php';
$flash = getFlash();
// DATA JADWAL
$jadwal = $jadwal ?? [];
if (is_object($jadwal)) {
    $jadwal = (array) $jadwal;
}
// IDENTITAS JADWAL
$idjadwal = (int) ($jadwal['idjadwal'] ?? 0);
$iddokter = (int) ($jadwal['iddokter'] ?? 0);
$namaDokter = $jadwal['namadokter'] ?? '-';
$spesialis = $jadwal['spesialis'] ?? '-';
$hariPraktik = $jadwal['haripraktik'] ?? '-';
$jamMulai = substr($jadwal['jam_mulai'] ?? '', 0, 5);
$jamSelesai = substr($jadwal['jam_selesai'] ?? '', 0, 5);
$foto = $jadwal['foto'] ?? '';
// MENGHITUNG DURASI PRAKTIK
$durasi = '-';
if ($jamMulai !== '' && $jamSelesai !== '') {
    $waktuMulai = strtotime($jamMulai);
    $waktuSelesai = strtotime($jamSelesai);
    if ($waktuMulai !== false && $waktuSelesai !== false) {
        $selisih = ($waktuSelesai - $waktuMulai) / 60;
        $jam = (int) floor($selisih / 60);
        $menit = (int) ($selisih % 60);
        $durasi = '';
        if ($jam > 0) {
            $durasi .= $jam . ' jam ';
        }
        if ($menit > 0) {
            $durasi .= $menit . ' menit';
        }
        $durasi = trim($durasi);
        if ($durasi === '') {
            $durasi = '0 menit';
        }
    }
}
// FORMAT FOTO DOKTER
$pathFoto = '';
if (!empty($foto)) {
    $pathFoto = $foto;
}
?>
<style>
body{background:#f4f6f9}
.dashboard-layout{display:flex;min-height:100vh;width:100%}
.dashboard-main{flex:1;min-width:0;display:flex;flex-direction:column}
.dashboard-content{flex:1;min-width:0;padding:25px;width:100%}
.page-heading{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:15px;margin-bottom:22px}
.page-heading h4{font-weight:700;color:#333;margin-bottom:5px}
.page-heading p{color:#888;font-size:13px;margin-bottom:0}
.data-card{border:none;border-radius:12px;box-shadow:0 3px 12px rgba(0,0,0,.05);max-width:100%;margin-bottom:22px;overflow:hidden}
.data-card .card-header{background:white;border-bottom:1px solid #eee;padding:17px 20px}
.data-card .card-header h6{font-weight:700;margin:0;color:#333}
.data-card .card-body{padding:22px;min-width:0}
.data-card .card-footer{background:white;border-top:1px solid #eee;padding:15px 20px}
.doctor-profile{display:flex;align-items:center;gap:20px;padding:20px;background:#f8f9fa;border:1px solid #eee;border-radius:12px}
.doctor-photo{width:105px;height:105px;border-radius:12px;object-fit:cover;background:#e9ecef;flex-shrink:0}
.doctor-placeholder{width:105px;height:105px;border-radius:12px;background:#e9ecef;display:flex;align-items:center;justify-content:center;color:#adb5bd;font-size:45px;flex-shrink:0}
.doctor-info h5{font-weight:700;color:#333;margin-bottom:7px}
.doctor-info p{font-size:13px;color:#888;margin-bottom:8px}
.detail-item{padding:16px;background:#fff;border:1px solid #eee;border-radius:10px;height:100%}
.detail-item small{display:block;color:#999;font-size:11px;margin-bottom:8px}
.detail-item strong{display:block;color:#333;font-size:15px;font-weight:700}
.detail-icon{width:35px;height:35px;display:inline-flex;align-items:center;justify-content:center;border-radius:8px;margin-bottom:12px;font-size:17px}
.schedule-time{background:#f0f7ff;border:1px solid #dcecff;border-radius:12px;padding:22px;text-align:center;height:100%}
.schedule-time small{display:block;color:#6c8eb5;font-size:11px;margin-bottom:8px}
.schedule-time strong{display:block;color:#2463a6;font-size:23px;font-weight:700}
.schedule-time .time-icon{font-size:23px;color:#4d8fd8;margin-bottom:10px}
.schedule-duration{background:#f8f9fa;border:1px solid #eee;border-radius:10px;padding:15px;text-align:center}
.schedule-duration small{display:block;color:#999;font-size:11px;margin-bottom:5px}
.schedule-duration strong{color:#333;font-size:16px}
.data-card .alert{font-size:12px;border-radius:8px}
@media (max-width:768px){.dashboard-layout,.dashboard-main{width:100%}.dashboard-content{padding:15px}.data-card .card-body{padding:15px}.page-heading{align-items:flex-start}.data-card .card-header{padding:15px}.data-card .card-footer{padding:12px}.doctor-profile{align-items:flex-start;gap:14px;padding:15px}.doctor-photo,.doctor-placeholder{width:75px;height:75px}.doctor-placeholder{font-size:32px}.doctor-info h5{font-size:16px}.schedule-time{padding:16px}.schedule-time strong{font-size:20px}}
</style>
<div class="dashboard-layout">
    <?php require_once __DIR__ . '/../component/user/sidebar.php'; ?>
    <div class="dashboard-main">
        <?php require_once __DIR__ . '/../component/user/navbar.php'; ?>
        <div class="dashboard-content">
            <?php if ($flash): ?>
                <div class="alert alert-<?= htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8') ?> alert-dismissible fade show small">
                    <i class="bi bi-info-circle me-1"></i>
                    <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>
                </div>
            <?php endif; ?>
            <!-- =====================================
                 HEADING HALAMAN
            ====================================== -->
            <div class="page-heading">
                <div>
                    <h4>
                        <i class="bi bi-calendar-check text-primary me-2"></i>
                        Detail Jadwal Dokter
                    </h4>
                    <p>
                        Informasi lengkap jadwal praktik dokter KlinikAhmadi.
                    </p>
                </div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb small mb-0">
                        <li class="breadcrumb-item">
                            <a href="index.php?module=dashboard&action=index">
                                Dashboard
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="index.php?module=jadwaldokter&action=index">
                                Jadwal Dokter
                            </a>
                        </li>
                        <li class="breadcrumb-item active">
                            Detail Jadwal
                        </li>
                    </ol>
                </nav>
            </div>
            <!-- =====================================
                 IDENTITAS DOKTER
            ====================================== -->
            <div class="card data-card">
                <div class="card-header">
                    <h6>
                        <i class="bi bi-person-badge text-primary me-2"></i>
                        Informasi Dokter
                    </h6>
                </div>
                <div class="card-body">
                    <div class="doctor-profile">
                        <?php if (!empty($pathFoto)): ?>
                            <img src="<?= htmlspecialchars($pathFoto, ENT_QUOTES, 'UTF-8') ?>"
                                 alt="Foto <?= htmlspecialchars($namaDokter, ENT_QUOTES, 'UTF-8') ?>"
                                 class="doctor-photo"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div class="doctor-placeholder"
                                 style="display:none;">
                                <i class="bi bi-person-fill"></i>
                            </div>
                        <?php else: ?>
                            <div class="doctor-placeholder">
                                <i class="bi bi-person-fill"></i>
                            </div>
                        <?php endif; ?>
                        <div class="doctor-info">
                            <h5>
                                <?= htmlspecialchars($namaDokter, ENT_QUOTES, 'UTF-8') ?>
                            </h5>
                            <p>
                                <i class="bi bi-award me-1"></i>
                                <?= htmlspecialchars($spesialis, ENT_QUOTES, 'UTF-8') ?>
                            </p>
                            <span class="badge bg-primary">
                                <i class="bi bi-person-check me-1"></i>
                                Dokter KlinikAhmadi
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- =====================================
                 DETAIL JADWAL
            ====================================== -->
            <div class="card data-card">
                <div class="card-header">
                    <h6>
                        <i class="bi bi-calendar-week text-success me-2"></i>
                        Detail Informasi Jadwal Praktik
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <div class="detail-item">
                                <div class="detail-icon bg-primary-subtle text-primary">
                                    <i class="bi bi-hash"></i>
                                </div>
                                <small>ID Jadwal</small>
                                <strong>
                                    #<?= $idjadwal ?>
                                </strong>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="detail-item">
                                <div class="detail-icon bg-success-subtle text-success">
                                    <i class="bi bi-person-badge"></i>
                                </div>
                                <small>ID Dokter</small>
                                <strong>
                                    #<?= $iddokter ?>
                                </strong>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="detail-item">
                                <div class="detail-icon bg-warning-subtle text-warning">
                                    <i class="bi bi-calendar-event"></i>
                                </div>
                                <small>Hari Praktik</small>
                                <strong>
                                    <?= htmlspecialchars($hariPraktik, ENT_QUOTES, 'UTF-8') ?>
                                </strong>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-clock-history text-primary me-1"></i>
                        Waktu Praktik
                    </h6>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="schedule-time">
                                <div class="time-icon">
                                    <i class="bi bi-clock"></i>
                                </div>
                                <small>Jam Mulai</small>
                                <strong>
                                    <?= htmlspecialchars($jamMulai, ENT_QUOTES, 'UTF-8') ?>
                                </strong>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="schedule-time">
                                <div class="time-icon">
                                    <i class="bi bi-clock-history"></i>
                                </div>
                                <small>Jam Selesai</small>
                                <strong>
                                    <?= htmlspecialchars($jamSelesai, ENT_QUOTES, 'UTF-8') ?>
                                </strong>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="schedule-duration">
                                <div class="detail-icon bg-success-subtle text-success">
                                    <i class="bi bi-hourglass-split"></i>
                                </div>
                                <small>Durasi Praktik</small>
                                <strong>
                                    <?= htmlspecialchars($durasi, ENT_QUOTES, 'UTF-8') ?>
                                </strong>
                            </div>
                        </div>
                    </div>
                    <div class="alert alert-info mt-4 mb-0">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        Jadwal ini merupakan jadwal praktik dokter
                        <strong>
                            <?= htmlspecialchars($namaDokter, ENT_QUOTES, 'UTF-8') ?>
                        </strong>
                        pada hari
                        <strong>
                            <?= htmlspecialchars($hariPraktik, ENT_QUOTES, 'UTF-8') ?>
                        </strong>,
                        mulai pukul
                        <strong>
                            <?= htmlspecialchars($jamMulai, ENT_QUOTES, 'UTF-8') ?>
                        </strong>
                        sampai
                        <strong>
                            <?= htmlspecialchars($jamSelesai, ENT_QUOTES, 'UTF-8') ?>
                        </strong>.
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-between flex-wrap gap-2">
                    <a href="index.php?module=jadwaldokter&action=index"
                       class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i>
                        Kembali
                    </a>
                    <a href="index.php?module=jadwaldokter&action=edit&id=<?= $idjadwal ?>"
                       class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil-square me-1"></i>
                        Edit Jadwal
                    </a>
                </div>
            </div>
        </div>
        <?php require_once __DIR__ . '/../component/user/footer.php'; ?>
    </div>
</div>
<?php require_once __DIR__ . '/../component/footerjs.php'; ?>
