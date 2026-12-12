<?php
// =====================================================
// 1. KONFIGURASI HALAMAN
// =====================================================
$judul = 'Detail Pendaftaran Checkup';
$zona = 'user';
require_once __DIR__ . '/../component/header.php';
$flash = getFlash();
// =====================================================
// 2. NORMALISASI DATA
// =====================================================
if (is_object($pendaftaran)) {
    $pendaftaran = (array) $pendaftaran;
}
$pendaftaran = is_array($pendaftaran)
    ? $pendaftaran
    : [];
// =====================================================
// 3. HELPER
// =====================================================
$e = static function ($value): string {
    return htmlspecialchars(
        (string) ($value ?? '-'),
        ENT_QUOTES,
        'UTF-8'
    );
};
$get = static function (string $key, $default = '-') use ($pendaftaran) {
    return $pendaftaran[$key] ?? $default;
};
$formatTanggal = static function ($tanggal): string {
    if (empty($tanggal) || $tanggal === '0000-00-00') {
        return '-';
    }
    $timestamp = strtotime($tanggal);
    return $timestamp
        ? date('d-m-Y', $timestamp)
        : '-';
};
$formatTanggalWaktu = static function ($tanggal): string {
    if (empty($tanggal)) {
        return '-';
    }
    $timestamp = strtotime($tanggal);
    return $timestamp
        ? date('d-m-Y H:i', $timestamp)
        : '-';
};
$formatJam = static function ($jam): string {
    if (empty($jam)) {
        return '-';
    }
    $timestamp = strtotime($jam);
    return $timestamp
        ? date('H:i', $timestamp)
        : $jam;
};
// =====================================================
// 4. DATA PENDAFTARAN
// =====================================================
$idpendaftaran = (int) $get('idpendaftaran', 0);
$idkunjungan = (int) $get('idkunjungan', 0);
$status = (string) $get('status', 'Menunggu');
$namapasien = $get('namapasien', 'Pasien tidak diketahui');
$namadokter = $get('namadokter', 'Dokter tidak diketahui');
$spesialis = $get('spesialis', '-');
$haripraktik = $get('haripraktik', '-');
$jamMulai = $get('jam_mulai', '');
$jamSelesai = $get('jam_selesai', '');
$tanggalperiksa = $get('tanggalperiksa', '');
$tanggalpengajuan = $get('tanggalpengajuan', '');
$keluhan = $get('keluhan', '');
$catatanadmin = $get('catatanadmin', '');
$nohp = $get('nohp', '-');
$alamat = $get('alamat', '-');
// =====================================================
// 5. KONDISI STATUS
// =====================================================
$statusClass = 'secondary';
$statusIcon = 'bi-question-circle';
if ($status === 'Menunggu') {
    $statusClass = 'warning';
    $statusIcon = 'bi-clock-history';
} elseif ($status === 'Disetujui') {
    $statusClass = 'success';
    $statusIcon = 'bi-check-circle-fill';
} elseif ($status === 'Ditolak') {
    $statusClass = 'danger';
    $statusIcon = 'bi-x-circle-fill';
}
// =====================================================
// 6. HAK AKSI
// =====================================================
$bolehEdit = (
    $status === 'Menunggu' &&
    empty($idkunjungan)
);
$bolehKonfirmasi = (
    $status === 'Menunggu' &&
    empty($idkunjungan)
);
?>
<style>
/* ===================================================== LAYOUT ===================================================== */
body { background: #f4f6f9; }
.dashboard-layout { display: flex; min-height: 100vh; width: 100%; }
.dashboard-main { flex: 1; min-width: 0; display: flex; flex-direction: column; }
.dashboard-content { flex: 1; min-width: 0; width: 100%; padding: 25px; }
/* ===================================================== PAGE HEADER ===================================================== */
.page-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 25px; }
.page-title { font-size: 25px; font-weight: 700; color: #212529; margin-bottom: 5px; }
.page-subtitle { color: #6c757d; font-size: 14px; margin-bottom: 0; }
/* ===================================================== CARD ===================================================== */
.detail-card { background: #fff; border: 1px solid #e9ecef; border-radius: 12px; margin-bottom: 22px; overflow: hidden; }
.detail-card-header { padding: 17px 22px; border-bottom: 1px solid #e9ecef; display: flex; align-items: center; gap: 10px; }
.detail-card-header h5 { font-size: 16px; font-weight: 700; margin: 0; color: #343a40; }
.detail-card-header i { font-size: 19px; color: #0d6efd; }
.detail-card-body { padding: 22px; }
/* ===================================================== DETAIL ITEM ===================================================== */
.detail-item { margin-bottom: 22px; }
.detail-item:last-child { margin-bottom: 0; }
.detail-label { display: block; font-size: 12px; font-weight: 600; color: #6c757d; text-transform: uppercase; letter-spacing: .4px; margin-bottom: 6px; }
.detail-value { font-size: 14px; color: #212529; font-weight: 500; overflow-wrap: anywhere; }
.detail-value.large { font-size: 16px; font-weight: 700; }
.detail-text { background: #f8f9fa; border: 1px solid #e9ecef; border-radius: 8px; padding: 15px; font-size: 14px; color: #343a40; line-height: 1.7; white-space: pre-line; overflow-wrap: anywhere; min-height: 70px; }
/* ===================================================== STATUS ===================================================== */
.status-badge { display: inline-flex; align-items: center; gap: 7px; padding: 8px 13px; border-radius: 30px; font-size: 13px; font-weight: 600; }
/* ===================================================== INFO KUNJUNGAN ===================================================== */
.kunjungan-info { background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 10px; padding: 18px; }
.kunjungan-info h6 { color: #166534; font-weight: 700; margin-bottom: 8px; }
.kunjungan-info p { color: #166534; font-size: 14px; margin-bottom: 0; }
/* ===================================================== ACTION BUTTON ===================================================== */
.action-area { display: flex; flex-wrap: wrap; gap: 9px; justify-content: flex-end; }
.action-area form { display: inline-flex; }
/* ===================================================== RESPONSIVE ===================================================== */
@media (max-width: 768px) { .dashboard-content { padding: 15px; } .page-title { font-size: 21px; } .detail-card-body { padding: 17px; } .action-area { justify-content: flex-start; } .action-area .btn { flex: 1; } }
</style>
<!-- ===================================================== LAYOUT DASHBOARD ===================================================== -->
<div class="dashboard-layout">
    <?php require_once __DIR__ . '/../component/user/sidebar.php'; ?>
    <div class="dashboard-main">
        <?php require_once __DIR__ . '/../component/user/navbar.php'; ?>
        <div class="dashboard-content">
            <!-- ========================================= FLASH MESSAGE ========================================== -->
            <?php if ($flash): ?>
                <div class="alert alert-<?= $e($flash['type']) ?> alert-dismissible fade show"
                     role="alert">
                    <?= $e($flash['message']) ?>
                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>
                </div>
            <?php endif; ?>
            <!-- ========================================= PAGE HEADER ========================================== -->
            <div class="page-header">
                <div>
                    <h4 class="page-title">
                        <i class="bi bi-clipboard2-pulse me-2 text-primary"></i>
                        Detail Pendaftaran Checkup
                    </h4>
                    <p class="page-subtitle">
                        Informasi lengkap pendaftaran pemeriksaan pasien.
                    </p>
                </div>
                <a href="index.php?module=pendaftarancheckup&action=index"
                   class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>
                    Kembali
                </a>
            </div>
            <!-- ========================================= INFORMASI UTAMA ========================================== -->
            <div class="row g-3">
                <!-- DATA PASIEN -->
                <div class="col-lg-6">
                    <div class="detail-card h-100">
                        <div class="detail-card-header">
                            <i class="bi bi-person-vcard"></i>
                            <h5>Informasi Pasien</h5>
                        </div>
                        <div class="detail-card-body">
                            <div class="detail-item">
                                <span class="detail-label">
                                    Nama Pasien
                                </span>
                                <div class="detail-value large">
                                    <?= $e($namapasien) ?>
                                </div>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">
                                    Nomor Telepon
                                </span>
                                <div class="detail-value">
                                    <?= $e($nohp) ?>
                                </div>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">
                                    Alamat
                                </span>
                                <div class="detail-value">
                                    <?= nl2br($e($alamat)) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- DATA DOKTER -->
                <div class="col-lg-6">
                    <div class="detail-card h-100">
                        <div class="detail-card-header">
                            <i class="bi bi-hospital"></i>
                            <h5>Informasi Dokter</h5>
                        </div>
                        <div class="detail-card-body">
                            <div class="detail-item">
                                <span class="detail-label">
                                    Nama Dokter
                                </span>
                                <div class="detail-value large">
                                    <?= $e($namadokter) ?>
                                </div>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">
                                    Spesialis
                                </span>
                                <div class="detail-value">
                                    <?= $e($spesialis) ?>
                                </div>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">
                                    Jadwal Praktik
                                </span>
                                <div class="detail-value">
                                    <i class="bi bi-calendar-week me-1 text-primary"></i>
                                    <?= $e($haripraktik) ?>
                                    <br>
                                    <i class="bi bi-clock me-1 text-primary"></i>
                                    <?= $e($formatJam($jamMulai)) ?>
                                    -
                                    <?= $e($formatJam($jamSelesai)) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- DATA PENDAFTARAN -->
                <div class="col-12">
                    <div class="detail-card">
                        <div class="detail-card-header">
                            <i class="bi bi-clipboard2-check"></i>
                            <h5>Informasi Pendaftaran</h5>
                        </div>
                        <div class="detail-card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="detail-item">
                                        <span class="detail-label">
                                            ID Pendaftaran
                                        </span>
                                        <div class="detail-value">
                                            #<?= $e($idpendaftaran) ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="detail-item">
                                        <span class="detail-label">
                                            Tanggal Pengajuan
                                        </span>
                                        <div class="detail-value">
                                            <?= $e(
                                                $formatTanggalWaktu($tanggalpengajuan)
                                            ) ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="detail-item">
                                        <span class="detail-label">
                                            Tanggal Pemeriksaan
                                        </span>
                                        <div class="detail-value">
                                            <?= $e(
                                                $formatTanggal($tanggalperiksa)
                                            ) ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="detail-item">
                                <span class="detail-label">
                                    Keluhan Pasien
                                </span>
                                <div class="detail-text">
                                    <?= $e($keluhan) ?>
                                </div>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">
                                    Status Pendaftaran
                                </span>
                                <div>
                                    <span class="status-badge bg-<?= $e($statusClass) ?>-subtle text-<?= $e($statusClass) ?>">
                                        <i class="bi <?= $e($statusIcon) ?>"></i>
                                        <?= $e($status) ?>
                                    </span>
                                </div>
                            </div>
                            <?php if (!empty($catatanadmin)): ?>
                                <div class="detail-item">
                                    <span class="detail-label">
                                        Catatan Admin
                                    </span>
                                    <div class="detail-text">
                                        <?= $e($catatanadmin) ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <!-- INFORMASI KUNJUNGAN -->
                <?php if ($idkunjungan > 0): ?>
                    <div class="col-12">
                        <div class="kunjungan-info">
                            <h6>
                                <i class="bi bi-check-circle-fill me-2"></i>
                                Pendaftaran Telah Terhubung dengan Kunjungan
                            </h6>
                            <p>
                                ID Kunjungan:
                                <strong>#<?= $e($idkunjungan) ?></strong>
                            </p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <!-- ========================================= ACTION BUTTON ========================================== -->
            <div class="detail-card">
                <div class="detail-card-body">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div>
                            <h6 class="fw-bold mb-1">
                                Tindakan Pendaftaran
                            </h6>
                            <small class="text-muted">
                                <?php if ($status === 'Menunggu'): ?>
                                    Pendaftaran ini masih menunggu keputusan admin.
                                <?php elseif ($status === 'Disetujui'): ?>
                                    Pendaftaran telah disetujui.
                                <?php else: ?>
                                    Pendaftaran telah ditolak.
                                <?php endif; ?>
                            </small>
                        </div>
                        <div class="action-area">
                            <?php if ($bolehEdit): ?>
                                <a href="index.php?module=pendaftarancheckup&action=edit&id=<?= $e($idpendaftaran) ?>"
                                   class="btn btn-warning">
                                    <i class="bi bi-pencil-square me-1"></i>
                                    Edit
                                </a>
                            <?php endif; ?>
                            <?php if ($bolehKonfirmasi): ?>
                                <!-- SETUJUI -->
                                <form action="index.php?module=pendaftarancheckup&action=approve"
                                      method="POST"
                                      class="form-konfirmasi"
                                      data-aksi="approve"
                                      data-nama="<?= $e($namapasien) ?>">
                                    <input type="hidden"
                                           name="csrf_token"
                                           value="<?= $e(csrfToken()) ?>">
                                    <input type="hidden"
                                           name="idpendaftaran"
                                           value="<?= $e($idpendaftaran) ?>">
                                    <button type="submit"
                                            class="btn btn-success">
                                        <i class="bi bi-check-lg me-1"></i>
                                        Setujui
                                    </button>
                                </form>
                                <!-- TOLAK -->
                                <form action="index.php?module=pendaftarancheckup&action=reject"
                                      method="POST"
                                      class="form-konfirmasi"
                                      data-aksi="reject"
                                      data-nama="<?= $e($namapasien) ?>">
                                    <input type="hidden"
                                           name="csrf_token"
                                           value="<?= $e(csrfToken()) ?>">
                                    <input type="hidden"
                                           name="idpendaftaran"
                                           value="<?= $e($idpendaftaran) ?>">
                                    <button type="submit"
                                            class="btn btn-danger">
                                        <i class="bi bi-x-lg me-1"></i>
                                        Tolak
                                    </button>
                                </form>
                            <?php endif; ?>
                            <a href="index.php?module=pendaftarancheckup&action=index"
                               class="btn btn-outline-secondary">
                                <i class="bi bi-list-ul me-1"></i>
                                Daftar Pendaftaran
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php require_once __DIR__ . '/../component/user/footer.php'; ?>
    </div>
</div>
<!-- ===================================================== JAVASCRIPT KONFIRMASI ===================================================== -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const forms = document.querySelectorAll('.form-konfirmasi');
    forms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const aksi = form.dataset.aksi;
            const nama = form.dataset.nama;
            let pesan = '';
            if (aksi === 'approve') {
                pesan =
                    'Setujui pendaftaran checkup milik ' +
                    nama +
                    '?\n\n' +
                    'Persetujuan ini akan membuat data kunjungan baru.';
            } else if (aksi === 'reject') {
                pesan =
                    'Tolak pendaftaran checkup milik ' +
                    nama +
                    '?';
            }
            if (!confirm(pesan)) {
                event.preventDefault();
            }
        });
    });
});
</script>
<?php require_once __DIR__ . '/../component/footerjs.php'; ?>
