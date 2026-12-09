<?php
// Entry point aplikasi: routing halaman ke ViewModel.
session_start();

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/Models/Klien.php';
require_once __DIR__ . '/Models/KaryawanIT.php';
require_once __DIR__ . '/Models/ProyekIT.php';
require_once __DIR__ . '/Models/AlokasiTimProyek.php';
require_once __DIR__ . '/ViewModels/BaseViewModel.php';
require_once __DIR__ . '/ViewModels/DashboardViewModel.php';
require_once __DIR__ . '/ViewModels/KlienViewModel.php';
require_once __DIR__ . '/ViewModels/KaryawanViewModel.php';
require_once __DIR__ . '/ViewModels/ProyekViewModel.php';
require_once __DIR__ . '/ViewModels/AlokasiViewModel.php';

$routes = [
    'dashboard' => 'DashboardViewModel',
    'klien' => 'KlienViewModel',
    'karyawan' => 'KaryawanViewModel',
    'proyek' => 'ProyekViewModel',
    'alokasi' => 'AlokasiViewModel',
];

$page = $_GET['page'] ?? 'dashboard';

try {
    if (!isset($routes[$page])) {
        http_response_code(404);
        echo '<h1>404 - Halaman tidak ditemukan</h1>';
        echo '<p><a href="index.php">Kembali ke dashboard</a></p>';
        exit;
    }

    $viewModelClass = $routes[$page];
    $viewModel = new $viewModelClass();
    echo $viewModel->handle();
} catch (PDOException $e) {
    http_response_code(500);
    echo '<h1>Koneksi database gagal</h1>';
    echo '<p>Pastikan database <code>it_services</code> sudah diimpor dan konfigurasi '
        . '<code>config/config.php</code> sudah benar.</p>';
    echo '<pre>' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</pre>';
}
