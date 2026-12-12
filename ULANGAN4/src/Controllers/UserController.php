<?php
namespace App\Controllers;
use App\Models\User;
class UserController
{
    private User $userModel;
    private string $uploadDir;
    public function __construct(User $userModel)
    {
        $this->userModel = $userModel;
        $this->uploadDir = BASE_PATH . '/assets/images/user/';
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
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Metode tidak diizinkan.');
        }
        if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            http_response_code(403);
            exit('Token keamanan tidak valid.');
        }
    }
    private function redirect(string $url): void
    {
        header("Location: $url");
        exit;
    }
    private function flashRedirect(
        string $message,
        string $type,
        string $url
    ): void {
        setFlash($message, $type);
        $this->redirect($url);
    }
    private function validasiProfil(
        string $namauser,
        string $username,
        string $nohp
    ): ?string {
        if ($namauser === '' || $username === '') {
            return 'Nama dan username wajib diisi.';
        }
        if (mb_strlen($namauser) > 100) {
            return 'Nama maksimal 100 karakter.';
        }
        if (mb_strlen($username) > 50) {
            return 'Username maksimal 50 karakter.';
        }
        if (!preg_match('/^[a-zA-Z0-9._-]+$/', $username)) {
            return 'Username hanya boleh menggunakan huruf, angka, titik, underscore, dan strip.';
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
            'image/png' => 'png',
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
    private function handleError(
        \Throwable $e,
        string $message
    ): void {
        error_log($e->getMessage());
        setFlash($message, 'danger');
    }
    // =====================================================
    // INDEX
    // =====================================================
    public function index(): void
    {
        $this->checkLogin();
        $dataUser = $this->userModel->getAll();
        $statistik = $this->userModel->getStatistics();
        require VIEW_PATH . '/User/index.php';
    }
    // =====================================================
    // CREATE
    // =====================================================
    public function create(): void
    {
        $this->checkLogin();
        require VIEW_PATH . '/User/create.php';
    }
    // =====================================================
    // STORE
    // =====================================================
    public function store(): void
    {
        $this->checkLogin();
        $this->checkPost();
        $namauser = trim($_POST['namauser'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $konfirmasi = $_POST['konfirmasi_password'] ?? '';
        $nohp = trim($_POST['nohp'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');
        $error = $this->validasiProfil(
            $namauser,
            $username,
            $nohp
        );
        if ($error !== null) {
            $this->flashRedirect(
                $error,
                'danger',
                'index.php?module=user&action=create'
            );
        }
        if ($password === '' || strlen($password) < 8) {
            $this->flashRedirect(
                'Password minimal 8 karakter.',
                'danger',
                'index.php?module=user&action=create'
            );
        }
        if ($password !== $konfirmasi) {
            $this->flashRedirect(
                'Konfirmasi password tidak sesuai.',
                'danger',
                'index.php?module=user&action=create'
            );
        }
        if ($this->userModel->usernameExists($username)) {
            $this->flashRedirect(
                'Username sudah digunakan.',
                'danger',
                'index.php?module=user&action=create'
            );
        }
        $foto = null;
        try {
            $foto = $this->uploadFoto();
            $hashPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );
            $success = $this->userModel->create(
                $namauser,
                $username,
                $hashPassword,
                $nohp !== '' ? $nohp : null,
                $alamat !== '' ? $alamat : null,
                $foto
            );
            if (!$success) {
                throw new \RuntimeException(
                    'Data user gagal disimpan.'
                );
            }
            setFlash(
                'Pengguna berhasil ditambahkan.',
                'success'
            );
            $this->redirect('index.php?module=user');
        } catch (\Throwable $e) {
            $this->hapusFoto($foto);
            $this->handleError(
                $e,
                'Pengguna gagal ditambahkan. Periksa kembali data dan foto.'
            );
            $this->redirect(
                'index.php?module=user&action=create'
            );
        }
    }
    // =====================================================
    // SHOW
    // =====================================================
    public function show(): void
    {
        $this->checkLogin();
        $iduser = (int) ($_GET['id'] ?? 0);
        $user = $this->userModel->getById($iduser);
        if (!$user) {
            $this->flashRedirect(
                'Data pengguna tidak ditemukan.',
                'danger',
                'index.php?module=user'
            );
        }
        require VIEW_PATH . '/User/show.php';
    }
    // =====================================================
    // EDIT
    // =====================================================
    public function edit(): void
    {
        $this->checkLogin();
        $iduser = (int) ($_GET['id'] ?? 0);
        $user = $this->userModel->getById($iduser);
        if (!$user) {
            $this->flashRedirect(
                'Data pengguna tidak ditemukan.',
                'danger',
                'index.php?module=user'
            );
        }
        require VIEW_PATH . '/User/edit.php';
    }
    // =====================================================
    // UPDATE
    // =====================================================
    public function update(): void
    {
        $this->checkLogin();
        $this->checkPost();
        $iduser = (int) ($_POST['iduser'] ?? 0);
        $user = $this->userModel->getById($iduser);
        if (!$user) {
            $this->flashRedirect(
                'Data pengguna tidak ditemukan.',
                'danger',
                'index.php?module=user'
            );
        }
        $namauser = trim($_POST['namauser'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $nohp = trim($_POST['nohp'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');
        $urlEdit = "index.php?module=user&action=edit&id=$iduser";
        $error = $this->validasiProfil(
            $namauser,
            $username,
            $nohp
        );
        if ($error !== null) {
            $this->flashRedirect(
                $error,
                'danger',
                $urlEdit
            );
        }
        if ($this->userModel->usernameExists(
            $username,
            $iduser
        )) {
            $this->flashRedirect(
                'Username sudah digunakan pengguna lain.',
                'danger',
                $urlEdit
            );
        }
        $fotoBaru = null;
        $databaseUpdated = false;
        try {
            $fotoBaru = $this->uploadFoto();
            // Pertahankan foto lama jika tidak ada upload baru.
            $foto = $fotoBaru ?? $user['foto'];
            $success = $this->userModel->update(
                $iduser,
                $namauser,
                $username,
                $nohp !== '' ? $nohp : null,
                $alamat !== '' ? $alamat : null,
                $foto
            );
            if (!$success) {
                throw new \RuntimeException(
                    'Data pengguna gagal diperbarui.'
                );
            }
            $databaseUpdated = true;
            // Hapus foto lama setelah database berhasil.
            if ($fotoBaru !== null) {
                $this->hapusFoto($user['foto']);
            }
            // Perbarui session akun yang sedang login.
            if ($iduser === (int) ($_SESSION['iduser'] ?? 0)) {
                $_SESSION['namauser'] = $namauser;
                $_SESSION['username'] = $username;
                $_SESSION['foto'] = $foto;
            }
            $this->flashRedirect(
                'Data pengguna berhasil diperbarui.',
                'success',
                "index.php?module=user&action=show&id=$iduser"
            );
        } catch (\Throwable $e) {
            // Jangan hapus foto baru jika database sudah
            // berhasil menyimpan nama file foto tersebut.
            if (!$databaseUpdated) {
                $this->hapusFoto($fotoBaru);
            }
            $this->handleError(
                $e,
                'Data pengguna gagal diperbarui.'
            );
            $this->redirect($urlEdit);
        }
    }
    // =====================================================
    // UPDATE PASSWORD
    // =====================================================
    public function updatePassword(): void
    {
        $this->checkLogin();
        $this->checkPost();
        $iduser = (int) ($_POST['iduser'] ?? 0);
        $user = $this->userModel->getById($iduser);
        if (!$user) {
            $this->flashRedirect(
                'Data pengguna tidak ditemukan.',
                'danger',
                'index.php?module=user'
            );
        }
        $password = $_POST['password'] ?? '';
        $konfirmasi = $_POST['konfirmasi_password'] ?? '';
        $urlEdit = "index.php?module=user&action=edit&id=$iduser";
        if (strlen($password) < 8) {
            $this->flashRedirect(
                'Password minimal 8 karakter.',
                'danger',
                $urlEdit
            );
        }
        if ($password !== $konfirmasi) {
            $this->flashRedirect(
                'Konfirmasi password tidak sesuai.',
                'danger',
                $urlEdit
            );
        }
        $hashPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );
        try {
            $success = $this->userModel->updatePassword(
                $iduser,
                $hashPassword
            );
            if (!$success) {
                throw new \RuntimeException(
                    'Password gagal diperbarui.'
                );
            }
            $this->flashRedirect(
                'Password berhasil diperbarui.',
                'success',
                $urlEdit
            );
        } catch (\Throwable $e) {
            $this->handleError(
                $e,
                'Password gagal diperbarui.'
            );
            $this->redirect($urlEdit);
        }
    }
    // =====================================================
    // DELETE
    // =====================================================
    public function delete(): void
    {
        $this->checkLogin();
        $this->checkPost();
        $iduser = (int) ($_POST['iduser'] ?? 0);
        if ($iduser <= 0) {
            $this->flashRedirect(
                'ID pengguna tidak valid.',
                'danger',
                'index.php?module=user'
            );
        }
        // Akun yang sedang digunakan tidak boleh dihapus.
        if ($iduser === (int) ($_SESSION['iduser'] ?? 0)) {
            $this->flashRedirect(
                'Anda tidak dapat menghapus akun yang sedang digunakan.',
                'danger',
                'index.php?module=user'
            );
        }
        $user = $this->userModel->getById($iduser);
        if (!$user) {
            $this->flashRedirect(
                'Data pengguna tidak ditemukan.',
                'danger',
                'index.php?module=user'
            );
        }
        try {
            $success = $this->userModel->delete($iduser);
            if (!$success) {
                throw new \RuntimeException(
                    'Pengguna gagal dihapus.'
                );
            }
            // Foto hanya dihapus jika database berhasil.
            $this->hapusFoto($user['foto']);
            $this->flashRedirect(
                'Pengguna berhasil dihapus.',
                'success',
                'index.php?module=user'
            );
        } catch (\Throwable $e) {
            $this->handleError(
                $e,
                'Pengguna tidak dapat dihapus. Kemungkinan akun masih digunakan pada data kunjungan.'
            );
            $this->redirect('index.php?module=user');
        }
    }
}
