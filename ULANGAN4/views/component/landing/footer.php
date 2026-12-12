<style>
.main-footer{position:relative;margin-top:35px;padding:35px 0 15px;background:linear-gradient(135deg,#0f172a,#064e3b);color:#cbd5e1;border-top:3px solid #10b981}
.main-footer .footer-brand{color:#ffffff;font-size:19px;font-weight:800;letter-spacing:1px}
.main-footer .footer-description{max-width:360px;color:#cbd5e1;line-height:1.8;font-size:11px}
.main-footer .footer-title{color:#ffffff;font-size:13px;font-weight:700;margin-bottom:15px;position:relative;padding-bottom:9px}
.main-footer .footer-title::after{content:"";position:absolute;left:0;bottom:0;width:35px;height:2px;background:#10b981;border-radius:5px}
.main-footer .footer-link{display:block;color:#cbd5e1;text-decoration:none;margin-bottom:10px;transition:all .2s ease}
.main-footer .footer-link i{color:#34d399;margin-right:7px}
.main-footer .footer-link:hover{color:#34d399;padding-left:5px}
.main-footer .footer-contact{display:flex;align-items:flex-start;gap:9px;margin-bottom:12px;line-height:1.7}
.main-footer .footer-contact i{color:#34d399;font-size:14px;margin-top:2px}
.main-footer .footer-divider{border-color:rgba(255,255,255,.15);margin:25px 0 15px}
.main-footer .footer-bottom{color:#94a3b8;font-size:10px}
.main-footer .footer-social{display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;margin-right:5px;border:1px solid rgba(255,255,255,.2);border-radius:9px;color:#ffffff;text-decoration:none;transition:all .2s ease}
.main-footer .footer-social:hover{color:#ffffff;background:#059669;border-color:#059669;transform:translateY(-3px)}
.main-footer .footer-top{display:inline-flex;align-items:center;justify-content:center;width:34px;height:34px;border-radius:9px;background:#059669;color:#ffffff;text-decoration:none;transition:all .2s ease}
.main-footer .footer-top:hover{background:#10b981;transform:translateY(-3px)}
@media (max-width:767.98px){.main-footer{padding-top:28px}.main-footer .footer-column{margin-bottom:22px}}
</style>
<!-- =========================================
     FOOTER KLINIK ALYA
========================================= -->
<footer class="main-footer">
    <div class="container-fluid px-3 px-lg-4">
        <div class="row g-4">
            <!-- IDENTITAS KLINIK -->
            <div class="col-lg-4 col-md-6 footer-column">
                <div class="footer-brand mb-3">
                    <i class="bi bi-hospital-fill text-success"></i>
                    KLINIK ALYA
                </div>
                <p class="footer-description">
                    Klinikalya merupakan layanan kesehatan yang
                    berkomitmen memberikan pelayanan pemeriksaan
                    kesehatan dengan ramah, profesional, dan terpercaya.
                </p>
                <div class="mt-3">
                    <a href="#" class="footer-social"
                       aria-label="Facebook">
                        <i class="bi bi-facebook"></i>
                    </a>
                    <a href="#" class="footer-social"
                       aria-label="Instagram">
                        <i class="bi bi-instagram"></i>
                    </a>
                    <a href="#" class="footer-social"
                       aria-label="WhatsApp">
                        <i class="bi bi-whatsapp"></i>
                    </a>
                </div>
            </div>
            <!-- NAVIGASI -->
            <div class="col-lg-2 col-md-6 footer-column">
                <h6 class="footer-title">Navigasi</h6>
                <a href="index.php?module=landing&action=home"
                   class="footer-link">
                    <i class="bi bi-house-door"></i>
                    Beranda
                </a>
                <a href="index.php?module=landing&action=daftardokter"
                   class="footer-link">
                    <i class="bi bi-person-badge"></i>
                    Daftar Dokter
                </a>
                <a href="index.php?module=landing&action=daftarobat"
                   class="footer-link">
                    <i class="bi bi-capsule"></i>
                    Daftar Obat
                </a>
                <a href="index.php?module=landing&action=tentang"
                   class="footer-link">
                    <i class="bi bi-info-circle"></i>
                    Tentang Kami
                </a>
                <a href="index.php?module=landing&action=kontak"
                   class="footer-link">
                    <i class="bi bi-headset"></i>
                    Kontak
                </a>
            </div>
            <!-- LAYANAN -->
            <div class="col-lg-3 col-md-6 footer-column">
                <h6 class="footer-title">Layanan Kami</h6>
                <div class="footer-link">
                    <i class="bi bi-heart-pulse"></i>
                    Pemeriksaan Kesehatan
                </div>
                <div class="footer-link">
                    <i class="bi bi-calendar-check"></i>
                    Pendaftaran Checkup
                </div>
                <div class="footer-link">
                    <i class="bi bi-capsule-pill"></i>
                    Informasi Obat
                </div>
                <div class="footer-link">
                    <i class="bi bi-person-badge"></i>
                    Informasi Dokter
                </div>
            </div>
            <!-- KONTAK -->
            <div class="col-lg-3 col-md-6 footer-column">
                <h6 class="footer-title">Hubungi Kami</h6>
                <div class="footer-contact">
                    <i class="bi bi-geo-alt-fill"></i>
                    <span>
                        Klinikalya<br>
                        Indonesia
                    </span>
                </div>
                <div class="footer-contact">
                    <i class="bi bi-telephone-fill"></i>
                    <span>
                        Informasi nomor telepon<br>
                        silakan hubungi pihak klinik.
                    </span>
                </div>
                <div class="footer-contact">
                    <i class="bi bi-envelope-fill"></i>
                    <span>
                        Informasi layanan Klinikalya
                    </span>
                </div>
            </div>
        </div>
        <!-- GARIS PEMISAH -->
        <hr class="footer-divider">
        <!-- COPYRIGHT -->
        <div class="row align-items-center">
            <div class="col-md-8 footer-bottom text-center text-md-start">
                &copy; <?= date('Y') ?>
                <strong class="text-white">Klinikalya</strong>.
                All Rights Reserved.
            </div>
            <div class="col-md-4 text-center text-md-end mt-3 mt-md-0">
                <a href="#" class="footer-top"
                   aria-label="Kembali ke atas"
                   title="Kembali ke atas">
                    <i class="bi bi-arrow-up"></i>
                </a>
            </div>
        </div>
    </div>
</footer>
