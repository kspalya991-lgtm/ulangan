<?php
namespace App\Models;
use mysqli;
class Pasien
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
                    idpasien,
                    namapasien,
                    nohp,
                    alamat,
                    foto
                FROM pasien
                ORDER BY idpasien DESC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    public function getStatistics(): array
    {
        $sql = "SELECT
                    COUNT(*) AS total_pasien,
                    SUM(CASE WHEN foto IS NOT NULL AND foto <> ''
                        THEN 1 ELSE 0 END) AS total_foto,
                    SUM(CASE WHEN foto IS NULL OR foto = ''
                        THEN 1 ELSE 0 END) AS tanpa_foto
                FROM pasien";
        $result = $this->conn->query($sql);
        return $result->fetch_assoc() ?: [
            'total_pasien' => 0,
            'total_foto' => 0,
            'tanpa_foto' => 0
        ];
    }
    // =====================================================
    // SHOW / EDIT
    // =====================================================
    public function getById(int $idpasien): ?array
    {
        $sql = "SELECT
                    idpasien,
                    namapasien,
                    nohp,
                    alamat,
                    foto
                FROM pasien
                WHERE idpasien = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $idpasien);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $data ?: null;
    }
    // =====================================================
    // CREATE
    // =====================================================
    public function create(
        string $namapasien,
        ?string $nohp = null,
        ?string $alamat = null,
        ?string $foto = null
    ): bool {
        $sql = "INSERT INTO pasien
                    (namapasien, nohp, alamat, foto)
                VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "ssss",
            $namapasien,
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
        int $idpasien,
        string $namapasien,
        ?string $nohp,
        ?string $alamat,
        ?string $foto
    ): bool {
        $sql = "UPDATE pasien
                SET namapasien = ?,
                    nohp = ?,
                    alamat = ?,
                    foto = ?
                WHERE idpasien = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "ssssi",
            $namapasien,
            $nohp,
            $alamat,
            $foto,
            $idpasien
        );
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }
    // =====================================================
    // DELETE
    // =====================================================
    public function delete(int $idpasien): bool
    {
        $sql = "DELETE FROM pasien WHERE idpasien = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $idpasien);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }
    // =====================================================
    // RIWAYAT KUNJUNGAN
    // =====================================================
    public function getRiwayatKunjungan(int $idpasien): array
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
                    d.namadokter
                FROM kunjungan k
                INNER JOIN dokter d
                    ON k.iddokter = d.iddokter
                WHERE k.idpasien = ?
                ORDER BY k.tanggalkunjungan DESC,
                         k.idkunjungan DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $idpasien);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $data;
    }
    // =====================================================
    // RIWAYAT PENDAFTARAN CHECKUP
    // =====================================================
    public function getRiwayatPendaftaran(int $idpasien): array
    {
        $sql = "SELECT
                    pc.idpendaftaran,
                    pc.idkunjungan,
                    pc.tanggalperiksa,
                    pc.keluhan,
                    pc.status,
                    pc.catatanadmin,
                    pc.tanggalpengajuan,
                    jd.haripraktik,
                    jd.jam_mulai,
                    jd.jam_selesai,
                    d.namadokter
                FROM pendaftarancheckup pc
                INNER JOIN jadwaldokter jd
                    ON pc.idjadwal = jd.idjadwal
                INNER JOIN dokter d
                    ON jd.iddokter = d.iddokter
                WHERE pc.idpasien = ?
                ORDER BY pc.tanggalpengajuan DESC,
                         pc.idpendaftaran DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $idpasien);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $data;
    }
}
