<?php
namespace App\Controllers;
use App\Models\Pasien;
class PasienController
{
    private Pasien $pasienModel;
    private string $uploadDir;
    public function __construct(Pasien $pasienModel)
    {
        $this->pasienModel = $pasienModel;
        $this->uploadDir = BASE_PATH . '/assets/images/pasien/';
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
    // VALIDASI DATA PASIEN
    // =====================================================
    private function validasiPasien(
        string $namapasien,
        string $nohp
    ): ?string {
        if ($namapasien === '') {
            return 'Nama pasien wajib diisi.';
        }
        if (mb_strlen($namapasien) > 100) {
            return 'Nama pasien maksimal 100 karakter.';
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
        $dataPasien = $this->pasienModel->getAll();
        $statistik = $this->pasienModel->getStatistics();
        require VIEW_PATH . 'Pasien/index.php';
    }
    // =====================================================
    // CREATE
    // =====================================================
    public function create(): void
    {
        $this->checkLogin();
        require VIEW_PATH . 'Pasien/create.php';
    }
    // =====================================================
    // STORE
    // =====================================================
    public function store(): void
    {
        $this->checkPost();
        $namapasien = trim($_POST['namapasien'] ?? '');
        $nohp = trim($_POST['nohp'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');
        $error = $this->validasiPasien(
            $namapasien,
            $nohp
        );
        if ($error !== null) {
            $this->flashRedirect(
                $error,
                'danger',
                'index.php?module=pasien&action=create'
            );
        }
        $foto = null;
        try {
            $foto = $this->uploadFoto();
            $success = $this->pasienModel->create(
                $namapasien,
                $nohp !== '' ? $nohp : null,
                $alamat !== '' ? $alamat : null,
                $foto
            );
            if (!$success) {
                throw new \RuntimeException(
                    'Data pasien gagal disimpan.'
                );
            }
            $this->flashRedirect(
                'Data pasien berhasil ditambahkan.',
                'success',
                'index.php?module=pasien&action=index'
            );
        } catch (\Throwable $e) {
            $this->hapusFoto($foto);
            $this->handleError(
                $e,
                'Data pasien gagal ditambahkan. Periksa kembali data dan foto.'
            );
            $this->redirect(
                'index.php?module=pasien&action=create'
            );
        }
    }
    // =====================================================
    // SHOW
    // =====================================================
    public function show(): void
    {
        $this->checkLogin();
        $idpasien = (int) ($_GET['id'] ?? 0);
        $pasien = $this->pasienModel->getById($idpasien);
        if (!$pasien) {
            $this->flashRedirect(
                'Data pasien tidak ditemukan.',
                'danger',
                'index.php?module=pasien&action=index'
            );
        }
        $kunjungan = $this->pasienModel
                          ->getRiwayatKunjungan($idpasien);
        $pendaftaran = $this->pasienModel
                            ->getRiwayatPendaftaran($idpasien);
        require VIEW_PATH . 'Pasien/show.php';
    }
    // =====================================================
    // EDIT
    // =====================================================
    public function edit(): void
    {
        $this->checkLogin();
        $idpasien = (int) ($_GET['id'] ?? 0);
        $pasien = $this->pasienModel->getById($idpasien);
        if (!$pasien) {
            $this->flashRedirect(
                'Data pasien tidak ditemukan.',
                'danger',
                'index.php?module=pasien&action=index'
            );
        }
        require VIEW_PATH . 'Pasien/edit.php';
    }
    // =====================================================
    // UPDATE
    // =====================================================
    public function update(): void
    {
        $this->checkPost();
        $idpasien = (int) ($_POST['idpasien'] ?? 0);
        $pasien = $this->pasienModel->getById($idpasien);
        if (!$pasien) {
            $this->flashRedirect(
                'Data pasien tidak ditemukan.',
                'danger',
                'index.php?module=pasien&action=index'
            );
        }
        $namapasien = trim($_POST['namapasien'] ?? '');
        $nohp = trim($_POST['nohp'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');
        $urlEdit = "index.php?module=pasien&action=edit&id={$idpasien}";
        $error = $this->validasiPasien(
            $namapasien,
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
            $foto = $fotoBaru ?? $pasien['foto'];
            $success = $this->pasienModel->update(
                $idpasien,
                $namapasien,
                $nohp !== '' ? $nohp : null,
                $alamat !== '' ? $alamat : null,
                $foto
            );
            if (!$success) {
                throw new \RuntimeException(
                    'Data pasien gagal diperbarui.'
                );
            }
            $databaseUpdated = true;
            // Hapus foto lama setelah database berhasil.
            if ($fotoBaru !== null) {
                $this->hapusFoto($pasien['foto']);
            }
            $this->flashRedirect(
                'Data pasien berhasil diperbarui.',
                'success',
                "index.php?module=pasien&action=show&id={$idpasien}"
            );
        } catch (\Throwable $e) {
            // Jangan hapus foto baru jika database
            // sudah menyimpan nama file tersebut.
            if (!$databaseUpdated) {
                $this->hapusFoto($fotoBaru);
            }
            $this->handleError(
                $e,
                'Data pasien gagal diperbarui.'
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
        $idpasien = (int) ($_POST['idpasien'] ?? 0);
        if ($idpasien <= 0) {
            $this->flashRedirect(
                'ID pasien tidak valid.',
                'danger',
                'index.php?module=pasien&action=index'
            );
        }
        $pasien = $this->pasienModel->getById($idpasien);
        if (!$pasien) {
            $this->flashRedirect(
                'Data pasien tidak ditemukan.',
                'danger',
                'index.php?module=pasien&action=index'
            );
        }
        try {
            $success = $this->pasienModel->delete($idpasien);
            if (!$success) {
                throw new \RuntimeException(
                    'Data pasien gagal dihapus.'
                );
            }
            // Hapus foto setelah data berhasil dihapus.
            $this->hapusFoto($pasien['foto']);
            $this->flashRedirect(
                'Data pasien berhasil dihapus.',
                'success',
                'index.php?module=pasien&action=index'
            );
        } catch (\Throwable $e) {
            $this->handleError(
                $e,
                'Pasien tidak dapat dihapus karena masih memiliki riwayat kunjungan atau pendaftaran checkup.'
            );
            $this->redirect(
                'index.php?module=pasien&action=index'
            );
        }
    }
}
