<!DOCTYPE html>
<html>
<head>
    <title>Data Pengunjung - Perpustakaan</title>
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
                    <a href="index.php?action=verifikasi_mahasiswa">✅ Verifikasi</a>
                <?php endif; ?>
                <a href="index.php?action=logout" class="logout">Logout</a>
            </div>
        </nav>

        <div class="content">
            <h2>👥 Data Pengunjung</h2>
            <p class="note">🔓 Data telah didekripsi untuk ditampilkan</p>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Prodi</th>
                            <th>Tanggal</th>
                            <th>Jam Masuk</th>
                            <th>Jam Keluar</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data as $row): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['nim_asli']) ?></td>
                            <td><?= htmlspecialchars($row['nama_asli']) ?></td>
                            <td><?= htmlspecialchars($row['prodi']) ?></td>
                            <td><?= $row['tanggal'] ?></td>
                            <td><?= $row['jam_masuk'] ?></td>
                            <td><?= $row['jam_keluar'] ?? '-' ?></td>
                            <td>
                                <span class="badge <?= $row['status'] === 'aktif' ? 'badge-active' : 'badge-selesai' ?>">
                                    <?= $row['status'] ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>