<?php
namespace App\Models;
use mysqli;
class Merk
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
                    m.idmerk,
                    m.namamerk,
                    COUNT(o.idobat) AS jumlahobat
                FROM merk m
                LEFT JOIN obat o
                    ON m.idmerk = o.idmerk
                GROUP BY m.idmerk, m.namamerk
                ORDER BY m.idmerk DESC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    public function getStatistics(): array
    {
        $sql = "SELECT
                    COUNT(*) AS total_merk,
                    (
                        SELECT COUNT(*)
                        FROM obat
                    ) AS total_obat,
                    (
                        SELECT COUNT(*)
                        FROM merk m
                        WHERE NOT EXISTS (
                            SELECT 1
                            FROM obat o
                            WHERE o.idmerk = m.idmerk
                        )
                    ) AS merk_tanpa_obat
                FROM merk";
        $result = $this->conn->query($sql);
        return $result->fetch_assoc() ?: [
            'total_merk' => 0,
            'total_obat' => 0,
            'merk_tanpa_obat' => 0
        ];
    }
    // =====================================================
    // SHOW / EDIT
    // =====================================================
    public function getById(int $idmerk): ?array
    {
        $sql = "SELECT
                    m.idmerk,
                    m.namamerk,
                    COUNT(o.idobat) AS jumlahobat
                FROM merk m
                LEFT JOIN obat o
                    ON m.idmerk = o.idmerk
                WHERE m.idmerk = ?
                GROUP BY m.idmerk, m.namamerk";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $idmerk);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $data ?: null;
    }
    // =====================================================
    // CREATE
    // =====================================================
    public function create(string $namamerk): bool
    {
        $sql = "INSERT INTO merk (namamerk)
                VALUES (?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $namamerk);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }
    // =====================================================
    // UPDATE
    // =====================================================
    public function update(
        int $idmerk,
        string $namamerk
    ): bool {
        $sql = "UPDATE merk
                SET namamerk = ?
                WHERE idmerk = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "si",
            $namamerk,
            $idmerk
        );
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }
    // =====================================================
    // DELETE
    // =====================================================
    public function delete(int $idmerk): bool
    {
        $sql = "DELETE FROM merk
                WHERE idmerk = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $idmerk);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }
    // =====================================================
    // DATA OBAT BERDASARKAN MERK
    // =====================================================
    public function getObatByMerk(int $idmerk): array
    {
        $sql = "SELECT
                    idobat,
                    namaobat,
                    harga,
                    tanggalstok,
                    stok,
                    foto
                FROM obat
                WHERE idmerk = ?
                ORDER BY idobat DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $idmerk);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $data;
    }
}
