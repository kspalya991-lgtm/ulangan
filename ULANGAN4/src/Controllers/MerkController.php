<?php
namespace App\Controllers;
use App\Models\Merk;
class MerkController
{
    private Merk $merkModel;
    public function __construct(Merk $merkModel)
    {
        $this->merkModel = $merkModel;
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
    // VALIDASI DATA MERK
    // =====================================================
    private function validasiMerk(
        string $namamerk
    ): ?string {
        if ($namamerk === '') {
            return 'Nama merk wajib diisi.';
        }
        if (mb_strlen($namamerk) > 100) {
            return 'Nama merk maksimal 100 karakter.';
        }
        return null;
    }
    // =====================================================
    // INDEX
    // =====================================================
    public function index(): void
    {
        $this->checkLogin();
        $dataMerk = $this->merkModel->getAll();
        $statistik = $this->merkModel->getStatistics();
        require VIEW_PATH . 'Merk/index.php';
    }
    // =====================================================
    // CREATE
    // =====================================================
    public function create(): void
    {
        $this->checkLogin();
        require VIEW_PATH . 'Merk/create.php';
    }
    // =====================================================
    // STORE
    // =====================================================
    public function store(): void
    {
        $this->checkPost();
        $namamerk = trim($_POST['namamerk'] ?? '');
        $error = $this->validasiMerk($namamerk);
        if ($error !== null) {
            $this->flashRedirect(
                $error,
                'danger',
                'index.php?module=merk&action=create'
            );
        }
        try {
            $success = $this->merkModel->create(
                $namamerk
            );
            if (!$success) {
                throw new \RuntimeException(
                    'Data merk gagal disimpan.'
                );
            }
            $this->flashRedirect(
                'Data merk berhasil ditambahkan.',
                'success',
                'index.php?module=merk&action=index'
            );
        } catch (\Throwable $e) {
            $this->handleError(
                $e,
                'Data merk gagal ditambahkan. Periksa kembali nama merk.'
            );
            $this->redirect(
                'index.php?module=merk&action=create'
            );
        }
    }
    // =====================================================
    // SHOW
    // =====================================================
    public function show(): void
    {
        $this->checkLogin();
        $idmerk = (int) ($_GET['id'] ?? 0);
        $merk = $this->merkModel->getById($idmerk);
        if (!$merk) {
            $this->flashRedirect(
                'Data merk tidak ditemukan.',
                'danger',
                'index.php?module=merk&action=index'
            );
        }
        $dataObat = $this->merkModel
                         ->getObatByMerk($idmerk);
        require VIEW_PATH . 'Merk/show.php';
    }
    // =====================================================
    // EDIT
    // =====================================================
    public function edit(): void
    {
        $this->checkLogin();
        $idmerk = (int) ($_GET['id'] ?? 0);
        $merk = $this->merkModel->getById($idmerk);
        if (!$merk) {
            $this->flashRedirect(
                'Data merk tidak ditemukan.',
                'danger',
                'index.php?module=merk&action=index'
            );
        }
        $dataMerk = $this->merkModel->getAll();
        $statistik = $this->merkModel->getStatistics();
        require VIEW_PATH . 'Merk/edit.php';
    }
    // =====================================================
    // UPDATE
    // =====================================================
    public function update(): void
    {
        $this->checkPost();
        $idmerk = (int) ($_POST['idmerk'] ?? 0);
        $merk = $this->merkModel->getById($idmerk);
        if (!$merk) {
            $this->flashRedirect(
                'Data merk tidak ditemukan.',
                'danger',
                'index.php?module=merk&action=index'
            );
        }
        $namamerk = trim($_POST['namamerk'] ?? '');
        $urlEdit = "index.php?module=merk&action=edit&id={$idmerk}";
        $error = $this->validasiMerk($namamerk);
        if ($error !== null) {
            $this->flashRedirect(
                $error,
                'danger',
                $urlEdit
            );
        }
        try {
            $success = $this->merkModel->update(
                $idmerk,
                $namamerk
            );
            if (!$success) {
                throw new \RuntimeException(
                    'Data merk gagal diperbarui.'
                );
            }
            $this->flashRedirect(
                'Data merk berhasil diperbarui.',
                'success',
                "index.php?module=merk&action=show&id={$idmerk}"
            );
        } catch (\Throwable $e) {
            $this->handleError(
                $e,
                'Data merk gagal diperbarui.'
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
        $idmerk = (int) ($_POST['idmerk'] ?? 0);
        if ($idmerk <= 0) {
            $this->flashRedirect(
                'ID merk tidak valid.',
                'danger',
                'index.php?module=merk&action=index'
            );
        }
        $merk = $this->merkModel->getById($idmerk);
        if (!$merk) {
            $this->flashRedirect(
                'Data merk tidak ditemukan.',
                'danger',
                'index.php?module=merk&action=index'
            );
        }
        try {
            $success = $this->merkModel->delete($idmerk);
            if (!$success) {
                throw new \RuntimeException(
                    'Data merk gagal dihapus.'
                );
            }
            $this->flashRedirect(
                'Data merk berhasil dihapus.',
                'success',
                'index.php?module=merk&action=index'
            );
        } catch (\Throwable $e) {
            $this->handleError(
                $e,
                'Merk tidak dapat dihapus karena masih digunakan oleh data obat.'
            );
            $this->redirect(
                'index.php?module=merk&action=index'
            );
        }
    }
}
