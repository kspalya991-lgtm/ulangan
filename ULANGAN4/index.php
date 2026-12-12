<?php
// =====================================================
// 1. NAMESPACE MODEL
// =====================================================
use App\Models\User;
use App\Models\Pasien;
use App\Models\Merk;
use App\Models\Kategori;
use App\Models\Obat;
use App\Models\Dokter;
use App\Models\JadwalDokter;
use App\Models\Kunjungan;
use App\Models\DetilKunjungan;
use App\Models\PendaftaranCheckup;
// =====================================================
// 2. NAMESPACE CONTROLLER
// =====================================================
use App\Controllers\LandingController;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\UserController;
use App\Controllers\PasienController;
use App\Controllers\MerkController;
use App\Controllers\KategoriController;
use App\Controllers\ObatController;
use App\Controllers\DokterController;
use App\Controllers\JadwalDokterController;
use App\Controllers\KunjunganController;
use App\Controllers\DetilKunjunganController;
use App\Controllers\PendaftaranCheckupController;
use App\Controllers\LaporanController;
// =====================================================
// 3. KONFIGURASI DASAR
// =====================================================
define('BASE_PATH', __DIR__);
define('VIEW_PATH', BASE_PATH . '/views/');
define('APP_NAME', 'Klinik alya');
define('APP_DEBUG', true);
// =====================================================
// 4. AUTOLOAD COMPOSER
// =====================================================
require_once BASE_PATH . '/vendor/autoload.php';
// =====================================================
// 5. SESSION
// =====================================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// =====================================================
// 6. KONEKSI DATABASE
// =====================================================
$koneksi = require BASE_PATH . '/koneksi.php';
if (!$koneksi instanceof mysqli) {
    http_response_code(500);
    exit('Koneksi database gagal. Periksa file koneksi.php.');
}
// =====================================================
// 7. HELPER AUTENTIKASI
// =====================================================
function requireLogin(): void
{
    if (empty($_SESSION['iduser'])) {
        header('Location: index.php?module=auth&action=login');
        exit;
    }
}
// =====================================================
// 8. HELPER METHOD REQUEST
// =====================================================
function requirePost(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        exit('405 - Metode permintaan tidak diizinkan.');
    }
}
// =====================================================
// 9. HELPER CSRF
// =====================================================
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
function verifyCsrfToken(string $token): bool
{
    if (
        empty($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        http_response_code(419);
        exit('419 - Token CSRF tidak valid. Silakan muat ulang halaman.');
    }
    return true;
}
// =====================================================
// 10. HELPER FLASH MESSAGE
// =====================================================
function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}
function getFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}
// =====================================================
// 11. DAFTAR SELURUH MODEL
// =====================================================
$modelClasses = [
    User::class,
    Pasien::class,
    Merk::class,
    Kategori::class,
    Obat::class,
    Dokter::class,
    JadwalDokter::class,
    Kunjungan::class,
    DetilKunjungan::class,
    PendaftaranCheckup::class
];
$modelInstances = [];
// =====================================================
// 12. FACTORY CONTROLLER
// =====================================================
function makeController(
    string $controllerClass,
    mysqli $koneksi,
    array $modelClasses,
    array &$modelInstances
): object {
    // Periksa keberadaan Controller.
    if (!class_exists($controllerClass)) {
        throw new RuntimeException(
            "Controller tidak ditemukan: " . $controllerClass
        );
    }
    $reflection = new ReflectionClass($controllerClass);
    if (!$reflection->isInstantiable()) {
        throw new RuntimeException(
            "Controller tidak dapat diinisialisasi: " . $controllerClass
        );
    }
    $constructor = $reflection->getConstructor();
    // Controller tanpa constructor.
    if ($constructor === null) {
        return $reflection->newInstance();
    }
    $arguments = [];
    foreach ($constructor->getParameters() as $parameter) {
        $type = $parameter->getType();
        if (!$type instanceof ReflectionNamedType) {
            if ($parameter->isDefaultValueAvailable()) {
                $arguments[] = $parameter->getDefaultValue();
                continue;
            }
            throw new RuntimeException(
                "Type hint parameter $" .
                $parameter->getName() .
                " tidak ditemukan pada " . $controllerClass
            );
        }
        $typeName = $type->getName();
        // Dependency koneksi database.
        if ($typeName === mysqli::class) {
            $arguments[] = $koneksi;
            continue;
        }
        // Dependency Model.
        if (in_array($typeName, $modelClasses, true)) {
            // Gunakan instance Model yang sudah dibuat.
            if (!isset($modelInstances[$typeName])) {
                $modelInstances[$typeName] = new $typeName($koneksi);
            }
            $arguments[] = $modelInstances[$typeName];
            continue;
        }
        // Parameter opsional.
        if ($parameter->isDefaultValueAvailable()) {
            $arguments[] = $parameter->getDefaultValue();
            continue;
        }
        if ($parameter->allowsNull()) {
            $arguments[] = null;
            continue;
        }
        throw new RuntimeException(
            "Dependency " . $typeName .
            " belum terdaftar pada Controller " . $controllerClass .
            ". Periksa constructor Controller."
        );
    }
    return $reflection->newInstanceArgs($arguments);
}
// =====================================================
// 13. DAFTAR MODULE DAN CONTROLLER
// =====================================================
$routes = [
    // Zona publik
    'landing' => LandingController::class,
    // Authentication
    'auth' => AuthController::class,
    // Zona user
    'dashboard' => DashboardController::class,
    'user' => UserController::class,
    'pasien' => PasienController::class,
    'merk' => MerkController::class,
    'kategori' => KategoriController::class,
    'obat' => ObatController::class,
    'dokter' => DokterController::class,
    'jadwaldokter' => JadwalDokterController::class,
    'kunjungan' => KunjunganController::class,
    'detilkunjungan' => DetilKunjunganController::class,
    'pendaftarancheckup' => PendaftaranCheckupController::class,
    'laporan' => LaporanController::class,
];
// =====================================================
// 14. DAFTAR ACTION
// =====================================================
$allowedActions = [
    'landing' => [
        'home',
        'daftardokter',
        'detildokter',
        'daftarobat',
        'kontak',
        'tentang'
    ],
    'auth' => [
        'login',
        'logout'
    ],
    'dashboard' => [
        'index'
    ],
    'user' => [
        'index',
        'create',
        'store',
        'show',
        'edit',
        'update',
        'updatePassword',
        'delete'
    ],
    'pasien' => [
        'index',
        'create',
        'store',
        'show',
        'edit',
        'update',
        'delete'
    ],
    'merk' => [
        'index',
        'create',
        'store',
        'show',
        'edit',
        'update',
        'delete'
    ],
    'kategori' => [
        'index',
        'create',
        'store',
        'show',
        'edit',
        'update',
        'delete'
    ],
    'obat' => [
        'index',
        'create',
        'store',
        'show',
        'edit',
        'update',
        'delete'
    ],
    'dokter' => [
        'index',
        'create',
        'store',
        'show',
        'edit',
        'update',
        'delete'
    ],
    'jadwaldokter' => [
        'index',
        'create',
        'store',
        'show',
        'edit',
        'update',
        'delete'
    ],
    'kunjungan' => [
        'index',
        'create',
        'store',
        'proses',
        'simpanProses',
        'show',
        'edit',
        'update',
        'delete'
    ],
    'detilkunjungan' => [
        'index',
        'create',
        'store',
        'show',
        'edit',
        'update',
        'delete'
    ],
    'pendaftarancheckup' => [
        'index',
        'create',
        'store',
        'show',
        'edit',
        'update',
        'approve',
        'reject',
        'delete'
    ],
    'laporan' => [
        'laporanharian',
        'cetaklaporanharian',
        'laporanbulanan',
        'cetaklaporanbulanan',
        'laporantahunan',
        'cetaklaporantahunan',
        'laporanobat',
        'cetaklaporanobat',
    ],
];
// =====================================================
// 15. DEFAULT MODULE DAN ACTION
// =====================================================
// URL:
// http://localhost/2026/6OOP/PAKET4/
// Akan diarahkan secara internal ke:
// module=landing
// action=home
$module = strtolower(
    trim($_GET['module'] ?? 'landing')
);
$defaultActions = [
    'landing' => 'home',
    'auth' => 'login',
    'dashboard' => 'index'
];
$action = trim(
    $_GET['action'] ??
    ($defaultActions[$module] ?? 'index')
);
// =====================================================
// 16. VALIDASI MODULE
// =====================================================
if (!isset($routes[$module])) {
    http_response_code(404);
    exit('404 - Module tidak ditemukan.');
}
// =====================================================
// 17. VALIDASI ACTION
// =====================================================
if (
    !isset($allowedActions[$module]) ||
    !in_array($action, $allowedActions[$module], true)
) {
    http_response_code(404);
    exit('404 - Action tidak ditemukan.');
}
// =====================================================
// 18. PROTEKSI ZONA
// =====================================================
// Landing:
// Dapat diakses tanpa login.
// Auth:
// Login dapat diakses tanpa login.
// Logout wajib login.
// Zona user:
// Wajib login.
if ($module === 'auth' && $action === 'logout') {
    requireLogin();
} elseif (
    $module !== 'landing' &&
    $module !== 'auth'
) {
    requireLogin();
}
// =====================================================
// 19. PROTEKSI METHOD POST
// =====================================================
$postActions = [
    'store',
    'update',
    'updatePassword',
    'approve',
    'reject',
    'delete'
];
if (
    in_array($action, $postActions, true) ||
    ($module === 'auth' && $action === 'logout')
) {
    requirePost();
}
// =====================================================
// 20. MAPPING NAMA METHOD LANDING
// =====================================================
// Mendukung nama method sesuai versi Controller
// yang telah dibuat sebelumnya.
$landingMethods = [
    'home' => [
        'home'
    ],
    'daftardokter' => [
        'daftardokter',
        'daftarDokter'
    ],
    'detildokter' => [
        'detildokter',
        'detailDokter'
    ],
    'daftarobat' => [
        'daftarobat',
        'daftarObat'
    ],
    'kontak' => [
        'kontak'
    ],
    'tentang' => [
        'tentang'
    ]
];
// =====================================================
// 21. EKSEKUSI ROUTING
// =====================================================
try {
    // Buat hanya Controller yang sedang dipanggil.
    $controllerClass = $routes[$module];
    $controller = makeController(
        $controllerClass,
        $koneksi,
        $modelClasses,
        $modelInstances
    );
    // -----------------------------------------------
    // ZONA LANDING
    // -----------------------------------------------
    if ($module === 'landing') {
        $methodCandidates = $landingMethods[$action];
        $method = null;
        foreach ($methodCandidates as $candidate) {
            if (is_callable([$controller, $candidate])) {
                $method = $candidate;
                break;
            }
        }
        if ($method === null) {
            throw new RuntimeException(
                "Method landing untuk action " .
                $action . " tidak ditemukan."
            );
        }
        $controller->{$method}();
    // -----------------------------------------------
    // ZONA AUTH
    // -----------------------------------------------
    } elseif ($module === 'auth') {
        if (!is_callable([$controller, $action])) {
            throw new RuntimeException(
                "Method " . $action .
                " tidak ditemukan pada AuthController."
            );
        }
        // Jika sudah login, tidak perlu login kembali.
        if (
            $action === 'login' &&
            !empty($_SESSION['iduser'])
        ) {
            header('Location: index.php?module=dashboard&action=index');
            exit;
        }
        $controller->{$action}();
    // -----------------------------------------------
    // ZONA DASHBOARD
    // -----------------------------------------------
    } else {
        if (!is_callable([$controller, $action])) {
            throw new RuntimeException(
                "Method " . $action .
                " tidak ditemukan pada " . $controllerClass
            );
        }
        $controller->{$action}();
    }
// =====================================================
// 22. PENANGANAN ERROR
// =====================================================
} catch (Throwable $e) {
    http_response_code(500);
    error_log(
        '[Klinikalya] ' .
        $e->getMessage() .
        ' | File: ' .
        $e->getFile() .
        ' | Line: ' .
        $e->getLine()
    );
    echo '<div style="
        max-width:800px;
        margin:40px auto;
        padding:25px;
        font-family:Arial,sans-serif;
        border:1px solid #dc3545;
        border-radius:10px;
    ">';
  
        echo "\nBaris: " .
            $e->getLine();
        echo '</pre>';
        echo '</div>';
    }
    // Link kembali sesuai status login.
    if (!empty($_SESSION['iduser'])) {
        echo '<p style="margin-top:20px;">
            <a href="index.php?module=dashboard&action=index">
                Kembali ke Dashboard
            </a>
        </p>';
    } else {
        echo '<p style="margin-top:20px;">
            <a href="index.php?module=landing&action=home">
                Kembali ke Halaman Utama
            </a>
        </p>';
    }
    echo '</div>';
