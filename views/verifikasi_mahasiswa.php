<!DOCTYPE html>
<html>
<head>
    <title>Verifikasi Mahasiswa - Perpustakaan</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .status-pending { background:#fff3cd; color:#856404; padding:4px 12px; border-radius:20px; font-size:12px; }
        .status-verified { background:#d4edda; color:#155724; padding:4px 12px; border-radius:20px; font-size:12px; }
        .status-rejected { background:#f8d7da; color:#721c24; padding:4px 12px; border-radius:20px; font-size:12px; }
        .btn-verify { padding:4px 12px; border:none; border-radius:4px; cursor:pointer; font-size:12px; margin:2px; }
        .btn-verify-approve { background:#28a745; color:white; }
        .btn-verify-approve:hover { background:#218838; }
        .btn-verify-reject { background:#dc3545; color:white; }
        .btn-verify-reject:hover { background:#c82333; }
    </style>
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
                <a href="index.php?action=verifikasi_mahasiswa" style="background:#667eea; color:white;">✅ Verifikasi</a>
                <a href="index.php?action=logout" class="logout">Logout</a>
            </div>
        </nav>

        <div class="content">
            <h2>✅ Verifikasi Registrasi Mahasiswa</h2>
            <p class="note">📋 Mahasiswa yang menunggu verifikasi</p>

            <?php if (isset($_SESSION['message'])): ?>
                <div class="alert success"><?= $_SESSION['message']; unset($_SESSION['message']); ?></div>
            <?php endif; ?>
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
            <?php endif; ?>

            <div class="table-container">
                <?php if (empty($mahasiswa)): ?>
                    <div style="text-align:center; padding:40px;">
                        <h3 style="color:#28a745;">✅ Tidak ada mahasiswa pending</h3>
                    </div>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIM</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Prodi</th>
                                <th>Tanggal Daftar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach ($mahasiswa as $row): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><strong><?= htmlspecialchars($row['nim']) ?></strong></td>
                                <td><?= htmlspecialchars($row['nama']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td><?= htmlspecialchars($row['prodi']) ?></td>
                                <td><?= date('d-m-Y H:i', strtotime($row['created_at'])) ?></td>
                                <td>
                                    <form method="POST" action="index.php?action=proses_verifikasi" style="display:inline;">
                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                        <button type="submit" name="status" value="verified" 
                                                class="btn-verify btn-verify-approve"
                                                onclick="return confirm('Verifikasi <?= htmlspecialchars($row['nama']) ?>?')">
                                            ✅ Verifikasi
                                        </button>
                                        <button type="submit" name="status" value="rejected" 
                                                class="btn-verify btn-verify-reject"
                                                onclick="return confirm('Tolak <?= htmlspecialchars($row['nama']) ?>?')">
                                            ❌ Tolak
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>