<?php
$judul = 'Data Pendaftaran Checkup';
$zona = 'user';
require_once __DIR__ . '/../component/header.php';
$flash = getFlash();
$pendaftaran = $pendaftaran ?? [];
$statistik = $statistik ?? [];
// =====================================================
// NORMALISASI DATA
// =====================================================
$daftarPendaftaran = [];
foreach ($pendaftaran as $item) {
    $daftarPendaftaran[] = is_object($item)
        ? (array) $item
        : $item;
}
// =====================================================
// STATISTIK
// =====================================================
$totalPendaftaran = (int) (
    $statistik['total_pendaftaran'] ?? count($daftarPendaftaran)
);
$totalMenunggu = (int) ($statistik['menunggu'] ?? 0);
$totalDisetujui = (int) ($statistik['disetujui'] ?? 0);
$totalDitolak = (int) ($statistik['ditolak'] ?? 0);
if (!isset($statistik['menunggu'])) {
    $totalMenunggu = count(array_filter(
        $daftarPendaftaran,
        fn($item) => ($item['status'] ?? '') === 'Menunggu'
    ));
}
if (!isset($statistik['disetujui'])) {
    $totalDisetujui = count(array_filter(
        $daftarPendaftaran,
        fn($item) => ($item['status'] ?? '') === 'Disetujui'
    ));
}
if (!isset($statistik['ditolak'])) {
    $totalDitolak = count(array_filter(
        $daftarPendaftaran,
        fn($item) => ($item['status'] ?? '') === 'Ditolak'
    ));
}
// =====================================================
// HELPER
// =====================================================
// Mengamankan output.
$e = function ($value) {
    return htmlspecialchars(
        (string) ($value ?? '-'),
        ENT_QUOTES,
        'UTF-8'
    );
};
// Format tanggal.
$formatTanggal = function ($tanggal) {
    if (empty($tanggal) || $tanggal === '0000-00-00') {
        return '-';
    }
    $timestamp = strtotime($tanggal);
    return $timestamp
        ? date('d-m-Y', $timestamp)
        : '-';
};
// Format jam.
$formatJam = function ($jam) {
    if (empty($jam)) {
        return '-';
    }
    return substr((string) $jam, 0, 5);
};
// Badge status.
$statusBadge = function ($status) {
    switch ($status) {
        case 'Menunggu':
            return 'warning';
        case 'Disetujui':
            return 'success';
        case 'Ditolak':
            return 'danger';
        default:
            return 'secondary';
    }
};
?>
<style>
/* ===================================== LAYOUT UTAMA ===================================== */
body { background: #f4f6f9; }
.dashboard-layout { display: flex; min-height: 100vh; width: 100%; }
.dashboard-main { flex: 1; min-width: 0; display: flex; flex-direction: column; }
.dashboard-content { flex: 1; min-width: 0; width: 100%; padding: 25px; }
/* ===================================== HEADING HALAMAN ===================================== */
.page-heading { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 22px; }
.page-heading h4 { font-weight: 700; color: #333; margin-bottom: 5px; }
.page-heading p { color: #888; font-size: 13px; margin-bottom: 0; }
/* ===================================== STATISTIK ===================================== */
.stat-card { border: none; border-radius: 12px; box-shadow: 0 3px 12px rgba(0, 0, 0, .05); height: 100%; transition: .2s ease; }
.stat-card:hover { transform: translateY(-3px); }
.stat-card .card-body { padding: 20px; }
.stat-label { color: #888; font-size: 12px; margin-bottom: 7px; }
.stat-number { font-size: 25px; font-weight: 700; color: #333; margin-bottom: 0; }
.stat-icon { width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; border-radius: 10px; font-size: 21px; }
/* ===================================== CARD TABEL ===================================== */
.data-card { border: none; border-radius: 12px; box-shadow: 0 3px 12px rgba(0, 0, 0, .05); max-width: 100%; }
.data-card .card-header { background: white; border-bottom: 1px solid #eee; padding: 17px 20px; }
.data-card .card-header h6 { font-weight: 700; color: #333; margin: 0; }
.data-card .card-body { padding: 20px; min-width: 0; }
/* ===================================== FILTER DAN PENCARIAN ===================================== */
.filter-area { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 18px; }
.filter-area .form-control, .filter-area .form-select { font-size: 12px; min-height: 36px; }
.search-box { width: 260px; max-width: 100%; }
/* ===================================== TABEL PENDAFTARAN ===================================== */
.table-pendaftaran { font-size: 12px; vertical-align: middle; margin-bottom: 0; min-width: 1150px; }
.table-pendaftaran thead th { background: #f8f9fa; color: #666; font-weight: 600; border-bottom: 1px solid #eee; padding: 13px 12px; white-space: nowrap; }
.table-pendaftaran tbody td { padding: 12px; }
.table-pendaftaran tbody tr:hover { background: #fafbfc; }
.nama-pasien { font-weight: 600; color: #333; }
.detail-jadwal { color: #777; font-size: 11px; line-height: 1.6; }
.badge-status { font-size: 10px; font-weight: 600; padding: 6px 10px; border-radius: 20px; }
/* ===================================== TOMBOL AKSI ===================================== */
.btn-aksi { width: 30px; height: 30px; display: inline-flex; align-items: center; justify-content: center; padding: 0; border-radius: 6px; flex-shrink: 0; }
.form-inline { display: inline-flex; margin: 0; }
/* ===================================== KONFIRMASI PENDAFTARAN ===================================== */
.konfirmasi-group { display: flex; justify-content: center; align-items: center; gap: 6px; }
.btn-konfirmasi { width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; border-radius: 7px; padding: 0; border: 1px solid transparent; background: white; font-size: 15px; transition: .2s ease; }
.btn-setujui { color: #198754; border-color: #b7dfc8; }
.btn-setujui:hover { color: white; background: #198754; border-color: #198754; }
.btn-tolak { color: #dc3545; border-color: #f1b9bf; }
.btn-tolak:hover { color: white; background: #dc3545; border-color: #dc3545; }
.status-konfirmasi { font-size: 18px; }
.status-konfirmasi.disetujui { color: #198754; }
.status-konfirmasi.ditolak { color: #dc3545; }
.status-konfirmasi.lainnya { color: #adb5bd; }
/* ===================================== EMPTY STATE ===================================== */
.empty-state { padding: 45px 15px !important; text-align: center; color: #999; }
.empty-state i { font-size: 42px; display: block; margin-bottom: 12px; color: #ccc; }
/* ===================================== ALERT ===================================== */
.data-card .alert { font-size: 12px; border-radius: 8px; }
/* ===================================== RESPONSIVE ===================================== */
@media (max-width: 768px) { .dashboard-layout { width: 100%; } .dashboard-main { width: 100%; } .dashboard-content { padding: 15px; } .page-heading { align-items: flex-start; } .data-card .card-header { padding: 15px; } .data-card .card-body { padding: 15px; } .filter-area { align-items: stretch; } .search-box { width: 100%; } }
</style>
<!-- ===================================== LAYOUT UTAMA ===================================== -->
<div class="dashboard-layout">
    <!-- SIDEBAR -->
    <?php require_once __DIR__ . '/../component/user/sidebar.php'; ?>
    <!-- MAIN CONTENT -->
    <div class="dashboard-main">
        <!-- NAVBAR -->
        <?php require_once __DIR__ . '/../component/user/navbar.php'; ?>
        <!-- CONTENT -->
        <div class="dashboard-content">
            <!-- ===================================== FLASH MESSAGE ====================================== -->
            <?php if ($flash): ?>
                <div class="alert alert-<?= $e($flash['type'] ?? 'info') ?> alert-dismissible fade show small">
                    <i class="bi bi-info-circle me-1"></i>
                    <?= $e($flash['message'] ?? '') ?>
                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>
                </div>
            <?php endif; ?>
            <!-- ===================================== HEADING HALAMAN ====================================== -->
            <div class="page-heading">
                <div>
                    <h4>
                        <i class="bi bi-clipboard2-pulse text-primary me-2"></i>
                        Data Pendaftaran Checkup
                    </h4>
                    <p>
                        Kelola dan konfirmasi pendaftaran pemeriksaan pasien KlinikAhmadi.
                    </p>
                </div>
                <div>
                    <a href="index.php?module=pendaftarancheckup&action=create"
                       class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-circle me-1"></i>
                        Tambah Pendaftaran
                    </a>
                </div>
            </div>
            <!-- ===================================== STATISTIK ====================================== -->
            <div class="row g-3 mb-4">
                <!-- TOTAL PENDAFTARAN -->
                <div class="col-xl-3 col-md-6">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="stat-label">
                                        Total Pendaftaran
                                    </p>
                                    <h4 class="stat-number">
                                        <?= number_format($totalPendaftaran) ?>
                                    </h4>
                                </div>
                                <div class="stat-icon bg-primary-subtle text-primary">
                                    <i class="bi bi-clipboard2-data"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- MENUNGGU -->
                <div class="col-xl-3 col-md-6">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="stat-label">
                                        Menunggu
                                    </p>
                                    <h4 class="stat-number">
                                        <?= number_format($totalMenunggu) ?>
                                    </h4>
                                </div>
                                <div class="stat-icon bg-warning-subtle text-warning">
                                    <i class="bi bi-clock-history"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- DISETUJUI -->
                <div class="col-xl-3 col-md-6">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="stat-label">
                                        Disetujui
                                    </p>
                                    <h4 class="stat-number">
                                        <?= number_format($totalDisetujui) ?>
                                    </h4>
                                </div>
                                <div class="stat-icon bg-success-subtle text-success">
                                    <i class="bi bi-check-circle"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- DITOLAK -->
                <div class="col-xl-3 col-md-6">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="stat-label">
                                        Ditolak
                                    </p>
                                    <h4 class="stat-number">
                                        <?= number_format($totalDitolak) ?>
                                    </h4>
                                </div>
                                <div class="stat-icon bg-danger-subtle text-danger">
                                    <i class="bi bi-x-circle"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ===================================== TABEL PENDAFTARAN ====================================== -->
            <div class="card data-card">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h6>
                        <i class="bi bi-list-ul text-primary me-2"></i>
                        Daftar Pendaftaran Pasien
                    </h6>
                    <span class="badge bg-light text-secondary border">
                        <span id="jumlahTampil"><?= number_format($totalPendaftaran) ?></span> Data
                    </span>
                </div>
                <div class="card-body">
                    <!-- FILTER DAN PENCARIAN -->
                    <div class="filter-area">
                        <div class="search-box">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light">
                                    <i class="bi bi-search"></i>
                                </span>
                                <input type="text"
                                       id="cariPendaftaran"
                                       class="form-control"
                                       placeholder="Cari nama pasien atau dokter...">
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <label for="filterStatus"
                                   class="small text-muted text-nowrap">
                                Status:
                            </label>
                            <select id="filterStatus"
                                    class="form-select form-select-sm"
                                    style="width: 145px;">
                                <option value="">Semua Status</option>
                                <option value="Menunggu">Menunggu</option>
                                <option value="Disetujui">Disetujui</option>
                                <option value="Ditolak">Ditolak</option>
                            </select>
                        </div>
                    </div>
                    <!-- TABEL -->
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered table-pendaftaran">
                            <thead>
                                <tr>
                                    <th width="4%" class="text-center">
                                        No.
                                    </th>
                                    <th width="15%">
                                        Pasien
                                    </th>
                                    <th width="15%">
                                        Dokter
                                    </th>
                                    <th width="14%">
                                        Jadwal Praktik
                                    </th>
                                    <th width="11%">
                                        Tanggal Periksa
                                    </th>
                                    <th width="13%">
                                        Tanggal Pengajuan
                                    </th>
                                    <th width="9%" class="text-center">
                                        Status
                                    </th>
                                    <th width="9%" class="text-center">
                                        Konfirmasi
                                    </th>
                                    <th width="10%" class="text-center">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody id="tabelPendaftaran">
                                <?php if (empty($daftarPendaftaran)): ?>
                                    <tr>
                                        <td colspan="9" class="empty-state">
                                            <i class="bi bi-clipboard-x"></i>
                                            <strong class="d-block mb-1">
                                                Belum Ada Pendaftaran
                                            </strong>
                                            <small>
                                                Data pendaftaran checkup belum tersedia.
                                            </small>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($daftarPendaftaran as $index => $item): ?>
                                        <?php
                                        $id = (int) ($item['idpendaftaran'] ?? 0);
                                        $namaPasien = $item['namapasien'] ?? '-';
                                        $namaDokter = $item['namadokter'] ?? '-';
                                        $spesialis = $item['spesialis'] ?? '';
                                        $hari = $item['haripraktik'] ?? '-';
                                        $jamMulai = $formatJam(
                                            $item['jam_mulai'] ?? ''
                                        );
                                        $jamSelesai = $formatJam(
                                            $item['jam_selesai'] ?? ''
                                        );
                                        $tanggalPeriksa = $formatTanggal(
                                            $item['tanggalperiksa'] ?? ''
                                        );
                                        $tanggalPengajuan = $item['tanggalpengajuan'] ?? '';
                                        $tanggalPengajuanTampil = '-';
                                        if (!empty($tanggalPengajuan)) {
                                            $timestamp = strtotime($tanggalPengajuan);
                                            if ($timestamp) {
                                                $tanggalPengajuanTampil = date(
                                                    'd-m-Y H:i',
                                                    $timestamp
                                                );
                                            }
                                        }
                                        $status = $item['status'] ?? 'Menunggu';
                                        $idKunjungan = $item['idkunjungan'] ?? null;
                                        $bolehEdit = (
                                            $status === 'Menunggu' &&
                                            empty($idKunjungan)
                                        );
                                        $bolehKonfirmasi = (
                                            $status === 'Menunggu' &&
                                            empty($idKunjungan)
                                        );
                                        ?>
                                        <tr class="baris-pendaftaran"
                                            data-status="<?= $e($status) ?>"
                                            data-cari="<?= $e(
                                                $namaPasien . ' ' .
                                                $namaDokter . ' ' .
                                                $spesialis . ' ' .
                                                $hari
                                            ) ?>">
                                            <!-- NOMOR -->
                                            <td class="text-center">
                                                <?= $index + 1 ?>
                                            </td>
                                            <!-- PASIEN -->
                                            <td>
                                                <div class="nama-pasien">
                                                    <i class="bi bi-person-circle text-primary me-1"></i>
                                                    <?= $e($namaPasien) ?>
                                                </div>
                                            </td>
                                            <!-- DOKTER -->
                                            <td>
                                                <div class="nama-pasien">
                                                    <?= $e($namaDokter) ?>
                                                </div>
                                                <?php if (!empty($spesialis)): ?>
                                                    <div class="detail-jadwal">
                                                        <?= $e($spesialis) ?>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <!-- JADWAL PRAKTIK -->
                                            <td>
                                                <div class="fw-semibold">
                                                    <?= $e($hari) ?>
                                                </div>
                                                <div class="detail-jadwal">
                                                    <i class="bi bi-clock me-1"></i>
                                                    <?= $e($jamMulai) ?>
                                                    -
                                                    <?= $e($jamSelesai) ?>
                                                </div>
                                            </td>
                                            <!-- TANGGAL PERIKSA -->
                                            <td>
                                                <i class="bi bi-calendar-event text-primary me-1"></i>
                                                <?= $e($tanggalPeriksa) ?>
                                            </td>
                                            <!-- TANGGAL PENGAJUAN -->
                                            <td>
                                                <?= $e($tanggalPengajuanTampil) ?>
                                            </td>
                                            <!-- STATUS -->
                                            <td class="text-center">
                                                <span class="badge bg-<?= $e($statusBadge($status)) ?> badge-status">
                                                    <?= $e($status) ?>
                                                </span>
                                            </td>
                                            <!-- KONFIRMASI -->
                                            <td class="text-center">
                                                <?php if ($bolehKonfirmasi): ?>
                                                    <div class="konfirmasi-group">
                                                        <!-- SETUJUI -->
                                                        <form action="index.php?module=pendaftarancheckup&action=approve"
                                                              method="POST"
                                                              class="form-inline form-konfirmasi"
                                                              data-aksi="menyetujui"
                                                              data-nama="<?= $e($namaPasien) ?>">
                                                            <input type="hidden"
                                                                   name="csrf_token"
                                                                   value="<?= $e(csrfToken()) ?>">
                                                            <input type="hidden"
                                                                   name="idpendaftaran"
                                                                   value="<?= $id ?>">
                                                            <button type="submit"
                                                                    class="btn-konfirmasi btn-setujui"
                                                                    title="Setujui Pendaftaran"
                                                                    aria-label="Setujui Pendaftaran">
                                                                <i class="bi bi-check-lg"></i>
                                                            </button>
                                                        </form>
                                                        <!-- TOLAK -->
                                                        <form action="index.php?module=pendaftarancheckup&action=reject"
                                                              method="POST"
                                                              class="form-inline form-konfirmasi"
                                                              data-aksi="menolak"
                                                              data-nama="<?= $e($namaPasien) ?>">
                                                            <input type="hidden"
                                                                   name="csrf_token"
                                                                   value="<?= $e(csrfToken()) ?>">
                                                            <input type="hidden"
                                                                   name="idpendaftaran"
                                                                   value="<?= $id ?>">
                                                            <button type="submit"
                                                                    class="btn-konfirmasi btn-tolak"
                                                                    title="Tolak Pendaftaran"
                                                                    aria-label="Tolak Pendaftaran">
                                                                <i class="bi bi-x-lg"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                <?php elseif ($status === 'Disetujui'): ?>
                                                    <span class="status-konfirmasi disetujui"
                                                          title="Pendaftaran Disetujui">
                                                        <i class="bi bi-check-circle-fill"></i>
                                                    </span>
                                                <?php elseif ($status === 'Ditolak'): ?>
                                                    <span class="status-konfirmasi ditolak"
                                                          title="Pendaftaran Ditolak">
                                                        <i class="bi bi-x-circle-fill"></i>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="status-konfirmasi lainnya"
                                                          title="Tidak dapat dikonfirmasi">
                                                        <i class="bi bi-dash-circle"></i>
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <!-- AKSI -->
                                            <td>
                                                <div class="d-flex justify-content-center gap-1">
                                                    <!-- DETAIL -->
                                                    <a href="index.php?module=pendaftarancheckup&action=show&id=<?= $id ?>"
                                                       class="btn btn-outline-info btn-aksi"
                                                       title="Detail Pendaftaran">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    <?php if ($bolehEdit): ?>
                                                        <!-- EDIT -->
                                                        <a href="index.php?module=pendaftarancheckup&action=edit&id=<?= $id ?>"
                                                           class="btn btn-outline-warning btn-aksi"
                                                           title="Edit Pendaftaran">
                                                            <i class="bi bi-pencil-square"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <tr id="tidakDitemukan" style="display: none;">
                                        <td colspan="9" class="empty-state">
                                            <i class="bi bi-search"></i>
                                            <strong class="d-block mb-1">
                                                Data Tidak Ditemukan
                                            </strong>
                                            <small>
                                                Coba ubah kata kunci pencarian atau filter status.
                                            </small>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- FOOTER -->
        <?php require_once __DIR__ . '/../component/footerjs.php'; ?>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const inputCari = document.getElementById('cariPendaftaran');
    const filterStatus = document.getElementById('filterStatus');
    const tabel = document.getElementById('tabelPendaftaran');
    const baris = tabel.querySelectorAll('.baris-pendaftaran');
    const tidakDitemukan = document.getElementById('tidakDitemukan');
    const jumlahTampil = document.getElementById('jumlahTampil');
    // =====================================
    // PENCARIAN DAN FILTER STATUS
    // =====================================
    function filterPendaftaran() {
        const kataKunci = inputCari.value.toLowerCase().trim();
        const statusDipilih = filterStatus.value;
        let jumlah = 0;
        baris.forEach(function (item) {
            const teksCari = item.dataset.cari.toLowerCase();
            const status = item.dataset.status;
            const cocokCari = teksCari.includes(kataKunci);
            const cocokStatus = (
                statusDipilih === '' ||
                status === statusDipilih
            );
            if (cocokCari && cocokStatus) {
                item.style.display = '';
                jumlah++;
            } else {
                item.style.display = 'none';
            }
        });
        // Tampilkan pesan jika tidak ada data.
        if (tidakDitemukan) {
            tidakDitemukan.style.display = jumlah === 0 ? '' : 'none';
        }
        if (jumlahTampil) {
            jumlahTampil.textContent = jumlah;
        }
    }
    inputCari.addEventListener('input', filterPendaftaran);
    filterStatus.addEventListener('change', filterPendaftaran);
    // =====================================
    // KONFIRMASI SETUJU / TOLAK
    // =====================================
    document.querySelectorAll('.form-konfirmasi').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const nama = form.dataset.nama || 'pasien ini';
            const aksi = form.dataset.aksi || 'memproses';
            const konfirmasi = confirm(
                'Apakah Anda yakin ingin ' + aksi +
                ' pendaftaran checkup milik ' + nama + '?'
            );
            if (!konfirmasi) {
                event.preventDefault();
            }
        });
    });
    // =====================================
    // KONFIRMASI HAPUS
    // =====================================
    document.querySelectorAll('.form-hapus').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const nama = form.dataset.nama || 'pasien ini';
            const konfirmasi = confirm(
                'Apakah Anda yakin ingin menghapus pendaftaran milik ' +
                nama + '?'
            );
            if (!konfirmasi) {
                event.preventDefault();
            }
        });
    });
});
</script>
<!-- FOOTER JS -->
<?php require_once __DIR__ . '/../component/footerjs.php'; ?>

klinikahmadipaket4/views/PendaftaranCheckup/create.php
<?php
$judul = 'Tambah Pendaftaran Checkup';
$zona = 'user';
require_once __DIR__ . '/../component/header.php';
$flash = getFlash();
$daftarPasien = is_array($pasien ?? null) ? $pasien : [];
$daftarJadwal = is_array($jadwal ?? null) ? $jadwal : [];
$old = $_POST ?? [];
$getValue = static function ($data, $key, $default = '') {
    if (is_array($data)) {
        return $data[$key] ?? $default;
    }
    if (is_object($data)) {
        return $data->$key ?? $default;
    }
    return $default;
};
$e = static function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
$idPasienOld = $old['idpasien'] ?? '';
$idJadwalOld = $old['idjadwal'] ?? '';
$tanggalOld = $old['tanggalperiksa'] ?? '';
$keluhanOld = $old['keluhan'] ?? '';
$errors = $errors ?? [];
?>
<style>
body { background: #f4f6f9; }
.dashboard-layout { display: flex; min-height: 100vh; width: 100%; }
.dashboard-main { flex: 1; min-width: 0; display: flex; flex-direction: column; }
.dashboard-content { flex: 1; min-width: 0; padding: 22px; width: 100%; }
.page-header { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 18px; flex-wrap: wrap; }
.page-header h4 { font-weight: 700; color: #263238; margin-bottom: 4px; font-size: 21px; }
.page-header p { color: #78909c; margin-bottom: 0; font-size: 13px; }
.form-card { background: #fff; border: none; border-radius: 12px; box-shadow: 0 2px 12px rgba(0, 0, 0, .05); overflow: hidden; }
.form-card-header { padding: 15px 22px; border-bottom: 1px solid #edf0f2; }
.form-card-header h5 { font-weight: 700; font-size: 16px; margin: 0; color: #263238; }
.form-card-body { padding: 20px 22px; }
.info-box { background: #f0f7ff; border: 1px solid #d8eaff; border-radius: 8px; padding: 10px 14px; color: #24527a; font-size: 13px; margin-bottom: 18px; }
.section-title { font-size: 14px; font-weight: 700; color: #263238; padding-bottom: 10px; margin-bottom: 15px; border-bottom: 1px solid #edf0f2; }
.form-label { font-weight: 600; color: #455a64; font-size: 13px; margin-bottom: 6px; }
.form-control, .form-select { min-height: 42px; border-color: #dfe5e9; border-radius: 8px; font-size: 13px; }
.form-control:focus, .form-select:focus { border-color: #0d6efd; box-shadow: 0 0 0 .2rem rgba(13, 110, 253, .1); }
textarea.form-control { min-height: 155px; resize: vertical; }
.form-text { font-size: 11px; color: #90a4ae; }
.required-mark { color: #dc3545; }
.form-actions { display: flex; justify-content: flex-end; gap: 10px; padding-top: 16px; margin-top: 20px; border-top: 1px solid #edf0f2; }
.btn { border-radius: 8px; font-size: 13px; font-weight: 600; padding: 9px 15px; }
@media (max-width: 768px) { .dashboard-content { padding: 15px; } .form-card-body { padding: 16px; } .form-card-header { padding: 15px 16px; } textarea.form-control { min-height: 110px; } .form-actions { flex-direction: column-reverse; } .form-actions .btn { width: 100%; } }
</style>
<div class="dashboard-layout">
    <?php require_once __DIR__ . '/../component/user/sidebar.php'; ?>
    <div class="dashboard-main">
        <?php require_once __DIR__ . '/../component/user/navbar.php'; ?>
        <div class="dashboard-content">
            <!-- Page Header -->
            <div class="page-header">
                <div>
                    <h4>Tambah Pendaftaran Checkup</h4>
                    <p>Masukkan data pendaftaran pemeriksaan pasien.</p>
                </div>
                <a href="index.php?module=pendaftarancheckup&action=index"
                   class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>
                    Kembali
                </a>
            </div>
            <!-- Flash Message -->
            <?php if (!empty($flash)): ?>
                <div class="alert alert-<?= $e($flash['type'] ?? 'info') ?> alert-dismissible fade show py-2"
                     role="alert">
                    <?= $e($flash['message'] ?? '') ?>
                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <!-- Validation Errors -->
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger py-2">
                    <strong>Periksa kembali data!</strong>
                    <ul class="mb-0 mt-1">
                        <?php foreach ($errors as $error): ?>
                            <li><?= $e($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <!-- Form Card -->
            <div class="form-card">
                <div class="form-card-header">
                    <h5>
                        <i class="bi bi-clipboard2-pulse text-primary me-2"></i>
                        Formulir Pendaftaran Checkup
                    </h5>
                </div>
                <div class="form-card-body">
                    <div class="info-box">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        Pendaftaran baru akan memiliki status
                        <strong>Menunggu</strong> dan menunggu proses persetujuan.
                    </div>
                    <form action="index.php?module=pendaftarancheckup&action=store"
                          method="POST">
                        <input type="hidden"
                               name="csrf_token"
                               value="<?= $e(csrfToken()) ?>">
                        <div class="row g-4">
                            <!-- KOLOM KIRI -->
                            <div class="col-lg-6">
                                <div class="section-title">
                                    <i class="bi bi-person-vcard text-primary me-2"></i>
                                    Data Pasien
                                </div>
                                <div class="mb-3">
                                    <label for="idpasien" class="form-label">
                                        Pilih Pasien <span class="required-mark">*</span>
                                    </label>
                                    <select name="idpasien"
                                            id="idpasien"
                                            class="form-select"
                                            required>
                                        <option value="">-- Pilih Pasien --</option>
                                        <?php foreach ($daftarPasien as $item): ?>
                                            <?php
                                            $id = $getValue($item, 'idpasien');
                                            $nama = $getValue($item, 'namapasien');
                                            $nohp = $getValue($item, 'nohp');
                                            ?>
                                            <option value="<?= $e($id) ?>"
                                                <?= (string) $idPasienOld === (string) $id ? 'selected' : '' ?>>
                                                <?= $e($nama) ?>
                                                <?= $nohp ? ' - ' . $e($nohp) : '' ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div class="form-text">
                                        Pilih pasien yang datang langsung ke klinik.
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="tanggalperiksa" class="form-label">
                                        Tanggal Pemeriksaan <span class="required-mark">*</span>
                                    </label>
                                    <input type="date"
                                           name="tanggalperiksa"
                                           id="tanggalperiksa"
                                           class="form-control"
                                           value="<?= $e($tanggalOld) ?>"
                                           min="<?= date('Y-m-d') ?>"
                                           required>
                                    <div class="form-text">
                                        Tentukan tanggal pasien akan diperiksa.
                                    </div>
                                </div>
                            </div>
                            <!-- KOLOM KANAN -->
                            <div class="col-lg-6">
                                <div class="section-title">
                                    <i class="bi bi-calendar2-week text-primary me-2"></i>
                                    Jadwal Pemeriksaan
                                </div>
                                <div class="mb-3">
                                    <label for="idjadwal" class="form-label">
                                        Jadwal Dokter <span class="required-mark">*</span>
                                    </label>
                                    <select name="idjadwal"
                                            id="idjadwal"
                                            class="form-select"
                                            required>
                                        <option value="">-- Pilih Jadwal Dokter --</option>
                                        <?php foreach ($daftarJadwal as $item): ?>
                                            <?php
                                            $id = $getValue($item, 'idjadwal');
                                            $namaDokter = $getValue($item, 'namadokter', 'Dokter');
                                            $spesialis = $getValue($item, 'spesialis');
                                            $hari = $getValue($item, 'haripraktik');
                                            $jamMulai = $getValue($item, 'jam_mulai');
                                            $jamSelesai = $getValue($item, 'jam_selesai');
                                            $jamMulai = $jamMulai
                                                ? date('H:i', strtotime($jamMulai))
                                                : '';
                                            $jamSelesai = $jamSelesai
                                                ? date('H:i', strtotime($jamSelesai))
                                                : '';
                                            ?>
                                            <option value="<?= $e($id) ?>"
                                                <?= (string) $idJadwalOld === (string) $id ? 'selected' : '' ?>>
                                                <?= $e($namaDokter) ?>
                                                <?= $spesialis ? ' (' . $e($spesialis) . ')' : '' ?>
- <?= $e($hari) ?>
                                                (<?= $e($jamMulai) ?> - <?= $e($jamSelesai) ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div class="form-text">
                                        Pilih jadwal praktik dokter yang tersedia.
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="keluhan" class="form-label">
                                        Keluhan Pasien <span class="required-mark">*</span>
                                    </label>
                                    <textarea name="keluhan"
                                              id="keluhan"
                                              class="form-control"
                                              rows="5"
                                              placeholder="Tuliskan keluhan atau gejala pasien..."
                                              required><?= $e($keluhanOld) ?></textarea>
                                    <div class="form-text">
                                        Tuliskan keluhan pasien sebagai informasi awal pemeriksaan.
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Form Actions -->
                        <div class="form-actions">
                            <a href="index.php?module=pendaftarancheckup&action=index"
                               class="btn btn-light border">
                                <i class="bi bi-x-circle me-1"></i>
                                Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i>
                                Simpan Pendaftaran
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php require_once __DIR__ . '/../component/user/footer.php'; ?>
    </div>
</div>
<?php require_once __DIR__ . '/../component/footerjs.php'; ?>
