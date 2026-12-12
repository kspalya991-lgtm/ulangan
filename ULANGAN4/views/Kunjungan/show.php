<?php
$judul = 'Detail Kunjungan';
$zona = 'user';
require_once __DIR__ . '/../component/header.php';
$flash = getFlash();
$idkunjungan = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$data = (isset($kunjungan) && is_array($kunjungan) && !empty($kunjungan)) ? $kunjungan : [];
$detailRows = (isset($detailObat) && is_array($detailObat)) ? $detailObat : [];
$dbConn = (isset($this) && isset($this->conn) && $this->conn instanceof mysqli) ? $this->conn : (($GLOBALS['conn'] ?? null) instanceof mysqli ? $GLOBALS['conn'] : null);
if (empty($data) && $idkunjungan > 0 && $dbConn instanceof mysqli) {
    $stmt = $dbConn->prepare(
        'SELECT k.*, pas.namapasien, pas.username AS usernamepasien, pas.nohp AS nohppasien, pas.alamat AS alamatpasien, d.namadokter, d.spesialis, u.namauser, j.haripraktik, j.jam_mulai, j.jam_selesai
         FROM kunjungan k
         LEFT JOIN pasien pas ON k.idpasien = pas.idpasien
         LEFT JOIN dokter d ON k.iddokter = d.iddokter
         LEFT JOIN user u ON k.iduser = u.iduser
         LEFT JOIN jadwaldokter j ON k.idjadwal = j.idjadwal
         WHERE k.idkunjungan = ? LIMIT 1'
    );
    if ($stmt) {
        $stmt->bind_param('i', $idkunjungan);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (is_array($row)) {
            $data = $row;
        }
    }
}
if (empty($detailRows) && !empty($data) && $dbConn instanceof mysqli) {
    $kid = (int) ($data['idkunjungan'] ?? $idkunjungan);
    $stmtObat = $dbConn->prepare(
        'SELECT dk.*, o.namaobat FROM detilkunjungan dk INNER JOIN obat o ON dk.idobat = o.idobat WHERE dk.idkunjungan = ? ORDER BY dk.iddetilkunjungan ASC'
    );
    if ($stmtObat) {
        $stmtObat->bind_param('i', $kid);
        $stmtObat->execute();
        $resObat = $stmtObat->get_result();
        while ($rObat = $resObat->fetch_assoc()) {
            $detailRows[] = $rObat;
        }
        $stmtObat->close();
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
$jam = static function ($waktu): string {
    if (empty($waktu)) {
        return '-';
    }
    $ts = strtotime((string) $waktu);
    return $ts ? date('H:i', $ts) : '-';
};
?>
<style>
body { background: #f4f6f9; }
.dashboard-layout { display: flex; min-height: 100vh; width: 100%; }
.dashboard-main { flex: 1; min-width: 0; display: flex; flex-direction: column; }
.dashboard-content { flex: 1; min-width: 0; padding: 25px; width: 100%; }
.detail-card { border: none; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 12px rgba(0, 0, 0, .05); }
.mini-card { border: 1px solid #eef0f3; border-radius: 10px; background: #fff; height: 100%; padding: 16px; }
.detail-label { color: #6c757d; }
</style>
<div class="dashboard-layout">
    <?php require_once __DIR__ . '/../component/user/sidebar.php'; ?>
    <div class="dashboard-main">
        <?php require_once __DIR__ . '/../component/user/navbar.php'; ?>
        <div class="dashboard-content">
            <?php if ($flash): ?>
                <div class="alert alert-<?= $e($flash['type'] ?? 'info') ?> alert-dismissible fade show" role="alert">
                    <?= $e($flash['message'] ?? '') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if (empty($data)): ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Data kunjungan tidak ditemukan.
                </div>
                <a href="index.php?module=kunjungan&action=index" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            <?php else: ?>
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                    <div>
                        <h4 class="fw-bold mb-1"><i class="bi bi-clipboard2-pulse text-primary me-1"></i>Detail Kunjungan</h4>
                        <p class="text-muted mb-0">Informasi lengkap transaksi pemeriksaan pasien.</p>
                    </div>
                    <a href="index.php?module=kunjungan&action=index" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                </div>
                <div class="card detail-card mb-4">
                    <div class="card-header bg-primary text-white py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold">
                                <i class="bi bi-receipt me-2"></i>
                                KJ-<?= $e(str_pad((string) ($data['idkunjungan'] ?? $idkunjungan), 4, '0', STR_PAD_LEFT)) ?>
                            </h5>
                            <span class="badge bg-light text-dark"><?= $e($tgl($data['tanggalkunjungan'] ?? '')) ?></span>
                        </div>
                    </div>
                    <div class="card-body bg-light">
                        <div class="row g-3">
                            <div class="col-xl-4 col-lg-6">
                                <div class="mini-card">
                                    <h6 class="fw-bold text-primary mb-3"><i class="bi bi-person-circle me-2"></i>Informasi Pasien</h6>
                                    <table class="table table-sm table-borderless mb-0">
                                        <tr><td width="115" class="detail-label">Nama Pasien</td><td width="10">:</td><td class="fw-semibold"><?= $e($data['namapasien'] ?? '-') ?></td></tr>
                                        <tr><td class="detail-label">Username</td><td>:</td><td><?= $e($data['usernamepasien'] ?? '-') ?></td></tr>
                                        <tr><td class="detail-label">No. HP</td><td>:</td><td><?= $e($data['nohppasien'] ?? '-') ?></td></tr>
                                        <tr><td class="detail-label">Alamat</td><td>:</td><td><?= $e($data['alamatpasien'] ?? '-') ?></td></tr>
                                    </table>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6">
                                <div class="mini-card">
                                    <h6 class="fw-bold text-primary mb-3"><i class="bi bi-person-badge me-2"></i>Informasi Pemeriksaan</h6>
                                    <table class="table table-sm table-borderless mb-0">
                                        <tr><td width="115" class="detail-label">Dokter</td><td width="10">:</td><td class="fw-semibold"><?= $e($data['namadokter'] ?? '-') ?></td></tr>
                                        <tr><td class="detail-label">Spesialis</td><td>:</td><td><?= $e($data['spesialis'] ?? '-') ?></td></tr>
                                        <tr><td class="detail-label">Hari Praktik</td><td>:</td><td><?= $e($data['haripraktik'] ?? '-') ?></td></tr>
                                        <tr><td class="detail-label">Jam Praktik</td><td>:</td><td><?= $e($jam($data['jam_mulai'] ?? '')) ?> - <?= $e($jam($data['jam_selesai'] ?? '')) ?></td></tr>
                                        <tr><td class="detail-label">Petugas</td><td>:</td><td><?= $e($data['namauser'] ?? '-') ?></td></tr>
                                    </table>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-12">
                                <div class="mini-card">
                                    <h6 class="fw-bold mb-3"><i class="bi bi-journal-medical text-primary me-2"></i>Hasil Pemeriksaan</h6>
                                    <div class="mb-3">
                                        <label class="fw-bold small d-block mb-1">Keluhan Pasien</label>
                                        <div class="p-2 bg-light rounded small"><?= nl2br($e($data['keluhan'] ?? '-')) ?></div>
                                    </div>
                                    <div>
                                        <label class="fw-bold small d-block mb-1">Diagnosis Dokter</label>
                                        <div class="p-2 bg-light rounded small"><?= nl2br($e($data['diagnosis'] ?? '-')) ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row g-4 mb-4">
                    <div class="col-lg-7">
                        <div class="card detail-card h-100">
                            <div class="card-header bg-white py-3">
                                <h5 class="fw-bold mb-0"><i class="bi bi-capsule text-primary me-2"></i>Daftar Obat Kunjungan</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover align-middle mb-0">
                                        <thead class="table-light">
                                            <tr class="text-center">
                                                <th width="50">No</th>
                                                <th>Nama Obat</th>
                                                <th width="80">Jumlah</th>
                                                <th width="130">Harga</th>
                                                <th width="130">Subtotal</th>
                                                <th>Aturan Pakai</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($detailRows)): ?>
                                                <?php $no = 1; $totalobat = 0; ?>
                                                <?php foreach ($detailRows as $obatRow): ?>
                                                    <?php $sub = (float) ($obatRow['subtotal'] ?? 0); $totalobat += $sub; ?>
                                                    <tr>
                                                        <td class="text-center"><?= $no++ ?></td>
                                                        <td><?= $e($obatRow['namaobat'] ?? '-') ?></td>
                                                        <td class="text-center"><?= (int) ($obatRow['jumlah'] ?? 0) ?></td>
                                                        <td class="text-end"><?= $e($rp($obatRow['harga'] ?? 0)) ?></td>
                                                        <td class="text-end"><?= $e($rp($sub)) ?></td>
                                                        <td><?= $e($obatRow['aturanpakai'] ?? '-') ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada obat yang diberikan.</td></tr>
                                            <?php endif; ?>
                                        </tbody>
                                        <?php if (!empty($detailRows)): ?>
                                            <tfoot class="table-light">
                                                <tr>
                                                    <th colspan="4" class="text-end">Total Obat</th>
                                                    <th class="text-end"><?= $e($rp($totalobat)) ?></th>
                                                    <th></th>
                                                </tr>
                                            </tfoot>
                                        <?php endif; ?>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="card detail-card h-100">
                            <div class="card-header bg-white py-3">
                                <h5 class="fw-bold mb-0"><i class="bi bi-cash-coin text-primary me-2"></i>Informasi Pembayaran</h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3 align-items-center">
                                    <div class="col-sm-7">
                                        <table class="table table-borderless table-sm mb-0">
                                            <tr><td>Total Kunjungan</td><td class="text-end fw-bold"><?= $e($rp($data['totalkunjungan'] ?? 0)) ?></td></tr>
                                            <tr><td>Jumlah Pembayaran</td><td class="text-end"><?= $e($rp($data['jumlahbayar'] ?? 0)) ?></td></tr>
                                            <tr><td>Kembalian</td><td class="text-end"><?= $e($rp($data['kembalian'] ?? 0)) ?></td></tr>
                                        </table>
                                    </div>
                                    <div class="col-sm-5">
                                        <div class="p-2 bg-light rounded mb-2">
                                            <div class="small text-muted mb-1">Status Pembayaran</div>
                                            <?php if (($data['statuspembayaran'] ?? '') === 'Lunas'): ?>
                                                <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Lunas</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i>Belum Bayar</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="p-2 bg-light rounded">
                                            <div class="small text-muted mb-1">Status Kunjungan</div>
                                            <?php if (($data['statuskunjungan'] ?? '') === 'Selesai'): ?>
                                                <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Selesai</span>
                                            <?php else: ?>
                                                <span class="badge bg-primary"><i class="bi bi-arrow-repeat me-1"></i>Proses</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2 mb-4">
                    <a href="index.php?module=kunjungan&action=index" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                    <a href="index.php?module=kunjungan&action=edit&id=<?= (int) ($data['idkunjungan'] ?? $idkunjungan) ?>" class="btn btn-warning">
                        <i class="bi bi-pencil-square me-1"></i>Edit Kunjungan
                    </a>
                </div>
            <?php endif; ?>
        </div>
        <?php require_once __DIR__ . '/../component/user/footer.php'; ?>
    </div>
</div>
<?php require_once __DIR__ . '/../component/footerjs.php'; ?>

