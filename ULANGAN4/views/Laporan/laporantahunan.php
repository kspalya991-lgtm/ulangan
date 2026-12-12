<?php
$rawTahun = trim((string) ($tahun ?? ($_GET['tahun'] ?? date('Y'))));
$tahunAngka = preg_match('/^\d{4}$/', $rawTahun) === 1 ? (int) $rawTahun : (int) date('Y');

$daftarNamaBulan = [
    1 => 'Januari',
    2 => 'Februari',
    3 => 'Maret',
    4 => 'April',
    5 => 'Mei',
    6 => 'Juni',
    7 => 'Juli',
    8 => 'Agustus',
    9 => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember',
];

$rows = $rows ?? [];
$ringkasan = $ringkasan ?? [];
$rawRekap = $rekapBulanan ?? [];

$rekapPerBulan = [];
foreach ($rawRekap as $key => $item) {
    if (!is_array($item)) {
        continue;
    }
    $idxBulan = is_numeric($key) && (int) $key >= 1 && (int) $key <= 12
        ? (int) $key
        : (int) ($item['bulan'] ?? 0);
    if ($idxBulan >= 1 && $idxBulan <= 12) {
        $rekapPerBulan[$idxBulan] = [
            'jumlahkunjungan' => (int) ($item['jumlahkunjungan'] ?? $item['jumlah_kunjungan'] ?? 0),
            'totalbiaya' => (int) ($item['totalbiaya'] ?? $item['total_pendapatan'] ?? 0),
        ];
    }
}

$totalKunjungan = (int) ($ringkasan['total_kunjungan'] ?? count($rows));
$totalBiaya = (int) ($ringkasan['total_pendapatan'] ?? 0);
$totalLunas = (int) ($ringkasan['kunjungan_lunas'] ?? 0);
$totalBelumBayar = max(0, $totalKunjungan - $totalLunas);

$flashSuccess = function_exists('getFlash') ? getFlash('success') : null;
$flashDanger = function_exists('getFlash') ? getFlash('danger') : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php require VIEW_PATH . 'component/header.php'; ?>
    <title>Laporan Tahunan | KlinikAhmadi</title>
</head>
<body class="bg-light">
<div class="d-flex min-vh-100">
    <?php require VIEW_PATH . 'component/user/sidebar.php'; ?>

    <div class="flex-grow-1 d-flex flex-column min-w-0">
        <?php require VIEW_PATH . 'component/user/navbar.php'; ?>

        <main class="flex-grow-1 p-4">
            <div class="container-fluid">

                <!-- JUDUL HALAMAN -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="fw-bold mb-1">Laporan Tahunan</h4>
                        <p class="text-muted mb-0">
                            Rekapitulasi kunjungan pasien selama satu tahun.
                        </p>
                    </div>
                </div>

                <?php if (!empty($flashSuccess)) : ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= htmlspecialchars((string) $flashSuccess); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                <?php endif; ?>

                <?php if (!empty($flashDanger)) : ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= htmlspecialchars((string) $flashDanger); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                <?php endif; ?>

                <!-- FILTER TAHUN -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <form method="GET"
                              action="index.php"
                              class="row g-3 align-items-end">
                            <input type="hidden" name="module" value="laporan">
                            <input type="hidden" name="action" value="laporantahunan">

                            <div class="col-md-4">
                                <label class="form-label fw-semibold" for="tahunLaporan">
                                    Pilih Tahun Laporan
                                </label>
                                <input type="number"
                                       id="tahunLaporan"
                                       name="tahun"
                                       class="form-control"
                                       min="2000"
                                       max="2100"
                                       value="<?= htmlspecialchars((string) $tahunAngka); ?>"
                                       required>
                            </div>

                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-search"></i>
                                    Tampilkan
                                </button>
                                <a href="index.php?module=laporan&action=laporantahunan"
                                   class="btn btn-secondary">
                                    Reset
                                </a>
                            </div>

                            <div class="col-md-5 text-md-end">
                                <a href="index.php?module=laporan&action=cetaklaporantahunan&tahun=<?= urlencode((string) $tahunAngka); ?>"
                                   target="_blank"
                                   class="btn btn-danger">
                                    <i class="bi bi-printer"></i>
                                    Cetak Laporan
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- RINGKASAN -->
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <div class="card shadow-sm border-0">
                            <div class="card-body">
                                <div class="text-muted small">
                                    Total Kunjungan
                                </div>
                                <h3 class="fw-bold text-primary mb-0">
                                    <?= $totalKunjungan; ?>
                                </h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card shadow-sm border-0">
                            <div class="card-body">
                                <div class="text-muted small">
                                    Total Biaya
                                </div>
                                <h5 class="fw-bold text-success mb-0">
                                    Rp <?= number_format($totalBiaya, 0, ',', '.'); ?>
                                </h5>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card shadow-sm border-0">
                            <div class="card-body">
                                <div class="text-muted small">
                                    Pembayaran Lunas
                                </div>
                                <h3 class="fw-bold text-success mb-0">
                                    <?= $totalLunas; ?>
                                </h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card shadow-sm border-0">
                            <div class="card-body">
                                <div class="text-muted small">
                                    Belum Bayar
                                </div>
                                <h3 class="fw-bold text-danger mb-0">
                                    <?= $totalBelumBayar; ?>
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- REKAP PER BULAN -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0">
                            Rekapitulasi Kunjungan Per Bulan Tahun <?= $tahunAngka; ?>
                        </h6>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped align-middle">
                                <thead class="table-primary">
                                    <tr>
                                        <th width="60">No</th>
                                        <th>Bulan</th>
                                        <th>Jumlah Kunjungan</th>
                                        <th>Total Biaya</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php for ($i = 1; $i <= 12; $i++) : ?>
                                        <?php
                                        $jumlah = $rekapPerBulan[$i]['jumlahkunjungan'] ?? 0;
                                        $biaya = $rekapPerBulan[$i]['totalbiaya'] ?? 0;
                                        ?>
                                        <tr>
                                            <td><?= $i; ?></td>
                                            <td><?= htmlspecialchars($daftarNamaBulan[$i]); ?></td>
                                            <td class="text-center">
                                                <?= number_format($jumlah, 0, ',', '.'); ?>
                                            </td>
                                            <td class="text-end">
                                                Rp <?= number_format($biaya, 0, ',', '.'); ?>
                                            </td>
                                        </tr>
                                    <?php endfor; ?>
                                </tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <th colspan="2" class="text-end">TOTAL</th>
                                        <th class="text-center">
                                            <?= number_format($totalKunjungan, 0, ',', '.'); ?>
                                        </th>
                                        <th class="text-end">
                                            Rp <?= number_format($totalBiaya, 0, ',', '.'); ?>
                                        </th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- DETAIL KUNJUNGAN -->
                <div class="card shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0">
                            Detail Kunjungan Tahun <?= $tahunAngka; ?>
                        </h6>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover align-middle">
                                <thead class="table-primary">
                                    <tr>
                                        <th width="45">No</th>
                                        <th>Tanggal</th>
                                        <th>Pasien</th>
                                        <th>Dokter</th>
                                        <th>Petugas</th>
                                        <th>Keluhan</th>
                                        <th>Diagnosis</th>
                                        <th>Total Biaya</th>
                                        <th>Pembayaran</th>
                                        <th>Status Kunjungan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($totalKunjungan > 0) : ?>
                                        <?php $no = 1; ?>
                                        <?php foreach ($rows as $row) : ?>
                                            <?php $tglRow = (string) ($row['tanggalkunjungan'] ?? ''); ?>
                                            <tr>
                                                <td><?= $no++; ?></td>
                                                <td><?= $tglRow !== '' ? date('d-m-Y', strtotime($tglRow)) : '-'; ?></td>
                                                <td><?= htmlspecialchars((string) ($row['namapasien'] ?? '')); ?></td>
                                                <td><?= htmlspecialchars((string) ($row['namadokter'] ?? '')); ?></td>
                                                <td><?= htmlspecialchars((string) ($row['namauser'] ?? '')); ?></td>
                                                <td><?= htmlspecialchars((string) ($row['keluhan'] ?? '')); ?></td>
                                                <td><?= htmlspecialchars((string) ($row['diagnosis'] ?? '')); ?></td>
                                                <td class="text-end">
                                                    Rp <?= number_format((int) ($row['totalkunjungan'] ?? 0), 0, ',', '.'); ?>
                                                </td>
                                                <td>
                                                    <?php if (($row['statuspembayaran'] ?? '') === 'Lunas') : ?>
                                                        <span class="badge bg-success">Lunas</span>
                                                    <?php else : ?>
                                                        <span class="badge bg-danger">Belum Bayar</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if (($row['statuskunjungan'] ?? '') === 'Selesai') : ?>
                                                        <span class="badge bg-success">Selesai</span>
                                                    <?php else : ?>
                                                        <span class="badge bg-warning text-dark">Proses</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else : ?>
                                        <tr>
                                            <td colspan="10" class="text-center text-muted py-4">
                                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                                Tidak ada data kunjungan pada tahun ini.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                                <?php if ($totalKunjungan > 0) : ?>
                                    <tfoot class="table-light">
                                        <tr>
                                            <th colspan="7" class="text-end">TOTAL</th>
                                            <th class="text-end">
                                                Rp <?= number_format($totalBiaya, 0, ',', '.'); ?>
                                            </th>
                                            <th colspan="2"></th>
                                        </tr>
                                    </tfoot>
                                <?php endif; ?>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </main>

        <?php require VIEW_PATH . 'component/user/footer.php'; ?>
    </div>
</div>

<?php require VIEW_PATH . 'component/footerjs.php'; ?>
</body>
</html>
