<?php
$rawTahun = trim((string) ($tahun ?? ($_GET['tahun'] ?? date('Y'))));
$tahunAngka = preg_match('/^\d{4}$/', $rawTahun) === 1 ? (int) $rawTahun : (int) date('Y');
if ($tahunAngka < 2000 || $tahunAngka > 2100) {
    $tahunAngka = (int) date('Y');
}

$rows = $rows ?? [];
$ringkasanObat = $ringkasanObat ?? [];

$totalJenisObat = (int) ($ringkasanObat['total_jenis_obat'] ?? count($rows));
$totalJumlahObat = (int) ($ringkasanObat['total_pemakaian'] ?? 0);
$totalTransaksi = (int) ($ringkasanObat['total_transaksi'] ?? 0);
$totalNilaiObat = (int) ($ringkasanObat['total_nilai_obat'] ?? 0);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Obat <?= $tahunAngka; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #000;
        }
        .kop-surat {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .kop-surat h4 {
            font-weight: bold;
            margin-bottom: 4px;
        }
        .kop-surat p {
            margin: 0;
        }
        .judul-laporan {
            text-align: center;
            margin-bottom: 20px;
        }
        .judul-laporan h5 {
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        .table th,
        .table td {
            vertical-align: middle;
            padding: 7px;
        }
        .table th {
            text-align: center;
        }
        .ringkasan {
            margin-bottom: 20px;
        }
        .ringkasan td {
            padding: 5px 8px;
        }
        .tanda-tangan {
            width: 250px;
            margin-left: auto;
            margin-top: 40px;
            text-align: center;
        }
        .area-tombol {
            margin-bottom: 20px;
        }
        @page {
            size: A4 landscape;
            margin: 12mm;
        }
        @media print {
            body {
                font-size: 11px;
            }
            .area-tombol {
                display: none !important;
            }
            .table {
                page-break-inside: auto;
            }
            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }
        }
    </style>
</head>
<body>
<div class="container-fluid p-4">

    <!-- TOMBOL CETAK -->
    <div class="area-tombol d-flex justify-content-between">
        <a href="index.php?module=laporan&action=laporanobat&tahun=<?= $tahunAngka; ?>"
           class="btn btn-secondary btn-sm">
            Kembali
        </a>
        <button type="button" onclick="window.print()" class="btn btn-primary btn-sm">
            <i class="bi bi-printer"></i>
            Cetak Laporan
        </button>
    </div>

    <!-- KOP SURAT -->
    <div class="kop-surat">
        <h4>RUMAH SAKIT / KLINIK AHMADI</h4>
        <p>LAPORAN DATA DAN PENGGUNAAN OBAT</p>
    </div>

    <!-- JUDUL LAPORAN -->
    <div class="judul-laporan">
        <h5>Laporan Penggunaan Obat</h5>
        <p>Periode Tahun <?= $tahunAngka; ?></p>
    </div>

    <!-- RINGKASAN -->
    <table class="table table-bordered ringkasan">
        <tr>
            <th width="25%">Total Jenis Obat</th>
            <td width="25%"><?= number_format($totalJenisObat, 0, ',', '.'); ?> jenis</td>
            <th width="25%">Total Pemakaian Obat</th>
            <td width="25%"><?= number_format($totalJumlahObat, 0, ',', '.'); ?> unit</td>
        </tr>
        <tr>
            <th>Total Transaksi Kunjungan</th>
            <td><?= number_format($totalTransaksi, 0, ',', '.'); ?> transaksi</td>
            <th>Total Nilai Obat</th>
            <td>Rp <?= number_format($totalNilaiObat, 0, ',', '.'); ?></td>
        </tr>
    </table>

    <!-- TABEL LAPORAN -->
    <table class="table table-bordered table-striped">
        <thead class="table-light">
            <tr>
                <th width="4%">No.</th>
                <th>Nama Obat</th>
                <th>Merek</th>
                <th>Kategori</th>
                <th>Total Pemakaian</th>
                <th>Jumlah Transaksi</th>
                <th>Harga Rata-rata</th>
                <th>Total Nilai</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($totalJenisObat > 0) : ?>
                <?php $no = 1; ?>
                <?php foreach ($rows as $obat) : ?>
                    <tr>
                        <td class="text-center"><?= $no++; ?></td>
                        <td><?= htmlspecialchars((string) ($obat['namaobat'] ?? '')); ?></td>
                        <td><?= htmlspecialchars((string) ($obat['namamerk'] ?? '-')); ?></td>
                        <td><?= htmlspecialchars((string) ($obat['namakategori'] ?? '-')); ?></td>
                        <td class="text-center">
                            <?= number_format((int) ($obat['totaljumlah'] ?? 0), 0, ',', '.'); ?>
                        </td>
                        <td class="text-center">
                            <?= number_format((int) ($obat['totaltransaksi'] ?? 0), 0, ',', '.'); ?>
                        </td>
                        <td class="text-end">
                            Rp <?= number_format((float) ($obat['hargarata'] ?? 0), 0, ',', '.'); ?>
                        </td>
                        <td class="text-end">
                            Rp <?= number_format((int) ($obat['totalnilai'] ?? 0), 0, ',', '.'); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="8" class="text-center">
                        Tidak ada data penggunaan obat pada tahun <?= $tahunAngka; ?>.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
        <?php if ($totalJenisObat > 0) : ?>
            <tfoot>
                <tr class="fw-bold">
                    <td colspan="4" class="text-center">TOTAL</td>
                    <td class="text-center">
                        <?= number_format($totalJumlahObat, 0, ',', '.'); ?>
                    </td>
                    <td class="text-center">-</td>
                    <td></td>
                    <td class="text-end">
                        Rp <?= number_format($totalNilaiObat, 0, ',', '.'); ?>
                    </td>
                </tr>
            </tfoot>
        <?php endif; ?>
    </table>

    <!-- TANDA TANGAN -->
    <div class="tanda-tangan">
        <p>
            Mengetahui,<br>
            Pimpinan Rumah Sakit / Klinik Ahmadi
        </p>
        <br><br><br>
        <p>
            <strong>(........................................)</strong>
        </p>
    </div>

</div>
</body>
</html>
