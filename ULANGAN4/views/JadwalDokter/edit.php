<?php

$judul = 'Edit Jadwal Dokter';
$zona = 'user';

require_once __DIR__ . '/../component/header.php';

$flash = getFlash();

// =====================================
// DATA JADWAL
// =====================================

$jadwal = $jadwal ?? [];

if (is_object($jadwal)) {
    $jadwal = (array) $jadwal;
}

// =====================================
// DATA DOKTER
// =====================================

$dokter = $dokter ?? [];

$daftarDokter = [];

foreach ($dokter as $item) {
    $daftarDokter[] = is_object($item) ? (array) $item : $item;
}

// =====================================
// DAFTAR HARI
// =====================================

$daftarHari = $hari ?? [
    'Senin',
    'Selasa',
    'Rabu',
    'Kamis',
    'Jumat',
    'Sabtu',
    'Minggu'
];

// =====================================
// NILAI JADWAL LAMA
// =====================================

$idjadwal = (int) ($jadwal['idjadwal'] ?? 0);

$iddokter = (int) ($jadwal['iddokter'] ?? 0);

$hariLama = $jadwal['haripraktik'] ?? '';

$jamMulai = substr($jadwal['jam_mulai'] ?? '', 0, 5);

$jamSelesai = substr($jadwal['jam_selesai'] ?? '', 0, 5);

?>
<style>
body{background:#f4f6f9}
.dashboard-layout{display:flex;min-height:100vh;width:100%}
.dashboard-main{flex:1;min-width:0;display:flex;flex-direction:column}
.dashboard-content{flex:1;min-width:0;padding:25px;width:100%}
.page-heading{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:15px;margin-bottom:22px}
.page-heading h4{font-weight:700;color:#333;margin-bottom:5px}
.page-heading p{color:#888;font-size:13px;margin-bottom:0}
.data-card{border:none;border-radius:12px;box-shadow:0 3px 12px rgba(0,0,0,.05);max-width:100%;margin-bottom:22px}
.data-card .card-header{background:white;border-bottom:1px solid #eee;padding:17px 20px}
.data-card .card-header h6{font-weight:700;margin:0;color:#333}
.data-card .card-body{padding:22px;min-width:0}
.data-card .card-footer{background:white;border-top:1px solid #eee;padding:15px 20px}
.form-label{color:#444}
.form-select,.form-control{font-size:13px}
.form-text{font-size:11px;color:#999}
.info-jadwal{background:#f8f9fa;border:1px solid #eee;border-radius:9px;padding:16px}
.info-jadwal small{display:block;color:#888;font-size:11px;margin-bottom:5px}
.info-jadwal strong{color:#444;font-size:14px}
.data-card .alert{font-size:12px;border-radius:8px}
@media (max-width:768px){.dashboard-layout,.dashboard-main{width:100%}.dashboard-content{padding:15px}.data-card .card-body{padding:15px}.page-heading{align-items:flex-start}.data-card .card-header{padding:15px}.data-card .card-footer{padding:12px}}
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
                        <i class="bi bi-calendar-check text-warning me-2"></i>
                        Edit Jadwal Dokter
                    </h4>
                    <p>
                        Perbarui informasi jadwal praktik dokter KlinikAhmadi.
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
                            Edit Jadwal
                        </li>
                    </ol>
                </nav>
            </div>
            <!-- =====================================
                 FORM EDIT JADWAL
            ====================================== -->
            <div class="card data-card">
                <div class="card-header">
                    <h6>
                        <i class="bi bi-pencil-square text-warning me-2"></i>
                        Form Edit Jadwal Praktik
                    </h6>
                </div>
                <form action="index.php?module=jadwaldokter&action=update"
                      method="POST"
                      id="formJadwal">
                    <!-- TOKEN CSRF -->
                    <input type="hidden"
                           name="csrf_token"
                           value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                    <!-- ID JADWAL -->
                    <input type="hidden"
                           name="idjadwal"
                           value="<?= $idjadwal ?>">
                    <div class="card-body">
                        <!-- INFORMASI -->
                        <div class="alert alert-info d-flex align-items-start">
                            <i class="bi bi-info-circle-fill me-2 mt-1"></i>
                            <div>
                                Silakan perbarui dokter, hari praktik, jam mulai,
                                atau jam selesai sesuai jadwal yang diinginkan.
                            </div>
                        </div>
                        <!-- =====================================
                             INFORMASI ID JADWAL
                        ====================================== -->
                        <div class="info-jadwal mb-4">
                            <div class="row">
                                <div class="col-md-4">
                                    <small>ID Jadwal</small>
                                    <strong>
                                        #<?= $idjadwal ?>
                                    </strong>
                                </div>
                                <div class="col-md-8 mt-3 mt-md-0">
                                    <small>Jadwal yang sedang diedit</small>
                                    <strong>
                                        <?= htmlspecialchars($hariLama, ENT_QUOTES, 'UTF-8') ?>
                                        (<?= htmlspecialchars($jamMulai, ENT_QUOTES, 'UTF-8') ?>
- <?= htmlspecialchars($jamSelesai, ENT_QUOTES, 'UTF-8') ?>)
                                    </strong>
                                </div>
                            </div>
                        </div>
                        <!-- =====================================
                             PILIH DOKTER
                        ====================================== -->
                        <div class="row mb-4">
                            <div class="col-md-8">
                                <label for="iddokter" class="form-label fw-semibold">
                                    <i class="bi bi-person-badge text-success me-1"></i>
                                    Nama Dokter
                                    <span class="text-danger">*</span>
                                </label>
                                <select name="iddokter"
                                        id="iddokter"
                                        class="form-select"
                                        required>
                                    <option value="">
                                        -- Pilih Dokter --
                                    </option>
                                    <?php foreach ($daftarDokter as $item): ?>
                                        <?php
                                        $id = (int) ($item['iddokter'] ?? 0);
                                        $nama = $item['namadokter'] ?? '-';
                                        $spesialis = $item['spesialis'] ?? '-';
                                        ?>
                                        <?php if ($id > 0): ?>
                                            <option value="<?= $id ?>"
                                                <?= $iddokter === $id ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?>
                                                <?php if ($spesialis !== '-'): ?>
- <?= htmlspecialchars($spesialis, ENT_QUOTES, 'UTF-8') ?>
                                                <?php endif; ?>
                                            </option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </select>
                                <div class="form-text">
                                    Pilih dokter yang akan memiliki jadwal praktik ini.
                                </div>
                            </div>
                        </div>
                        <hr>
                        <!-- =====================================
                             HARI PRAKTIK
                        ====================================== -->
                        <div class="mb-4">
                            <label for="haripraktik" class="form-label fw-semibold">
                                <i class="bi bi-calendar-week text-success me-1"></i>
                                Hari Praktik
                                <span class="text-danger">*</span>
                            </label>
                            <select name="haripraktik"
                                    id="haripraktik"
                                    class="form-select"
                                    required>
                                <option value="">
                                    -- Pilih Hari --
                                </option>
                                <?php foreach ($daftarHari as $itemHari): ?>
                                    <option value="<?= htmlspecialchars($itemHari, ENT_QUOTES, 'UTF-8') ?>"
                                        <?= $hariLama === $itemHari ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($itemHari, ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text">
                                Pilih hari praktik dokter.
                            </div>
                        </div>
                        <!-- =====================================
                             JAM PRAKTIK
                        ====================================== -->
                        <div class="row mb-4">
                            <!-- JAM MULAI -->
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label for="jam_mulai" class="form-label fw-semibold">
                                    <i class="bi bi-clock text-primary me-1"></i>
                                    Jam Mulai
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="time"
                                       name="jam_mulai"
                                       id="jam_mulai"
                                       class="form-control"
                                       value="<?= htmlspecialchars($jamMulai, ENT_QUOTES, 'UTF-8') ?>"
                                       required>
                                <div class="form-text">
                                    Masukkan waktu mulai praktik dokter.
                                </div>
                            </div>
                            <!-- JAM SELESAI -->
                            <div class="col-md-6">
                                <label for="jam_selesai" class="form-label fw-semibold">
                                    <i class="bi bi-clock-history text-danger me-1"></i>
                                    Jam Selesai
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="time"
                                       name="jam_selesai"
                                       id="jam_selesai"
                                       class="form-control"
                                       value="<?= htmlspecialchars($jamSelesai, ENT_QUOTES, 'UTF-8') ?>"
                                       required>
                                <div class="form-text">
                                    Masukkan waktu selesai praktik dokter.
                                </div>
                            </div>
                        </div>
                        <!-- =====================================
                             PERHATIAN
                        ====================================== -->
                        <div class="alert alert-warning mt-4 mb-0">
                            <h6 class="fw-bold">
                                <i class="bi bi-exclamation-triangle me-1"></i>
                                Perhatian!
                            </h6>
                            <ul class="mb-0 ps-3">
                                <li>
                                    Jam selesai harus lebih besar daripada jam mulai.
                                </li>
                                <li>
                                    Pastikan jadwal tidak bertabrakan dengan jadwal praktik dokter lainnya.
                                </li>
                                <li>
                                    Perubahan hanya berlaku untuk satu jadwal ini.
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!-- =====================================
                         FOOTER FORM
                    ====================================== -->
                    <div class="card-footer d-flex justify-content-between">
                        <a href="index.php?module=jadwaldokter&action=index"
                           class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-left me-1"></i>
                            Kembali
                        </a>
                        <button type="submit"
                                class="btn btn-warning btn-sm"
                                id="simpanJadwal">
                            <i class="bi bi-save me-1"></i>
                            Perbarui Jadwal
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <!-- FOOTER -->
        <?php require_once __DIR__ . '/../component/user/footer.php'; ?>
    </div>
</div>
<!-- =====================================
     JAVASCRIPT VALIDASI
====================================== -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const formJadwal = document.getElementById('formJadwal');
    const iddokter = document.getElementById('iddokter');
    const hariPraktik = document.getElementById('haripraktik');
    const jamMulai = document.getElementById('jam_mulai');
    const jamSelesai = document.getElementById('jam_selesai');
    // =====================================
    // VALIDASI FORM
    // =====================================
    formJadwal.addEventListener('submit', function (event) {
        // Validasi dokter
        if (!iddokter.value) {
            event.preventDefault();
            alert('Silakan pilih dokter terlebih dahulu.');
            iddokter.focus();
            return;
        }
        // Validasi hari
        if (!hariPraktik.value) {
            event.preventDefault();
            alert('Silakan pilih hari praktik.');
            hariPraktik.focus();
            return;
        }
        // Validasi jam
        if (!jamMulai.value || !jamSelesai.value) {
            event.preventDefault();
            alert('Jam mulai dan jam selesai wajib diisi.');
            return;
        }
        // Validasi urutan waktu
        if (jamSelesai.value <= jamMulai.value) {
            event.preventDefault();
            alert('Jam selesai harus lebih besar daripada jam mulai.');
            jamSelesai.focus();
            return;
        }
    });
});
</script>
<!-- FOOTER JS -->
<?php require_once __DIR__ . '/../component/footerjs.php'; ?>
