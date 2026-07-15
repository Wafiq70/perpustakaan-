<?php
// test_login.php
echo "<h1>🔍 TEST LOGIN MANUAL</h1>";

$username = 'admin';
$password = 'admin123';

echo "<p>Username: <strong>$username</strong></p>";
echo "<p>Password: <strong>$password</strong></p>";
echo "<hr>";

try {
    $pdo = new PDO("mysql:host=localhost;dbname=perpustakaan", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>📊 Cek tbl_user</h2>";
    
    $stmt = $pdo->prepare("SELECT * FROM tbl_user WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        echo "<p style='color:green;'>✅ User ditemukan!</p>";
        echo "<pre>";
        print_r($user);
        echo "</pre>";
        
        $hash = $user['password'];
        echo "<p>Hash di database: <code>" . $hash . "</code></p>";
        
        $verify = password_verify($password, $hash);
        echo "<p>Password verify: <strong style='color:" . ($verify ? 'green' : 'red') . ";'>" . ($verify ? '✅ BENAR' : '❌ SALAH') . "</strong></p>";
        
        if ($verify) {
            echo "<h2 style='color:green;'>✅ LOGIN BERHASIL! Redirecting...</h2>";
            echo "<script>setTimeout(function(){ window.location.href='index.php'; }, 2000);</script>";
        } else {
            echo "<h2 style='color:red;'>❌ LOGIN GAGAL! Password tidak cocok.</h2>";
            
            // Generate hash baru untuk admin
            $newHash = password_hash('admin123', PASSWORD_BCRYPT);
            echo "<p>Hash baru untuk 'admin123': <code>$newHash</code></p>";
            echo "<a href='test_login.php?fix=1' style='background:#28a745;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;'>🔧 Fix Password</a>";
        }
    } else {
        echo "<p style='color:red;'>❌ User '$username' TIDAK DITEMUKAN di database!</p>";
        echo "<p>Jalankan script SQL di phpMyAdmin untuk insert data.</p>";
    }
    
    // Proses fix
    if (isset($_GET['fix']) && $_GET['fix'] == 1) {
        echo "<hr><h3>🔧 Proses Fix...</h3>";
        $newHash = password_hash('admin123', PASSWORD_BCRYPT);
        $pdo->exec("UPDATE tbl_user SET password = '$newHash' WHERE username = 'admin'");
        $pdo->exec("UPDATE tbl_user SET password = '$newHash' WHERE username = 'petugas1'");
        $pdo->exec("UPDATE tbl_mahasiswa SET password = '$newHash' WHERE nim IN ('2310001', '2310002')");
        echo "<p style='color:green;font-weight:bold;'>✅ Password berhasil direset ke: admin123</p>";
        echo "<a href='test_login.php'>→ Refresh halaman</a>";
    }
    
} catch(PDOException $e) {
    echo "<p style='color:red;'>❌ ERROR: " . $e->getMessage() . "</p>";
    echo "<p>Pastikan XAMPP MySQL running dan database perpustakaan sudah dibuat!</p>";
}
?>