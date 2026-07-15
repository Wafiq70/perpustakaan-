<?php
// models/BukuTamuModel.php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../libraries/CaesarCipher.php';

class BukuTamuModel {
    private $db;
    private $cipher;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
        $this->cipher = new CaesarCipher(3);
    }

    public function insert($data) {
        try {
            $sql = "INSERT INTO tbl_buku_tamu 
                    (nim_enkripsi, nama_enkripsi, prodi, tanggal, jam_masuk, status) 
                    VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            $nim_enkripsi = $this->cipher->encrypt($data['nim']);
            $nama_enkripsi = $this->cipher->encrypt($data['nama']);
            return $stmt->execute([
                $nim_enkripsi,
                $nama_enkripsi,
                $data['prodi'],
                $data['tanggal'],
                $data['jam_masuk'],
                'aktif'
            ]);
        } catch(PDOException $e) {
            return false;
        }
    }

    public function getAll() {
        try {
            $sql = "SELECT * FROM tbl_buku_tamu ORDER BY created_at DESC";
            $stmt = $this->db->query($sql);
            $results = $stmt->fetchAll();
            foreach ($results as &$row) {
                $row['nim_asli'] = $this->cipher->decrypt($row['nim_enkripsi']);
                $row['nama_asli'] = $this->cipher->decrypt($row['nama_enkripsi']);
            }
            return $results;
        } catch(PDOException $e) {
            return [];
        }
    }

    public function updateKeluar($id) {
        try {
            $sql = "UPDATE tbl_buku_tamu SET jam_keluar = NOW(), status = 'selesai' WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$id]);
        } catch(PDOException $e) {
            return false;
        }
    }

    public function getStats() {
        try {
            $stats = [];
            $sql = "SELECT COUNT(*) as total FROM tbl_buku_tamu WHERE tanggal = CURDATE()";
            $stmt = $this->db->query($sql);
            $stats['hari_ini'] = $stmt->fetchColumn();
            
            $sql = "SELECT COUNT(*) as total FROM tbl_buku_tamu 
                    WHERE MONTH(tanggal) = MONTH(CURDATE()) AND YEAR(tanggal) = YEAR(CURDATE())";
            $stmt = $this->db->query($sql);
            $stats['bulan_ini'] = $stmt->fetchColumn();
            
            $sql = "SELECT COUNT(*) as total FROM tbl_buku_tamu WHERE status = 'aktif'";
            $stmt = $this->db->query($sql);
            $stats['aktif'] = $stmt->fetchColumn();
            return $stats;
        } catch(PDOException $e) {
            return ['hari_ini' => 0, 'bulan_ini' => 0, 'aktif' => 0];
        }
    }

    public function logActivity($user_id, $aktivitas, $detail = '') {
        try {
            $sql = "INSERT INTO tbl_log (user_id, aktivitas, detail, ip_address) VALUES (?, ?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$user_id, $aktivitas, $detail, $_SERVER['REMOTE_ADDR']]);
        } catch(PDOException $e) {
            return false;
        }
    }
}
?>