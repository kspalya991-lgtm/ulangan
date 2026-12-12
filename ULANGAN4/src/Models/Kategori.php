<?php
namespace App\Models;
use mysqli;
class Kategori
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
                    k.idkategori,
                    k.namakategori,
                    COUNT(o.idobat) AS jumlahobat
                FROM kategori k
                LEFT JOIN obat o
                    ON k.idkategori = o.idkategori
                GROUP BY k.idkategori, k.namakategori
                ORDER BY k.idkategori DESC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    public function getStatistics(): array
    {
        $sql = "SELECT
                    COUNT(*) AS total_kategori,
                    (
                        SELECT COUNT(*)
                        FROM obat
                    ) AS total_obat,
                    (
                        SELECT COUNT(*)
                        FROM kategori k
                        WHERE NOT EXISTS (
                            SELECT 1
                            FROM obat o
                            WHERE o.idkategori = k.idkategori
                        )
                    ) AS kategori_tanpa_obat
                FROM kategori";
        $result = $this->conn->query($sql);
        return $result->fetch_assoc() ?: [
            'total_kategori' => 0,
            'total_obat' => 0,
            'kategori_tanpa_obat' => 0
        ];
    }
    // =====================================================
    // SHOW / EDIT
    // =====================================================
    public function getById(int $idkategori): ?array
    {
        $sql = "SELECT
                    k.idkategori,
                    k.namakategori,
                    COUNT(o.idobat) AS jumlahobat
                FROM kategori k
                LEFT JOIN obat o
                    ON k.idkategori = o.idkategori
                WHERE k.idkategori = ?
                GROUP BY k.idkategori, k.namakategori";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $idkategori);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $data ?: null;
    }
    // =====================================================
    // CREATE
    // =====================================================
    public function create(string $namakategori): bool
    {
        $sql = "INSERT INTO kategori (namakategori)
                VALUES (?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $namakategori);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }
    // =====================================================
    // UPDATE
    // =====================================================
    public function update(
        int $idkategori,
        string $namakategori
    ): bool {
        $sql = "UPDATE kategori
                SET namakategori = ?
                WHERE idkategori = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "si",
            $namakategori,
            $idkategori
        );
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }
    // =====================================================
    // DELETE
    // =====================================================
    public function delete(int $idkategori): bool
    {
        $sql = "DELETE FROM kategori
                WHERE idkategori = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $idkategori);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }
    // =====================================================
    // DATA OBAT BERDASARKAN KATEGORI
    // =====================================================
    public function getObatByKategori(int $idkategori): array
    {
        $sql = "SELECT
                    idobat,
                    namaobat,
                    harga,
                    tanggalstok,
                    stok,
                    foto
                FROM obat
                WHERE idkategori = ?
                ORDER BY idobat DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $idkategori);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $data;
    }
}
