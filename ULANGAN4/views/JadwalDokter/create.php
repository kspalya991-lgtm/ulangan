<?php

$judul = 'Tambah Jadwal Dokter';
$zona = 'user';

require_once __DIR__ . '/../component/header.php';

$flash = getFlash();

$dokter = $dokter ?? [];

$daftarDokter = [];

foreach ($dokter as $item) {
    $daftarDokter[] = is_object($item) ? (array) $item : $item;
}

$daftarHari = $hari ?? [
    'Senin',
    'Selasa',
    'Rabu',
    'Kamis',
    'Jumat',
    'Sabtu',
    'Minggu'
];

?>
<style>
body{background:#f4f6f9}
.dashboard-layout{display:flex;min-height:100vh;width:100%}
.dashboard-main{flex:1;min-width:0;display:flex;flex-direction:column}
.dashboard-content{flex:1;min-width:0;padding:25px;width:100%}
.page-heading{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:15px;margin-bottom:22px}
.page-heading h4{font-weight:700;color:#333;margin-bottom:5px}
.page-heading p{color:#888;font-size:13px;margin-bottom:0}
.data-card{border:none;border-radius:12px;box-shadow:0 3px 12px rgba(0,0,0,.05);max-width:100%;margin-bottom:22px}
.data-card .card-header{background:white;border-bottom:1px solid #eee;padding:17px 20px}
.data-card .card-header h6{font-weight:700;margin:0;color:#333}
.data-card .card-body{padding:22px;min-width:0}
.data-card .card-footer{background:white;border-top:1px solid #eee;padding:15px 20px}
.form-label{color:#444}
.form-select,.form-control{font-size:13px}
.form-text{font-size:11px;color:#999}
.table-jadwal{font-size:12px;vertical-align:middle;margin-bottom:0;min-width:650px}
.table-jadwal thead th{background:#f8f9fa;color:#666;font-weight:600;border-bottom:1px solid #eee;padding:13px 12px;white-space:nowrap}
.table-jadwal tbody td{padding:10px}
.table-jadwal .form-control,.table-jadwal .form-select{min-width:100px;font-size:12px}
.nomorJadwal{font-weight:600;color:#555}
.btn-hapus-jadwal{width:30px;height:30px;display:inline-flex;align-items:center;justify-content:center;padding:0;border-radius:6px}
.jadwal-summary{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-top:15px}
.jadwal-summary small{color:#888;font-size:11px}
.data-card .alert{font-size:12px;border-radius:8px}
@media (max-width:768px){.dashboard-layout,.dashboard-main{width:100%}.dashboard-content{padding:15px}.data-card .card-body{padding:15px}.page-heading{align-items:flex-start}.data-card .card-header{padding:15px}.data-card .card-footer{padding:12px}}
</style>
<div class="dashboard-layout">
    <?php require_once __DIR__ . '/../component/user/sidebar.php'; ?>
    <div class="dashboard-main">
        <?php require_once __DIR__ . '/../component/user/navbar.php'; ?>
        <div class="dashboard-content">
            <?php if ($flash): ?>
                <div class="alert alert-<?= htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8') ?> alert-dismissible fade show small">
                    <i class="bi bi-info-circle me-1"></i>
                    <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <!-- =====================================
                 HEADING HALAMAN
            ====================================== -->
            <div class="page-heading">
                <div>
                    <h4>
                        <i class="bi bi-calendar-plus text-primary me-2"></i>
                        Tambah Jadwal Dokter
                    </h4>
                    <p>Tambahkan satu atau beberapa jadwal praktik dokter KlinikAhmadi.</p>
                </div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb small mb-0">
                        <li class="breadcrumb-item">
                            <a href="index.php?module=dashboard&action=index">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="index.php?module=jadwaldokter&action=index">Jadwal Dokter</a>
                        </li>
                        <li class="breadcrumb-item active">Tambah Jadwal</li>
                    </ol>
                </nav>
            </div>
            <!-- =====================================
                 FORM TAMBAH JADWAL
            ====================================== -->
            <div class="card data-card">
                <div class="card-header">
                    <h6>
                        <i class="bi bi-calendar-week text-primary me-2"></i>
                        Form Tambah Jadwal Praktik
                    </h6>
                </div>
                <form action="index.php?module=jadwaldokter&action=store" method="POST" id="formJadwal">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                    <div class="card-body">
                        <div class="alert alert-info d-flex align-items-start">
                            <i class="bi bi-info-circle-fill me-2 mt-1"></i>
                            <div>
                                Silakan pilih dokter dan tambahkan satu atau beberapa jadwal praktik. Semua jadwal akan otomatis terhubung dengan dokter yang dipilih.
                            </div>
                        </div>
                        <!-- Pilih Dokter -->
                        <div class="row mb-4">
                            <div class="col-md-8">
                                <label for="iddokter" class="form-label fw-semibold">
                                    <i class="bi bi-person-badge text-success me-1"></i>
                                    Nama Dokter <span class="text-danger">*</span>
                                </label>
                                <select name="iddokter" id="iddokter" class="form-select" required>
                                    <option value="">-- Pilih Dokter --</option>
                                    <?php foreach ($daftarDokter as $item): ?>
                                        <?php
                                        $id = (int) ($item['iddokter'] ?? 0);
                                        $nama = $item['namadokter'] ?? '-';
                                        $spesialis = $item['spesialis'] ?? '-';
                                        ?>
                                        <?php if ($id > 0): ?>
                                            <option value="<?= $id ?>">
                                                <?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?>
                                                <?php if ($spesialis !== '-'): ?>
- <?= htmlspecialchars($spesialis, ENT_QUOTES, 'UTF-8') ?>
                                                <?php endif; ?>
                                            </option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </select>
                                <div class="form-text">Pilih dokter yang akan memiliki jadwal praktik.</div>
                            </div>
                        </div>
                        <hr>
                        <!-- Daftar Jadwal -->
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                            <div>
                                <h6 class="fw-bold mb-1">
                                    <i class="bi bi-list-ul text-success me-1"></i>
                                    Daftar Jadwal Praktik
                                </h6>
                                <small class="text-muted">Masukkan hari dan jam praktik dokter.</small>
                            </div>
                            <button type="button" class="btn btn-primary btn-sm mt-2 mt-md-0" id="tambahJadwal">
                                <i class="bi bi-plus-circle me-1"></i>
                                Tambah Jadwal
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered table-jadwal">
                                <thead>
                                    <tr>
                                        <th width="7%" class="text-center">No.</th>
                                        <th width="30%">Hari Praktik</th>
                                        <th width="23%">Jam Mulai</th>
                                        <th width="23%">Jam Selesai</th>
                                        <th width="17%" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="daftarJadwal"></tbody>
                            </table>
                        </div>
                        <!-- Total Jadwal -->
                        <div class="jadwal-summary">
                            <small>
                                <i class="bi bi-info-circle me-1"></i>
                                Setiap jadwal wajib memiliki hari, jam mulai, dan jam selesai.
                            </small>
                            <div>
                                <strong class="small">Total Jadwal:</strong>
                                <span id="totalJadwal" class="badge bg-success">0</span>
                            </div>
                        </div>
                        <!-- Perhatian -->
                        <div class="alert alert-warning mt-4 mb-0">
                            <h6 class="fw-bold">
                                <i class="bi bi-exclamation-triangle me-1"></i>
                                Perhatian!
                            </h6>
                            <ul class="mb-0 ps-3">
                                <li>Jam selesai harus lebih besar daripada jam mulai.</li>
                                <li>Pastikan jadwal tidak bertabrakan dengan jadwal praktik lainnya.</li>
                                <li>Semua jadwal akan disimpan sekaligus.</li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="index.php?module=jadwaldokter&action=index" class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-left me-1"></i>
                            Kembali
                        </a>
                        <button type="submit" class="btn btn-success btn-sm" id="simpanJadwal">
                            <i class="bi bi-save me-1"></i>
                            Simpan Semua Jadwal
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <?php require_once __DIR__ . '/../component/user/footer.php'; ?>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const daftarJadwal = document.getElementById('daftarJadwal');
    const tombolTambah = document.getElementById('tambahJadwal');
    const totalJadwal = document.getElementById('totalJadwal');
    const formJadwal = document.getElementById('formJadwal');
    const daftarHari = <?= json_encode(
        array_values($daftarHari),
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
    ) ?>;

    function hitungJadwal() {
        const baris = daftarJadwal.querySelectorAll('tr');
        totalJadwal.textContent = baris.length;
        baris.forEach(function (item, index) {
            item.querySelector('.nomorJadwal').textContent = index + 1;
        });
    }

    function buatJadwal() {
        const baris = document.createElement('tr');

        const kolomNomor = document.createElement('td');
        kolomNomor.className = 'text-center nomorJadwal align-middle';

        const kolomHari = document.createElement('td');
        const selectHari = document.createElement('select');
        selectHari.name = 'haripraktik[]';
        selectHari.className = 'form-select form-select-sm';
        selectHari.required = true;

        const pilihanAwal = document.createElement('option');
        pilihanAwal.value = '';
        pilihanAwal.textContent = '-- Pilih Hari --';
        selectHari.appendChild(pilihanAwal);

        daftarHari.forEach(function (hari) {
            const option = document.createElement('option');
            option.value = hari;
            option.textContent = hari;
            selectHari.appendChild(option);
        });
        kolomHari.appendChild(selectHari);

        const kolomMulai = document.createElement('td');
        const inputMulai = document.createElement('input');
        inputMulai.type = 'time';
        inputMulai.name = 'jam_mulai[]';
        inputMulai.className = 'form-control form-control-sm';
        inputMulai.required = true;
        kolomMulai.appendChild(inputMulai);

        const kolomSelesai = document.createElement('td');
        const inputSelesai = document.createElement('input');
        inputSelesai.type = 'time';
        inputSelesai.name = 'jam_selesai[]';
        inputSelesai.className = 'form-control form-control-sm';
        inputSelesai.required = true;
        kolomSelesai.appendChild(inputSelesai);

        const kolomAksi = document.createElement('td');
        kolomAksi.className = 'text-center align-middle';
        const tombolHapus = document.createElement('button');
        tombolHapus.type = 'button';
        tombolHapus.className = 'btn btn-outline-danger btn-sm btn-hapus-jadwal hapusJadwal';
        tombolHapus.title = 'Hapus Jadwal';
        tombolHapus.innerHTML = '<i class="bi bi-trash"></i>';
        kolomAksi.appendChild(tombolHapus);

        baris.appendChild(kolomNomor);
        baris.appendChild(kolomHari);
        baris.appendChild(kolomMulai);
        baris.appendChild(kolomSelesai);
        baris.appendChild(kolomAksi);
        daftarJadwal.appendChild(baris);
        hitungJadwal();
    }

    tombolTambah.addEventListener('click', function () {
        buatJadwal();
    });

    daftarJadwal.addEventListener('click', function (event) {
        const tombol = event.target.closest('.hapusJadwal');
        if (!tombol) {
            return;
        }
        const jumlahBaris = daftarJadwal.querySelectorAll('tr').length;
        if (jumlahBaris <= 1) {
            alert('Minimal harus ada satu jadwal praktik.');
            return;
        }
        tombol.closest('tr').remove();
        hitungJadwal();
    });

    formJadwal.addEventListener('submit', function (event) {
        const iddokter = document.getElementById('iddokter').value;
        const baris = daftarJadwal.querySelectorAll('tr');

        if (!iddokter) {
            event.preventDefault();
            alert('Silakan pilih dokter terlebih dahulu.');
            document.getElementById('iddokter').focus();
            return;
        }

        if (baris.length < 1) {
            event.preventDefault();
            alert('Minimal harus ada satu jadwal praktik.');
            return;
        }

        for (let i = 0; i < baris.length; i++) {
            const mulai = baris[i].querySelector('[name="jam_mulai[]"]').value;
            const selesai = baris[i].querySelector('[name="jam_selesai[]"]').value;

            if (mulai && selesai && selesai <= mulai) {
                event.preventDefault();
                alert(
                    'Jadwal nomor ' + (i + 1) +
                    ': Jam selesai harus lebih besar daripada jam mulai.'
                );
                baris[i].querySelector('[name="jam_selesai[]"]').focus();
                return;
            }
        }
    });

    buatJadwal();
});
</script>
<?php require_once __DIR__ . '/../component/footerjs.php'; ?>
