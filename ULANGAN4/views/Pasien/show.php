<?php
$judul = 'Detail Pasien';
$zona = 'user';
require_once __DIR__ . '/../component/header.php';
$flash = getFlash();
// Mengambil data dari controller
$pasien = $pasien ?? [];
$kunjungan = $kunjungan ?? [];
$pendaftaran = $pendaftaran ?? [];
if (is_object($pasien)) {
    $pasien = (array) $pasien;
}
$idpasien = (int) ($pasien['idpasien'] ?? 0);
$namapasien = $pasien['namapasien'] ?? '-';
$nohp = $pasien['nohp'] ?? '';
$alamat = $pasien['alamat'] ?? '';
$foto = $pasien['foto'] ?? '';
$inisial = function_exists('mb_substr')
    ? mb_strtoupper(mb_substr($namapasien, 0, 1))
    : strtoupper(substr($namapasien, 0, 1));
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
$kunjungan = array_map(
    static fn($item) => is_object($item) ? (array) $item : $item,
    $kunjungan
);
$pendaftaran = array_map(
    static fn($item) => is_object($item) ? (array) $item : $item,
    $pendaftaran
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
                    Detail Pasien
                </h4>
                <p>Informasi profil dan riwayat aktivitas pasien KlinikAhmadi.</p>
            </div>
            <!-- =====================================
                 PROFIL DAN INFORMASI PASIEN
            ====================================== -->
            <div class="row g-3 mb-2">
                <!-- PROFIL PASIEN -->
                <div class="col-lg-4">
                    <div class="card detail-card">
                        <div class="card-header">
                            <i class="bi bi-person-circle text-primary me-2"></i>
                            Profil Pasien
                        </div>
                        <div class="card-body profile-card">
                            <?php if (!empty($foto)): ?>
                                <img
                                    src="assets/images/pasien/<?= htmlspecialchars(basename($foto)) ?>"
                                    class="profile-photo"
                                    alt="Foto pasien"
                                >
                            <?php else: ?>
                                <div class="profile-placeholder">
                                    <?= htmlspecialchars($inisial) ?>
                                </div>
                            <?php endif; ?>
                            <div class="profile-name">
                                <?= htmlspecialchars($namapasien) ?>
                            </div>
                            <div class="profile-id">
                                ID Pasien: #<?= $idpasien ?>
                            </div>
                            <a
                                href="index.php?module=pasien&action=edit&id=<?= $idpasien ?>"
                                class="btn btn-primary btn-sm w-100"
                            >
                                <i class="bi bi-pencil-square me-1"></i>
                                Edit Data Pasien
                            </a>
                        </div>
                    </div>
                </div>
                <!-- INFORMASI PASIEN -->
                <div class="col-lg-8">
                    <div class="card detail-card">
                        <div class="card-header">
                            <i class="bi bi-info-circle text-primary me-2"></i>
                            Informasi Pasien
                        </div>
                        <div class="card-body">
                            <div class="detail-item">
                                <div class="detail-label">
                                    Nama Lengkap
                                </div>
                                <div class="detail-value">
                                    <?= htmlspecialchars($namapasien) ?>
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
                                    ID Pasien
                                </div>
                                <div class="detail-value">
                                    #<?= $idpasien ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- =====================================
                 RIWAYAT KUNJUNGAN
            ====================================== -->
            <div class="card history-card">
                <div class="card-header">
                    <i class="bi bi-clipboard2-pulse text-primary me-2"></i>
                    Riwayat Kunjungan
                    <span class="history-count">
                        <?= count($kunjungan) ?> kunjungan
                    </span>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-history">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Tanggal</th>
                                    <th>Dokter</th>
                                    <th>Keluhan</th>
                                    <th>Diagnosis</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($kunjungan)): ?>
                                    <?php foreach ($kunjungan as $no => $row): ?>
                                        <?php
                                        $tanggal = $ambilNilai(
                                            $row,
                                            ['tanggal', 'tanggal_kunjungan', 'tglkunjungan']
                                        );
                                        $dokter = $ambilNilai(
                                            $row,
                                            ['namadokter']
                                        );
                                        $keluhan = $ambilNilai(
                                            $row,
                                            ['keluhan', 'keluhanpasien', 'keluhan_pasien']
                                        );
                                        $diagnosis = $ambilNilai(
                                            $row,
                                            ['diagnosis', 'diagnosa']
                                        );
                                        $status = $ambilNilai(
                                            $row,
                                            ['status']
                                        );
                                        ?>
                                        <tr>
                                            <td><?= $no + 1 ?></td>
                                            <td>
                                                <?= htmlspecialchars((string) $tanggal) ?>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars((string) $dokter) ?>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars((string) $keluhan) ?>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars((string) $diagnosis) ?>
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary">
                                                    <?= htmlspecialchars((string) $status) ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="empty-history">
                                            <i class="bi bi-clipboard-x"></i>
                                            Belum ada riwayat kunjungan pasien.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- =====================================
                 RIWAYAT PENDAFTARAN CHECKUP
            ====================================== -->
            <div class="card history-card">
                <div class="card-header">
                    <i class="bi bi-calendar2-check text-primary me-2"></i>
                    Riwayat Pendaftaran Checkup
                    <span class="history-count">
                        <?= count($pendaftaran) ?> pendaftaran
                    </span>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-history">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Tanggal Pengajuan</th>
                                    <th>Dokter</th>
                                    <th>Jadwal</th>
                                    <th>Keluhan</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($pendaftaran)): ?>
                                    <?php foreach ($pendaftaran as $no => $row): ?>
                                        <?php
                                        $tanggalPengajuan = $ambilNilai(
                                            $row,
                                            ['tanggalpengajuan', 'tanggal_pengajuan']
                                        );
                                        $dokter = $ambilNilai(
                                            $row,
                                            ['namadokter']
                                        );
                                        $hari = $ambilNilai(
                                            $row,
                                            ['hari']
                                        );
                                        $jamMulai = $ambilNilai(
                                            $row,
                                            ['jam_mulai', 'jammulai'],
                                            ''
                                        );
                                        $jamSelesai = $ambilNilai(
                                            $row,
                                            ['jam_selesai', 'jamselesai'],
                                            ''
                                        );
                                        $jadwal = trim(
                                            (string) $hari . ' ' .
                                            (string) $jamMulai .
                                            ($jamSelesai !== '' ? ' - ' . $jamSelesai : '')
                                        );
                                        $keluhan = $ambilNilai(
                                            $row,
                                            ['keluhan', 'keluhanpasien', 'keluhan_pasien']
                                        );
                                        $status = $ambilNilai(
                                            $row,
                                            ['status']
                                        );
                                        ?>
                                        <tr>
                                            <td><?= $no + 1 ?></td>
                                            <td>
                                                <?= htmlspecialchars((string) $tanggalPengajuan) ?>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars((string) $dokter) ?>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars($jadwal !== '' ? $jadwal : '-') ?>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars((string) $keluhan) ?>
                                            </td>
                                            <td>
                                                <span class="badge bg-info text-dark">
                                                    <?= htmlspecialchars((string) $status) ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="empty-history">
                                            <i class="bi bi-calendar-x"></i>
                                            Belum ada riwayat pendaftaran checkup.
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
                    href="index.php?module=pasien&action=index"
                    class="btn btn-secondary btn-sm"
                >
                    <i class="bi bi-arrow-left me-1"></i>
                    Kembali ke Data Pasien
                </a>
            </div>
        </div>
        <?php require_once __DIR__ . '/../component/user/footer.php'; ?>
    </div>
</div>
<?php require_once __DIR__ . '/../component/footerjs.php'; ?>
