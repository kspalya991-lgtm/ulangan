<?php
namespace App\Models;
use mysqli;
class Dokter
{
    private mysqli $conn;
    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }
    // =====================================================
    // INDEX
    // =====================================================
    public function getAll(): array
    {
        $sql = "SELECT
                    iddokter,
                    namadokter,
                    spesialis,
                    nohp,
                    alamat,
                    foto
                FROM dokter
                ORDER BY iddokter DESC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    public function getStatistics(): array
    {
        $sql = "SELECT
                    COUNT(*) AS total_dokter,
                    SUM(CASE WHEN foto IS NOT NULL AND foto <> ''
                        THEN 1 ELSE 0 END) AS total_foto,
                    SUM(CASE WHEN foto IS NULL OR foto = ''
                        THEN 1 ELSE 0 END) AS tanpa_foto
                FROM dokter";
        $result = $this->conn->query($sql);
        return $result->fetch_assoc() ?: [
            'total_dokter' => 0,
            'total_foto' => 0,
            'tanpa_foto' => 0
        ];
    }
    // =====================================================
    // SHOW / EDIT
    // =====================================================
    public function getById(int $iddokter): ?array
    {
        $sql = "SELECT
                    iddokter,
                    namadokter,
                    spesialis,
                    nohp,
                    alamat,
                    foto
                FROM dokter
                WHERE iddokter = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $iddokter);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $data ?: null;
    }
    // =====================================================
    // CREATE
    // =====================================================
    public function create(
        string $namadokter,
        ?string $spesialis = null,
        ?string $nohp = null,
        ?string $alamat = null,
        ?string $foto = null
    ): bool {
        $sql = "INSERT INTO dokter
                    (namadokter, spesialis, nohp, alamat, foto)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "sssss",
            $namadokter,
            $spesialis,
            $nohp,
            $alamat,
            $foto
        );
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }
    // =====================================================
    // UPDATE
    // =====================================================
    public function update(
        int $iddokter,
        string $namadokter,
        ?string $spesialis,
        ?string $nohp,
        ?string $alamat,
        ?string $foto
    ): bool {
        $sql = "UPDATE dokter
                SET namadokter = ?,
                    spesialis = ?,
                    nohp = ?,
                    alamat = ?,
                    foto = ?
                WHERE iddokter = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "sssssi",
            $namadokter,
            $spesialis,
            $nohp,
            $alamat,
            $foto,
            $iddokter
        );
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }
    // =====================================================
    // DELETE
    // =====================================================
    public function delete(int $iddokter): bool
    {
        $sql = "DELETE FROM dokter WHERE iddokter = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $iddokter);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }
    // =====================================================
    // RIWAYAT JADWAL DOKTER
    // =====================================================
    public function getRiwayatJadwal(int $iddokter): array
    {
        $sql = "SELECT
                    idjadwal,
                    haripraktik,
                    jam_mulai,
                    jam_selesai
                FROM jadwaldokter
                WHERE iddokter = ?
                ORDER BY
                    FIELD(
                        haripraktik,
                        'Senin',
                        'Selasa',
                        'Rabu',
                        'Kamis',
                        'Jumat',
                        'Sabtu',
                        'Minggu'
                    ),
                    jam_mulai ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $iddokter);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $data;
    }
    // =====================================================
    // RIWAYAT KUNJUNGAN
    // =====================================================
    public function getRiwayatKunjungan(int $iddokter): array
    {
        $sql = "SELECT
                    k.idkunjungan,
                    k.tanggalkunjungan,
                    k.keluhan,
                    k.diagnosis,
                    k.totalkunjungan,
                    k.jumlahbayar,
                    k.kembalian,
                    k.statuspembayaran,
                    k.statuskunjungan,
                    p.namapasien,
                    jd.haripraktik,
                    jd.jam_mulai,
                    jd.jam_selesai
                FROM kunjungan k
                INNER JOIN pasien p
                    ON k.idpasien = p.idpasien
                INNER JOIN jadwaldokter jd
                    ON k.idjadwal = jd.idjadwal
                WHERE k.iddokter = ?
                ORDER BY
                    k.tanggalkunjungan DESC,
                    k.idkunjungan DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $iddokter);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $data;
    }
    // =====================================================
    // RIWAYAT PENDAFTARAN CHECKUP
    // =====================================================
    public function getRiwayatPendaftaran(int $iddokter): array
    {
        $sql = "SELECT
                    pc.idpendaftaran,
                    pc.idkunjungan,
                    pc.tanggalperiksa,
                    pc.keluhan,
                    pc.status,
                    pc.catatanadmin,
                    pc.tanggalpengajuan,
                    p.namapasien,
                    jd.idjadwal,
                    jd.haripraktik,
                    jd.jam_mulai,
                    jd.jam_selesai
                FROM pendaftarancheckup pc
                INNER JOIN jadwaldokter jd
                    ON pc.idjadwal = jd.idjadwal
                INNER JOIN pasien p
                    ON pc.idpasien = p.idpasien
                WHERE jd.iddokter = ?
                ORDER BY
                    pc.tanggalpengajuan DESC,
                    pc.idpendaftaran DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $iddokter);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $data;
    }
}
