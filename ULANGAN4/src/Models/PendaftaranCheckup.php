<?php
namespace App\Models;
use mysqli;
use Throwable;
use RuntimeException;
class PendaftaranCheckup
{
    private mysqli $conn;
    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }
    // =====================================================
    // INDEX
    // MENAMPILKAN SELURUH PENDAFTARAN
    // =====================================================
    public function getAll(): array
    {
        $sql = "SELECT
                    pc.idpendaftaran,
                    pc.idpasien,
                    pc.idjadwal,
                    pc.idkunjungan,
                    pc.tanggalperiksa,
                    pc.keluhan,
                    pc.status,
                    pc.catatanadmin,
                    pc.tanggalpengajuan,
                    p.namapasien,
                    p.nohp AS nohp_pasien,
                    jd.haripraktik,
                    jd.jam_mulai,
                    jd.jam_selesai,
                    d.iddokter,
                    d.namadokter,
                    d.spesialis,
                    k.statuskunjungan
                FROM pendaftarancheckup pc
                INNER JOIN pasien p
                    ON pc.idpasien = p.idpasien
                INNER JOIN jadwaldokter jd
                    ON pc.idjadwal = jd.idjadwal
                INNER JOIN dokter d
                    ON jd.iddokter = d.iddokter
                LEFT JOIN kunjungan k
                    ON pc.idkunjungan = k.idkunjungan
                ORDER BY
                    pc.tanggalpengajuan DESC,
                    pc.idpendaftaran DESC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    // =====================================================
    // STATISTIK PENDAFTARAN
    // =====================================================
    public function getStatistics(): array
    {
        $sql = "SELECT
                    COUNT(*) AS total_pendaftaran,
                    SUM(status = 'Menunggu')
                        AS total_menunggu,
                    SUM(status = 'Disetujui')
                        AS total_disetujui,
                    SUM(status = 'Ditolak')
                        AS total_ditolak
                FROM pendaftarancheckup";
        $result = $this->conn->query($sql);
        return $result->fetch_assoc() ?: [
            'total_pendaftaran' => 0,
            'total_menunggu' => 0,
            'total_disetujui' => 0,
            'total_ditolak' => 0
        ];
    }
    // =====================================================
    // SHOW / EDIT
    // MENGAMBIL DETAIL PENDAFTARAN
    // =====================================================
    public function getById(int $idpendaftaran): ?array
    {
        $sql = "SELECT
                    pc.idpendaftaran,
                    pc.idpasien,
                    pc.idjadwal,
                    pc.idkunjungan,
                    pc.tanggalperiksa,
                    pc.keluhan,
                    pc.status,
                    pc.catatanadmin,
                    pc.tanggalpengajuan,
                    p.namapasien,
                    p.username,
                    p.nohp AS nohp_pasien,
                    p.alamat AS alamat_pasien,
                    p.foto AS foto_pasien,
                    jd.haripraktik,
                    jd.jam_mulai,
                    jd.jam_selesai,
                    d.iddokter,
                    d.namadokter,
                    d.spesialis,
                    d.nohp AS nohp_dokter,
                    d.foto AS foto_dokter,
                    k.statuskunjungan,
                    k.statuspembayaran
                FROM pendaftarancheckup pc
                INNER JOIN pasien p
                    ON pc.idpasien = p.idpasien
                INNER JOIN jadwaldokter jd
                    ON pc.idjadwal = jd.idjadwal
                INNER JOIN dokter d
                    ON jd.iddokter = d.iddokter
                LEFT JOIN kunjungan k
                    ON pc.idkunjungan = k.idkunjungan
                WHERE pc.idpendaftaran = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $idpendaftaran);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $data ?: null;
    }
    // =====================================================
    // CREATE
    // MENDAFTARKAN PASIEN YANG DATANG LANGSUNG
    // STATUS AWAL OTOMATIS MENUNGGU
    // =====================================================
    public function create(
        int $idpasien,
        int $idjadwal,
        string $tanggalperiksa,
        string $keluhan
    ): bool {
        if (
            $idpasien <= 0 ||
            $idjadwal <= 0 ||
            trim($tanggalperiksa) === '' ||
            trim($keluhan) === ''
        ) {
            throw new RuntimeException(
                'Data pendaftaran belum lengkap.'
            );
        }
        $this->validasiTanggalJadwal(
            $idjadwal,
            $tanggalperiksa
        );
        $sql = "INSERT INTO pendaftarancheckup
                    (
                        idpasien,
                        idjadwal,
                        tanggalperiksa,
                        keluhan
                    )
                VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "iiss",
            $idpasien,
            $idjadwal,
            $tanggalperiksa,
            $keluhan
        );
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }
    // =====================================================
    // UPDATE
    // MENGUBAH DATA PENDAFTARAN YANG MASIH MENUNGGU
    // =====================================================
    public function update(
        int $idpendaftaran,
        int $idpasien,
        int $idjadwal,
        string $tanggalperiksa,
        string $keluhan
    ): bool {
        if (
            $idpendaftaran <= 0 ||
            $idpasien <= 0 ||
            $idjadwal <= 0 ||
            trim($tanggalperiksa) === '' ||
            trim($keluhan) === ''
        ) {
            throw new RuntimeException(
                'Data pendaftaran belum lengkap.'
            );
        }
        $this->validasiTanggalJadwal(
            $idjadwal,
            $tanggalperiksa
        );
        $sql = "UPDATE pendaftarancheckup
                SET
                    idpasien = ?,
                    idjadwal = ?,
                    tanggalperiksa = ?,
                    keluhan = ?
                WHERE idpendaftaran = ?
                AND status = 'Menunggu'
                AND idkunjungan IS NULL";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "iissi",
            $idpasien,
            $idjadwal,
            $tanggalperiksa,
            $keluhan,
            $idpendaftaran
        );
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }
    // =====================================================
    // APPROVE
    // MENYETUJUI PENDAFTARAN DAN MEMBUAT KUNJUNGAN
    // MENGGUNAKAN TRANSAKSI
    // =====================================================
    public function approve(
        int $idpendaftaran,
        int $iduser,
        string $catatanadmin = ''
    ): int {
        if ($idpendaftaran <= 0 || $iduser <= 0) {
            throw new RuntimeException(
                'ID pendaftaran atau user tidak valid.'
            );
        }
        $this->conn->begin_transaction();
        try {
            // =============================================
            // AMBIL DATA PENDAFTARAN
            // KUNCI BARIS SELAMA TRANSAKSI
            // =============================================
            $sql = "SELECT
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
            $stmt->bind_param("i", $idpendaftaran);
            $stmt->execute();
            $pendaftaran = $stmt
                ->get_result()
                ->fetch_assoc();
            $stmt->close();
            if (!$pendaftaran) {
                throw new RuntimeException(
                    'Data pendaftaran tidak ditemukan.'
                );
            }
            if ($pendaftaran['status'] !== 'Menunggu') {
                throw new RuntimeException(
                    'Hanya pendaftaran berstatus Menunggu yang dapat disetujui.'
                );
            }
            if ($pendaftaran['idkunjungan'] !== null) {
                throw new RuntimeException(
                    'Pendaftaran ini sudah terhubung dengan kunjungan.'
                );
            }
            // =============================================
            // BUAT DATA KUNJUNGAN
            // =============================================
            $idpasien = (int) $pendaftaran['idpasien'];
            $idjadwal = (int) $pendaftaran['idjadwal'];
            $iddokter = (int) $pendaftaran['iddokter'];
            $tanggal = $pendaftaran['tanggalperiksa'];
            $keluhan = $pendaftaran['keluhan'];
            $sqlKunjungan = "INSERT INTO kunjungan
                                (
                                    iduser,
                                    idpasien,
                                    iddokter,
                                    idjadwal,
                                    tanggalkunjungan,
                                    keluhan
                                )
                             VALUES (?, ?, ?, ?, ?, ?)";
            $stmtKunjungan = $this->conn->prepare(
                $sqlKunjungan
            );
            $stmtKunjungan->bind_param(
                "iiiiss",
                $iduser,
                $idpasien,
                $iddokter,
                $idjadwal,
                $tanggal,
                $keluhan
            );
            $stmtKunjungan->execute();
            $idkunjungan = (int) $this->conn->insert_id;
            $stmtKunjungan->close();
            // =============================================
            // UPDATE PENDAFTARAN
            // =============================================
            $sqlUpdate = "UPDATE pendaftarancheckup
                          SET
                              status = 'Disetujui',
                              idkunjungan = ?,
                              catatanadmin = ?
                          WHERE idpendaftaran = ?";
            $stmtUpdate = $this->conn->prepare($sqlUpdate);
            $stmtUpdate->bind_param(
                "isi",
                $idkunjungan,
                $catatanadmin,
                $idpendaftaran
            );
            $stmtUpdate->execute();
            $stmtUpdate->close();
            // =============================================
            // COMMIT
            // =============================================
            $this->conn->commit();
            return $idkunjungan;
        } catch (Throwable $e) {
            $this->conn->rollback();
            throw $e;
        }
    }
    // =====================================================
    // REJECT
    // MENOLAK PENDAFTARAN
    // =====================================================
    public function reject(
        int $idpendaftaran,
        string $catatanadmin
    ): bool {
        if ($idpendaftaran <= 0) {
            throw new RuntimeException(
                'ID pendaftaran tidak valid.'
            );
        }
        if (trim($catatanadmin) === '') {
            throw new RuntimeException(
                'Catatan penolakan wajib diisi.'
            );
        }
        $sql = "UPDATE pendaftarancheckup
                SET
                    status = 'Ditolak',
                    catatanadmin = ?
                WHERE idpendaftaran = ?
                AND status = 'Menunggu'
                AND idkunjungan IS NULL";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "si",
            $catatanadmin,
            $idpendaftaran
        );
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }
    // =====================================================
    // DELETE
    // HANYA PENDAFTARAN YANG BELUM MENJADI KUNJUNGAN
    // =====================================================
    public function delete(int $idpendaftaran): bool
    {
        $sql = "DELETE FROM pendaftarancheckup
                WHERE idpendaftaran = ?
                AND idkunjungan IS NULL
                AND status != 'Disetujui'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $idpendaftaran);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }
    // =====================================================
    // FILTER BERDASARKAN PASIEN
    // =====================================================
    public function getByPasien(int $idpasien): array
    {
        $sql = "SELECT
                    pc.*,
                    p.namapasien,
                    jd.haripraktik,
                    jd.jam_mulai,
                    jd.jam_selesai,
                    d.namadokter,
                    d.spesialis
                FROM pendaftarancheckup pc
                INNER JOIN pasien p
                    ON pc.idpasien = p.idpasien
                INNER JOIN jadwaldokter jd
                    ON pc.idjadwal = jd.idjadwal
                INNER JOIN dokter d
                    ON jd.iddokter = d.iddokter
                WHERE pc.idpasien = ?
                ORDER BY pc.tanggalpengajuan DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $idpasien);
        $stmt->execute();
        $data = $stmt
            ->get_result()
            ->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $data;
    }
    // =====================================================
    // FILTER PENDAFTARAN MENUNGGU
    // =====================================================
    public function getMenunggu(): array
    {
        $sql = "SELECT
                    pc.*,
                    p.namapasien,
                    p.nohp AS nohp_pasien,
                    jd.haripraktik,
                    jd.jam_mulai,
                    jd.jam_selesai,
                    d.namadokter,
                    d.spesialis
                FROM pendaftarancheckup pc
                INNER JOIN pasien p
                    ON pc.idpasien = p.idpasien
                INNER JOIN jadwaldokter jd
                    ON pc.idjadwal = jd.idjadwal
                INNER JOIN dokter d
                    ON jd.iddokter = d.iddokter
                WHERE pc.status = 'Menunggu'
                ORDER BY
                    pc.tanggalperiksa ASC,
                    jd.jam_mulai ASC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    // =====================================================
    // VALIDASI TANGGAL DAN HARI JADWAL
    // TANGGAL PERIKSA HARUS SESUAI HARI PRAKTIK
    // =====================================================
    private function validasiTanggalJadwal(
        int $idjadwal,
        string $tanggalperiksa
    ): void {
        $date = \DateTime::createFromFormat(
            '!Y-m-d',
            $tanggalperiksa
        );
        if (
            !$date ||
            $date->format('Y-m-d') !== $tanggalperiksa
        ) {
            throw new RuntimeException(
                'Format tanggal periksa tidak valid.'
            );
        }
        $sql = "SELECT haripraktik
                FROM jadwaldokter
                WHERE idjadwal = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $idjadwal);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$data) {
            throw new RuntimeException(
                'Jadwal dokter tidak ditemukan.'
            );
        }
        $namaHari = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu'
        ];
        $nomorHari = (int) $date->format('N');
        $hariTanggal = $namaHari[$nomorHari];
        if ($hariTanggal !== $data['haripraktik']) {
            throw new RuntimeException(
                'Tanggal periksa tidak sesuai dengan hari praktik dokter.'
            );
        }
    }
}
