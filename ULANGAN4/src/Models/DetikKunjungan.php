<?php
namespace App\Models;
use mysqli;
use RuntimeException;
class DetilKunjungan
{
    private mysqli $conn;
    private string $table = 'detilkunjungan';
    /**
- Constructor
     */
    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }
    /**
- Mengambil seluruh detail obat berdasarkan ID kunjungan.
     *
- Digunakan pada halaman detail kunjungan untuk menampilkan
- obat yang diberikan kepada pasien.
     *
- @return array
     */
    public function getByKunjungan(int $idkunjungan): array
    {
        if ($idkunjungan <= 0) {
            return [];
        }
        $sql = "
            SELECT
                dk.iddetilkunjungan,
                dk.idkunjungan,
                dk.idobat,
                dk.jumlah,
                dk.harga,
                dk.subtotal,
                dk.aturanpakai,
                o.namaobat,
                o.foto,
                o.stok AS stoktersisa
            FROM {$this->table} dk
            INNER JOIN obat o
                ON dk.idobat = o.idobat
            WHERE dk.idkunjungan = ?
            ORDER BY dk.iddetilkunjungan ASC
        ";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            throw new RuntimeException(
                'Gagal menyiapkan query detail kunjungan: ' .
                $this->conn->error
            );
        }
        $stmt->bind_param('i', $idkunjungan);
        if (!$stmt->execute()) {
            $error = $stmt->error;
            $stmt->close();
            throw new RuntimeException(
                'Gagal mengambil detail kunjungan: ' . $error
            );
        }
        $result = $stmt->get_result();
        $data = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $data;
    }
    /**
- Mengambil satu detail obat berdasarkan ID detail kunjungan.
     *
- @return array|null
     */
    public function getById(int $iddetilkunjungan): ?array
    {
        if ($iddetilkunjungan <= 0) {
            return null;
        }
        $sql = "
            SELECT
                dk.iddetilkunjungan,
                dk.idkunjungan,
                dk.idobat,
                dk.jumlah,
                dk.harga,
                dk.subtotal,
                dk.aturanpakai,
                o.namaobat,
                o.foto,
                o.stok AS stoktersisa
            FROM {$this->table} dk
            INNER JOIN obat o
                ON dk.idobat = o.idobat
            WHERE dk.iddetilkunjungan = ?
            LIMIT 1
        ";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            throw new RuntimeException(
                'Gagal menyiapkan query detail obat: ' .
                $this->conn->error
            );
        }
        $stmt->bind_param('i', $iddetilkunjungan);
        if (!$stmt->execute()) {
            $error = $stmt->error;
            $stmt->close();
            throw new RuntimeException(
                'Gagal mengambil detail obat: ' . $error
            );
        }
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();
        $stmt->close();
        return $data ?: null;
    }
    /**
- Menambahkan satu detail obat ke dalam kunjungan.
     *
- CATATAN:
- - Method ini tidak memulai transaksi sendiri.
- - Method ini tidak melakukan COMMIT atau ROLLBACK.
- - Method ini harus dipanggil dalam transaksi yang dikelola
-   oleh Model Kunjungan ketika memproses pembayaran.
- - Harga dan subtotal wajib berasal dari perhitungan server,
-   bukan dari input browser.
     *
- @return int|false ID detail yang baru dibuat atau false.
     */
    public function create(
        int $idkunjungan,
        int $idobat,
        int $jumlah,
        int $harga,
        int $subtotal,
        string $aturanpakai
    ): int|false {
        $aturanpakai = trim($aturanpakai);
        // Validasi ID dan jumlah
        if (
            $idkunjungan <= 0 ||
            $idobat <= 0 ||
            $jumlah <= 0 ||
            $harga < 0 ||
            $subtotal < 0 ||
            $aturanpakai === ''
        ) {
            return false;
        }
        // Kolom harga dan subtotal menggunakan tipe INT.
        $batasInteger = 2147483647;
        if (
            $harga > $batasInteger ||
            $subtotal > $batasInteger
        ) {
            return false;
        }
        // Mencegah overflow saat menghitung subtotal.
        if ($harga > intdiv($batasInteger, $jumlah)) {
            return false;
        }
        // Pastikan subtotal sesuai dengan harga x jumlah.
        if ($subtotal !== ($harga * $jumlah)) {
            return false;
        }
        // Validasi panjang aturan pakai (VARCHAR 255).
        $panjangAturan = function_exists('mb_strlen')
            ? mb_strlen($aturanpakai, 'UTF-8')
            : strlen($aturanpakai);
        if ($panjangAturan > 255) {
            return false;
        }
        $sql = "
            INSERT INTO {$this->table} (
                idkunjungan,
                idobat,
                jumlah,
                harga,
                subtotal,
                aturanpakai
            ) VALUES (?, ?, ?, ?, ?, ?)
        ";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            throw new RuntimeException(
                'Gagal menyiapkan query penyimpanan detail obat: ' .
                $this->conn->error
            );
        }
        $stmt->bind_param(
            'iiiiis',
            $idkunjungan,
            $idobat,
            $jumlah,
            $harga,
            $subtotal,
            $aturanpakai
        );
        if (!$stmt->execute()) {
            $stmt->close();
            return false;
        }
        $iddetilkunjungan = $stmt->insert_id;
        $stmt->close();
        return $iddetilkunjungan > 0
            ? $iddetilkunjungan
            : false;
    }
    /**
- Menghitung total seluruh detail obat dalam satu kunjungan.
     *
- Nilai dihitung langsung dari database menggunakan SUM().
     *
- @return int
     */
    public function getTotalByKunjungan(int $idkunjungan): int
    {
        if ($idkunjungan <= 0) {
            return 0;
        }
        $sql = "
            SELECT COALESCE(SUM(subtotal), 0) AS total
            FROM {$this->table}
            WHERE idkunjungan = ?
        ";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            throw new RuntimeException(
                'Gagal menyiapkan query total detail kunjungan: ' .
                $this->conn->error
            );
        }
        $stmt->bind_param('i', $idkunjungan);
        if (!$stmt->execute()) {
            $error = $stmt->error;
            $stmt->close();
            throw new RuntimeException(
                'Gagal menghitung total detail kunjungan: ' . $error
            );
        }
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();
        $stmt->close();
        return (int) ($data['total'] ?? 0);
    }
}
