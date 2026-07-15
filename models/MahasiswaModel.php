<?php
// models/MahasiswaModel.php
require_once __DIR__ . '/../config/database.php';

class MahasiswaModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function insert($data) {
        try {
            $sql = "INSERT INTO tbl_mahasiswa (nim, nama, email, prodi, password, status_verifikasi) 
                    VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                $data['nim'],
                $data['nama'],
                $data['email'],
                $data['prodi'],
                $data['password'],
                $data['status_verifikasi']
            ]);
        } catch(PDOException $e) {
            return false;
        }
    }

    public function checkNimExists($nim) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM tbl_mahasiswa WHERE nim = ?");
        $stmt->execute([$nim]);
        return $stmt->fetchColumn() > 0;
    }

    public function checkEmailExists($email) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM tbl_mahasiswa WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetchColumn() > 0;
    }

    public function getAllPending() {
        $stmt = $this->db->query("SELECT * FROM tbl_mahasiswa WHERE status_verifikasi = 'pending' ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM tbl_mahasiswa ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public function updateStatus($id, $status) {
        $stmt = $this->db->prepare("UPDATE tbl_mahasiswa SET status_verifikasi = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    public function login($nim, $password) {
        $stmt = $this->db->prepare("SELECT * FROM tbl_mahasiswa WHERE nim = ? AND status_verifikasi = 'verified'");
        $stmt->execute([$nim]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
}
?>