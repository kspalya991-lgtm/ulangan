<?php
$judul = 'Dashboard';
$zona = 'user';
require_once __DIR__ . '/../component/header.php';
?>
<style>
body{background:#f4f6f9}
.dashboard-layout{display:flex;min-height:100vh}
.dashboard-main{flex:1;min-width:0}
.dashboard-content{padding:25px}
.welcome-card{background:linear-gradient(120deg,#0d6efd,#084298);color:white;padding:30px;border-radius:12px;margin-bottom:25px}
.welcome-card h3{font-weight:600;margin-bottom:8px}
.welcome-card p{margin-bottom:0;opacity:0.9}
.section-title{font-size:19px;font-weight:600;margin-bottom:17px;color:#333}
.stat-card,.data-card,.menu-card{border:none;border-radius:12px;box-shadow:0 3px 12px rgba(0,0,0,0.06);height:100%}
.stat-card{transition:0.2s}
.stat-card:hover{transform:translateY(-4px)}
.stat-icon{width:45px;height:45px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:22px}
.stat-number{font-size:27px;font-weight:700;margin-bottom:0;color:#333}
.stat-label{color:#777;font-size:13px}
.data-card .card-header{background:white;border-bottom:1px solid #eee;padding:15px;font-weight:600;border-radius:12px 12px 0 0}
.data-card .card-body{padding:0}
.table-dashboard{font-size:12px;margin-bottom:0}
.table-dashboard th{background:#f8f9fa;color:#555;white-space:nowrap;font-weight:600}
.table-dashboard td{vertical-align:middle}
.table-dashboard td,.table-dashboard th{padding:10px}
.badge-status{font-size:10px;font-weight:500}
.stock-number{font-weight:700}
.stock-habis{color:#dc3545}
.stock-menipis{color:#fd7e14}
.stock-aman{color:#198754}
.menu-link{display:inline-flex;align-items:center;gap:7px;padding:9px 14px;margin:0 5px 8px 0;border-radius:8px;background:white;color:#0d6efd;text-decoration:none;font-size:13px;border:1px solid #e5eaf0;transition:0.2s}
.menu-link:hover{background:#0d6efd;color:white}
.empty-data{padding:25px;text-align:center;color:#888;font-size:13px}
@media (max-width:768px){.dashboard-content{padding:15px}.welcome-card{padding:22px}}
</style>
<div class="dashboard-layout">
    <!-- Sidebar -->
    <?php
    require_once __DIR__ . '/../component/user/sidebar.php';
    ?>
    <!-- Konten Utama -->
    <div class="dashboard-main">
        <!-- Navbar -->
        <?php
        require_once __DIR__ . '/../component/user/navbar.php';
        ?>
        <div class="dashboard-content">
            <!-- Sambutan -->
            <div class="welcome-card">
                <h3>
                    Selamat Datang,
                    <?= htmlspecialchars($namauser) ?>!
                </h3>
                <p>
                    Selamat bekerja di Sistem Informasi KlinikAhmadi.
                    Semoga aktivitas hari ini berjalan lancar.
                </p>
            </div>
            <!-- Ringkasan Data -->
            <h5 class="section-title">Ringkasan Data Klinik</h5>
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-4 col-xl">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="stat-icon bg-primary-subtle text-primary mb-3">
                                <i class="bi bi-people"></i>
                            </div>
                            <p class="stat-number">
                                <?= number_format($statistik['pasien']) ?>
                            </p>
                            <div class="stat-label">Total Pasien</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-xl">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="stat-icon bg-success-subtle text-success mb-3">
                                <i class="bi bi-person-badge"></i>
                            </div>
                            <p class="stat-number">
                                <?= number_format($statistik['dokter']) ?>
                            </p>
                            <div class="stat-label">Total Dokter</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-xl">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="stat-icon bg-warning-subtle text-warning mb-3">
                                <i class="bi bi-capsule"></i>
                            </div>
                            <p class="stat-number">
                                <?= number_format($statistik['obat']) ?>
                            </p>
                            <div class="stat-label">Total Obat</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-6 col-xl">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="stat-icon bg-info-subtle text-info mb-3">
                                <i class="bi bi-clipboard2-pulse"></i>
                            </div>
                            <p class="stat-number">
                                <?= number_format($statistik['kunjungan']) ?>
                            </p>
                            <div class="stat-label">Total Kunjungan</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-6 col-xl">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="stat-icon bg-danger-subtle text-danger mb-3">
                                <i class="bi bi-calendar-check"></i>
                            </div>
                            <p class="stat-number">
                                <?= number_format($statistik['pendaftaran']) ?>
                            </p>
                            <div class="stat-label">Pendaftaran Checkup</div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Aktivitas Klinik -->
            <h5 class="section-title">Aktivitas Klinik</h5>
            <div class="row g-3 mb-4">
                <!-- 10 Kunjungan Terakhir -->
                <div class="col-xl-5 col-lg-6">
                    <div class="card data-card">
                        <div class="card-header">
                            <i class="bi bi-clipboard2-pulse text-primary me-2"></i>
                            10 Kunjungan Terakhir
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-dashboard">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Tanggal</th>
                                            <th>Pasien</th>
                                            <th>Dokter</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($kunjunganTerakhir)): ?>
                                            <tr>
                                                <td colspan="4" class="empty-data">
                                                    Belum ada data kunjungan.
                                                </td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($kunjunganTerakhir as $i => $row): ?>
                                                <tr>
                                                    <td><?= $i + 1 ?></td>
                                                    <td>
                                                        <?= date('d/m/Y', strtotime($row['tanggalkunjungan'])) ?>
                                                    </td>
                                                    <td>
                                                        <?= htmlspecialchars($row['namapasien'] ?? '-') ?>
                                                    </td>
                                                    <td>
                                                        <?= htmlspecialchars($row['namadokter'] ?? '-') ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- 10 Pendaftaran Checkup -->
                <div class="col-xl-4 col-lg-6">
                    <div class="card data-card">
                        <div class="card-header">
                            <i class="bi bi-calendar-check text-success me-2"></i>
                            10 Pendaftaran Checkup
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-dashboard">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Pasien</th>
                                            <th>Tgl. Periksa</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($pendaftaranTerakhir)): ?>
                                            <tr>
                                                <td colspan="4" class="empty-data">
                                                    Belum ada pendaftaran.
                                                </td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($pendaftaranTerakhir as $i => $row): ?>
                                                <tr>
                                                    <td><?= $i + 1 ?></td>
                                                    <td>
                                                        <?= htmlspecialchars($row['namapasien'] ?? '-') ?>
                                                    </td>
                                                    <td>
                                                        <?= $row['tanggalperiksa']
                                                            ? date('d/m/Y', strtotime($row['tanggalperiksa']))
                                                            : '-' ?>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-secondary badge-status">
                                                            <?= htmlspecialchars($row['status'] ?? '-') ?>
                                                        </span>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Jadwal Dokter -->
                <div class="col-xl-3 col-lg-12">
                    <div class="card data-card">
                        <div class="card-header">
                            <i class="bi bi-clock text-warning me-2"></i>
                            Jadwal Dokter
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-dashboard">
                                    <thead>
                                        <tr>
                                            <th>Hari</th>
                                            <th>Dokter</th>
                                            <th>Jam</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($jadwalDokter)): ?>
                                            <tr>
                                                <td colspan="3" class="empty-data">
                                                    Belum ada jadwal dokter.
                                                </td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($jadwalDokter as $row): ?>
                                                <tr>
                                                    <td>
                                                        <?= htmlspecialchars($row['haripraktik']) ?>
                                                    </td>
                                                    <td>
                                                        <?= htmlspecialchars($row['namadokter'] ?? '-') ?>
                                                        <br>
                                                        <small class="text-muted">
                                                            <?= htmlspecialchars($row['spesialis'] ?? '-') ?>
                                                        </small>
                                                    </td>
                                                    <td>
                                                        <?= date('H:i', strtotime($row['jam_mulai'])) ?>
                                                        -
                                                        <?= date('H:i', strtotime($row['jam_selesai'])) ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Informasi Obat -->
            <h5 class="section-title">Informasi Persediaan Obat</h5>
            <div class="row g-3 mb-4">
                <!-- Daftar 10 Obat -->
                <div class="col-lg-6">
                    <div class="card data-card">
                        <div class="card-header">
                            <i class="bi bi-capsule text-primary me-2"></i>
                            Daftar 10 Obat
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-dashboard">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Nama Obat</th>
                                            <th>Merk</th>
                                            <th>Kategori</th>
                                            <th>Stok</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($daftarObat)): ?>
                                            <tr>
                                                <td colspan="5" class="empty-data">
                                                    Belum ada data obat.
                                                </td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($daftarObat as $i => $row): ?>
                                                <tr>
                                                    <td><?= $i + 1 ?></td>
                                                    <td><?= htmlspecialchars($row['namaobat']) ?></td>
                                                    <td><?= htmlspecialchars($row['namamerk'] ?? '-') ?></td>
                                                    <td><?= htmlspecialchars($row['namakategori'] ?? '-') ?></td>
                                                    <td>
                                                        <strong><?= number_format($row['stok']) ?></strong>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- 10 Obat Stok Menipis -->
                <div class="col-lg-6">
                    <div class="card data-card">
                        <div class="card-header">
                            <i class="bi bi-exclamation-triangle text-danger me-2"></i>
                            10 Obat dengan Stok Paling Sedikit
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-dashboard">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Nama Obat</th>
                                            <th>Merk</th>
                                            <th>Stok Tersedia</th>
                                            <th>Kondisi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($obatStokMenipis)): ?>
                                            <tr>
                                                <td colspan="5" class="empty-data">
                                                    Belum ada data obat.
                                                </td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($obatStokMenipis as $i => $row): ?>
                                                <?php
                                                $stok = (int) $row['stok'];
                                                if ($stok <= 0) {
                                                    $kelasStok = 'stock-habis';
                                                    $kondisi = 'Habis';
                                                } elseif ($stok <= 10) {
                                                    $kelasStok = 'stock-menipis';
                                                    $kondisi = 'Menipis';
                                                } else {
                                                    $kelasStok = 'stock-aman';
                                                    $kondisi = 'Tersedia';
                                                }
                                                ?>
                                                <tr>
                                                    <td><?= $i + 1 ?></td>
                                                    <td><?= htmlspecialchars($row['namaobat']) ?></td>
                                                    <td><?= htmlspecialchars($row['namamerk'] ?? '-') ?></td>
                                                    <td class="stock-number <?= $kelasStok ?>">
                                                        <?= number_format($stok) ?>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-<?= $stok <= 0 ? 'danger' : ($stok <= 10 ? 'warning text-dark' : 'success') ?>">
                                                            <?= $kondisi ?>
                                                        </span>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Menu Utama -->
            <h5 class="section-title">Menu Utama</h5>
            <div class="card menu-card mb-4">
                <div class="card-body py-3">
                    <a href="index.php?module=pasien&action=index" class="menu-link">
                        <i class="bi bi-people"></i> Pasien
                    </a>
                    <a href="index.php?module=dokter&action=index" class="menu-link">
                        <i class="bi bi-person-badge"></i> Dokter
                    </a>
                    <a href="index.php?module=obat&action=index" class="menu-link">
                        <i class="bi bi-capsule"></i> Obat
                    </a>
                    <a href="index.php?module=jadwaldokter&action=index" class="menu-link">
                        <i class="bi bi-calendar-week"></i> Jadwal Dokter
                    </a>
                    <a href="index.php?module=kunjungan&action=index" class="menu-link">
                        <i class="bi bi-clipboard2-pulse"></i> Kunjungan
                    </a>
                    <a href="index.php?module=pendaftarancheckup&action=index" class="menu-link">
                        <i class="bi bi-calendar-check"></i> Pendaftaran Checkup
                    </a>
                </div>
            </div>
        </div>
        <?php
        require_once __DIR__ . '/../component/user/footer.php';
        ?>
    </div>
</div>
<?php
require_once __DIR__ . '/../component/footerjs.php';
?>