<?php
namespace App\Controllers;
use App\Models\Kunjungan;
use mysqli;
use Throwable;
class KunjunganController
{
    private mysqli $conn;
    private Kunjungan $kunjunganModel;
    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
        $this->kunjunganModel = new Kunjungan($conn);
    }
    private function validateLogin(): void
    {
        requireLogin();
    }
    private function validatePost(): void
    {
        $this->validateLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method tidak diizinkan.');
        }
        $csrfToken = $_POST['csrf_token'] ?? '';
        if (!is_string($csrfToken) || !verifyCsrfToken($csrfToken)) {
            http_response_code(419);
            exit('Token CSRF tidak valid. Silakan muat ulang halaman.');
        }
    }
    private function getPositiveId(string $source, string $key): ?int
    {
        $data = $source === 'POST' ? $_POST : $_GET;
        $value = $data[$key] ?? null;
        if (is_array($value) || $value === null || $value === '') {
            return null;
        }
        $id = filter_var($value, FILTER_VALIDATE_INT);
        if ($id === false || $id <= 0) {
            return null;
        }
        return (int) $id;
    }
    private function getLoginUserId(): int
    {
        $iduser = $_SESSION['user']['iduser'] ?? $_SESSION['iduser'] ?? 0;
        if (!is_numeric($iduser)) {
            return 0;
        }
        $iduser = (int) $iduser;
        return $iduser > 0 ? $iduser : 0;
    }
    private function redirectIndex(): void
    {
        header('Location: index.php?module=kunjungan&action=index');
        exit;
    }
    private function redirectShow(int $idkunjungan): void
    {
        header('Location: index.php?module=kunjungan&action=show&id=' . $idkunjungan);
        exit;
    }
    private function redirectProses(int $id): void
    {
        header('Location: index.php?module=kunjungan&action=proses&id=' . $id);
        exit;
    }
    private function redirectEdit(int $idkunjungan): void
    {
        header('Location: index.php?module=kunjungan&action=edit&id=' . $idkunjungan);
        exit;
    }
    private function findKunjungan(int $idkunjungan): ?array
    {
        if ($idkunjungan <= 0) {
            return null;
        }
        $data = $this->kunjunganModel->getById($idkunjungan);
        if (!is_array($data) || empty($data)) {
            return null;
        }
        return $data;
    }
    private function findPendaftaranById(int $idpendaftaran): ?array
    {
        if ($idpendaftaran <= 0) {
            return null;
        }
        $stmt = $this->conn->prepare(
            'SELECT p.*, pas.namapasien, pas.nohp AS nohp_pasien, d.namadokter, d.spesialis, j.haripraktik, j.jam_mulai, j.jam_selesai, u.namauser
             FROM pendaftarancheckup p
             LEFT JOIN pasien pas ON p.idpasien = pas.idpasien
             LEFT JOIN jadwaldokter j ON p.idjadwal = j.idjadwal
             LEFT JOIN dokter d ON j.iddokter = d.iddokter
             LEFT JOIN user u ON p.iduser = u.iduser
             WHERE p.idpendaftaran = ? LIMIT 1'
        );
        if (!$stmt) {
            return null;
        }
        $stmt->bind_param('i', $idpendaftaran);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return is_array($row) && !empty($row) ? $row : null;
    }
    private function getDaftarObat(): array
    {
        $obat = [];
        $result = $this->conn->query('SELECT idobat, namaobat, harga, stok FROM obat ORDER BY namaobat ASC');
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $obat[] = $row;
            }
            $result->free();
        }
        return $obat;
    }
    private function getDetailObatByKunjungan(int $idkunjungan): array
    {
        if ($idkunjungan <= 0) {
            return [];
        }
        $rows = [];
        $stmt = $this->conn->prepare(
            'SELECT dk.*, o.namaobat FROM detilkunjungan dk INNER JOIN obat o ON dk.idobat = o.idobat WHERE dk.idkunjungan = ? ORDER BY dk.iddetilkunjungan ASC'
        );
        if (!$stmt) {
            return [];
        }
        $stmt->bind_param('i', $idkunjungan);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($row = $res->fetch_assoc()) {
            $rows[] = $row;
        }
        $stmt->close();
        return $rows;
    }
    public function index(): void
    {
        $this->validateLogin();
        try {
            $kunjungan = $this->kunjunganModel->getAll();
            if (!is_array($kunjungan)) {
                $kunjungan = [];
            }
        } catch (Throwable $e) {
            error_log('KunjunganController::index - ' . $e->getMessage());
            $kunjungan = [];
            setFlash('danger', 'Data kunjungan gagal dimuat.');
        }
        require VIEW_PATH . 'Kunjungan/index.php';
    }
    public function create(): void
    {
        $this->validateLogin();
        try {
            $pendaftaran = $this->kunjunganModel->getApprovedRegistrations();
            if (!is_array($pendaftaran)) {
                $pendaftaran = [];
            }
            $obat = $this->getDaftarObat();
        } catch (Throwable $e) {
            error_log('KunjunganController::create - ' . $e->getMessage());
            $pendaftaran = [];
            $obat = [];
            setFlash('danger', 'Data pendaftaran yang disetujui gagal dimuat.');
        }
        require VIEW_PATH . 'Kunjungan/create.php';
    }
    public function proses(): void
    {
        $this->validateLogin();
        $id = $this->getPositiveId('GET', 'id');
        if ($id === null) {
            setFlash('danger', 'ID kunjungan atau pendaftaran tidak valid.');
            $this->redirectIndex();
        }
        $kunjungan = null;
        $obat = [];
        try {
            $kunjungan = $this->findKunjungan($id);
            if ($kunjungan === null) {
                $pendaftaranRow = $this->findPendaftaranById($id);
                if ($pendaftaranRow !== null) {
                    $iduser = $this->getLoginUserId();
                    $createdId = $this->kunjunganModel->createFromRegistration($id, $iduser, '');
                    if (is_numeric($createdId) && (int) $createdId > 0) {
                        $kunjungan = $this->findKunjungan((int) $createdId);
                    }
                    if ($kunjungan === null) {
                        $kunjungan = $pendaftaranRow;
                        if (empty($kunjungan['idkunjungan'])) {
                            $kunjungan['idkunjungan'] = (int) ($pendaftaranRow['idpendaftaran'] ?? $id);
                        }
                    }
                }
            }
            if ($kunjungan === null) {
                setFlash('danger', 'Data kunjungan atau pendaftaran tidak ditemukan.');
                $this->redirectIndex();
            }
            $obat = $this->getDaftarObat();
        } catch (Throwable $e) {
            error_log('KunjunganController::proses - ' . $e->getMessage());
            setFlash('danger', 'Data proses kunjungan gagal dimuat.');
            $this->redirectIndex();
        }
        require VIEW_PATH . 'Kunjungan/create.php';
    }
    public function store(): void
    {
        $this->validatePost();
        $idpendaftaran = $this->getPositiveId('POST', 'idpendaftaran');
        $idkunjunganPost = $this->getPositiveId('POST', 'idkunjungan');
        $iduser = $this->getLoginUserId();
        $diagnosis = trim($_POST['diagnosis'] ?? '');
        $idobatList = $_POST['idobat'] ?? null;
        if (is_array($idobatList)) {
            $this->prosesSimpanTransaksi($idkunjunganPost, $diagnosis, $idobatList);
            return;
        }
        if ($idpendaftaran === null) {
            setFlash('danger', 'ID pendaftaran checkup tidak valid.');
            $this->redirectIndex();
        }
        if ($iduser <= 0) {
            setFlash('danger', 'Data pengguna login tidak ditemukan.');
            $this->redirectIndex();
        }
        try {
            $idkunjungan = $this->kunjunganModel->createFromRegistration($idpendaftaran, $iduser, $diagnosis);
            if (!is_numeric($idkunjungan) || (int) $idkunjungan <= 0) {
                setFlash('danger', 'Kunjungan gagal dibuat. Pastikan pendaftaran sudah disetujui dan belum diproses.');
                $this->redirectIndex();
            }
            $idkunjungan = (int) $idkunjungan;
            setFlash('success', 'Data kunjungan berhasil dibuat.');
            $this->redirectShow($idkunjungan);
        } catch (Throwable $e) {
            error_log('KunjunganController::store - ' . $e->getMessage());
            setFlash('danger', 'Terjadi kesalahan saat membuat kunjungan. Periksa kembali data pendaftaran.');
            $this->redirectIndex();
        }
    }
    public function simpanProses(): void
    {
        $this->validatePost();
        $idkunjungan = $this->getPositiveId('POST', 'idkunjungan');
        $diagnosis = trim($_POST['diagnosis'] ?? '');
        $idobatList = $_POST['idobat'] ?? [];
        if (!is_array($idobatList)) {
            $idobatList = [];
        }
        $this->prosesSimpanTransaksi($idkunjungan, $diagnosis, $idobatList);
    }
    private function prosesSimpanTransaksi(?int $idkunjungan, string $diagnosis, array $idobatList): void
    {
        $jumlahbayar = filter_var($_POST['jumlahbayar'] ?? null, FILTER_VALIDATE_INT);
        $jumlahList = $_POST['jumlah'] ?? [];
        $aturanList = $_POST['aturanpakai'] ?? [];
        if ($idkunjungan === null) {
            setFlash('danger', 'ID kunjungan tidak valid.');
            $this->redirectIndex();
        }
        if ($diagnosis === '') {
            setFlash('danger', 'Diagnosis wajib diisi.');
            $this->redirectProses($idkunjungan);
        }
        if ($jumlahbayar === false || $jumlahbayar < 0 || !is_array($jumlahList) || !is_array($aturanList) || empty($idobatList)) {
            setFlash('danger', 'Data obat atau pembayaran tidak valid.');
            $this->redirectProses($idkunjungan);
        }
        try {
            $kunjungan = $this->findKunjungan($idkunjungan);
            if ($kunjungan === null) {
                setFlash('danger', 'Data kunjungan tidak ditemukan.');
                $this->redirectIndex();
            }
            $this->conn->begin_transaction();
            $totalBiaya = 0;
            $itemsValid = [];
            $stmtObat = $this->conn->prepare('SELECT idobat, namaobat, harga, stok FROM obat WHERE idobat = ? FOR UPDATE');
            $stmtStok = $this->conn->prepare('UPDATE obat SET stok = stok - ? WHERE idobat = ? AND stok >= ?');
            foreach ($idobatList as $idx => $rawIdObat) {
                $idobat = filter_var($rawIdObat, FILTER_VALIDATE_INT);
                $qty = filter_var($jumlahList[$idx] ?? null, FILTER_VALIDATE_INT);
                $aturan = trim((string) ($aturanList[$idx] ?? ''));
                if ($idobat === false || $idobat <= 0 || $qty === false || $qty <= 0 || $aturan === '') {
                    throw new \RuntimeException('Data obat, jumlah, atau aturan pakai tidak valid.');
                }
                $stmtObat->bind_param('i', $idobat);
                $stmtObat->execute();
                $rowObat = $stmtObat->get_result()->fetch_assoc();
                if (!$rowObat) {
                    throw new \RuntimeException('Obat tidak ditemukan.');
                }
                $stokTersedia = (int) $rowObat['stok'];
                if ($qty > $stokTersedia) {
                    throw new \RuntimeException('Stok obat ' . $rowObat['namaobat'] . ' tidak mencukupi.');
                }
                $harga = (int) $rowObat['harga'];
                $subtotal = $harga * $qty;
                $totalBiaya += $subtotal;
                $stmtStok->bind_param('iii', $qty, $idobat, $qty);
                $stmtStok->execute();
                if ($stmtStok->affected_rows <= 0) {
                    throw new \RuntimeException('Gagal memperbarui stok obat.');
                }
                $itemsValid[] = [
                    'idobat' => $idobat,
                    'jumlah' => $qty,
                    'harga' => $harga,
                    'subtotal' => $subtotal,
                    'aturanpakai' => $aturan,
                ];
            }
            if ($jumlahbayar < $totalBiaya) {
                throw new \RuntimeException('Uang pembayaran kurang dari total biaya.');
            }
            $stmtHapusDetail = $this->conn->prepare('DELETE FROM detilkunjungan WHERE idkunjungan = ?');
            if ($stmtHapusDetail) {
                $stmtHapusDetail->bind_param('i', $idkunjungan);
                $stmtHapusDetail->execute();
                $stmtHapusDetail->close();
            }
            $stmtDetail = $this->conn->prepare(
                'INSERT INTO detilkunjungan (idkunjungan, idobat, jumlah, harga, subtotal, aturanpakai) VALUES (?, ?, ?, ?, ?, ?)'
            );
            if (!$stmtDetail) {
                throw new \RuntimeException('Gagal menyiapkan query detail kunjungan.');
            }
            foreach ($itemsValid as $item) {
                $stmtDetail->bind_param(
                    'iiiiis',
                    $idkunjungan,
                    $item['idobat'],
                    $item['jumlah'],
                    $item['harga'],
                    $item['subtotal'],
                    $item['aturanpakai']
                );
                if (!$stmtDetail->execute()) {
                    throw new \RuntimeException('Gagal menyimpan detail obat kunjungan.');
                }
            }
            $stmtDetail->close();
            $kembalian = $jumlahbayar - $totalBiaya;
            $statusBayar = 'Lunas';
            $statusKunjungan = 'Selesai';
            $stmtBayar = $this->conn->prepare(
                'UPDATE kunjungan SET diagnosis = ?, totalkunjungan = ?, jumlahbayar = ?, kembalian = ?, statuspembayaran = ?, statuskunjungan = ? WHERE idkunjungan = ?'
            );
            if (!$stmtBayar) {
                throw new \RuntimeException('Gagal menyiapkan query pembayaran kunjungan.');
            }
            $stmtBayar->bind_param(
                'siiissi',
                $diagnosis,
                $totalBiaya,
                $jumlahbayar,
                $kembalian,
                $statusBayar,
                $statusKunjungan,
                $idkunjungan
            );
            if (!$stmtBayar->execute()) {
                throw new \RuntimeException('Gagal menyimpan data pembayaran kunjungan.');
            }
            $stmtBayar->close();
            $this->conn->commit();
            setFlash('success', 'Transaksi kunjungan berhasil disimpan. Kembalian: Rp ' . number_format($kembalian, 0, ',', '.'));
            $this->redirectShow($idkunjungan);
        } catch (Throwable $e) {
            try {
                $this->conn->rollback();
            } catch (Throwable $ignored) {
            }
            error_log('KunjunganController::prosesSimpanTransaksi - ' . $e->getMessage());
            setFlash('danger', $e->getMessage() ?: 'Terjadi kesalahan saat menyimpan transaksi.');
            $this->redirectProses($idkunjungan);
        }
    }
    public function show(): void
    {
        $this->validateLogin();
        $idkunjungan = $this->getPositiveId('GET', 'id');
        if ($idkunjungan === null) {
            setFlash('danger', 'ID kunjungan tidak valid.');
            $this->redirectIndex();
        }
        try {
            $kunjungan = $this->findKunjungan($idkunjungan);
            if ($kunjungan === null) {
                setFlash('danger', 'Data kunjungan tidak ditemukan.');
                $this->redirectIndex();
            }
            $detailObat = $this->getDetailObatByKunjungan($idkunjungan);
        } catch (Throwable $e) {
            error_log('KunjunganController::show - ' . $e->getMessage());
            setFlash('danger', 'Data kunjungan gagal dimuat.');
            $this->redirectIndex();
        }
        require VIEW_PATH . 'Kunjungan/show.php';
    }
    public function edit(): void
    {
        $this->validateLogin();
        $idkunjungan = $this->getPositiveId('GET', 'id');
        if ($idkunjungan === null) {
            setFlash('danger', 'ID kunjungan tidak valid.');
            $this->redirectIndex();
        }
        $kunjungan = null;
        $obat = [];
        $detailObat = [];
        try {
            $kunjungan = $this->findKunjungan($idkunjungan);
            if ($kunjungan === null) {
                setFlash('danger', 'Data kunjungan tidak ditemukan.');
                $this->redirectIndex();
            }
            $obat = $this->getDaftarObat();
            $detailObat = $this->getDetailObatByKunjungan($idkunjungan);
        } catch (Throwable $e) {
            error_log('KunjunganController::edit - ' . $e->getMessage());
            setFlash('danger', 'Data kunjungan gagal dimuat.');
            $this->redirectIndex();
        }
        require VIEW_PATH . 'Kunjungan/edit.php';
    }
    public function update(): void
    {
        $this->validatePost();
        $idkunjungan = $this->getPositiveId('POST', 'idkunjungan');
        $diagnosis = trim($_POST['diagnosis'] ?? '');
        $idobatList = $_POST['idobat'] ?? null;
        if ($idkunjungan === null) {
            setFlash('danger', 'ID kunjungan tidak valid.');
            $this->redirectIndex();
        }
        if (is_array($idobatList)) {
            $this->prosesUpdateTransaksi($idkunjungan, $diagnosis, $idobatList);
            return;
        }
        $statuskunjungan = $_POST['statuskunjungan'] ?? 'Proses';
        if (!is_string($diagnosis)) {
            setFlash('danger', 'Diagnosis tidak valid.');
            $this->redirectShow($idkunjungan);
        }
        $statusDiizinkan = ['Proses', 'Selesai'];
        if (!is_string($statuskunjungan) || !in_array($statuskunjungan, $statusDiizinkan, true)) {
            setFlash('danger', 'Status kunjungan tidak valid.');
            $this->redirectShow($idkunjungan);
        }
        try {
            $kunjungan = $this->findKunjungan($idkunjungan);
            if ($kunjungan === null) {
                setFlash('danger', 'Data kunjungan tidak ditemukan.');
                $this->redirectIndex();
            }
            $success = $this->kunjunganModel->update($idkunjungan, $diagnosis, $statuskunjungan);
            if ($success) {
                setFlash('success', 'Data kunjungan berhasil diperbarui.');
                $this->redirectShow($idkunjungan);
            }
            setFlash('danger', 'Data kunjungan gagal diperbarui.');
            $this->redirectShow($idkunjungan);
        } catch (Throwable $e) {
            error_log('KunjunganController::update - ' . $e->getMessage());
            setFlash('danger', 'Terjadi kesalahan saat memperbarui data kunjungan.');
            $this->redirectShow($idkunjungan);
        }
    }
    private function prosesUpdateTransaksi(int $idkunjungan, string $diagnosis, array $idobatList): void
    {
        $jumlahbayar = filter_var($_POST['jumlahbayar'] ?? null, FILTER_VALIDATE_INT);
        $jumlahList = $_POST['jumlah'] ?? [];
        $aturanList = $_POST['aturanpakai'] ?? [];
        if ($diagnosis === '') {
            setFlash('danger', 'Diagnosis wajib diisi.');
            $this->redirectEdit($idkunjungan);
        }
        if ($jumlahbayar === false || $jumlahbayar < 0 || !is_array($jumlahList) || !is_array($aturanList) || empty($idobatList)) {
            setFlash('danger', 'Data obat atau pembayaran tidak valid.');
            $this->redirectEdit($idkunjungan);
        }
        try {
            $kunjungan = $this->findKunjungan($idkunjungan);
            if ($kunjungan === null) {
                setFlash('danger', 'Data kunjungan tidak ditemukan.');
                $this->redirectIndex();
            }
            $this->conn->begin_transaction();
            $stmtLama = $this->conn->prepare('SELECT idobat, jumlah FROM detilkunjungan WHERE idkunjungan = ?');
            $stmtKembalikanStok = $this->conn->prepare('UPDATE obat SET stok = stok + ? WHERE idobat = ?');
            if ($stmtLama && $stmtKembalikanStok) {
                $stmtLama->bind_param('i', $idkunjungan);
                $stmtLama->execute();
                $resLama = $stmtLama->get_result();
                while ($rowLama = $resLama->fetch_assoc()) {
                    $idObatLama = (int) ($rowLama['idobat'] ?? 0);
                    $qtyLama = (int) ($rowLama['jumlah'] ?? 0);
                    if ($idObatLama > 0 && $qtyLama > 0) {
                        $stmtKembalikanStok->bind_param('ii', $qtyLama, $idObatLama);
                        $stmtKembalikanStok->execute();
                    }
                }
                $stmtLama->close();
                $stmtKembalikanStok->close();
            }
            $totalBiaya = 0;
            $itemsValid = [];
            $stmtObat = $this->conn->prepare('SELECT idobat, namaobat, harga, stok FROM obat WHERE idobat = ? FOR UPDATE');
            $stmtStok = $this->conn->prepare('UPDATE obat SET stok = stok - ? WHERE idobat = ? AND stok >= ?');
            foreach ($idobatList as $idx => $rawIdObat) {
                $idobat = filter_var($rawIdObat, FILTER_VALIDATE_INT);
                $qty = filter_var($jumlahList[$idx] ?? null, FILTER_VALIDATE_INT);
                $aturan = trim((string) ($aturanList[$idx] ?? ''));
                if ($idobat === false || $idobat <= 0 || $qty === false || $qty <= 0 || $aturan === '') {
                    throw new \RuntimeException('Data obat, jumlah, atau aturan pakai tidak valid.');
                }
                $stmtObat->bind_param('i', $idobat);
                $stmtObat->execute();
                $rowObat = $stmtObat->get_result()->fetch_assoc();
                if (!$rowObat) {
                    throw new \RuntimeException('Obat tidak ditemukan.');
                }
                $stokTersedia = (int) $rowObat['stok'];
                if ($qty > $stokTersedia) {
                    throw new \RuntimeException('Stok obat ' . $rowObat['namaobat'] . ' tidak mencukupi.');
                }
                $harga = (int) $rowObat['harga'];
                $subtotal = $harga * $qty;
                $totalBiaya += $subtotal;
                $stmtStok->bind_param('iii', $qty, $idobat, $qty);
                $stmtStok->execute();
                if ($stmtStok->affected_rows <= 0) {
                    throw new \RuntimeException('Gagal memperbarui stok obat.');
                }
                $itemsValid[] = [
                    'idobat' => $idobat,
                    'jumlah' => $qty,
                    'harga' => $harga,
                    'subtotal' => $subtotal,
                    'aturanpakai' => $aturan,
                ];
            }
            if ($jumlahbayar < $totalBiaya) {
                throw new \RuntimeException('Uang pembayaran kurang dari total biaya.');
            }
            $stmtHapusDetail = $this->conn->prepare('DELETE FROM detilkunjungan WHERE idkunjungan = ?');
            if ($stmtHapusDetail) {
                $stmtHapusDetail->bind_param('i', $idkunjungan);
                $stmtHapusDetail->execute();
                $stmtHapusDetail->close();
            }
            $stmtDetail = $this->conn->prepare(
                'INSERT INTO detilkunjungan (idkunjungan, idobat, jumlah, harga, subtotal, aturanpakai) VALUES (?, ?, ?, ?, ?, ?)'
            );
            if (!$stmtDetail) {
                throw new \RuntimeException('Gagal menyiapkan query detail kunjungan.');
            }
            foreach ($itemsValid as $item) {
                $stmtDetail->bind_param(
                    'iiiiis',
                    $idkunjungan,
                    $item['idobat'],
                    $item['jumlah'],
                    $item['harga'],
                    $item['subtotal'],
                    $item['aturanpakai']
                );
                if (!$stmtDetail->execute()) {
                    throw new \RuntimeException('Gagal menyimpan detail obat kunjungan.');
                }
            }
            $stmtDetail->close();
            $kembalian = $jumlahbayar - $totalBiaya;
            $statusBayar = 'Lunas';
            $statusKunjungan = 'Selesai';
            $stmtBayar = $this->conn->prepare(
                'UPDATE kunjungan SET diagnosis = ?, totalkunjungan = ?, jumlahbayar = ?, kembalian = ?, statuspembayaran = ?, statuskunjungan = ? WHERE idkunjungan = ?'
            );
            if (!$stmtBayar) {
                throw new \RuntimeException('Gagal menyiapkan query pembayaran kunjungan.');
            }
            $stmtBayar->bind_param(
                'siiissi',
                $diagnosis,
                $totalBiaya,
                $jumlahbayar,
                $kembalian,
                $statusBayar,
                $statusKunjungan,
                $idkunjungan
            );
            if (!$stmtBayar->execute()) {
                throw new \RuntimeException('Gagal menyimpan perubahan data kunjungan.');
            }
            $stmtBayar->close();
            $this->conn->commit();
            setFlash('success', 'Perubahan kunjungan berhasil disimpan. Kembalian: Rp ' . number_format($kembalian, 0, ',', '.'));
            $this->redirectShow($idkunjungan);
        } catch (Throwable $e) {
            try {
                $this->conn->rollback();
            } catch (Throwable $ignored) {
            }
            error_log('KunjunganController::prosesUpdateTransaksi - ' . $e->getMessage());
            setFlash('danger', $e->getMessage() ?: 'Terjadi kesalahan saat menyimpan perubahan transaksi.');
            $this->redirectEdit($idkunjungan);
        }
    }
    public function delete(): void
    {
        $this->validatePost();
        $idkunjungan = $this->getPositiveId('POST', 'idkunjungan');
        if ($idkunjungan === null) {
            setFlash('danger', 'ID kunjungan tidak valid.');
            $this->redirectIndex();
        }
        try {
            $kunjungan = $this->findKunjungan($idkunjungan);
            if ($kunjungan === null) {
                setFlash('danger', 'Data kunjungan tidak ditemukan.');
                $this->redirectIndex();
            }
            $success = $this->kunjunganModel->delete($idkunjungan);
            if ($success) {
                setFlash('success', 'Data kunjungan berhasil dihapus.');
            } else {
                setFlash('danger', 'Kunjungan gagal dihapus. Periksa data yang masih terhubung dengan kunjungan tersebut.');
            }
        } catch (Throwable $e) {
            error_log('KunjunganController::delete - ' . $e->getMessage());
            setFlash('danger', 'Terjadi kesalahan saat menghapus kunjungan. Periksa relasi data kunjungan.');
        }
        $this->redirectIndex();
    }
}
