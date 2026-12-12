<?php
namespace App\Controllers;
use mysqli;
use RuntimeException;
class LandingController
{
    private mysqli $koneksi;
    /**
- Konstruktor.
     */
    public function __construct(mysqli $koneksi)
    {
        $this->koneksi = $koneksi;
    }
    /**
- Menampilkan halaman beranda.
     */
    public function home(): void
    {
        $judul = 'Beranda';
        $zona = 'public';
        // Mengambil maksimal 4 dokter.
        $dokter = $this->ambilDokter(4);
        // Mengambil maksimal 4 obat.
        $obat = $this->ambilObat(4);
        require __DIR__ . '/../../views/Landing/home.php';
    }
    /**
- Menampilkan seluruh daftar dokter.
     */
    public function daftardokter(): void
    {
        $judul = 'Daftar Dokter';
        $zona = 'public';
        $dokter = $this->ambilDokter();
        require __DIR__ . '/../../views/Landing/daftardokter.php';
    }
    /**
- Menampilkan detil dokter berdasarkan ID.
     */
    public function detildokter(): void
    {
        $judul = 'Detil Dokter';
        $zona = 'public';
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            http_response_code(404);
            echo '<h1>404 - Dokter tidak ditemukan</h1>';
            return;
        }
        $sql = "SELECT *
                FROM dokter
                WHERE iddokter = ?";
        $stmt = $this->koneksi->prepare($sql);
        if (!$stmt) {
            throw new RuntimeException(
                'Gagal menyiapkan query detil dokter: ' .
                $this->koneksi->error
            );
        }
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $dokter = $result->fetch_assoc();
        $stmt->close();
        if (!$dokter) {
            http_response_code(404);
            echo '<h1>404 - Dokter tidak ditemukan</h1>';
            return;
        }
        require __DIR__ . '/../../views/Landing/detildokter.php';
    }
    /**
- Menampilkan seluruh daftar obat.
     */
    public function daftarobat(): void
    {
        $judul = 'Daftar Obat';
        $zona = 'public';
        $obat = $this->ambilObat();
        require __DIR__ . '/../../views/Landing/daftarobat.php';
    }
    /**
- Menampilkan detil obat berdasarkan ID.
     */
    public function detilobat(): void
    {
        $judul = 'Detil Obat';
        $zona = 'public';
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            http_response_code(404);
            echo '<h1>404 - Obat tidak ditemukan</h1>';
            return;
        }
        $sql = "SELECT
                    obat.*,
                    merk.namamerk,
                    kategori.namakategori
                FROM obat
                LEFT JOIN merk
                    ON obat.idmerk = merk.idmerk
                LEFT JOIN kategori
                    ON obat.idkategori = kategori.idkategori
                WHERE obat.idobat = ?";
        $stmt = $this->koneksi->prepare($sql);
        if (!$stmt) {
            throw new RuntimeException(
                'Gagal menyiapkan query detil obat: ' .
                $this->koneksi->error
            );
        }
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $obat = $result->fetch_assoc();
        $stmt->close();
        if (!$obat) {
            http_response_code(404);
            echo '<h1>404 - Obat tidak ditemukan</h1>';
            return;
        }
        require __DIR__ . '/../../views/Landing/detilobat.php';
    }
    /**
- Menampilkan halaman kontak.
     */
    public function kontak(): void
    {
        $judul = 'Kontak';
        $zona = 'public';
        require __DIR__ . '/../../views/Landing/kontak.php';
    }
    /**
- Menampilkan halaman tentang klinik.
     */
    public function tentang(): void
    {
        $judul = 'Tentang Klinik';
        $zona = 'public';
        require __DIR__ . '/../../views/Landing/tentang.php';
    }
    /**
- Mengambil data dokter.
     *
- @param int|null $limit Batas jumlah data.
- @return array
     */
    private function ambilDokter(?int $limit = null): array
    {
        if ($limit !== null) {
            $sql = "SELECT *
                    FROM dokter
                    ORDER BY namadokter ASC
                    LIMIT ?";
            $stmt = $this->koneksi->prepare($sql);
            if (!$stmt) {
                throw new RuntimeException(
                    'Gagal menyiapkan query dokter: ' .
                    $this->koneksi->error
                );
            }
            $stmt->bind_param('i', $limit);
            $stmt->execute();
            $result = $stmt->get_result();
            $data = $result->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
            return $data;
        }
        $sql = "SELECT *
                FROM dokter
                ORDER BY namadokter ASC";
        $result = $this->koneksi->query($sql);
        if (!$result) {
            throw new RuntimeException(
                'Gagal mengambil data dokter: ' .
                $this->koneksi->error
            );
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    /**
- Mengambil data obat beserta nama merk dan kategori.
     *
- @param int|null $limit Batas jumlah data.
- @return array
     */
    private function ambilObat(?int $limit = null): array
    {
        $sql = "SELECT
                    obat.*,
                    merk.namamerk,
                    kategori.namakategori
                FROM obat
                LEFT JOIN merk
                    ON obat.idmerk = merk.idmerk
                LEFT JOIN kategori
                    ON obat.idkategori = kategori.idkategori
                ORDER BY obat.namaobat ASC";
        if ($limit !== null) {
            $sql .= " LIMIT ?";
            $stmt = $this->koneksi->prepare($sql);
            if (!$stmt) {
                throw new RuntimeException(
                    'Gagal menyiapkan query obat: ' .
                    $this->koneksi->error
                );
            }
            $stmt->bind_param('i', $limit);
            $stmt->execute();
            $result = $stmt->get_result();
            $data = $result->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
            return $data;
        }
        $result = $this->koneksi->query($sql);
        if (!$result) {
            throw new RuntimeException(
                'Gagal mengambil data obat: ' .
                $this->koneksi->error
            );
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
