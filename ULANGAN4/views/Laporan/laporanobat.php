<?php
$rawTahun = trim((string) ($tahun ?? ($_GET['tahun'] ?? date('Y'))));
$tahunAngka = preg_match('/^\d{4}$/', $rawTahun) === 1 ? (int) $rawTahun : (int) date('Y');
$periodeLaporan = $tahunAngka;

$rows = $rows ?? [];
$ringkasanObat = $ringkasanObat ?? [];

$totalJenisObat = (int) ($ringkasanObat['total_jenis_obat'] ?? count($rows));
$totalPemakaian = (int) ($ringkasanObat['total_pemakaian'] ?? 0);
$totalTransaksi = (int) ($ringkasanObat['total_transaksi'] ?? 0);
$totalNilaiObat = (int) ($ringkasanObat['total_nilai_obat'] ?? 0);

$flashSuccess = function_exists('getFlash') ? getFlash('success') : null;
$flashDanger = function_exists('getFlash') ? getFlash('danger') : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php require VIEW_PATH . 'component/header.php'; ?>
    <title>Laporan Pemakaian Obat | KlinikAhmadi</title>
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
                        <h4 class="fw-bold mb-1">Laporan Pemakaian Obat</h4>
                        <p class="text-muted mb-0">
                            Laporan penggunaan obat berdasarkan transaksi kunjungan pasien.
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
                            <input type="hidden" name="action" value="laporanobat">

                            <div class="col-md-4">
                                <label class="form-label fw-semibold" for="tahunObat">
                                    Pilih Tahun Laporan
                                </label>
                                <input type="number"
                                       id="tahunObat"
                                       name="tahun"
                                       class="form-control"
                                       min="2000"
                                       max="2100"
                                       value="<?= htmlspecialchars((string) $tahunAngka); ?>"
                                       required>
                            </div>

                            <div class="col-md-8">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-search"></i>
                                    Tampilkan
                                </button>
                                <a href="index.php?module=laporan&action=laporanobat"
                                   class="btn btn-secondary">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                    Reset
                                </a>
                                <a href="index.php?module=laporan&action=cetaklaporanobat&tahun=<?= urlencode((string) $tahunAngka); ?>"
                                   target="_blank"
                                   class="btn btn-success">
                                    <i class="bi bi-printer"></i>
                                    Cetak Laporan
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- RINGKASAN LAPORAN -->
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <div class="card shadow-sm border-0">
                            <div class="card-body">
                                <div class="text-muted small">
                                    Jenis Obat Digunakan
                                </div>
                                <h3 class="fw-bold text-primary mb-0">
                                    <?= $totalJenisObat; ?>
                                </h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card shadow-sm border-0">
                            <div class="card-body">
                                <div class="text-muted small">
                                    Total Pemakaian Obat
                                </div>
                                <h3 class="fw-bold text-success mb-0">
                                    <?= number_format($totalPemakaian, 0, ',', '.'); ?>
                                </h3>
                                <small class="text-muted">Satuan obat</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card shadow-sm border-0">
                            <div class="card-body">
                                <div class="text-muted small">
                                    Total Transaksi Kunjungan
                                </div>
                                <h3 class="fw-bold text-info mb-0">
                                    <?= $totalTransaksi; ?>
                                </h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card shadow-sm border-0">
                            <div class="card-body">
                                <div class="text-muted small">
                                    Total Nilai Pemakaian
                                </div>
                                <h5 class="fw-bold text-danger mb-0">
                                    Rp <?= number_format($totalNilaiObat, 0, ',', '.'); ?>
                                </h5>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TABEL LAPORAN OBAT -->
                <div class="card shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0">
                            Data Pemakaian Obat Tahun <?= $periodeLaporan; ?>
                        </h6>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover align-middle">
                                <thead class="table-primary">
                                    <tr>
                                        <th width="50">No</th>
                                        <th>Nama Obat</th>
                                        <th>Merek</th>
                                        <th>Kategori</th>
                                        <th>Jumlah Pemakaian</th>
                                        <th>Transaksi Kunjungan</th>
                                        <th>Rata-rata Harga</th>
                                        <th>Total Nilai Pemakaian</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($totalJenisObat > 0) : ?>
                                        <?php $no = 1; ?>
                                        <?php foreach ($rows as $row) : ?>
                                            <tr>
                                                <td><?= $no++; ?></td>
                                                <td><?= htmlspecialchars((string) ($row['namaobat'] ?? '')); ?></td>
                                                <td><?= htmlspecialchars((string) ($row['namamerk'] ?? '-')); ?></td>
                                                <td><?= htmlspecialchars((string) ($row['namakategori'] ?? '-')); ?></td>
                                                <td class="text-center">
                                                    <?= number_format((int) ($row['totaljumlah'] ?? 0), 0, ',', '.'); ?>
                                                </td>
                                                <td class="text-center">
                                                    <?= number_format((int) ($row['totaltransaksi'] ?? 0), 0, ',', '.'); ?>
                                                </td>
                                                <td class="text-end">
                                                    Rp <?= number_format((float) ($row['hargarata'] ?? 0), 0, ',', '.'); ?>
                                                </td>
                                                <td class="text-end fw-semibold">
                                                    Rp <?= number_format((int) ($row['totalnilai'] ?? 0), 0, ',', '.'); ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else : ?>
                                        <tr>
                                            <td colspan="8" class="text-center text-muted py-4">
                                                <i class="bi bi-capsule fs-2 d-block mb-2"></i>
                                                Belum ada pemakaian obat pada tahun ini.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                                <?php if ($totalJenisObat > 0) : ?>
                                    <tfoot class="table-light">
                                        <tr>
                                            <th colspan="4" class="text-end">TOTAL</th>
                                            <th class="text-center">
                                                <?= number_format($totalPemakaian, 0, ',', '.'); ?>
                                            </th>
                                            <th></th>
                                            <th></th>
                                            <th class="text-end">
                                                Rp <?= number_format($totalNilaiObat, 0, ',', '.'); ?>
                                            </th>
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
