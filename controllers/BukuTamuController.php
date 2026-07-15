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

            // 1. Cek admin/petugas di tbl_user
            try {
                $db = Database::getInstance()->getConnection();
                $stmt = $db->prepare("SELECT * FROM tbl_user WHERE username = ?");
                $stmt->execute([$username]);
                $user = $stmt->fetch();
                if ($user && password_verify($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role'] = $user['role'];
                    $_SESSION['login_type'] = 'user';
                    $this->model->logActivity($user['id'], 'Login', "User {$user['username']} login");
                    header('Location: index.php');
                    return;
                }
            } catch (Exception $e) {}

            // 2. Cek mahasiswa di tbl_mahasiswa
            $mahasiswa = $this->mahasiswaModel->login($username, $password);
            if ($mahasiswa) {
                $_SESSION['user_id'] = $mahasiswa['id'];
                $_SESSION['username'] = $mahasiswa['nama'];
                $_SESSION['nim'] = $mahasiswa['nim'];
                $_SESSION['role'] = 'mahasiswa';
                $_SESSION['login_type'] = 'mahasiswa';
                $this->model->logActivity($mahasiswa['id'], 'Login', "Mahasiswa {$mahasiswa['nama']} login");
                header('Location: index.php');
                return;
            }

            $_SESSION['error'] = '⚠️ Username/NIM atau password salah!';
            header('Location: index.php?action=login');
            return;
        }
        include __DIR__ . '/../views/login.php';
    }

    public function logout() {
        if (isset($_SESSION['user_id'])) {
            $this->model->logActivity($_SESSION['user_id'], 'Logout', "User {$_SESSION['username']} logout");
        }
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

        if ($_SESSION['login_type'] === 'mahasiswa') {
            $nim = $_SESSION['nim'];
            $nama = $_SESSION['username'];
            $prodi = $_POST['prodi'] ?? 'Informatika';
        } else {
            $nim = $_POST['nim'];
            $nama = $_POST['nama'];
            $prodi = $_POST['prodi'];
        }

        $data = [
            'nim' => $nim,
            'nama' => $nama,
            'prodi' => $prodi,
            'tanggal' => date('Y-m-d'),
            'jam_masuk' => date('H:i:s')
        ];

        if ($this->model->insert($data)) {
            $this->model->logActivity($_SESSION['user_id'], 'Input Buku Tamu', "NIM: {$data['nim']}, Nama: {$data['nama']}");
            $_SESSION['message'] = '✅ Data berhasil disimpan dengan enkripsi!';
        } else {
            $_SESSION['error'] = '❌ Gagal menyimpan data!';
        }
        header('Location: index.php?action=buku_tamu');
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
}
?>