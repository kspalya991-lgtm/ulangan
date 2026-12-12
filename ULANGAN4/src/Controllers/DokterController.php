<?php
namespace App\Controllers;
use App\Models\Dokter;
class DokterController
{
    private Dokter $dokterModel;
    private string $uploadDir;
    public function __construct(Dokter $dokterModel)
    {
        $this->dokterModel = $dokterModel;
        $this->uploadDir = BASE_PATH . '/assets/images/dokter/';
    }
    // =====================================================
    // PROTEKSI
    // =====================================================
    private function checkLogin(): void
    {
        requireLogin();
    }
    private function checkPost(): void
    {
        $this->checkLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Metode tidak diizinkan.');
        }
        if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            http_response_code(403);
            exit('Token keamanan tidak valid.');
        }
    }
    // =====================================================
    // REDIRECT DAN FLASH
    // =====================================================
    private function redirect(string $url): void
    {
        header("Location: {$url}");
        exit;
    }
    private function flashRedirect(
        string $message,
        string $type,
        string $url
    ): void {
        setFlash($type, $message);
        $this->redirect($url);
    }
    private function handleError(
        \Throwable $e,
        string $message
    ): void {
        error_log($e->getMessage());
        setFlash('danger', $message);
    }
    // =====================================================
    // VALIDASI DATA DOKTER
    // =====================================================
    private function validasiDokter(
        string $namadokter,
        string $spesialis,
        string $nohp
    ): ?string {
        if ($namadokter === '') {
            return 'Nama dokter wajib diisi.';
        }
        if (mb_strlen($namadokter) > 100) {
            return 'Nama dokter maksimal 100 karakter.';
        }
        if (mb_strlen($spesialis) > 100) {
            return 'Spesialis maksimal 100 karakter.';
        }
        if ($nohp !== '' && mb_strlen($nohp) > 15) {
            return 'Nomor HP maksimal 15 karakter.';
        }
        return null;
    }
    // =====================================================
    // UPLOAD FOTO
    // =====================================================
    private function uploadFoto(): ?string
    {
        if (!isset($_FILES['foto'])) {
            return null;
        }
        $file = $_FILES['foto'];
        if ($file['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new \RuntimeException('Upload foto gagal.');
        }
        if ($file['size'] > 2 * 1024 * 1024) {
            throw new \RuntimeException(
                'Ukuran foto maksimal 2 MB.'
            );
        }
        if (!is_uploaded_file($file['tmp_name'])) {
            throw new \RuntimeException(
                'File upload tidak valid.'
            );
        }
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp'
        ];
        if (!isset($allowed[$mime])) {
            throw new \RuntimeException(
                'Format foto harus JPG, PNG, atau WEBP.'
            );
        }
        if (
            !is_dir($this->uploadDir) &&
            !mkdir($this->uploadDir, 0755, true) &&
            !is_dir($this->uploadDir)
        ) {
            throw new \RuntimeException(
                'Folder penyimpanan foto tidak tersedia.'
            );
        }
        $filename = bin2hex(random_bytes(16))
                  . '.'
                  . $allowed[$mime];
        $destination = $this->uploadDir . $filename;
        if (!move_uploaded_file(
            $file['tmp_name'],
            $destination
        )) {
            throw new \RuntimeException(
                'Foto gagal disimpan.'
            );
        }
        return $filename;
    }
    // =====================================================
    // HAPUS FOTO
    // =====================================================
    private function hapusFoto(?string $filename): void
    {
        if (!$filename) {
            return;
        }
        $path = $this->uploadDir . basename($filename);
        if (is_file($path)) {
            unlink($path);
        }
    }
    // =====================================================
    // INDEX
    // =====================================================
    public function index(): void
    {
        $this->checkLogin();
        $dataDokter = $this->dokterModel->getAll();
        $statistik = $this->dokterModel->getStatistics();
        require VIEW_PATH . 'Dokter/index.php';
    }
    // =====================================================
    // CREATE
    // =====================================================
    public function create(): void
    {
        $this->checkLogin();
        require VIEW_PATH . 'Dokter/create.php';
    }
    // =====================================================
    // STORE
    // =====================================================
    public function store(): void
    {
        $this->checkPost();
        $namadokter = trim($_POST['namadokter'] ?? '');
        $spesialis = trim($_POST['spesialis'] ?? '');
        $nohp = trim($_POST['nohp'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');
        $error = $this->validasiDokter(
            $namadokter,
            $spesialis,
            $nohp
        );
        if ($error !== null) {
            $this->flashRedirect(
                $error,
                'danger',
                'index.php?module=dokter&action=create'
            );
        }
        $foto = null;
        try {
            $foto = $this->uploadFoto();
            $success = $this->dokterModel->create(
                $namadokter,
                $spesialis !== '' ? $spesialis : null,
                $nohp !== '' ? $nohp : null,
                $alamat !== '' ? $alamat : null,
                $foto
            );
            if (!$success) {
                throw new \RuntimeException(
                    'Data dokter gagal disimpan.'
                );
            }
            $this->flashRedirect(
                'Data dokter berhasil ditambahkan.',
                'success',
                'index.php?module=dokter&action=index'
            );
        } catch (\Throwable $e) {
            $this->hapusFoto($foto);
            $this->handleError(
                $e,
                'Data dokter gagal ditambahkan. Periksa kembali data dan foto.'
            );
            $this->redirect(
                'index.php?module=dokter&action=create'
            );
        }
    }
    // =====================================================
    // SHOW
    // =====================================================
    public function show(): void
    {
        $this->checkLogin();
        $iddokter = (int) ($_GET['id'] ?? 0);
        $dokter = $this->dokterModel->getById($iddokter);
        if (!$dokter) {
            $this->flashRedirect(
                'Data dokter tidak ditemukan.',
                'danger',
                'index.php?module=dokter&action=index'
            );
        }
        $jadwal = $this->dokterModel
                       ->getRiwayatJadwal($iddokter);
        $kunjungan = $this->dokterModel
                          ->getRiwayatKunjungan($iddokter);
        $pendaftaran = $this->dokterModel
                            ->getRiwayatPendaftaran($iddokter);
        require VIEW_PATH . 'Dokter/show.php';
    }
    // =====================================================
    // EDIT
    // =====================================================
    public function edit(): void
    {
        $this->checkLogin();
        $iddokter = (int) ($_GET['id'] ?? 0);
        $dokter = $this->dokterModel->getById($iddokter);
        if (!$dokter) {
            $this->flashRedirect(
                'Data dokter tidak ditemukan.',
                'danger',
                'index.php?module=dokter&action=index'
            );
        }
        require VIEW_PATH . 'Dokter/edit.php';
    }
    // =====================================================
    // UPDATE
    // =====================================================
    public function update(): void
    {
        $this->checkPost();
        $iddokter = (int) ($_POST['iddokter'] ?? 0);
        $dokter = $this->dokterModel->getById($iddokter);
        if (!$dokter) {
            $this->flashRedirect(
                'Data dokter tidak ditemukan.',
                'danger',
                'index.php?module=dokter&action=index'
            );
        }
        $namadokter = trim($_POST['namadokter'] ?? '');
        $spesialis = trim($_POST['spesialis'] ?? '');
        $nohp = trim($_POST['nohp'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');
        $urlEdit = "index.php?module=dokter&action=edit&id={$iddokter}";
        $error = $this->validasiDokter(
            $namadokter,
            $spesialis,
            $nohp
        );
        if ($error !== null) {
            $this->flashRedirect(
                $error,
                'danger',
                $urlEdit
            );
        }
        $fotoBaru = null;
        $databaseUpdated = false;
        try {
            $fotoBaru = $this->uploadFoto();
            // Gunakan foto lama jika tidak upload foto baru.
            $foto = $fotoBaru ?? $dokter['foto'];
            $success = $this->dokterModel->update(
                $iddokter,
                $namadokter,
                $spesialis !== '' ? $spesialis : null,
                $nohp !== '' ? $nohp : null,
                $alamat !== '' ? $alamat : null,
                $foto
            );
            if (!$success) {
                throw new \RuntimeException(
                    'Data dokter gagal diperbarui.'
                );
            }
            $databaseUpdated = true;
            // Hapus foto lama setelah database berhasil.
            if ($fotoBaru !== null) {
                $this->hapusFoto($dokter['foto']);
            }
            $this->flashRedirect(
                'Data dokter berhasil diperbarui.',
                'success',
                "index.php?module=dokter&action=show&id={$iddokter}"
            );
        } catch (\Throwable $e) {
            // Jangan hapus foto baru jika database
            // sudah menyimpan nama file tersebut.
            if (!$databaseUpdated) {
                $this->hapusFoto($fotoBaru);
            }
            $this->handleError(
                $e,
                'Data dokter gagal diperbarui.'
            );
            $this->redirect($urlEdit);
        }
    }
    // =====================================================
    // DELETE
    // =====================================================
    public function delete(): void
    {
        $this->checkPost();
        $iddokter = (int) ($_POST['iddokter'] ?? 0);
        if ($iddokter <= 0) {
            $this->flashRedirect(
                'ID dokter tidak valid.',
                'danger',
                'index.php?module=dokter&action=index'
            );
        }
        $dokter = $this->dokterModel->getById($iddokter);
        if (!$dokter) {
            $this->flashRedirect(
                'Data dokter tidak ditemukan.',
                'danger',
                'index.php?module=dokter&action=index'
            );
        }
        try {
            $success = $this->dokterModel->delete($iddokter);
            if (!$success) {
                throw new \RuntimeException(
                    'Data dokter gagal dihapus.'
                );
            }
            // Hapus foto setelah data berhasil dihapus.
            $this->hapusFoto($dokter['foto']);
            $this->flashRedirect(
                'Data dokter berhasil dihapus.',
                'success',
                'index.php?module=dokter&action=index'
            );
        } catch (\Throwable $e) {
            $this->handleError(
                $e,
                'Dokter tidak dapat dihapus karena masih memiliki relasi jadwal dokter, kunjungan, atau pendaftaran checkup.'
            );
            $this->redirect(
                'index.php?module=dokter&action=index'
            );
        }
    }
}
