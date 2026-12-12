<?php
namespace App\Controllers;

use App\Models\Pasien;

class PasienController
{
    private $pasien;

    public function __construct($koneksi)
    {
        $this->pasien = new Pasien($koneksi);
    }

    public function index()
    {
        $dataPasien = $this->pasien->tampil();
        require 'views/Pasien/index.php';
    }

    public function create()
    {
        require 'views/Pasien/create.php';
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?module=pasien');
            exit;
        }

        if (!isset($_FILES['foto']) || $_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
            die('Foto pasien wajib diunggah.');
        }

        $namaFile = $_FILES['foto']['name'];
        $tmpFile = $_FILES['foto']['tmp_name'];
        $ukuranFile = $_FILES['foto']['size'];
        $ekstensi = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
        $ekstensiDiizinkan = ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($ekstensi, $ekstensiDiizinkan)) {
            die('Format foto harus JPG, JPEG, PNG, atau WEBP.');
        }

        if ($ukuranFile > 2 * 1024 * 1024) {
            die('Ukuran foto maksimal 2 MB.');
        }

        $mime = mime_content_type($tmpFile);
        $mimeDiizinkan = ['image/jpeg', 'image/png', 'image/webp'];

        if (!in_array($mime, $mimeDiizinkan)) {
            die('File yang diunggah bukan gambar yang valid.');
        }

        $rootDir = dirname($_SERVER['SCRIPT_FILENAME']);
        $folderTujuan = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $rootDir . '/assets/images/pasien/');

        if (!is_dir($folderTujuan)) {
            mkdir($folderTujuan, 0777, true);
        }

 

        $foto = uniqid('pasien_', true) . '.' . $ekstensi;
        $tujuan = $folderTujuan . $foto;

        if (!move_uploaded_file($tmpFile, $tujuan)) {
            die('Gagal memindahkan foto ke: ' . $tujuan);
        }

        $data = [
            'namapasien' => trim($_POST['namapasien']),
            'username' => trim($_POST['username']),
            'password' => $_POST['password'],
            'usia' => (int) $_POST['usia'],
            'alergi' => trim($_POST['alergi']),
            'jeniskelamin' => $_POST['jeniskelamin'],
            'alamat' => trim($_POST['alamat']),
            'nohp' => trim($_POST['nohp']),
            'foto' => $foto
        ];

        $hasil = $this->pasien->tambah($data);

        if ($hasil) {
            header('Location: index.php?module=pasien');
            exit;
        }

        if (file_exists($tujuan)) {
            unlink($tujuan);
        }

        die('Gagal menyimpan data pasien ke database.');
    }

    public function edit($id)
    {
        $pasien = $this->pasien->ambil($id);
        if (!$pasien) {
            die('Data pasien tidak ditemukan.');
        }
        require 'views/Pasien/edit.php';
    }

    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?module=pasien');
            exit;
        }

        $pasienLama = $this->pasien->ambil($id);
        if (!$pasienLama) {
            die('Data pasien tidak ditemukan.');
        }

        $foto = $pasienLama['foto'];
        $fotoBaru = false;
        $tujuan = '';
        $rootDir = dirname($_SERVER['SCRIPT_FILENAME']);
        $folderTujuan = $rootDir . '/assets/images/pasien/';

        if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
                die('Terjadi kesalahan saat mengunggah foto.');
            }

            $namaFile = $_FILES['foto']['name'];
            $tmpFile = $_FILES['foto']['tmp_name'];
            $ukuranFile = $_FILES['foto']['size'];
            $ekstensi = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
            $ekstensiDiizinkan = ['jpg', 'jpeg', 'png', 'webp'];

            if (!in_array($ekstensi, $ekstensiDiizinkan)) {
                die('Format foto harus JPG, JPEG, PNG, atau WEBP.');
            }

            if ($ukuranFile > 2 * 1024 * 1024) {
                die('Ukuran foto maksimal 2 MB.');
            }

            $mime = mime_content_type($tmpFile);
            $mimeDiizinkan = ['image/jpeg', 'image/png', 'image/webp'];

            if (!in_array($mime, $mimeDiizinkan)) {
                die('File yang diunggah bukan gambar yang valid.');
            }

            if (!is_dir($folderTujuan)) {
                mkdir($folderTujuan, 0777, true);
            }

            $foto = uniqid('pasien_', true) . '.' . $ekstensi;
            $tujuan = $folderTujuan . $foto;

            if (!move_uploaded_file($tmpFile, $tujuan)) {
                die('Gagal mengunggah foto baru.');
            }

            $fotoBaru = true;
        }

        $data = [
            'namapasien' => trim($_POST['namapasien']),
            'username' => trim($_POST['username']),
            'password' => $_POST['password'],
            'usia' => (int) $_POST['usia'],
            'alergi' => trim($_POST['alergi']),
            'jeniskelamin' => $_POST['jeniskelamin'],
            'alamat' => trim($_POST['alamat']),
            'nohp' => trim($_POST['nohp']),
            'foto' => $foto
        ];

        $hasil = $this->pasien->ubah($id, $data);

        if ($hasil) {
            if ($fotoBaru) {
                $fotoLama = $folderTujuan . $pasienLama['foto'];
                if (file_exists($fotoLama)) {
                    unlink($fotoLama);
                }
            }
            header('Location: index.php?module=pasien');
            exit;
        }

        if ($fotoBaru && file_exists($tujuan)) {
            unlink($tujuan);
        }

        die('Gagal memperbarui data pasien.');
    }

    public function show($id)
    {
        $pasien = $this->pasien->ambil($id);
        if (!$pasien) {
            die('Data pasien tidak ditemukan.');
        }
        require 'views/Pasien/show.php';
    }

    public function delete($id)
    {
        try {
            $pasien = $this->pasien->ambil($id);
            if (!$pasien) {
                die('Data pasien tidak ditemukan.');
            }

            $hasil = $this->pasien->hapus($id);
            if ($hasil) {
                $rootDir = dirname($_SERVER['SCRIPT_FILENAME']);
                $foto = $rootDir . '/assets/images/pasien/' . $pasien['foto'];
                if (file_exists($foto)) {
                    unlink($foto);
                }
                header('Location: index.php?module=pasien');
                exit;
            }
            die('Gagal menghapus data pasien.');
        } catch (\mysqli_sql_exception $e) {
            die('Data pasien tidak dapat dihapus karena masih memiliki riwayat kunjungan. Hapus data kunjungan terlebih dahulu.');
        }
    }
}