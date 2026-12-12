<?php
$judul = 'Detail Pengguna';
$zona = 'user';
require_once __DIR__ . '/../component/header.php';
$flash = getFlash();
?>
<style>
body{background:#f4f6f9}
.dashboard-layout{display:flex;min-height:100vh}
.dashboard-main{flex:1;min-width:0}
.dashboard-content{padding:25px}
.page-heading{margin-bottom:22px}
.page-heading h4{font-weight:700;color:#333}
.page-heading p{color:#888;font-size:13px;margin:0}
.profile-card,.detail-card{border:none;border-radius:12px;box-shadow:0 3px 12px rgba(0,0,0,.06);height:100%}
.profile-card .card-body{padding:28px 20px;text-align:center}
.profile-photo{width:350px;height:350px;border-radius:10%;object-fit:cover;border:4px solid #e9f1ff;margin-bottom:5px}
.profile-initial{width:350px;height:350px;border-radius:10%;background:#e7f0ff;color:#0d6efd;display:flex;align-items:center;justify-content:center;font-size:42px;font-weight:700;margin:0 auto 5px;border:4px solid #e9f1ff}
.profile-name{font-size:19px;font-weight:700;color:#333;margin-bottom:5px}
.profile-username{color:#888;font-size:13px}
.detail-card .card-header{background:white;border-bottom:1px solid #eee;padding:16px 20px;font-weight:600}
.detail-card .card-body{padding:20px}
.detail-row{padding:13px 0;border-bottom:1px solid #f0f0f0}
.detail-row:last-child{border-bottom:none}
.detail-label{font-size:11px;color:#888;margin-bottom:4px}
.detail-value{font-size:13px;font-weight:500;color:#333;overflow-wrap:anywhere}
@media (max-width:768px){.dashboard-content{padding:15px}}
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
            <div class="page-heading">
                <h4><i class="bi bi-person-vcard text-primary me-2"></i>Detail Pengguna</h4>
                <p>Informasi lengkap akun pengguna Klinikalya.</p>
            </div>
            <div class="row g-3">
                <!-- Profil -->
                <div class="col-lg-4">
                    <div class="card profile-card">
                        <div class="card-body">
                            <?php if (!empty($user['foto'])): ?>
                                <img
                                    src="assets/images/user/<?= htmlspecialchars($user['foto']) ?>"
                                    class="profile-photo"
                                    alt="Foto pengguna"
                                >
                            <?php else: ?>
                                <div class="profile-initial">
                                    <?= strtoupper(substr($user['namauser'], 0, 1)) ?>
                                </div>
                            <?php endif; ?>
                            <hr class="my-4">
                            <div class="d-grid gap-2">
                                <a
                                    href="index.php?module=user&action=edit&id=<?= (int) $user['iduser'] ?>"
                                    class="btn btn-warning btn-sm"
                                >
                                    <i class="bi bi-pencil-square me-1"></i>Edit Pengguna
                                </a>
                                <a
                                    href="index.php?module=user&action=index"
                                    class="btn btn-light border btn-sm"
                                >
                                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Detail -->
                <div class="col-lg-8">
                    <div class="card detail-card">
                        <div class="card-header">
                            <i class="bi bi-info-circle text-primary me-2"></i>Informasi Akun
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="detail-row">
                                        <div class="detail-label">ID Pengguna</div>
                                        <div class="detail-value">
                                            #<?= (int) $user['iduser'] ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="detail-row">
                                        <div class="detail-label">Nama Lengkap</div>
                                        <div class="detail-value">
                                            <?= htmlspecialchars($user['namauser']) ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="detail-row">
                                        <div class="detail-label">Username</div>
                                        <div class="detail-value">
                                            <?= htmlspecialchars($user['username']) ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="detail-row">
                                        <div class="detail-label">Nomor HP</div>
                                        <div class="detail-value">
                                            <?= htmlspecialchars($user['nohp'] ?? '-') ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="detail-row">
                                        <div class="detail-label">Alamat</div>
                                        <div class="detail-value">
                                            <?= nl2br(htmlspecialchars($user['alamat'] ?? '-')) ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="detail-row">
                                        <div class="detail-label">Foto Profil</div>
                                        <div class="detail-value">
                                            <?= !empty($user['foto']) ? 'Sudah diunggah' : 'Belum ada foto' ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="detail-row">
                                        <div class="detail-label">Jenis Akun</div>
                                        <div class="detail-value">User</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php require_once __DIR__ . '/../component/user/footer.php'; ?>
    </div>
</div>
<?php require_once __DIR__ . '/../component/footerjs.php'; ?>
