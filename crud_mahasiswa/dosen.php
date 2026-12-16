<?php
require_once 'db.php';

$query = $pdo->query("SELECT * FROM dosen ORDER BY id DESC");
$dosens = $query->fetchAll();
$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Dosen - ARS University</title>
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
    <h2>👨‍🏫 Daftar Dosen</h2>
    <a href="tambah_dosen.php" class="btn btn-add" style="display: inline-block; margin-bottom: 20px;">➕ Tambah Dosen</a>

    <?php if ($msg === 'added'): ?> <div class="alert alert-success">✅ Data dosen berhasil ditambahkan!</div>
    <?php elseif ($msg === 'updated'): ?> <div class="alert alert-success">✅ Data dosen berhasil diperbarui!</div>
    <?php elseif ($msg === 'deleted'): ?> <div class="alert alert-danger">🗑️ Data dosen telah dihapus.</div>
    <?php elseif ($msg === 'cannot_delete'): ?> <div class="alert alert-danger">❌ Data matakuliah gagal dihapus karena masih digunakan di jadwal (terikat relasi).</div>
    <?php elseif ($msg === 'error'): ?> <div class="alert alert-danger">❌ Terjadi kesalahan saat menghapus data.</div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th style="width: 50px;">No</th>
                <th>Nama Dosen</th>
                <th>Email</th>
                <th>Homebase</th>
                <th style="width: 150px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($dosens)): ?>
                <tr>
                    <td colspan="5" style="text-align: center; color: #64748b; padding: 20px;">Belum ada data dosen.</td>
                </tr>
            <?php else: ?>
                <?php $no = 1; foreach ($dosens as $dosen): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><strong><?= e($dosen['nama_dosen']) ?></strong></td>
                    <td><?= e($dosen['email_dosen']) ?></td>
                    <td><?= e($dosen['homebase']) ?></td>
                    <td class="actions">
                        <a href="edit_dosen.php?id=<?= $dosen['id'] ?>" class="btn btn-edit">Edit</a>
                        <a href="hapus_dosen.php?id=<?= $dosen['id'] ?>" class="btn btn-delete" 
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
