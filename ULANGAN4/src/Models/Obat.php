<?php
namespace App\Models;
use mysqli;
class Obat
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
                    o.idobat,
                    o.idmerk,
                    o.idkategori,
                    o.namaobat,
                    o.harga,
                    o.tanggalstok,
                    o.stok,
                    o.foto,
                    m.namamerk,
                    k.namakategori
                FROM obat o
                INNER JOIN merk m
                    ON o.idmerk = m.idmerk
                INNER JOIN kategori k
                    ON o.idkategori = k.idkategori
                ORDER BY o.idobat DESC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    public function getStatistics(): array
    {
        $sql = "SELECT
                    COUNT(*) AS total_obat,
                    SUM(CASE WHEN foto IS NOT NULL AND foto <> ''
                        THEN 1 ELSE 0 END) AS total_foto,
                    SUM(CASE WHEN foto IS NULL OR foto = ''
                        THEN 1 ELSE 0 END) AS tanpa_foto,
                    COALESCE(SUM(stok), 0) AS total_stok
                FROM obat";
        $result = $this->conn->query($sql);
        return $result->fetch_assoc() ?: [
            'total_obat' => 0,
            'total_foto' => 0,
            'tanpa_foto' => 0,
            'total_stok' => 0
        ];
    }
    // =====================================================
    // DATA MERK DAN KATEGORI
    // =====================================================
    public function getAllMerk(): array
    {
        $sql = "SELECT
                    idmerk,
                    namamerk
                FROM merk
                ORDER BY namamerk ASC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    public function getAllKategori(): array
    {
        $sql = "SELECT
                    idkategori,
                    namakategori
                FROM kategori
                ORDER BY namakategori ASC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    public function getMerkById(int $idmerk): ?array
    {
        $sql = "SELECT idmerk, namamerk
                FROM merk
                WHERE idmerk = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $idmerk);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $data ?: null;
    }
    public function getKategoriById(int $idkategori): ?array
    {
        $sql = "SELECT idkategori, namakategori
                FROM kategori
                WHERE idkategori = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $idkategori);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $data ?: null;
    }
    // =====================================================
    // SHOW / EDIT
    // =====================================================
    public function getById(int $idobat): ?array
    {
        $sql = "SELECT
                    o.idobat,
                    o.idmerk,
                    o.idkategori,
                    o.namaobat,
                    o.harga,
                    o.tanggalstok,
                    o.stok,
                    o.foto,
                    m.namamerk,
                    k.namakategori
                FROM obat o
                INNER JOIN merk m
                    ON o.idmerk = m.idmerk
                INNER JOIN kategori k
                    ON o.idkategori = k.idkategori
                WHERE o.idobat = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $idobat);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $data ?: null;
    }
    // =====================================================
    // CREATE
    // =====================================================
    public function create(
        int $idmerk,
        int $idkategori,
        string $namaobat,
        int $harga,
        ?string $tanggalstok,
        int $stok,
        ?string $foto = null
    ): bool {
        $sql = "INSERT INTO obat
                    (
                        idmerk,
                        idkategori,
                        namaobat,
                        harga,
                        tanggalstok,
                        stok,
                        foto
                    )
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "iisisis",
            $idmerk,
            $idkategori,
            $namaobat,
            $harga,
            $tanggalstok,
            $stok,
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
        int $idobat,
        int $idmerk,
        int $idkategori,
        string $namaobat,
        int $harga,
        ?string $tanggalstok,
        int $stok,
        ?string $foto
    ): bool {
        $sql = "UPDATE obat
                SET idmerk = ?,
                    idkategori = ?,
                    namaobat = ?,
                    harga = ?,
                    tanggalstok = ?,
                    stok = ?,
                    foto = ?
                WHERE idobat = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "iisisisi",
            $idmerk,
            $idkategori,
            $namaobat,
            $harga,
            $tanggalstok,
            $stok,
            $foto,
            $idobat
        );
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }
    // =====================================================
    // DELETE
    // =====================================================
    public function delete(int $idobat): bool
    {
        $sql = "DELETE FROM obat WHERE idobat = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $idobat);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }
}
