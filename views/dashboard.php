<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Perpustakaan</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <nav class="navbar">
            <h1>📚 Perpustakaan</h1>
            <div class="nav-links">
                <a href="index.php">Dashboard</a>
                <a href="index.php?action=buku_tamu">📝 Buku Tamu</a>
                <a href="index.php?action=data_pengunjung">👥 Data Pengunjung</a>
                <a href="index.php?action=laporan">📊 Laporan</a>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <a href="index.php?action=verifikasi_mahasiswa" style="background:#667eea; color:white;">✅ Verifikasi</a>
                <?php endif; ?>
                <a href="index.php?action=logout" class="logout">Logout</a>
            </div>
        </nav>

        <div class="dashboard">
            <h2>Selamat Datang, <?= htmlspecialchars($_SESSION['username']) ?></h2>
            <p style="color:#666; margin-bottom:20px;">
                Role: <strong><?= $_SESSION['role'] ?></strong>
                <?php if ($_SESSION['role'] === 'mahasiswa'): ?>
                    (NIM: <?= $_SESSION['nim'] ?>)
                <?php endif; ?>
            </p>

            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Hari Ini</h3>
                    <p class="stat-number"><?= $stats['hari_ini'] ?></p>
                    <small>Pengunjung</small>
                </div>
                <div class="stat-card">
                    <h3>Bulan Ini</h3>
                    <p class="stat-number"><?= $stats['bulan_ini'] ?></p>
                    <small>Pengunjung</small>
                </div>
                <div class="stat-card">
                    <h3>Aktif</h3>
                    <p class="stat-number"><?= $stats['aktif'] ?></p>
                    <small>Di Perpustakaan</small>
                </div>
            </div>

            <div class="security-info">
                <h3>🛡️ Keamanan Sistem</h3>
                <ul>
                    <li>✅ Enkripsi Caesar Cipher (Key=3) untuk data sensitif</li>
                    <li>✅ Password di-hash dengan bcrypt</li>
                    <li>✅ Role Based Access Control</li>
                    <li>✅ Audit Log untuk semua aktivitas</li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>