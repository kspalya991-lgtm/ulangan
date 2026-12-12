<?php
$judul = 'Edit Pendaftaran Checkup';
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
// Ambil data awal dari database.
// Jika sebelumnya ada input POST, prioritaskan input tersebut.
$idPendaftaranValue = $getValue($pendaftaran, 'idpendaftaran');
$idPasienValue = $old['idpasien']
    ?? $getValue($pendaftaran, 'idpasien');
$idJadwalValue = $old['idjadwal']
    ?? $getValue($pendaftaran, 'idjadwal');
$tanggalValue = $old['tanggalperiksa']
    ?? $getValue($pendaftaran, 'tanggalperiksa');
$keluhanValue = $old['keluhan']
    ?? $getValue($pendaftaran, 'keluhan');
$statusValue = $getValue($pendaftaran, 'status');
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
                    <h4>Edit Pendaftaran Checkup</h4>
                    <p>Perbarui data pendaftaran pemeriksaan pasien.</p>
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
                        <i class="bi bi-pencil-square text-primary me-2"></i>
                        Formulir Edit Pendaftaran Checkup
                    </h5>
                </div>
                <div class="form-card-body">
                    <div class="info-box">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        Anda sedang mengedit pendaftaran
                        <strong>#<?= $e($idPendaftaranValue) ?></strong>.
                        Status saat ini:
                        <strong><?= $e($statusValue) ?></strong>.
                    </div>
                    <form action="index.php?module=pendaftarancheckup&action=update"
                          method="POST">
                        <!-- CSRF Token -->
                        <input type="hidden"
                               name="csrf_token"
                               value="<?= $e(csrfToken()) ?>">
                        <!-- ID Pendaftaran -->
                        <input type="hidden"
                               name="idpendaftaran"
                               value="<?= $e($idPendaftaranValue) ?>">
                        <div class="row g-4">
                            <!-- KOLOM KIRI -->
                            <div class="col-lg-6">
                                <div class="section-title">
                                    <i class="bi bi-person-vcard text-primary me-2"></i>
                                    Data Pasien
                                </div>
                                <div class="mb-3">
                                    <label for="idpasien" class="form-label">
                                        Pilih Pasien
                                        <span class="required-mark">*</span>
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
                                                <?= (string) $idPasienValue === (string) $id ? 'selected' : '' ?>>
                                                <?= $e($nama) ?>
                                                <?= $nohp ? ' - ' . $e($nohp) : '' ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div class="form-text">
                                        Pilih pasien yang terdaftar di klinik.
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="tanggalperiksa" class="form-label">
                                        Tanggal Pemeriksaan
                                        <span class="required-mark">*</span>
                                    </label>
                                    <input type="date"
                                           name="tanggalperiksa"
                                           id="tanggalperiksa"
                                           class="form-control"
                                           value="<?= $e($tanggalValue) ?>"
                                           required>
                                    <div class="form-text">
                                        Perbarui tanggal pasien akan diperiksa.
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
                                        Jadwal Dokter
                                        <span class="required-mark">*</span>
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
                                                <?= (string) $idJadwalValue === (string) $id ? 'selected' : '' ?>>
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
                                        Keluhan Pasien
                                        <span class="required-mark">*</span>
                                    </label>
                                    <textarea name="keluhan"
                                              id="keluhan"
                                              class="form-control"
                                              rows="5"
                                              placeholder="Tuliskan keluhan atau gejala pasien..."
                                              required><?= $e($keluhanValue) ?></textarea>
                                    <div class="form-text">
                                        Perbarui keluhan pasien sebagai informasi awal pemeriksaan.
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
                                Simpan Perubahan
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

