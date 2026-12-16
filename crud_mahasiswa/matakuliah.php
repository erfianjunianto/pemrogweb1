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
    <link rel="stylesheet" href="style.css">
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
