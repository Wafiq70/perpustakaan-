<!DOCTYPE html>
<html>
<head>
    <title>Laporan - Perpustakaan</title>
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
            <h2>📊 Laporan Pengunjung</h2>
            <div class="report-actions">
                <button onclick="window.print()" class="btn btn-primary">🖨️ Cetak</button>
                <button onclick="exportCSV()" class="btn btn-secondary">📥 Export CSV</button>
            </div>

            <div class="table-container">
                <h3>Daftar Pengunjung</h3>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Prodi</th>
                            <th>Tanggal</th>
                            <th>Jam Masuk</th>
                            <th>Jam Keluar</th>
                            <th>Durasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; foreach ($data as $row): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['nim_asli']) ?></td>
                            <td><?= htmlspecialchars($row['nama_asli']) ?></td>
                            <td><?= htmlspecialchars($row['prodi']) ?></td>
                            <td><?= $row['tanggal'] ?></td>
                            <td><?= $row['jam_masuk'] ?></td>
                            <td><?= $row['jam_keluar'] ?? '-' ?></td>
                            <td>
                                <?php if ($row['jam_keluar']): 
                                    $masuk = new DateTime($row['jam_masuk']);
                                    $keluar = new DateTime($row['jam_keluar']);
                                    $diff = $masuk->diff($keluar);
                                    echo $diff->format('%h jam %i menit');
                                else: echo '-'; endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function exportCSV() {
            let csv = [];
            const rows = document.querySelectorAll('.table-container table tr');
            rows.forEach(row => {
                const cols = row.querySelectorAll('td, th');
                const rowData = [];
                cols.forEach(col => {
                    let text = col.textContent.trim().replace(/,/g, '');
                    rowData.push('"' + text + '"');
                });
                csv.push(rowData.join(','));
            });
            const blob = new Blob([csv.join('\n')], {type: 'text/csv'});
            const a = document.createElement('a');
            a.href = URL.createObjectURL(blob);
            a.download = 'laporan_perpustakaan.csv';
            a.click();
        }
    </script>
</body>
</html>