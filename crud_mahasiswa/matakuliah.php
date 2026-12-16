<?php
require_once 'db.php';

$query = $pdo->query("SELECT * FROM mata_kuliah ORDER BY id DESC");
$matakuliahs = $query->fetchAll();
$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Matakuliah - ARS University</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f1f5f9; color: #1e293b; padding: 0; }
        .navbar { background: #0e2a47; padding: 15px 30px; display: flex; gap: 20px; }
        .navbar a { color: white; text-decoration: none; font-weight: 600; font-size: 0.9rem; }
        .navbar a:hover { color: #f59e0b; }
        .container { max-width: 1000px; margin: 30px auto; padding: 25px; background: white; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); border-top: 5px solid #0e2a47; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px; }
        h2 { color: #0e2a47; font-size: 1.5rem; }
        
        .btn { display: inline-block; padding: 8px 14px; text-decoration: none; border-radius: 5px; font-size: 0.85rem; font-weight: 600; transition: 0.2s; border: none; cursor: pointer; }
        .btn-add { background: #f59e0b; color: #0e2a47; } .btn-add:hover { background: #d97706; color: white; }
        .btn-edit { background: #f59e0b; color: white; } .btn-edit:hover { background: #d97706; }
        .btn-delete { background: #dc2626; color: white; } .btn-delete:hover { background: #b91c1c; }
        .btn-back { background: #64748b; color: white; } .btn-back:hover { background: #475569; }
        
        .alert { padding: 12px; border-radius: 5px; margin-bottom: 20px; font-size: 0.9rem; font-weight: 500; }
        .alert-success { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
        .alert-danger { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 0.9rem; }
        th { background: #0e2a47; color: white; text-align: left; padding: 12px; }
        td { padding: 12px; border-bottom: 1px solid #e2e8f0; vertical-align: middle; }
        tr:hover { background-color: #f8fafc; }
        .actions { display: flex; gap: 6px; }
    </style>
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
    <h2>👨‍🏫 Daftar Matakuliah</h2>
    <a href="tambah_matakuliah.php" class="btn btn-add" style="display: inline-block; margin-bottom: 20px;">➕ Tambah Matakuliah</a>
    </div>

    <?php if ($msg === 'added'): ?> <div class="alert alert-success">✅ Data matakuliah berhasil ditambahkan!</div>
    <?php elseif ($msg === 'updated'): ?> <div class="alert alert-success">✅ Data matakuliah berhasil diperbarui!</div>
    <?php elseif ($msg === 'deleted'): ?> <div class="alert alert-danger">🗑️ Data matakuliah telah dihapus.</div>
    <?php elseif ($msg === 'cannot_delete'): ?> <div class="alert alert-danger">❌ Data matakuliah gagal dihapus karena masih digunakan di jadwal (terikat relasi).</div>
    <?php elseif ($msg === 'error'): ?> <div class="alert alert-danger">❌ Terjadi kesalahan saat menghapus data.</div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th style="width: 50px;">No</th>
                <th>Nama Matakuliah</th>
                <th>SKS</th>
                <th style="width: 150px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($matakuliahs)): ?>
                <tr>
                    <td colspan="5" style="text-align: center; color: #64748b; padding: 20px;">Belum ada data matakuliah.</td>
                </tr>
            <?php else: ?>
                <?php $no = 1; foreach ($matakuliahs as $matakuliah): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><strong><?= e($matakuliah['nama_mk']) ?></strong></td>
                    <td><?= e($matakuliah['sks']) ?></td>
                    <td class="actions">
                        <a href="edit_matakuliah.php?id=<?= $matakuliah['id'] ?>" class="btn btn-edit">Edit</a>
                        <a href="hapus_matakuliah.php?id=<?= $matakuliah['id'] ?>" class="btn btn-delete" 
                           onclick="return confirm('Yakin hapus data?');">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
