<?php
require_once 'db.php';

// Ambil semua data mahasiswa diurutkan dari yang terbaru
$stmt = $pdo->query("SELECT * FROM mahasiswa ORDER BY id DESC");
$mahasiswa = $stmt->fetchAll();

// Tangkap pesan notifikasi dari URL (jika ada)
$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa - ARS University</title>
    <link rel="stylesheet" href="style.css">
    <!-- <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f1f5f9; color: #1e293b; padding: 0; }
        .navbar { background: #0e2a47; padding: 15px 30px; display: flex; gap: 20px; }
        .navbar a { color: white; text-decoration: none; font-weight: 600; font-size: 0.9rem; }
        .navbar a:hover { color: #f59e0b; }
        .container { max-width: 1000px; margin: 30px auto; padding: 25px; background: white; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); border-top: 5px solid #0e2a47; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px; }
        h2 { color: #0e2a47; font-size: 1.5rem; }
        
        /* Tombol & Link */
        .btn { display: inline-block; padding: 8px 14px; text-decoration: none; border-radius: 5px; font-size: 0.85rem; font-weight: 600; transition: 0.2s; border: none; cursor: pointer; }
        .btn-add { background: #f59e0b; color: #0e2a47; } .btn-add:hover { background: #d97706; color: white; }
        .btn-detail { background: #0284c7; color: white; } .btn-detail:hover { background: #0369a1; }
        .btn-edit { background: #f59e0b; color: white; } .btn-edit:hover { background: #d97706; }
        .btn-delete { background: #dc2626; color: white; } .btn-delete:hover { background: #b91c1c; }
        .btn-back { background: #64748b; color: white; } .btn-back:hover { background: #475569; }

        /* Notifikasi Alert */
        .alert { padding: 12px; border-radius: 5px; margin-bottom: 20px; font-size: 0.9rem; font-weight: 500; }
        .alert-success { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
        .alert-danger { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }

        /* Tabel */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 0.9rem; }
        th { background: #0e2a47; color: white; text-align: left; padding: 12px; }
        td { padding: 12px; border-bottom: 1px solid #e2e8f0; vertical-align: middle; }
        tr:hover { background-color: #f8fafc; }
        .actions { display: flex; gap: 6px; }
    </style> -->
</head>
<body>

<nav class="navbar">
    <a href="index.php">Home</a>
    <a href="mahasiswa.php">Data Mahasiswa</a>
    <a href="dosen.php">Data Dosen</a>
    <a href="matakuliah.php">Data Matakuliah</a>
    <a href="jadwal.php">Data Jadwal</a>
</nav>

<div class="container">
    <h2>🎓 Sistem Data Mahasiswa</h2>
    <a href="tambah.php" class="btn btn-add" style="display: inline-block; margin-bottom: 20px;">➕ Tambah Mahasiswa Baru</a>

    <!-- NOTIFIKASI PESAN -->
    <?php if ($msg === 'added'): ?>
        <div class="alert alert-success">✅ Data mahasiswa berhasil ditambahkan!</div>
    <?php elseif ($msg === 'updated'): ?>
        <div class="alert alert-success">✅ Data mahasiswa berhasil diperbarui!</div>
    <?php elseif ($msg === 'deleted'): ?>
        <div class="alert alert-danger">🗑️ Data mahasiswa telah dihapus.</div>
    <?php endif; ?>

    <!-- TABEL DATA -->
    <table>
        <thead>
            <tr>
                <th style="width: 50px;">No</th>
                <th>NIM</th>
                <th>Nama Lengkap</th>
                <th>Prodi</th>
                <th>Jenis Kelamin</th>
                <th style="width: 210px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($mahasiswa)): ?>
                <tr>
                    <td colspan="6" style="text-align: center; color: #64748b; padding: 20px;">Belum ada data mahasiswa.</td>
                </tr>
            <?php else: ?>
                <?php $no = 1; foreach ($mahasiswa as $row): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><strong><?= e($row['nim']) ?></strong></td>
                    <td><?= e($row['nama']) ?></td>
                    <td><?= e($row['prodi']) ?></td>
                    <td><?= e($row['jenis_kelamin']) ?></td>
                    <td class="actions">
                        <a href="detail.php?id=<?= $row['id'] ?>" class="btn btn-detail" title="Lihat Detail">Detail</a>
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-edit" title="Ubah Data">Edit</a>
                        <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-delete" 
                           onclick="return confirm('Apakah Anda yakin ingin menghapus data <?= e($row['nama']) ?>?');" title="Hapus Data">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>