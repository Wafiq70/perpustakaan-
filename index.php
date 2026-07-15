<?php
// index.php
require_once __DIR__ . '/controllers/BukuTamuController.php';
require_once __DIR__ . '/controllers/RegisterController.php';

$controller = new BukuTamuController();
$registerController = new RegisterController();

$action = isset($_GET['action']) ? $_GET['action'] : 'index';

switch ($action) {
    // Login & Logout
    case 'login':
        $controller->login();
        break;
    case 'logout':
        $controller->logout();
        break;
    
    // Register
    case 'register':
        $registerController->index();
        break;
    case 'proses_register':
        $registerController->register();
        break;
    
    // Verifikasi Mahasiswa (Admin)
    case 'verifikasi_mahasiswa':
        $registerController->daftarVerifikasi();
        break;
    case 'proses_verifikasi':
        $registerController->verifikasi();
        break;
    
    // Buku Tamu
    case 'buku_tamu':
        $controller->bukuTamu();
        break;
    case 'tambah_buku_tamu':
        $controller->tambahBukuTamu();
        break;
    case 'data_pengunjung':
        $controller->dataPengunjung();
        break;
    case 'laporan':
        $controller->laporan();
        break;
    
    // Dashboard
    default:
        $controller->index();
        break;
}
?>