<?php
require_once 'db.php';

$query = $pdo->query("SELECT     
    jadwal.id,
    jadwal.hari, 
    jadwal.jam_mulai, 
    jadwal.jam_selesai,
    dosen.nama_dosen, 
    dosen.homebase, 
    mata_kuliah.nama_mk, 
    mata_kuliah.sks 
FROM jadwal
INNER JOIN dosen ON jadwal.id_dosen = dosen.id
INNER JOIN mata_kuliah ON jadwal.id_mk = mata_kuliah.id");

$jadwals = $query->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Jadwal Matakuliah - ARS University</title>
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
    <h2 style="margin-bottom: 20px; color: #0e2a47;">📅 Jadwal Matakuliah</h2>
    <a href="tambah_jadwal.php" class="btn btn-add" style="display: inline-block; margin-bottom: 20px;">➕ Tambah Jadwal</a>

    <table>
        <thead>
            <tr>
                <th style="width: 50px;">No</th>
                <th>Mata Kuliah</th>
                <th>SKS</th>
                <th>Dosen Pengampu</th>
                <th>Program Studi</th>
                <th>Hari/Jam</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($jadwals)): ?>
                <tr>
                    <td colspan="7" style="text-align: center; color: #64748b; padding: 20px;">Belum ada data jadwal.</td>
                </tr>
            <?php else: ?>
                <?php $no = 1; foreach ($jadwals as $row): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><strong><?= e($row['nama_mk']) ?></strong></td>
                    <td><?= e($row['sks']) ?></td>
                    <td><?= e($row['nama_dosen']) ?></td>
                    <td><?= e($row['homebase']) ?></td>
                    <td><?= e($row['hari']) ?>, <?= e($row['jam_mulai']) ?>-<?= e($row['jam_selesai']) ?></td>
                    <td class="actions">
                        <a href="jadwal_detail.php?id=<?= $row['id'] ?>" class="btn btn-detail" title="Lihat Detail">Pertemuan</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
