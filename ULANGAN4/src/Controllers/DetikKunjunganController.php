<?php
namespace App\Controllers;
use App\Models\DetilKunjungan;
use App\Models\Kunjungan;
use App\Models\Obat;
class DetilKunjunganController
{
    private DetilKunjungan $detilModel;
    private Kunjungan $kunjunganModel;
    private Obat $obatModel;
    public function __construct(
        DetilKunjungan $detilModel,
        Kunjungan $kunjunganModel,
        Obat $obatModel
    ) {
        $this->detilModel = $detilModel;
        $this->kunjunganModel = $kunjunganModel;
        $this->obatModel = $obatModel;
    }
    private function redirect(string $url): void
    {
        header("Location: " . $url);
        exit;
    }
    private function sinkronkanTotal(int $idkunjungan): void
    {
        $total = $this->detilModel->getTotalByKunjungan(
            $idkunjungan
        );
        $dataKunjungan = $this->kunjunganModel->getById(
            $idkunjungan
        );
        if (!$dataKunjungan) {
            throw new \RuntimeException(
                'Data kunjungan tidak ditemukan.'
            );
        }
        $jumlahbayar = (int) $dataKunjungan['jumlahbayar'];
        if (!$this->kunjunganModel->updateTotalDanPembayaran(
            $idkunjungan,
            $total,
            $jumlahbayar
        )) {
            throw new \RuntimeException(
                'Total dan pembayaran gagal diperbarui.'
            );
        }
    }
    public function index(): void
    {
        $dataDetil = $this->detilModel->getAll();
        require __DIR__ . '/../../views/DetilKunjungan/index.php';
    }
    public function create(): void
    {
        $idkunjungan = (int) ($_GET['idkunjungan'] ?? 0);
        $dataKunjungan = $this->kunjunganModel->getById(
            $idkunjungan
        );
        if (!$dataKunjungan) {
            setFlash('danger', 'Data kunjungan tidak ditemukan.');
            $this->redirect(
                'index.php?module=kunjungan&action=index'
            );
        }
        $dataObat = $this->obatModel->getAll();
        require __DIR__ . '/../../views/DetilKunjungan/create.php';
    }
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(
                'index.php?module=kunjungan&action=index'
            );
        }
        verifyCsrfToken($_POST['_token'] ?? '');
        $idkunjungan = (int) ($_POST['idkunjungan'] ?? 0);
        $idobat = (int) ($_POST['idobat'] ?? 0);
        $jumlah = (int) ($_POST['jumlah'] ?? 0);
        $aturanpakai = trim($_POST['aturanpakai'] ?? '');
        $urlKembali = 'index.php?module=detilkunjungan&action=create&idkunjungan='
            . $idkunjungan;
        $dataKunjungan = $this->kunjunganModel->getById(
            $idkunjungan
        );
        $dataObat = $this->obatModel->getById($idobat);
        if (
            !$dataKunjungan ||
            !$dataObat ||
            $jumlah <= 0 ||
            $aturanpakai === ''
        ) {
            setFlash('danger', 'Data detail kunjungan tidak valid.');
            $this->redirect($urlKembali);
        }
        $harga = (int) $dataObat['harga'];
        $subtotal = $jumlah * $harga;
        $conn = $this->detilModel->getConnection();
        try {
            $conn->begin_transaction();
            // Kurangi stok obat.
            if (!$this->detilModel->kurangiStok(
                $idobat,
                $jumlah
            )) {
                throw new \RuntimeException(
                    'Stok obat tidak mencukupi.'
                );
            }
            // Simpan detail obat.
            if (!$this->detilModel->create(
                $idkunjungan,
                $idobat,
                $jumlah,
                $harga,
                $subtotal,
                $aturanpakai
            )) {
                throw new \RuntimeException(
                    'Detail kunjungan gagal ditambahkan.'
                );
            }
            // Hitung ulang total dan pembayaran.
            $this->sinkronkanTotal($idkunjungan);
            $conn->commit();
            setFlash(
                'success',
                'Obat berhasil ditambahkan ke kunjungan.'
            );
        } catch (\Throwable $e) {
            $conn->rollback();
            setFlash('danger', $e->getMessage());
        }
        $this->redirect(
            'index.php?module=kunjungan&action=show&id='
            . $idkunjungan
        );
    }
    public function show(): void
    {
        $iddetilkunjungan = (int) ($_GET['id'] ?? 0);
        $dataDetil = $this->detilModel->getById(
            $iddetilkunjungan
        );
        if (!$dataDetil) {
            setFlash(
                'danger',
                'Detail kunjungan tidak ditemukan.'
            );
            $this->redirect(
                'index.php?module=detilkunjungan&action=index'
            );
        }
        require __DIR__ . '/../../views/DetilKunjungan/show.php';
    }
    public function edit(): void
    {
        $iddetilkunjungan = (int) ($_GET['id'] ?? 0);
        $dataDetil = $this->detilModel->getById(
            $iddetilkunjungan
        );
        if (!$dataDetil) {
            setFlash(
                'danger',
                'Detail kunjungan tidak ditemukan.'
            );
            $this->redirect(
                'index.php?module=detilkunjungan&action=index'
            );
        }
        $dataObat = $this->obatModel->getAll();
        $dataKunjungan = $this->kunjunganModel->getById(
            (int) $dataDetil['idkunjungan']
        );
        require __DIR__ . '/../../views/DetilKunjungan/edit.php';
    }
    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(
                'index.php?module=detilkunjungan&action=index'
            );
        }
        verifyCsrfToken($_POST['_token'] ?? '');
        $iddetilkunjungan = (int) (
            $_POST['iddetilkunjungan'] ?? 0
        );
        $idkunjungan = (int) (
            $_POST['idkunjungan'] ?? 0
        );
        $idobat = (int) ($_POST['idobat'] ?? 0);
        $jumlah = (int) ($_POST['jumlah'] ?? 0);
        $aturanpakai = trim($_POST['aturanpakai'] ?? '');
        $dataLama = $this->detilModel->getById(
            $iddetilkunjungan
        );
        $dataObatBaru = $this->obatModel->getById($idobat);
        if (
            !$dataLama ||
            !$dataObatBaru ||
            $jumlah <= 0 ||
            $aturanpakai === '' ||
            (int) $dataLama['idkunjungan'] !== $idkunjungan
        ) {
            setFlash(
                'danger',
                'Data detail kunjungan tidak valid.'
            );
            $this->redirect(
                'index.php?module=detilkunjungan&action=edit&id='
                . $iddetilkunjungan
            );
        }
        $idobatLama = (int) $dataLama['idobat'];
        $jumlahLama = (int) $dataLama['jumlah'];
        $hargaBaru = (int) $dataObatBaru['harga'];
        $subtotalBaru = $jumlah * $hargaBaru;
        $conn = $this->detilModel->getConnection();
        try {
            $conn->begin_transaction();
            // Kembalikan stok dari detail lama.
            if (!$this->detilModel->tambahStok(
                $idobatLama,
                $jumlahLama
            )) {
                throw new \RuntimeException(
                    'Stok obat lama gagal dikembalikan.'
                );
            }
            // Kurangi stok sesuai obat dan jumlah baru.
            if (!$this->detilModel->kurangiStok(
                $idobat,
                $jumlah
            )) {
                throw new \RuntimeException(
                    'Stok obat baru tidak mencukupi.'
                );
            }
            // Perbarui detail kunjungan.
            if (!$this->detilModel->update(
                $iddetilkunjungan,
                $idkunjungan,
                $idobat,
                $jumlah,
                $hargaBaru,
                $subtotalBaru,
                $aturanpakai
            )) {
                throw new \RuntimeException(
                    'Detail kunjungan gagal diperbarui.'
                );
            }
            // Sinkronkan total dan pembayaran.
            $this->sinkronkanTotal($idkunjungan);
            $conn->commit();
            setFlash(
                'success',
                'Detail kunjungan berhasil diperbarui.'
            );
        } catch (\Throwable $e) {
            $conn->rollback();
            setFlash('danger', $e->getMessage());
        }
        $this->redirect(
            'index.php?module=kunjungan&action=show&id='
            . $idkunjungan
        );
    }
    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(
                'index.php?module=detilkunjungan&action=index'
            );
        }
        verifyCsrfToken($_POST['_token'] ?? '');
        $iddetilkunjungan = (int) (
            $_POST['iddetilkunjungan'] ?? 0
        );
        $dataDetil = $this->detilModel->getById(
            $iddetilkunjungan
        );
        if (!$dataDetil) {
            setFlash(
                'danger',
                'Detail kunjungan tidak ditemukan.'
            );
            $this->redirect(
                'index.php?module=detilkunjungan&action=index'
            );
        }
        $idkunjungan = (int) $dataDetil['idkunjungan'];
        $idobat = (int) $dataDetil['idobat'];
        $jumlah = (int) $dataDetil['jumlah'];
        $conn = $this->detilModel->getConnection();
        try {
            $conn->begin_transaction();
            // Kembalikan stok obat.
            if (!$this->detilModel->tambahStok(
                $idobat,
                $jumlah
            )) {
                throw new \RuntimeException(
                    'Stok obat gagal dikembalikan.'
                );
            }
            // Hapus detail kunjungan.
            if (!$this->detilModel->delete(
                $iddetilkunjungan
            )) {
                throw new \RuntimeException(
                    'Detail kunjungan gagal dihapus.'
                );
            }
            // Hitung ulang total dan pembayaran.
            $this->sinkronkanTotal($idkunjungan);
            $conn->commit();
            setFlash(
                'success',
                'Detail kunjungan berhasil dihapus.'
            );
        } catch (\Throwable $e) {
            $conn->rollback();
            setFlash('danger', $e->getMessage());
        }
        $this->redirect(
            'index.php?module=kunjungan&action=show&id='
            . $idkunjungan
        );
    }
}
