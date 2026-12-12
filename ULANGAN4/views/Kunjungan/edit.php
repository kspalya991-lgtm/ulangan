<?php
$judul = 'Edit Kunjungan dan Pembayaran';
$zona = 'user';
require_once __DIR__ . '/../component/header.php';
$flash = getFlash();
$dataKunjungan = (isset($kunjungan) && is_array($kunjungan) && !empty($kunjungan)) ? $kunjungan : [];
$daftarObatTersimpan = (isset($detailObat) && is_array($detailObat)) ? $detailObat : [];
$dbConn = (isset($this) && isset($this->conn) && $this->conn instanceof mysqli) ? $this->conn : (($GLOBALS['conn'] ?? null) instanceof mysqli ? $GLOBALS['conn'] : null);
$kid = (int) ($dataKunjungan['idkunjungan'] ?? ($_GET['id'] ?? 0));
if (empty($daftarObatTersimpan) && $kid > 0 && $dbConn instanceof mysqli) {
    $stmtDetail = $dbConn->prepare('SELECT idobat, jumlah, harga, subtotal, aturanpakai FROM detilkunjungan WHERE idkunjungan = ? ORDER BY iddetilkunjungan ASC');
    if ($stmtDetail) {
        $stmtDetail->bind_param('i', $kid);
        $stmtDetail->execute();
        $resDetail = $stmtDetail->get_result();
        while ($rowDetail = $resDetail->fetch_assoc()) {
            $daftarObatTersimpan[] = $rowDetail;
        }
        $stmtDetail->close();
    }
}
$e = static fn($val): string => htmlspecialchars((string) ($val ?? ''), ENT_QUOTES, 'UTF-8');
$rp = static fn($angka): string => 'Rp ' . number_format((float) ($angka ?? 0), 0, ',', '.');
$tgl = static function ($tanggal): string {
    if (empty($tanggal)) {
        return '-';
    }
    $ts = strtotime((string) $tanggal);
    return $ts ? date('d-m-Y', $ts) : '-';
};
$jumlahAwalPerObat = [];
foreach ($daftarObatTersimpan as $itemAwal) {
    $idObatAwal = (int) ($itemAwal['idobat'] ?? 0);
    $qtyAwal = (int) ($itemAwal['jumlah'] ?? 0);
    if ($idObatAwal > 0 && $qtyAwal > 0) {
        $jumlahAwalPerObat[$idObatAwal] = ($jumlahAwalPerObat[$idObatAwal] ?? 0) + $qtyAwal;
    }
}
$barisRender = !empty($daftarObatTersimpan) ? $daftarObatTersimpan : [[
    'idobat' => 0,
    'jumlah' => 1,
    'aturanpakai' => '',
]];
$nilaiBayarAwal = (int) ($dataKunjungan['jumlahbayar'] ?? 0);
?>
<style>
body { background: #f4f6f9; }
.dashboard-layout { display: flex; min-height: 100vh; width: 100%; }
.dashboard-main { flex: 1; min-width: 0; display: flex; flex-direction: column; }
.dashboard-content { flex: 1; min-width: 0; padding: 25px; width: 100%; }
.page-header { margin-bottom: 25px; }
.page-title { font-size: 24px; font-weight: 700; color: #212529; margin-bottom: 5px; }
.page-subtitle { color: #6c757d; font-size: 14px; margin-bottom: 0; }
.pos-panel { border: none; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 12px rgba(0, 0, 0, .05); margin-bottom: 20px; }
.pos-panel .card-header { background: #fff; padding: 16px 20px; border-bottom: 1px solid #eee; }
.pos-panel .card-body { padding: 20px; }
.pos-label { font-size: 12px; font-weight: 700; color: #6c757d; text-transform: uppercase; letter-spacing: .4px; margin-bottom: 6px; }
.pos-input { min-height: 42px; }
.pos-toolbar { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; }
.pos-table { vertical-align: middle; }
.pos-table thead th { background: #f4f6f9; color: #495057; font-size: 11px; text-transform: uppercase; white-space: nowrap; vertical-align: middle; padding: 12px 10px; }
.pos-table td { vertical-align: middle; padding: 10px; font-size: 13px; }
.pos-table .form-control { min-width: 75px; }
.pos-table .pilih-obat { min-width: 210px; }
.pos-table .qty-obat { min-width: 75px; text-align: center; }
.pos-table .aturan-obat { min-width: 150px; }
.pos-table .harga-obat, .pos-table .subtotal-obat { white-space: nowrap; }
.pos-summary { position: sticky; top: 15px; }
.pos-total-box { padding: 20px; background: linear-gradient(135deg, #007bff, #0056b3); color: #fff; border-radius: 10px; }
.pos-total-box .total-value { font-size: clamp(24px, 2.2vw, 32px); font-weight: 800; overflow-wrap: anywhere; }
.pos-payment-box { border: 1px solid #dee2e6; padding: 16px; border-radius: 10px; background: #fff; }
.pos-change-box { padding: 16px; background: #e8f7ee; border-radius: 10px; border: 1px solid #b8e5c8; }
.pos-change-box.kurang { background: #fff3cd; border-color: #ffe69c; }
.pos-change-value { font-size: 24px; font-weight: 800; overflow-wrap: anywhere; }
.pos-action .btn { min-height: 44px; font-weight: 600; }
.pos-hint { font-size: 12px; color: #6c757d; }
.empty-obat { padding: 30px 10px; text-align: center; color: #dc3545; }
@media (max-width: 991.98px) { .pos-summary { position: static; } }
@media (max-width: 767.98px) { .dashboard-content { padding: 15px; } .page-title { font-size: 20px; } .pos-panel .card-body { padding: 14px; } .pos-table .pilih-obat { min-width: 180px; } }
</style>
<div class="dashboard-layout">
    <?php require_once __DIR__ . '/../component/user/sidebar.php'; ?>
    <div class="dashboard-main">
        <?php require_once __DIR__ . '/../component/user/navbar.php'; ?>
        <div class="dashboard-content">
            <div class="page-header">
                <h4 class="page-title"><i class="bi bi-pencil-square text-warning me-2"></i>Edit Kunjungan</h4>
                <p class="page-subtitle">Perbarui diagnosis, detail obat, dan pembayaran kunjungan pasien.</p>
            </div>
            <?php if ($flash): ?>
                <div class="alert alert-<?= $e($flash['type'] ?? 'info') ?> alert-dismissible fade show" role="alert">
                    <?= $e($flash['message'] ?? '') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if (empty($dataKunjungan)): ?>
                <div class="alert alert-danger">
                    Data kunjungan tidak ditemukan.
                    <a href="index.php?module=kunjungan&action=index" class="alert-link">Kembali ke daftar kunjungan</a>
                </div>
            <?php else: ?>
                <form action="index.php?module=kunjungan&action=update" method="POST" id="formKunjungan">
                    <input type="hidden" name="csrf_token" value="<?= $e(csrfToken()) ?>">
                    <input type="hidden" name="idkunjungan" value="<?= (int) ($dataKunjungan['idkunjungan'] ?? $kid) ?>">
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="card pos-panel">
                                <div class="card-header">
                                    <h6 class="mb-0 fw-bold"><i class="bi bi-clipboard2-pulse text-primary me-2"></i>Informasi Kunjungan</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="pos-label">Nomor Kunjungan</label>
                                            <input type="text" class="form-control pos-input" value="KJ-<?= $e(str_pad((string) ($dataKunjungan['idkunjungan'] ?? $kid), 5, '0', STR_PAD_LEFT)) ?>" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="pos-label">Tanggal Kunjungan</label>
                                            <input type="text" class="form-control pos-input" value="<?= $e($tgl($dataKunjungan['tanggalkunjungan'] ?? '')) ?>" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="pos-label">Nama Pasien</label>
                                            <input type="text" class="form-control pos-input" value="<?= $e($dataKunjungan['namapasien'] ?? '-') ?>" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="pos-label">Nomor HP Pasien</label>
                                            <input type="text" class="form-control pos-input" value="<?= $e($dataKunjungan['nohp_pasien'] ?? ($dataKunjungan['nohppasien'] ?? '-')) ?>" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="pos-label">Dokter</label>
                                            <input type="text" class="form-control pos-input" value="<?= $e($dataKunjungan['namadokter'] ?? '-') ?>" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="pos-label">Spesialis</label>
                                            <input type="text" class="form-control pos-input" value="<?= $e($dataKunjungan['spesialis'] ?? '-') ?>" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="pos-label">Jadwal Praktik</label>
                                            <input type="text" class="form-control pos-input" value="<?= $e(($dataKunjungan['haripraktik'] ?? '-') . ' | ' . ($dataKunjungan['jam_mulai'] ?? '-') . ' - ' . ($dataKunjungan['jam_selesai'] ?? '-')) ?>" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="pos-label">Petugas</label>
                                            <input type="text" class="form-control pos-input" value="<?= $e($dataKunjungan['namauser'] ?? '-') ?>" readonly>
                                        </div>
                                        <div class="col-12">
                                            <label class="pos-label">Keluhan Pasien</label>
                                            <textarea class="form-control" rows="2" readonly><?= $e($dataKunjungan['keluhan'] ?? '-') ?></textarea>
                                        </div>
                                        <div class="col-12">
                                            <label for="diagnosis" class="fw-semibold">Diagnosis <span class="text-danger">*</span></label>
                                            <textarea name="diagnosis" id="diagnosis" class="form-control" rows="3" maxlength="1000" placeholder="Masukkan hasil diagnosis dokter..." required><?= $e($dataKunjungan['diagnosis'] ?? '') ?></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card pos-panel">
                                <div class="card-header">
                                    <div class="pos-toolbar">
                                        <h6 class="mb-0 fw-bold"><i class="bi bi-capsule text-primary me-2"></i>Detail Obat</h6>
                                        <button type="button" class="btn btn-primary btn-sm" id="tambahBaris" <?= empty($obat) ? 'disabled' : '' ?>>
                                            <i class="bi bi-plus-circle me-1"></i>Tambah Obat
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <?php if (empty($obat)): ?>
                                        <div class="empty-obat">
                                            <i class="bi bi-exclamation-circle fs-3 d-block mb-2"></i>
                                            <strong>Data obat belum tersedia.</strong>
                                            <p class="mb-0 small">Tambahkan data obat terlebih dahulu sebelum mengubah transaksi.</p>
                                        </div>
                                    <?php else: ?>
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-hover pos-table mb-0">
                                                <thead>
                                                    <tr>
                                                        <th width="4%">No.</th>
                                                        <th>Obat</th>
                                                        <th>Harga</th>
                                                        <th>Stok</th>
                                                        <th width="10%">Jumlah</th>
                                                        <th>Subtotal</th>
                                                        <th>Aturan Pakai</th>
                                                        <th width="6%">Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="daftarObat">
                                                    <?php foreach ($barisRender as $idxBaris => $rowObatDipakai): ?>
                                                        <?php
                                                        $idObatTerpilih = (int) ($rowObatDipakai['idobat'] ?? 0);
                                                        $qtyTerpilih = max(1, (int) ($rowObatDipakai['jumlah'] ?? 1));
                                                        $aturanTerpilih = (string) ($rowObatDipakai['aturanpakai'] ?? '');
                                                        ?>
                                                        <tr class="baris-obat">
                                                            <td class="nomor-baris text-center"><?= $idxBaris + 1 ?></td>
                                                            <td>
                                                                <select name="idobat[]" class="form-select form-select-sm pilih-obat" required>
                                                                    <option value="">-- Pilih Obat --</option>
                                                                    <?php foreach ($obat as $itemObat): ?>
                                                                        <?php
                                                                        $idItem = (int) ($itemObat['idobat'] ?? 0);
                                                                        $stokDb = (int) ($itemObat['stok'] ?? 0);
                                                                        $stokEfektif = $stokDb + (int) ($jumlahAwalPerObat[$idItem] ?? 0);
                                                                        $terpilih = ($idItem === $idObatTerpilih && $idItem > 0);
                                                                        ?>
                                                                        <option value="<?= $idItem ?>" data-harga="<?= (int) ($itemObat['harga'] ?? 0) ?>" data-stok="<?= $stokEfektif ?>" <?= $terpilih ? 'selected' : '' ?> <?= ($stokEfektif <= 0 && !$terpilih) ? 'disabled' : '' ?>>
                                                                            <?= $e($itemObat['namaobat'] ?? '') ?> — <?= $e($rp($itemObat['harga'] ?? 0)) ?> (Stok: <?= $stokEfektif ?>)
                                                                        </option>
                                                                    <?php endforeach; ?>
                                                                </select>
                                                            </td>
                                                            <td class="harga-obat text-end text-nowrap">Rp 0</td>
                                                            <td class="stok-obat text-center">-</td>
                                                            <td>
                                                                <input type="number" name="jumlah[]" class="form-control form-control-sm qty-obat" min="1" step="1" value="<?= $qtyTerpilih ?>" required>
                                                            </td>
                                                            <td class="subtotal-obat text-end fw-bold text-nowrap">Rp 0</td>
                                                            <td>
                                                                <input type="text" name="aturanpakai[]" class="form-control form-control-sm aturan-obat" placeholder="Contoh: 3x sehari" maxlength="255" value="<?= $e($aturanTerpilih) ?>" required>
                                                            </td>
                                                            <td class="text-center">
                                                                <button type="button" class="btn btn-outline-danger btn-sm hapus-baris" title="Hapus obat">
                                                                    <i class="bi bi-trash"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">
                                            <small class="pos-hint"><i class="bi bi-info-circle me-1"></i>Pilih obat, masukkan jumlah, dan aturan pakai.</small>
                                            <strong class="mt-2 mt-sm-0">Jenis obat: <span id="totalJenis">0</span></strong>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card pos-panel pos-summary">
                                <div class="card-header">
                                    <h6 class="mb-0 fw-bold"><i class="bi bi-wallet2 text-success me-2"></i>Ringkasan Pembayaran</h6>
                                </div>
                                <div class="card-body">
                                    <div class="pos-total-box mb-4">
                                        <div class="small text-uppercase">Total Biaya Kunjungan</div>
                                        <div class="total-value mt-2" id="totalBiaya">Rp 0</div>
                                        <div class="small mt-2"><i class="bi bi-capsule me-1"></i><span id="totalUnit">0</span> unit obat</div>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="text-muted">Jenis obat</span>
                                        <strong id="ringkasanJenis">0</strong>
                                    </div>
                                    <div class="d-flex justify-content-between mb-3">
                                        <span class="text-muted">Total unit obat</span>
                                        <strong id="ringkasanUnit">0 unit</strong>
                                    </div>
                                    <hr>
                                    <div class="pos-payment-box mb-3">
                                        <label for="jumlahbayar" class="fw-semibold"><i class="bi bi-cash-stack text-success me-1"></i>Uang Diterima (Rp)</label>
                                        <input type="number" name="jumlahbayar" id="jumlahbayar" class="form-control form-control-lg text-end fw-bold mt-2" min="0" step="1" value="<?= $nilaiBayarAwal ?>" required>
                                        <div class="d-flex flex-wrap gap-2 mt-3">
                                            <button type="button" class="btn btn-outline-secondary btn-sm nominal-cepat" data-nominal="10000">10 rb</button>
                                            <button type="button" class="btn btn-outline-secondary btn-sm nominal-cepat" data-nominal="20000">20 rb</button>
                                            <button type="button" class="btn btn-outline-secondary btn-sm nominal-cepat" data-nominal="50000">50 rb</button>
                                            <button type="button" class="btn btn-outline-secondary btn-sm nominal-cepat" data-nominal="100000">100 rb</button>
                                            <button type="button" class="btn btn-outline-success btn-sm" id="uangPas">Uang Pas</button>
                                        </div>
                                    </div>
                                    <div class="pos-change-box mb-4" id="kotakKembalian">
                                        <div class="small text-muted" id="labelKembalian">Kembalian</div>
                                        <div class="pos-change-value mt-1" id="nilaiKembalian">Rp 0</div>
                                        <small id="statusPembayaran">Masukkan uang pembayaran.</small>
                                    </div>
                                    <div class="pos-action">
                                        <button type="submit" class="btn btn-success w-100 mb-2" id="btnSimpan" <?= empty($obat) ? 'disabled' : '' ?>>
                                            <i class="bi bi-save me-1"></i>Simpan Perubahan
                                        </button>
                                        <button type="reset" class="btn btn-outline-warning w-100 mb-2" id="btnReset">
                                            <i class="bi bi-arrow-counterclockwise me-1"></i>Reset Perubahan
                                        </button>
                                        <a href="index.php?module=kunjungan&action=index" class="btn btn-outline-secondary w-100">
                                            <i class="bi bi-arrow-left me-1"></i>Kembali ke Kunjungan
                                        </a>
                                    </div>
                                    <div class="text-muted text-center mt-3" style="font-size: 11px;">
                                        <i class="bi bi-shield-check me-1"></i>Periksa kembali obat dan pembayaran sebelum menyimpan perubahan.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            <?php endif; ?>
        </div>
        <?php require_once __DIR__ . '/../component/user/footer.php'; ?>
    </div>
</div>
<script>
(function () {
    'use strict';
    const form = document.getElementById('formKunjungan');
    if (!form) {
        return;
    }
    const daftarObat = document.getElementById('daftarObat');
    const tombolTambah = document.getElementById('tambahBaris');
    const inputBayar = document.getElementById('jumlahbayar');
    if (!daftarObat || !inputBayar) {
        return;
    }
    const formatter = new Intl.NumberFormat('id-ID', {
        maximumFractionDigits: 0
    });
    function rupiah(nilai) {
        return 'Rp ' + formatter.format(nilai);
    }
    function angka(nilai) {
        const hasil = Number(nilai);
        return Number.isSafeInteger(hasil) && hasil >= 0 ? hasil : 0;
    }
    function semuaBaris() {
        return Array.from(daftarObat.querySelectorAll('.baris-obat'));
    }
    function opsiObat() {
        return `<option value="">-- Pilih Obat --</option><?php foreach ($obat as $itemObat): ?><?php $idItem = (int) ($itemObat['idobat'] ?? 0); $stokDb = (int) ($itemObat['stok'] ?? 0); $stokEfektif = $stokDb + (int) ($jumlahAwalPerObat[$idItem] ?? 0); ?><option value="<?= $idItem ?>" data-harga="<?= (int) ($itemObat['harga'] ?? 0) ?>" data-stok="<?= $stokEfektif ?>" <?= $stokEfektif <= 0 ? 'disabled' : '' ?>><?= $e($itemObat['namaobat'] ?? '') ?> — <?= $e($rp($itemObat['harga'] ?? 0)) ?> (Stok: <?= $stokEfektif ?>)</option><?php endforeach; ?>`;
    }
    function buatBaris() {
        const tr = document.createElement('tr');
        tr.className = 'baris-obat';
        tr.innerHTML = `<td class="nomor-baris text-center"></td><td><select name="idobat[]" class="form-select form-select-sm pilih-obat" required>${opsiObat()}</select></td><td class="harga-obat text-end text-nowrap">Rp 0</td><td class="stok-obat text-center">-</td><td><input type="number" name="jumlah[]" class="form-control form-control-sm qty-obat" min="1" step="1" value="1" required></td><td class="subtotal-obat text-end fw-bold text-nowrap">Rp 0</td><td><input type="text" name="aturanpakai[]" class="form-control form-control-sm aturan-obat" placeholder="Contoh: 3x sehari" maxlength="255" required></td><td class="text-center"><button type="button" class="btn btn-outline-danger btn-sm hapus-baris" title="Hapus obat"><i class="bi bi-trash"></i></button></td>`;
        return tr;
    }
    function perbaruiNomor() {
        const baris = semuaBaris();
        baris.forEach(function (tr, index) {
            tr.querySelector('.nomor-baris').textContent = index + 1;
            tr.querySelector('.hapus-baris').disabled = baris.length === 1;
        });
    }
    function hitung() {
        let total = 0;
        let totalUnit = 0;
        let jenis = 0;
        let stokValid = true;
        semuaBaris().forEach(function (tr) {
            const select = tr.querySelector('.pilih-obat');
            const qtyInput = tr.querySelector('.qty-obat');
            const opsi = select.options[select.selectedIndex];
            const harga = select.value ? angka(opsi.dataset.harga) : 0;
            const stok = select.value ? Number(opsi.dataset.stok) : 0;
            const jumlah = Number(qtyInput.value);
            if (select.value) {
                const jumlahValid = Number.isSafeInteger(jumlah) && jumlah >= 1;
                const subtotal = jumlahValid ? harga * jumlah : 0;
                tr.querySelector('.harga-obat').textContent = rupiah(harga);
                tr.querySelector('.stok-obat').textContent = stok;
                tr.querySelector('.subtotal-obat').textContent = rupiah(subtotal);
                qtyInput.max = stok;
                if (!jumlahValid || jumlah > stok || !Number.isSafeInteger(subtotal)) {
                    stokValid = false;
                    tr.classList.add('table-danger');
                } else {
                    tr.classList.remove('table-danger');
                    total += subtotal;
                    totalUnit += jumlah;
                    jenis++;
                }
            } else {
                tr.querySelector('.harga-obat').textContent = 'Rp 0';
                tr.querySelector('.stok-obat').textContent = '-';
                tr.querySelector('.subtotal-obat').textContent = 'Rp 0';
                qtyInput.removeAttribute('max');
                tr.classList.remove('table-danger');
            }
        });
        const uang = angka(inputBayar.value);
        const selisih = uang - total;
        document.getElementById('totalBiaya').textContent = rupiah(total);
        document.getElementById('totalJenis').textContent = jenis;
        document.getElementById('ringkasanJenis').textContent = jenis;
        document.getElementById('totalUnit').textContent = totalUnit;
        document.getElementById('ringkasanUnit').textContent = totalUnit + ' unit';
        const kotak = document.getElementById('kotakKembalian');
        const label = document.getElementById('labelKembalian');
        const nilai = document.getElementById('nilaiKembalian');
        const status = document.getElementById('statusPembayaran');
        if (total === 0) {
            kotak.classList.remove('kurang');
            label.textContent = 'Kembalian';
            nilai.textContent = 'Rp 0';
            status.textContent = 'Pilih obat untuk menghitung total biaya.';
        } else if (selisih < 0) {
            kotak.classList.add('kurang');
            label.textContent = 'Kekurangan Pembayaran';
            nilai.textContent = rupiah(Math.abs(selisih));
            status.textContent = 'Uang yang diterima belum mencukupi.';
        } else {
            kotak.classList.remove('kurang');
            label.textContent = 'Kembalian';
            nilai.textContent = rupiah(selisih);
            status.textContent = 'Pembayaran mencukupi.';
        }
        return {
            total: total,
            uang: uang,
            jenis: jenis,
            selisih: selisih,
            stokValid: stokValid
        };
    }
    function obatDuplikat(selectSaatIni) {
        const nilai = selectSaatIni.value;
        if (!nilai) {
            return false;
        }
        return semuaBaris().some(function (tr) {
            const select = tr.querySelector('.pilih-obat');
            return select !== selectSaatIni && select.value === nilai;
        });
    }
    function validasiTransaksi() {
        const hasil = hitung();
        const baris = semuaBaris();
        const diagnosis = document.getElementById('diagnosis');
        if (!diagnosis.value.trim()) {
            alert('Diagnosis wajib diisi.');
            diagnosis.focus();
            return false;
        }
        if (hasil.jenis === 0) {
            alert('Tambahkan minimal satu obat.');
            return false;
        }
        if (!hasil.stokValid) {
            alert('Periksa kembali jumlah obat. Jumlah tidak boleh melebihi stok.');
            return false;
        }
        for (const tr of baris) {
            const select = tr.querySelector('.pilih-obat');
            const qty = tr.querySelector('.qty-obat');
            const aturan = tr.querySelector('.aturan-obat');
            if (!select.value) {
                alert('Silakan pilih obat pada setiap baris.');
                select.focus();
                return false;
            }
            if (obatDuplikat(select)) {
                alert('Obat yang sama dipilih lebih dari satu kali. Gabungkan jumlahnya dalam satu baris.');
                select.focus();
                return false;
            }
            const opsi = select.options[select.selectedIndex];
            const stok = Number(opsi.dataset.stok);
            const jumlah = Number(qty.value);
            if (!Number.isSafeInteger(jumlah) || jumlah < 1) {
                alert('Jumlah obat harus berupa bilangan bulat minimal 1.');
                qty.focus();
                return false;
            }
            if (jumlah > stok) {
                alert('Jumlah obat melebihi stok yang tersedia: ' + opsi.text);
                qty.focus();
                return false;
            }
            if (!aturan.value.trim()) {
                alert('Aturan pakai setiap obat wajib diisi.');
                aturan.focus();
                return false;
            }
        }
        if (hasil.uang < hasil.total) {
            alert('Uang pembayaran belum mencukupi total biaya.');
            inputBayar.focus();
            return false;
        }
        return true;
    }
    tombolTambah?.addEventListener('click', function () {
        daftarObat.appendChild(buatBaris());
        perbaruiNomor();
        hitung();
        const baris = semuaBaris();
        baris[baris.length - 1].querySelector('.pilih-obat').focus();
    });
    daftarObat.addEventListener('change', function (event) {
        if (event.target.classList.contains('pilih-obat')) {
            if (obatDuplikat(event.target)) {
                alert('Obat tersebut sudah ada di daftar. Silakan ubah jumlah pada baris yang tersedia.');
                event.target.value = '';
            }
            hitung();
        }
    });
    daftarObat.addEventListener('input', function (event) {
        if (event.target.classList.contains('qty-obat')) {
            hitung();
        }
    });
    daftarObat.addEventListener('click', function (event) {
        const tombol = event.target.closest('.hapus-baris');
        if (!tombol) {
            return;
        }
        const baris = semuaBaris();
        if (baris.length <= 1) {
            return;
        }
        if (!confirm('Hapus baris obat ini?')) {
            return;
        }
        tombol.closest('.baris-obat').remove();
        perbaruiNomor();
        hitung();
    });
    inputBayar.addEventListener('input', hitung);
    document.querySelectorAll('.nominal-cepat').forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            const nominal = Number(tombol.dataset.nominal);
            inputBayar.value = angka(inputBayar.value) + nominal;
            hitung();
        });
    });
    document.getElementById('uangPas').addEventListener('click', function () {
        let total = 0;
        semuaBaris().forEach(function (tr) {
            const select = tr.querySelector('.pilih-obat');
            const qty = tr.querySelector('.qty-obat');
            if (select.value) {
                const opsi = select.options[select.selectedIndex];
                const harga = angka(opsi.dataset.harga);
                const jumlah = Number(qty.value);
                if (Number.isSafeInteger(jumlah) && jumlah >= 1) {
                    total += harga * jumlah;
                }
            }
        });
        inputBayar.value = total;
        hitung();
    });
    form.addEventListener('reset', function (event) {
        if (!confirm('Reset seluruh perubahan pada form kunjungan ini?')) {
            event.preventDefault();
            return;
        }
        setTimeout(function () {
            perbaruiNomor();
            hitung();
        }, 0);
    });
    form.addEventListener('submit', function (event) {
        if (!validasiTransaksi()) {
            event.preventDefault();
            return;
        }
        if (!confirm('Simpan perubahan data kunjungan, obat, dan pembayaran?')) {
            event.preventDefault();
            return;
        }
        const tombol = document.getElementById('btnSimpan');
        tombol.disabled = true;
        tombol.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan Perubahan...';
    });
    perbaruiNomor();
    hitung();
})();
</script>
<?php require_once __DIR__ . '/../component/footerjs.php'; ?>
