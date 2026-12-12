<?php
namespace App\Controllers;
use App\Models\Kategori;
class KategoriController
{
    private Kategori $kategoriModel;
    public function __construct(Kategori $kategoriModel)
    {
        $this->kategoriModel = $kategoriModel;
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
    // VALIDASI DATA KATEGORI
    // =====================================================
    private function validasiKategori(
        string $namakategori
    ): ?string {
        if ($namakategori === '') {
            return 'Nama kategori wajib diisi.';
        }
        if (mb_strlen($namakategori) > 100) {
            return 'Nama kategori maksimal 100 karakter.';
        }
        return null;
    }
    // =====================================================
    // INDEX
    // =====================================================
    public function index(): void
    {
        $this->checkLogin();
        $dataKategori = $this->kategoriModel->getAll();
        $statistik = $this->kategoriModel->getStatistics();
        require VIEW_PATH . 'Kategori/index.php';
    }
    // =====================================================
    // STORE
    // =====================================================
    public function store(): void
    {
        $this->checkPost();
        $namakategori = trim($_POST['namakategori'] ?? '');
        $error = $this->validasiKategori($namakategori);
        if ($error !== null) {
            $this->flashRedirect(
                $error,
                'danger',
                'index.php?module=kategori&action=index'
            );
        }
        try {
            $success = $this->kategoriModel->create(
                $namakategori
            );
            if (!$success) {
                throw new \RuntimeException(
                    'Data kategori gagal disimpan.'
                );
            }
            $this->flashRedirect(
                'Data kategori berhasil ditambahkan.',
                'success',
                'index.php?module=kategori&action=index'
            );
        } catch (\Throwable $e) {
            $this->handleError(
                $e,
                'Data kategori gagal ditambahkan. Periksa kembali nama kategori.'
            );
            $this->redirect(
                'index.php?module=kategori&action=index'
            );
        }
    }
    // =====================================================
    // SHOW
    // =====================================================
    public function show(): void
    {
        $this->checkLogin();
        $idkategori = (int) ($_GET['id'] ?? 0);
        $kategori = $this->kategoriModel->getById($idkategori);
        if (!$kategori) {
            $this->flashRedirect(
                'Data kategori tidak ditemukan.',
                'danger',
                'index.php?module=kategori&action=index'
            );
     d   }
        $dataObat = $this->kategoriModel
                         ->getObatByKategori($idkategori);
        require VIEW_PATH . 'Kategori/show.php';
    }
    // =====================================================
    // EDIT
    // =====================================================
    public function edit(): void
    {
        $this->checkLogin();
        $idkategori = (int) ($_GET['id'] ?? 0);
        $kategori = $this->kategoriModel->getById($idkategori);
        if (!$kategori) {
            $this->flashRedirect(
                'Data kategori tidak ditemukan.',
                'danger',
                'index.php?module=kategori&action=index'
            );
        }
        $dataKategori = $this->kategoriModel->getAll();
        $statistik = $this->kategoriModel->getStatistics();
        require VIEW_PATH . 'Kategori/edit.php';
    }
    // =====================================================
    // UPDATE
    // =====================================================
    public function update(): void
    {
        $this->checkPost();
        $idkategori = (int) ($_POST['idkategori'] ?? 0);
        $kategori = $this->kategoriModel->getById($idkategori);
        if (!$kategori) {
            $this->flashRedirect(
                'Data kategori tidak ditemukan.',
                'danger',
                'index.php?module=kategori&action=index'
            );
        }
        $namakategori = trim($_POST['namakategori'] ?? '');
        $urlEdit = "index.php?module=kategori&action=edit&id={$idkategori}";
        $error = $this->validasiKategori($namakategori);
        if ($error !== null) {
            $this->flashRedirect(
                $error,
                'danger',
                $urlEdit
            );
        }
        try {
            $success = $this->kategoriModel->update(
                $idkategori,
                $namakategori
            );
            if (!$success) {
                throw new \RuntimeException(
                    'Data kategori gagal diperbarui.'
                );
            }
            $this->flashRedirect(
                'Data kategori berhasil diperbarui.',
                'success',
                "index.php?module=kategori&action=show&id={$idkategori}"
            );
        } catch (\Throwable $e) {
            $this->handleError(
                $e,
                'Data kategori gagal diperbarui.'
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
        $idkategori = (int) ($_POST['idkategori'] ?? 0);
        if ($idkategori <= 0) {
            $this->flashRedirect(
                'ID kategori tidak valid.',
                'danger',
                'index.php?module=kategori&action=index'
            );
        }
        $kategori = $this->kategoriModel->getById($idkategori);
        if (!$kategori) {
            $this->flashRedirect(
                'Data kategori tidak ditemukan.',
                'danger',
                'index.php?module=kategori&action=index'
            );
        }
        try {
            $success = $this->kategoriModel->delete($idkategori);
            if (!$success) {
                throw new \RuntimeException(
                    'Data kategori gagal dihapus.'
                );
            }
            $this->flashRedirect(
                'Data kategori berhasil dihapus.',
                'success',
                'index.php?module=kategori&action=index'
            );
        } catch (\Throwable $e) {
            $this->handleError(
                $e,
                'Kategori tidak dapat dihapus karena masih digunakan oleh data obat.'
            );
            $this->redirect(
                'index.php?module=kategori&action=index'
            );
        }
    }
}
