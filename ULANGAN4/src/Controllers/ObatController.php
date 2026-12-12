<?php
namespace App\Controllers;
use App\Models\Obat;
class ObatController
{
    private Obat $obatModel;
    private string $uploadDir;
    public function __construct(Obat $obatModel)
    {
        $this->obatModel = $obatModel;
        $this->uploadDir = BASE_PATH . '/assets/images/obat/';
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
    // VALIDASI DATA OBAT
    // =====================================================
    private function validasiObat(
        int $idmerk,
        int $idkategori,
        string $namaobat,
        int $harga,
        string $tanggalstok,
        int $stok
    ): ?string {
        if ($idmerk <= 0) {
            return 'Merk obat wajib dipilih.';
        }
        if ($idkategori <= 0) {
            return 'Kategori obat wajib dipilih.';
        }
        if ($namaobat === '') {
            return 'Nama obat wajib diisi.';
        }
        if (mb_strlen($namaobat) > 100) {
            return 'Nama obat maksimal 100 karakter.';
        }
        if ($harga < 0) {
            return 'Harga obat tidak boleh kurang dari 0.';
        }
        if ($stok < 0) {
            return 'Stok obat tidak boleh kurang dari 0.';
        }
        if ($tanggalstok !== '') {
            $tanggal = \DateTime::createFromFormat(
                'Y-m-d',
                $tanggalstok
            );
            if (
                !$tanggal ||
                $tanggal->format('Y-m-d') !== $tanggalstok
            ) {
                return 'Format tanggal stok tidak valid.';
            }
        }
        if (!$this->obatModel->getMerkById($idmerk)) {
            return 'Merk obat tidak ditemukan.';
        }
        if (!$this->obatModel->getKategoriById($idkategori)) {
            return 'Kategori obat tidak ditemukan.';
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
        $dataObat = $this->obatModel->getAll();
        $statistik = $this->obatModel->getStatistics();
        require VIEW_PATH . 'Obat/index.php';
    }
    // =====================================================
    // CREATE
    // =====================================================
    public function create(): void
    {
        $this->checkLogin();
        $dataMerk = $this->obatModel->getAllMerk();
        $dataKategori = $this->obatModel->getAllKategori();
        require VIEW_PATH . 'Obat/create.php';
    }
    // =====================================================
    // STORE
    // =====================================================
    public function store(): void
    {
        $this->checkPost();
        $idmerk = (int) ($_POST['idmerk'] ?? 0);
        $idkategori = (int) ($_POST['idkategori'] ?? 0);
        $namaobat = trim($_POST['namaobat'] ?? '');
        $harga = (int) ($_POST['harga'] ?? 0);
        $tanggalstok = trim($_POST['tanggalstok'] ?? '');
        $stok = (int) ($_POST['stok'] ?? 0);
        $error = $this->validasiObat(
            $idmerk,
            $idkategori,
            $namaobat,
            $harga,
            $tanggalstok,
            $stok
        );
        if ($error !== null) {
            $this->flashRedirect(
                $error,
                'danger',
                'index.php?module=obat&action=create'
            );
        }
        $foto = null;
        try {
            $foto = $this->uploadFoto();
            $success = $this->obatModel->create(
                $idmerk,
                $idkategori,
                $namaobat,
                $harga,
                $tanggalstok !== '' ? $tanggalstok : null,
                $stok,
                $foto
            );
            if (!$success) {
                throw new \RuntimeException(
                    'Data obat gagal disimpan.'
                );
            }
            $this->flashRedirect(
                'Data obat berhasil ditambahkan.',
                'success',
                'index.php?module=obat&action=index'
            );
        } catch (\Throwable $e) {
            $this->hapusFoto($foto);
            $this->handleError(
                $e,
                'Data obat gagal ditambahkan. Periksa kembali data dan foto.'
            );
            $this->redirect(
                'index.php?module=obat&action=create'
            );
        }
    }
    // =====================================================
    // SHOW
    // =====================================================
    public function show(): void
    {
        $this->checkLogin();
        $idobat = (int) ($_GET['id'] ?? 0);
        $obat = $this->obatModel->getById($idobat);
        if (!$obat) {
            $this->flashRedirect(
                'Data obat tidak ditemukan.',
                'danger',
                'index.php?module=obat&action=index'
            );
        }
        require VIEW_PATH . 'Obat/show.php';
    }
    // =====================================================
    // EDIT
    // =====================================================
    public function edit(): void
    {
        $this->checkLogin();
        $idobat = (int) ($_GET['id'] ?? 0);
        $obat = $this->obatModel->getById($idobat);
        if (!$obat) {
            $this->flashRedirect(
                'Data obat tidak ditemukan.',
                'danger',
                'index.php?module=obat&action=index'
            );
        }
        $dataMerk = $this->obatModel->getAllMerk();
        $dataKategori = $this->obatModel->getAllKategori();
        require VIEW_PATH . 'Obat/edit.php';
    }
    // =====================================================
    // UPDATE
    // =====================================================
    public function update(): void
    {
        $this->checkPost();
        $idobat = (int) ($_POST['idobat'] ?? 0);
        $obat = $this->obatModel->getById($idobat);
        if (!$obat) {
            $this->flashRedirect(
                'Data obat tidak ditemukan.',
                'danger',
                'index.php?module=obat&action=index'
            );
        }
        $idmerk = (int) ($_POST['idmerk'] ?? 0);
        $idkategori = (int) ($_POST['idkategori'] ?? 0);
        $namaobat = trim($_POST['namaobat'] ?? '');
        $harga = (int) ($_POST['harga'] ?? 0);
        $tanggalstok = trim($_POST['tanggalstok'] ?? '');
        $stok = (int) ($_POST['stok'] ?? 0);
        $urlEdit = "index.php?module=obat&action=edit&id={$idobat}";
        $error = $this->validasiObat(
            $idmerk,
            $idkategori,
            $namaobat,
            $harga,
            $tanggalstok,
            $stok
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
            $foto = $fotoBaru ?? $obat['foto'];
            $success = $this->obatModel->update(
                $idobat,
                $idmerk,
                $idkategori,
                $namaobat,
                $harga,
                $tanggalstok !== '' ? $tanggalstok : null,
                $stok,
                $foto
            );
            if (!$success) {
                throw new \RuntimeException(
                    'Data obat gagal diperbarui.'
                );
            }
            $databaseUpdated = true;
            // Hapus foto lama setelah database berhasil.
            if ($fotoBaru !== null) {
                $this->hapusFoto($obat['foto']);
            }
            $this->flashRedirect(
                'Data obat berhasil diperbarui.',
                'success',
                "index.php?module=obat&action=show&id={$idobat}"
            );
        } catch (\Throwable $e) {
            if (!$databaseUpdated) {
                $this->hapusFoto($fotoBaru);
            }
            $this->handleError(
                $e,
                'Data obat gagal diperbarui.'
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
        $idobat = (int) ($_POST['idobat'] ?? 0);
        if ($idobat <= 0) {
            $this->flashRedirect(
                'ID obat tidak valid.',
                'danger',
                'index.php?module=obat&action=index'
            );
        }
        $obat = $this->obatModel->getById($idobat);
        if (!$obat) {
            $this->flashRedirect(
                'Data obat tidak ditemukan.',
                'danger',
                'index.php?module=obat&action=index'
            );
        }
        try {
            $success = $this->obatModel->delete($idobat);
            if (!$success) {
                throw new \RuntimeException(
                    'Data obat gagal dihapus.'
                );
            }
            // Hapus foto setelah data berhasil dihapus.
            $this->hapusFoto($obat['foto']);
            $this->flashRedirect(
                'Data obat berhasil dihapus.',
                'success',
                'index.php?module=obat&action=index'
            );
        } catch (\Throwable $e) {
            $this->handleError(
                $e,
                'Obat tidak dapat dihapus karena masih digunakan oleh data detil kunjungan.'
            );
            $this->redirect(
                'index.php?module=obat&action=index'
            );
        }
    }
}
