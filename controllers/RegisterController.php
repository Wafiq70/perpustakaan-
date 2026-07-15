<?php
// controllers/RegisterController.php
require_once __DIR__ . '/../models/MahasiswaModel.php';

class RegisterController {
    private $model;

    public function __construct() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $this->model = new MahasiswaModel();
}

    public function index() {
        include __DIR__ . '/../views/register.php';
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=register');
            return;
        }

        $errors = [];
        $nim = trim($_POST['nim'] ?? '');
        $nama = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $prodi = trim($_POST['prodi'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if (empty($nim)) $errors[] = 'NIM wajib diisi';
        elseif (!preg_match('/^\d+$/', $nim)) $errors[] = 'NIM harus angka';
        elseif (strlen($nim) < 7) $errors[] = 'NIM minimal 7 digit';

        if (empty($nama)) $errors[] = 'Nama wajib diisi';
        elseif (strlen($nama) < 3) $errors[] = 'Nama minimal 3 karakter';

        if (empty($email)) $errors[] = 'Email wajib diisi';
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email tidak valid';

        if (empty($prodi)) $errors[] = 'Program Studi wajib dipilih';

        if (empty($password)) $errors[] = 'Password wajib diisi';
        elseif (strlen($password) < 6) $errors[] = 'Password minimal 6 karakter';
        elseif ($password !== $confirm) $errors[] = 'Konfirmasi password tidak sama';

        if ($this->model->checkNimExists($nim)) $errors[] = 'NIM sudah terdaftar!';
        if ($this->model->checkEmailExists($email)) $errors[] = 'Email sudah terdaftar!';

        if (!empty($errors)) {
            $_SESSION['register_errors'] = $errors;
            $_SESSION['old_input'] = $_POST;
            header('Location: index.php?action=register');
            return;
        }

        $hashed = password_hash($password, PASSWORD_BCRYPT);
        $data = [
            'nim' => $nim,
            'nama' => $nama,
            'email' => $email,
            'prodi' => $prodi,
            'password' => $hashed,
            'status_verifikasi' => 'pending'
        ];

        if ($this->model->insert($data)) {
            $_SESSION['register_success'] = 'Registrasi berhasil! Tunggu verifikasi dari admin.';
            header('Location: index.php?action=login');
        } else {
            $_SESSION['register_errors'] = ['Gagal mendaftar. Coba lagi.'];
            header('Location: index.php?action=register');
        }
    }

    public function daftarVerifikasi() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            header('Location: index.php');
            return;
        }
        $mahasiswa = $this->model->getAllPending();
        include __DIR__ . '/../views/verifikasi_mahasiswa.php';
    }

    public function verifikasi() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            header('Location: index.php');
            return;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? 0;
            $status = $_POST['status'] ?? '';
            if ($id && in_array($status, ['verified', 'rejected'])) {
                if ($this->model->updateStatus($id, $status)) {
                    $_SESSION['message'] = 'Status mahasiswa berhasil diupdate!';
                } else {
                    $_SESSION['error'] = 'Gagal mengupdate status!';
                }
            }
        }
        header('Location: index.php?action=verifikasi_mahasiswa');
    }
}
?>