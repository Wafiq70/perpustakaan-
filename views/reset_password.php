<?php
// reset_password.php
echo "<!DOCTYPE html>
<html>
<head>
    <title>Reset Password - Perpustakaan</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; background: #f0f2f5; }
        .container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #333; }
        .success { color: #28a745; }
        .error { color: #dc3545; }
        .btn { display: inline-block; padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; margin-top: 10px; }
        .btn:hover { background: #5a67d8; }
        .info { background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 10px 0; border-left: 4px solid #667eea; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🔐 Reset Password</h1>
        <div class='info'>
            <strong>Password baru:</strong> admin123
        </div>
        <hr>";

$password = 'admin123';
$hash = password_hash($password, PASSWORD_BCRYPT);

try {
    $pdo = new PDO("mysql:host=localhost;dbname=perpustakaan", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Reset password admin
    $stmt = $pdo->prepare("UPDATE tbl_user SET password = ? WHERE username = 'admin'");
    $stmt->execute([$hash]);
    echo "<p class='success'>✅ Password admin direset</p>";
    
    // Reset password petugas1
    $stmt = $pdo->prepare("UPDATE tbl_user SET password = ? WHERE username = 'petugas1'");
    $stmt->execute([$hash]);
    echo "<p class='success'>✅ Password petugas1 direset</p>";
    
    // Reset password mahasiswa
    $stmt = $pdo->prepare("UPDATE tbl_mahasiswa SET password = ? WHERE nim IN ('2310001', '2310002')");
    $stmt->execute([$hash]);
    echo "<p class='success'>✅ Password mahasiswa direset</p>";
    
    echo "<hr>";
    echo "<h3 class='success'>✅ Semua password berhasil direset ke: <strong>admin123</strong></h3>";
    echo "<br><a href='index.php' class='btn'>→ Kembali ke Login</a>";
    
} catch(PDOException $e) {
    echo "<p class='error'>❌ Error: " . $e->getMessage() . "</p>";
    echo "<p>Pastikan database sudah dibuat dan XAMPP MySQL running!</p>";
    echo "<br><a href='index.php' class='btn'>→ Kembali ke Login</a>";
}

echo "    </div>
</body>
</html>";
?>