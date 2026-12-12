<?php
$judul = 'Detail Dokter';
$zona = 'user';
require_once __DIR__ . '/../component/header.php';
$flash = getFlash();
// Mengambil data dari controller
$dokter = $dokter ?? [];
$jadwal = $jadwal ?? [];
if (is_object($dokter)) {
    $dokter = (array) $dokter;
}
$iddokter = (int) ($dokter['iddokter'] ?? 0);
$namadokter = $dokter['namadokter'] ?? '-';
$spesialis = $dokter['spesialis'] ?? '';
$nohp = $dokter['nohp'] ?? '';
$alamat = $dokter['alamat'] ?? '';
$foto = $dokter['foto'] ?? '';
$inisial = function_exists('mb_substr')
    ? mb_strtoupper(mb_substr($namadokter, 0, 1))
    : strtoupper(substr($namadokter, 0, 1));
// Helper untuk mengambil nilai dengan beberapa kemungkinan nama kolom
$ambilNilai = static function (array $data, array $keys, $default = '-') {
    foreach ($keys as $key) {
        if (isset($data[$key]) && $data[$key] !== '') {
            return $data[$key];
        }
    }
    return $default;
};
// Mengubah objek hasil query menjadi array
$jadwal = array_map(
    static fn($item) => is_object($item) ? (array) $item : $item,
    $jadwal
);
?>
<style>
body{background:#f4f6f9}
.dashboard-layout{display:flex;min-height:100vh}
.dashboard-main{flex:1;min-width:0}
.dashboard-content{padding:25px}
.page-heading{margin-bottom:22px}
.page-heading h4{font-weight:700;color:#333;margin-bottom:5px}
.page-heading p{color:#888;font-size:13px;margin-bottom:0}
.detail-card{border:none;border-radius:12px;box-shadow:0 3px 12px rgba(0,0,0,.06);margin-bottom:22px;height:100%}
.detail-card .card-header{background:white;border-bottom:1px solid #eee;padding:17px 20px;font-weight:600}
.detail-card .card-body{padding:22px}
.profile-card{text-align:center}
.profile-photo{width:180px;height:180px;border-radius:12px;object-fit:cover;border:1px solid #eee;margin-bottom:18px}
.profile-placeholder{width:180px;height:180px;border-radius:12px;display:flex;align-items:center;justify-content:center;margin:0 auto 18px;background:#e8f0fe;color:#0d6efd;font-size:65px;font-weight:700}
.profile-name{font-size:18px;font-weight:700;color:#333;margin-bottom:5px}
.profile-specialist{font-size:12px;color:#0d6efd;margin-bottom:10px}
.profile-id{font-size:12px;color:#999;margin-bottom:18px}
.detail-item{padding:13px 0;border-bottom:1px solid #f0f0f0}
.detail-item:last-child{border-bottom:none}
.detail-label{font-size:12px;color:#999;margin-bottom:5px}
.detail-value{font-size:13px;color:#444;font-weight:500;overflow-wrap:anywhere}
.history-card{border:none;border-radius:12px;box-shadow:0 3px 12px rgba(0,0,0,.05);margin-bottom:22px}
.history-card .card-header{background:white;border-bottom:1px solid #eee;padding:17px 20px;font-weight:600}
.history-card .card-body{padding:20px}
.table-history{font-size:12px;vertical-align:middle;margin-bottom:0}
.table-history thead th{background:#f8f9fa;color:#666;font-weight:600;padding:12px;white-space:nowrap}
.table-history tbody td{padding:12px;color:#555}
.empty-history{text-align:center;padding:30px 15px!important;color:#999!important}
.empty-history i{display:block;font-size:30px;margin-bottom:8px}
.history-count{font-size:11px;background:#e8f0fe;color:#0d6efd;padding:4px 9px;border-radius:20px;margin-left:5px}
.schedule-day{font-weight:600;color:#333}
.schedule-time{color:#0d6efd;font-weight:600}
@media (max-width:768px){.dashboard-content{padding:15px}.detail-card .card-body,.history-card .card-body{padding:16px}}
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
            <!-- =====================================
                 HEADING HALAMAN
            ====================================== -->
            <div class="page-heading">
                <h4>
                    <i class="bi bi-person-vcard text-primary me-2"></i>
                    Detail Dokter
                </h4>
                <p>Informasi profil dan jadwal praktik dokter KlinikAhmadi.</p>
            </div>
            <!-- =====================================
                 PROFIL DAN INFORMASI DOKTER
            ====================================== -->
            <div class="row g-3 mb-2">
                <!-- PROFIL DOKTER -->
                <div class="col-lg-4">
                    <div class="card detail-card">
                        <div class="card-header">
                            <i class="bi bi-person-circle text-primary me-2"></i>
                            Profil Dokter
                        </div>
                        <div class="card-body profile-card">
                            <?php if (!empty($foto)): ?>
                                <img
                                    src="assets/images/dokter/<?= htmlspecialchars(basename($foto)) ?>"
                                    class="profile-photo"
                                    alt="Foto dokter"
                                >
                            <?php else: ?>
                                <div class="profile-placeholder">
                                    <?= htmlspecialchars($inisial) ?>
                                </div>
                            <?php endif; ?>
                            <div class="profile-name">
                                <?= htmlspecialchars($namadokter) ?>
                            </div>
                            <div class="profile-specialist">
                                <i class="bi bi-award me-1"></i>
                                <?= !empty($spesialis)
                                    ? htmlspecialchars($spesialis)
                                    : 'Spesialis belum diisi' ?>
                            </div>
                            <div class="profile-id">
                                ID Dokter: #<?= $iddokter ?>
                            </div>
                            <a
                                href="index.php?module=dokter&action=edit&id=<?= $iddokter ?>"
                                class="btn btn-primary btn-sm w-100"
                            >
                                <i class="bi bi-pencil-square me-1"></i>
                                Edit Data Dokter
                            </a>
                        </div>
                    </div>
                </div>
                <!-- INFORMASI DOKTER -->
                <div class="col-lg-8">
                    <div class="card detail-card">
                        <div class="card-header">
                            <i class="bi bi-info-circle text-primary me-2"></i>
                            Informasi Dokter
                        </div>
                        <div class="card-body">
                            <div class="detail-item">
                                <div class="detail-label">
                                    Nama Lengkap
                                </div>
                                <div class="detail-value">
                                    <?= htmlspecialchars($namadokter) ?>
                                </div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">
                                    Spesialisasi
                                </div>
                                <div class="detail-value">
                                    <?= !empty($spesialis)
                                        ? htmlspecialchars($spesialis)
                                        : '<span class="text-muted">Belum diisi</span>' ?>
                                </div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">
                                    Nomor HP
                                </div>
                                <div class="detail-value">
                                    <?= !empty($nohp)
                                        ? htmlspecialchars($nohp)
                                        : '<span class="text-muted">Belum diisi</span>' ?>
                                </div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">
                                    Alamat
                                </div>
                                <div class="detail-value">
                                    <?= !empty($alamat)
                                        ? nl2br(htmlspecialchars($alamat))
                                        : '<span class="text-muted">Belum diisi</span>' ?>
                                </div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">
                                    ID Dokter
                                </div>
                                <div class="detail-value">
                                    #<?= $iddokter ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- =====================================
                 JADWAL PRAKTIK DOKTER
            ====================================== -->
            <div class="card history-card">
                <div class="card-header">
                    <i class="bi bi-calendar-week text-primary me-2"></i>
                    Jadwal Praktik Dokter
                    <span class="history-count">
                        <?= count($jadwal) ?> jadwal
                    </span>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-history">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Hari Praktik</th>
                                    <th>Jam Mulai</th>
                                    <th>Jam Selesai</th>
                                    <th>Durasi Praktik</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($jadwal)): ?>
                                    <?php foreach ($jadwal as $no => $row): ?>
                                        <?php
                                        $hari = $ambilNilai(
                                            $row,
                                            ['haripraktik']
                                        );
                                        $jamMulai = $ambilNilai(
                                            $row,
                                            ['jam_mulai', 'jammulai']
                                        );
                                        $jamSelesai = $ambilNilai(
                                            $row,
                                            ['jam_selesai', 'jamselesai']
                                        );
                                        // Menghitung durasi praktik
                                        $durasi = '-';
                                        if (
                                            $jamMulai !== '-' &&
                                            $jamSelesai !== '-'
                                        ) {
                                            $mulai = strtotime((string) $jamMulai);
                                            $selesai = strtotime((string) $jamSelesai);
                                            if ($mulai !== false && $selesai !== false) {
                                                $selisih = ($selesai - $mulai) / 60;
                                                if ($selisih > 0) {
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
                                                }
                                            }
                                        }
                                        ?>
                                        <tr>
                                            <td>
                                                <?= $no + 1 ?>
                                            </td>
                                            <td>
                                                <span class="schedule-day">
                                                    <i class="bi bi-calendar3 text-primary me-1"></i>
                                                    <?= htmlspecialchars((string) $hari) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="schedule-time">
                                                    <?= htmlspecialchars((string) $jamMulai) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="schedule-time">
                                                    <?= htmlspecialchars((string) $jamSelesai) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-success-subtle text-success">
                                                    <?= htmlspecialchars($durasi) ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="empty-history">
                                            <i class="bi bi-calendar-x"></i>
                                            Belum ada jadwal praktik dokter.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- =====================================
                 TOMBOL KEMBALI
            ====================================== -->
            <div class="d-flex justify-content-start mb-3">
                <a
                    href="index.php?module=dokter&action=index"
                    class="btn btn-secondary btn-sm"
                >
                    <i class="bi bi-arrow-left me-1"></i>
                    Kembali ke Data Dokter
                </a>
            </div>
        </div>
        <?php require_once __DIR__ . '/../component/user/footer.php'; ?>
    </div>
</div>
<?php require_once __DIR__ . '/../component/footerjs.php'; ?>
