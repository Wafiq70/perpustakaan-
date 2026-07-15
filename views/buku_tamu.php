<?php
// controllers/BukuTamuController.php
require_once __DIR__ . '/../models/BukuTamuModel.php';
require_once __DIR__ . '/../models/MahasiswaModel.php';

class BukuTamuController {
    private $model;
    private $mahasiswaModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->model = new BukuTamuModel();
        $this->mahasiswaModel = new MahasiswaModel();
    }

    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            return;
        }
        $stats = $this->model->getStats();
        include __DIR__ . '/../views/dashboard.php';
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username']);
            $password = trim($_POST['password']);

            // ==========================================
            // LOGIN ADMIN / PETUGAS
            // ==========================================
            try {
                $db = Database::getInstance()->getConnection();
                
                // Cari di tbl_user
                $stmt = $db->prepare("SELECT * FROM tbl_user WHERE username = ?");
                $stmt->execute([$username]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                
                // DEBUG: Cek apakah user ditemukan
                if ($user) {
                    // Cek password
                    if (password_verify($password, $user['password'])) {
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['username'] = $user['username'];
                        $_SESSION['role'] = $user['role'];
                        $_SESSION['login_type'] = 'user';
                        header('Location: index.php');
                        return;
                    } else {
                        $_SESSION['error'] = '⚠️ Password salah!';
                        header('Location: index.php?action=login');
                        return;
                    }
                }
            } catch (Exception $e) {
                // Error, lanjut ke mahasiswa
            }

            // ==========================================
            // LOGIN MAHASISWA
            // ==========================================
            $mahasiswa = $this->mahasiswaModel->login($username, $password);
            if ($mahasiswa) {
                $_SESSION['user_id'] = $mahasiswa['id'];
                $_SESSION['username'] = $mahasiswa['nama'];
                $_SESSION['nim'] = $mahasiswa['nim'];
                $_SESSION['role'] = 'mahasiswa';
                $_SESSION['login_type'] = 'mahasiswa';
                header('Location: index.php');
                return;
            }

            // ==========================================
            // LOGIN GAGAL
            // ==========================================
            $_SESSION['error'] = '⚠️ Username/NIM atau password salah!';
            header('Location: index.php?action=login');
            return;
        }
        
        include __DIR__ . '/../views/login.php';
    }

    public function logout() {
        session_destroy();
        header('Location: index.php?action=login');
        exit();
    }

    public function bukuTamu() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            return;
        }
        include __DIR__ . '/../views/buku_tamu.php';
    }

    public function tambahBukuTamu() {
        if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php');
            return;
        }
        // ... kode tambah buku tamu
    }

    public function dataPengunjung() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] === 'mahasiswa') {
            $_SESSION['error'] = '⚠️ Anda tidak memiliki akses!';
            header('Location: index.php');
            return;
        }
        $data = $this->model->getAll();
        include __DIR__ . '/../views/data_pengunjung.php';
    }

    public function laporan() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] === 'mahasiswa') {
            $_SESSION['error'] = '⚠️ Anda tidak memiliki akses!';
            header('Location: index.php');
            return;
        }
        $data = $this->model->getAll();
        include __DIR__ . '/../views/laporan.php';
    }

    public function resetPassword() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            header('Location: index.php');
            return;
        }
        include __DIR__ . '/../views/reset_password.php';
    }

    public function prosesResetPassword() {
        // ... kode reset password
    }
}
?>