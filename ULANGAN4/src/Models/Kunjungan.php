<?php
namespace App\Models;
use mysqli;
use Throwable;
use RuntimeException;
class Kunjungan
{
    private mysqli $conn;
    private string $table = 'kunjungan';
    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }
    /**
- Mengambil seluruh data kunjungan.
     */
    public function getAll(): array
    {
        $sql = "SELECT
                    k.*,
                    u.namauser,
                    p.namapasien,
                    d.namadokter,
                    d.spesialis,
                    jd.haripraktik,
                    jd.jam_mulai,
                    jd.jam_selesai
                FROM kunjungan k
                LEFT JOIN user u ON k.iduser = u.iduser
                LEFT JOIN pasien p ON k.idpasien = p.idpasien
                LEFT JOIN dokter d ON k.iddokter = d.iddokter
                LEFT JOIN jadwaldokter jd ON k.idjadwal = jd.idjadwal
                ORDER BY k.tanggalkunjungan DESC,
                         k.idkunjungan DESC";
        $result = $this->conn->query($sql);
        if (!$result) {
            return [];
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    /**
- Mengambil satu data kunjungan berdasarkan ID.
     */
    public function getById(int $idkunjungan): ?array
    {
        if ($idkunjungan <= 0) {
            return null;
        }
        $sql = "SELECT
                    k.*,
                    u.namauser,
                    p.namapasien,
                    p.nohp AS nohp_pasien,
                    p.alamat AS alamat_pasien,
                    d.namadokter,
                    d.spesialis,
                    jd.haripraktik,
                    jd.jam_mulai,
                    jd.jam_selesai
                FROM kunjungan k
                LEFT JOIN user u ON k.iduser = u.iduser
                LEFT JOIN pasien p ON k.idpasien = p.idpasien
                LEFT JOIN dokter d ON k.iddokter = d.iddokter
                LEFT JOIN jadwaldokter jd ON k.idjadwal = jd.idjadwal
                WHERE k.idkunjungan = ?";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return null;
        }
        $stmt->bind_param('i', $idkunjungan);
        if (!$stmt->execute()) {
            $stmt->close();
            return null;
        }
        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $data ?: null;
    }
    /**
- Mengambil pendaftaran yang sudah disetujui
- dan belum memiliki data kunjungan.
     */
    public function getApprovedRegistrations(): array
    {
        $sql = "SELECT
                    pc.idpendaftaran,
                    pc.idpasien,
                    pc.idjadwal,
                    pc.tanggalperiksa,
                    pc.keluhan,
                    pc.status,
                    pc.tanggalpengajuan,
                    p.namapasien,
                    p.nohp,
                    d.iddokter,
                    d.namadokter,
                    d.spesialis,
                    jd.haripraktik,
                    jd.jam_mulai,
                    jd.jam_selesai
                FROM pendaftarancheckup pc
                INNER JOIN pasien p
                    ON pc.idpasien = p.idpasien
                INNER JOIN jadwaldokter jd
                    ON pc.idjadwal = jd.idjadwal
                INNER JOIN dokter d
                    ON jd.iddokter = d.iddokter
                WHERE pc.status = 'Disetujui'
                  AND pc.idkunjungan IS NULL
                ORDER BY pc.tanggalperiksa ASC,
                         pc.tanggalpengajuan ASC";
        $result = $this->conn->query($sql);
        if (!$result) {
            return [];
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    /**
- Mengambil satu pendaftaran yang sudah disetujui
- dan belum memiliki kunjungan.
     */
    public function getApprovedRegistrationById(
        int $idpendaftaran
    ): ?array {
        if ($idpendaftaran <= 0) {
            return null;
        }
        $sql = "SELECT
                    pc.idpendaftaran,
                    pc.idpasien,
                    pc.idjadwal,
                    pc.tanggalperiksa,
                    pc.keluhan,
                    pc.status,
                    p.namapasien,
                    p.nohp,
                    d.iddokter,
                    d.namadokter,
                    d.spesialis,
                    jd.haripraktik,
                    jd.jam_mulai,
                    jd.jam_selesai
                FROM pendaftarancheckup pc
                INNER JOIN pasien p
                    ON pc.idpasien = p.idpasien
                INNER JOIN jadwaldokter jd
                    ON pc.idjadwal = jd.idjadwal
                INNER JOIN dokter d
                    ON jd.iddokter = d.iddokter
                WHERE pc.idpendaftaran = ?
                  AND pc.status = 'Disetujui'
                  AND pc.idkunjungan IS NULL";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return null;
        }
        $stmt->bind_param('i', $idpendaftaran);
        if (!$stmt->execute()) {
            $stmt->close();
            return null;
        }
        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $data ?: null;
    }
    /**
- Membuat kunjungan berdasarkan pendaftaran yang disetujui.
     *
- Menggunakan database transaction agar data kunjungan
- dan hubungan pendaftaran tersimpan bersama.
     *
- @return int|false
     */
    public function createFromRegistration(
        int $idpendaftaran,
        int $iduser,
        string $diagnosis = ''
    ): int|false {
        if ($idpendaftaran <= 0 || $iduser <= 0) {
            return false;
        }
        try {
            $this->conn->begin_transaction();
            // 1. Kunci data pendaftaran.
            $sql = "SELECT
                        pc.idpendaftaran,
                        pc.idpasien,
                        pc.idjadwal,
                        pc.tanggalperiksa,
                        pc.keluhan,
                        pc.status,
                        pc.idkunjungan,
                        jd.iddokter
                    FROM pendaftarancheckup pc
                    INNER JOIN jadwaldokter jd
                        ON pc.idjadwal = jd.idjadwal
                    WHERE pc.idpendaftaran = ?
                    FOR UPDATE";
            $stmt = $this->conn->prepare($sql);
            if (!$stmt) {
                throw new RuntimeException(
                    'Gagal menyiapkan data pendaftaran.'
                );
            }
            $stmt->bind_param('i', $idpendaftaran);
            if (!$stmt->execute()) {
                throw new RuntimeException(
                    'Gagal mengambil data pendaftaran.'
                );
            }
            $pendaftaran = $stmt
                ->get_result()
                ->fetch_assoc();
            $stmt->close();
            if (
                !$pendaftaran ||
                $pendaftaran['status'] !== 'Disetujui' ||
                $pendaftaran['idkunjungan'] !== null
            ) {
                throw new RuntimeException(
                    'Pendaftaran tidak tersedia atau sudah diproses menjadi kunjungan.'
                );
            }
            // 2. Buat data kunjungan.
            $sql = "INSERT INTO kunjungan (
                        iduser,
                        idpasien,
                        iddokter,
                        idjadwal,
                        tanggalkunjungan,
                        keluhan,
                        diagnosis,
                        totalkunjungan,
                        jumlahbayar,
                        kembalian,
                        statuspembayaran,
                        statuskunjungan
                    ) VALUES (
                        ?, ?, ?, ?, ?, ?, ?,
                        0, 0, 0, 'Belum Bayar', 'Proses'
                    )";
            $stmt = $this->conn->prepare($sql);
            if (!$stmt) {
                throw new RuntimeException(
                    'Gagal menyiapkan data kunjungan.'
                );
            }
            $idpasien = (int) $pendaftaran['idpasien'];
            $iddokter = (int) $pendaftaran['iddokter'];
            $idjadwal = (int) $pendaftaran['idjadwal'];
            $tanggal = $pendaftaran['tanggalperiksa'];
            $keluhan = $pendaftaran['keluhan'];
            $stmt->bind_param(
                'iiiisss',
                $iduser,
                $idpasien,
                $iddokter,
                $idjadwal,
                $tanggal,
                $keluhan,
                $diagnosis
            );
            if (!$stmt->execute()) {
                throw new RuntimeException(
                    'Gagal menyimpan data kunjungan.'
                );
            }
            $idkunjungan = (int) $this->conn->insert_id;
            $stmt->close();
            if ($idkunjungan <= 0) {
                throw new RuntimeException(
                    'ID kunjungan tidak berhasil dibuat.'
                );
            }
            // 3. Hubungkan pendaftaran dengan kunjungan.
            $sql = "UPDATE pendaftarancheckup
                    SET idkunjungan = ?
                    WHERE idpendaftaran = ?
                      AND status = 'Disetujui'
                      AND idkunjungan IS NULL";
            $stmt = $this->conn->prepare($sql);
            if (!$stmt) {
                throw new RuntimeException(
                    'Gagal menyiapkan hubungan pendaftaran.'
                );
            }
            $stmt->bind_param(
                'ii',
                $idkunjungan,
                $idpendaftaran
            );
            if (
                !$stmt->execute() ||
                $stmt->affected_rows !== 1
            ) {
                throw new RuntimeException(
                    'Pendaftaran gagal dihubungkan dengan kunjungan.'
                );
            }
            $stmt->close();
            // 4. Simpan seluruh perubahan.
            $this->conn->commit();
            return $idkunjungan;
        } catch (Throwable $e) {
            try {
                $this->conn->rollback();
            } catch (Throwable $rollbackError) {
                error_log(
                    'Kunjungan::createFromRegistration rollback - ' .
                    $rollbackError->getMessage()
                );
            }
            error_log(
                'Kunjungan::createFromRegistration - ' .
                $e->getMessage()
            );
            return false;
        }
    }
    /**
- Memproses transaksi POS kunjungan.
     *
- Proses:
- 1. Validasi kunjungan.
- 2. Validasi obat dan jumlah.
- 3. Mengunci data kunjungan dan obat.
- 4. Mengambil harga obat dari database.
- 5. Menyimpan detail obat.
- 6. Mengurangi stok obat.
- 7. Menghitung total pembayaran.
- 8. Memperbarui data pembayaran.
     *
- Seluruh proses menggunakan satu database transaction.
     *
- @return bool
     */
    public function simpanProses(
        int $idkunjungan,
        string $diagnosis,
        array $idobat,
        array $jumlah,
        array $aturanpakai,
        int $jumlahbayar
    ): bool {
        // ==========================================
        // 1. VALIDASI AWAL
        // ==========================================
        $diagnosis = trim($diagnosis);
        $batasInteger = 2147483647;
        if (
            $idkunjungan <= 0 ||
            $diagnosis === '' ||
            empty($idobat) ||
            $jumlahbayar < 0 ||
            $jumlahbayar > $batasInteger
        ) {
            return false;
        }
        // Kolom diagnosis menggunakan TEXT.
        if (strlen($diagnosis) > 65535) {
            return false;
        }
        // Pastikan jumlah elemen array sama.
        if (
            count($idobat) !== count($jumlah) ||
            count($idobat) !== count($aturanpakai)
        ) {
            return false;
        }
        // ==========================================
        // 2. VALIDASI DAFTAR OBAT
        // ==========================================
        $daftarObat = [];
        $obatTerpilih = [];
        foreach ($idobat as $key => $nilaiIdObat) {
            $id = filter_var(
                $nilaiIdObat,
                FILTER_VALIDATE_INT
            );
            $qty = filter_var(
                $jumlah[$key] ?? null,
                FILTER_VALIDATE_INT
            );
            $aturan = trim(
                (string) ($aturanpakai[$key] ?? '')
            );
            if (
                $id === false ||
                $id <= 0 ||
                $qty === false ||
                $qty <= 0 ||
                $qty > $batasInteger ||
                $aturan === ''
            ) {
                return false;
            }
            // Tolak obat duplikat.
            if (isset($obatTerpilih[$id])) {
                return false;
            }
            // Validasi panjang aturan pakai.
            $panjangAturan = function_exists('mb_strlen')
                ? mb_strlen($aturan, 'UTF-8')
                : strlen($aturan);
            if ($panjangAturan > 255) {
                return false;
            }
            $obatTerpilih[$id] = true;
            $daftarObat[] = [
                'idobat' => $id,
                'jumlah' => $qty,
                'aturanpakai' => $aturan
            ];
        }
        // Gunakan model DetilKunjungan.
        $detilModel = new DetilKunjungan($this->conn);
        try {
            // MULAI TRANSAKSI.
            $this->conn->begin_transaction();
            // ======================================
            // 3. KUNCI DATA KUNJUNGAN
            // ======================================
            $sql = "SELECT
                        idkunjungan,
                        statuskunjungan,
                        statuspembayaran
                    FROM kunjungan
                    WHERE idkunjungan = ?
                    FOR UPDATE";
            $stmt = $this->conn->prepare($sql);
            if (!$stmt) {
                throw new RuntimeException(
                    'Gagal menyiapkan data kunjungan.'
                );
            }
            $stmt->bind_param('i', $idkunjungan);
            if (!$stmt->execute()) {
                throw new RuntimeException(
                    'Gagal mengambil data kunjungan.'
                );
            }
            $kunjungan = $stmt
                ->get_result()
                ->fetch_assoc();
            $stmt->close();
            if (!$kunjungan) {
                throw new RuntimeException(
                    'Data kunjungan tidak ditemukan.'
                );
            }
            if ($kunjungan['statuskunjungan'] !== 'Proses') {
                throw new RuntimeException(
                    'Kunjungan sudah selesai dan tidak dapat diproses.'
                );
            }
            if ($kunjungan['statuspembayaran'] !== 'Belum Bayar') {
                throw new RuntimeException(
                    'Pembayaran kunjungan sudah diproses.'
                );
            }
            // ======================================
            // 4. CEK DETAIL OBAT YANG SUDAH ADA
            // ======================================
            $sql = "SELECT COUNT(*) AS total
                    FROM detilkunjungan
                    WHERE idkunjungan = ?";
            $stmt = $this->conn->prepare($sql);
            if (!$stmt) {
                throw new RuntimeException(
                    'Gagal memeriksa detail kunjungan.'
                );
            }
            $stmt->bind_param('i', $idkunjungan);
            if (!$stmt->execute()) {
                throw new RuntimeException(
                    'Gagal memeriksa detail obat.'
                );
            }
            $jumlahDetail = (int) $stmt
                ->get_result()
                ->fetch_assoc()['total'];
            $stmt->close();
            if ($jumlahDetail > 0) {
                throw new RuntimeException(
                    'Kunjungan sudah memiliki detail obat.'
                );
            }
            // ======================================
            // 5. PROSES SETIAP OBAT
            // ======================================
            $totalKunjungan = 0;
            foreach ($daftarObat as $item) {
                $id = $item['idobat'];
                $qty = $item['jumlah'];
                $aturan = $item['aturanpakai'];
                // Kunci data obat.
                $sql = "SELECT
                            idobat,
                            namaobat,
                            harga,
                            stok
                        FROM obat
                        WHERE idobat = ?
                        FOR UPDATE";
                $stmt = $this->conn->prepare($sql);
                if (!$stmt) {
                    throw new RuntimeException(
                        'Gagal menyiapkan data obat.'
                    );
                }
                $stmt->bind_param('i', $id);
                if (!$stmt->execute()) {
                    throw new RuntimeException(
                        'Gagal mengambil data obat.'
                    );
                }
                $obat = $stmt
                    ->get_result()
                    ->fetch_assoc();
                $stmt->close();
                if (!$obat) {
                    throw new RuntimeException(
                        'Obat tidak ditemukan.'
                    );
                }
                $harga = (int) $obat['harga'];
                $stok = (int) $obat['stok'];
                // Validasi harga.
                if (
                    $harga < 0 ||
                    $harga > $batasInteger
                ) {
                    throw new RuntimeException(
                        'Harga obat tidak valid.'
                    );
                }
                // Validasi stok.
                if ($qty > $stok) {
                    throw new RuntimeException(
                        'Stok obat ' .
                        $obat['namaobat'] .
                        ' tidak mencukupi.'
                    );
                }
                // Cegah overflow subtotal.
                if ($harga > intdiv($batasInteger, $qty)) {
                    throw new RuntimeException(
                        'Subtotal obat melebihi batas nilai database.'
                    );
                }
                $subtotal = $harga * $qty;
                // Cegah overflow total.
                if (
                    $subtotal >
                    ($batasInteger - $totalKunjungan)
                ) {
                    throw new RuntimeException(
                        'Total kunjungan melebihi batas nilai database.'
                    );
                }
                // ==================================
                // 6. SIMPAN DETAIL OBAT
                // ==================================
                $idDetail = $detilModel->create(
                    $idkunjungan,
                    $id,
                    $qty,
                    $harga,
                    $subtotal,
                    $aturan
                );
                if ($idDetail === false) {
                    throw new RuntimeException(
                        'Gagal menyimpan detail obat.'
                    );
                }
                // ==================================
                // 7. KURANGI STOK OBAT
                // ==================================
                $sql = "UPDATE obat
                        SET stok = stok - ?
                        WHERE idobat = ?
                          AND stok >= ?";
                $stmt = $this->conn->prepare($sql);
                if (!$stmt) {
                    throw new RuntimeException(
                        'Gagal menyiapkan pengurangan stok.'
                    );
                }
                $stmt->bind_param(
                    'iii',
                    $qty,
                    $id,
                    $qty
                );
                if (
                    !$stmt->execute() ||
                    $stmt->affected_rows !== 1
                ) {
                    $stmt->close();
                    throw new RuntimeException(
                        'Gagal mengurangi stok obat ' .
                        $obat['namaobat'] . '.'
                    );
                }
                $stmt->close();
                // Akumulasi total.
                $totalKunjungan += $subtotal;
            }
            // ======================================
            // 8. VALIDASI PEMBAYARAN
            // ======================================
            if ($jumlahbayar < $totalKunjungan) {
                throw new RuntimeException(
                    'Jumlah pembayaran kurang dari total kunjungan.'
                );
            }
            $kembalian = $jumlahbayar - $totalKunjungan;
            // ======================================
            // 9. UPDATE DATA KUNJUNGAN
            // ======================================
            $sql = "UPDATE kunjungan
                    SET
                        diagnosis = ?,
                        totalkunjungan = ?,
                        jumlahbayar = ?,
                        kembalian = ?,
                        statuspembayaran = 'Lunas'
                    WHERE idkunjungan = ?
                      AND statuskunjungan = 'Proses'
                      AND statuspembayaran = 'Belum Bayar'";
            $stmt = $this->conn->prepare($sql);
            if (!$stmt) {
                throw new RuntimeException(
                    'Gagal menyiapkan pembaruan pembayaran.'
                );
            }
            $stmt->bind_param(
                'siiii',
                $diagnosis,
                $totalKunjungan,
                $jumlahbayar,
                $kembalian,
                $idkunjungan
            );
            if (
                !$stmt->execute() ||
                $stmt->affected_rows !== 1
            ) {
                $stmt->close();
                throw new RuntimeException(
                    'Gagal memperbarui pembayaran kunjungan.'
                );
            }
            $stmt->close();
            // ======================================
            // 10. COMMIT TRANSAKSI
            // ======================================
            $this->conn->commit();
            return true;
        } catch (Throwable $e) {
            // Batalkan seluruh perubahan.
            try {
                $this->conn->rollback();
            } catch (Throwable $rollbackError) {
                error_log(
                    'Kunjungan::simpanProses rollback - ' .
                    $rollbackError->getMessage()
                );
            }
            error_log(
                'Kunjungan::simpanProses - ' .
                $e->getMessage()
            );
            return false;
        }
    }
    /**
- Memperbarui diagnosis dan status kunjungan.
     */
    public function update(
        int $idkunjungan,
        string $diagnosis,
        string $statuskunjungan
    ): bool {
        $statusValid = ['Proses', 'Selesai'];
        if (
            $idkunjungan <= 0 ||
            !in_array($statuskunjungan, $statusValid, true)
        ) {
            return false;
        }
        $sql = "UPDATE kunjungan
                SET diagnosis = ?,
                    statuskunjungan = ?
                WHERE idkunjungan = ?";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param(
            'ssi',
            $diagnosis,
            $statuskunjungan,
            $idkunjungan
        );
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }
    /**
- Menghapus kunjungan jika belum memiliki detail obat.
     *
- Relasi pada pendaftaran dilepas terlebih dahulu.
     */
    public function delete(int $idkunjungan): bool
    {
        if ($idkunjungan <= 0) {
            return false;
        }
        try {
            $this->conn->begin_transaction();
            // 1. Pastikan kunjungan tersedia.
            $stmt = $this->conn->prepare(
                "SELECT idkunjungan
                 FROM kunjungan
                 WHERE idkunjungan = ?
                 FOR UPDATE"
            );
            if (!$stmt) {
                throw new RuntimeException(
                    'Gagal memeriksa kunjungan.'
                );
            }
            $stmt->bind_param('i', $idkunjungan);
            if (!$stmt->execute()) {
                throw new RuntimeException(
                    'Gagal mengambil data kunjungan.'
                );
            }
            $data = $stmt
                ->get_result()
                ->fetch_assoc();
            $stmt->close();
            if (!$data) {
                throw new RuntimeException(
                    'Data kunjungan tidak ditemukan.'
                );
            }
            // 2. Periksa detail obat.
            $stmt = $this->conn->prepare(
                "SELECT COUNT(*) AS jumlah
                 FROM detilkunjungan
                 WHERE idkunjungan = ?"
            );
            if (!$stmt) {
                throw new RuntimeException(
                    'Gagal memeriksa detail kunjungan.'
                );
            }
            $stmt->bind_param('i', $idkunjungan);
            if (!$stmt->execute()) {
                throw new RuntimeException(
                    'Gagal mengambil detail kunjungan.'
                );
            }
            $jumlahDetail = (int) $stmt
                ->get_result()
                ->fetch_assoc()['jumlah'];
            $stmt->close();
            if ($jumlahDetail > 0) {
                throw new RuntimeException(
                    'Kunjungan tidak dapat dihapus karena sudah memiliki detail obat.'
                );
            }
            // 3. Lepaskan hubungan pendaftaran.
            $stmt = $this->conn->prepare(
                "UPDATE pendaftarancheckup
                 SET idkunjungan = NULL
                 WHERE idkunjungan = ?"
            );
            if (!$stmt) {
                throw new RuntimeException(
                    'Gagal memperbarui pendaftaran.'
                );
            }
            $stmt->bind_param('i', $idkunjungan);
            if (!$stmt->execute()) {
                throw new RuntimeException(
                    'Gagal melepaskan hubungan pendaftaran.'
                );
            }
            $stmt->close();
            // 4. Hapus data kunjungan.
            $stmt = $this->conn->prepare(
                "DELETE FROM kunjungan
                 WHERE idkunjungan = ?"
            );
            if (!$stmt) {
                throw new RuntimeException(
                    'Gagal menyiapkan penghapusan.'
                );
            }
            $stmt->bind_param('i', $idkunjungan);
            if (
                !$stmt->execute() ||
                $stmt->affected_rows !== 1
            ) {
                $stmt->close();
                throw new RuntimeException(
                    'Data kunjungan gagal dihapus.'
                );
            }
            $stmt->close();
            // 5. Commit.
            $this->conn->commit();
            return true;
        } catch (Throwable $e) {
            try {
                $this->conn->rollback();
            } catch (Throwable $rollbackError) {
                error_log(
                    'Kunjungan::delete rollback - ' .
                    $rollbackError->getMessage()
                );
            }
            error_log(
                'Kunjungan::delete - ' .
                $e->getMessage()
            );
            return false;
        }
    }
}
