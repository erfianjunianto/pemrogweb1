<?php
require_once 'db.php';

$query = $pdo->query("SELECT 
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
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f1f5f9; color: #1e293b; padding: 0; }
        .navbar { background: #0e2a47; padding: 15px 30px; display: flex; gap: 20px; }
        .navbar a { color: white; text-decoration: none; font-weight: 600; font-size: 0.9rem; }
        .navbar a:hover { color: #f59e0b; }
        .container { max-width: 1000px; margin: 30px auto; padding: 0 15px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px; }
        h2 { color: #0e2a47; font-size: 1.5rem; }
        
        .btn { display: inline-block; padding: 8px 14px; text-decoration: none; border-radius: 5px; font-size: 0.85rem; font-weight: 600; transition: 0.2s; border: none; cursor: pointer; }
        .btn-add { background: #f59e0b; color: #0e2a47; } .btn-add:hover { background: #d97706; color: white; }
        .btn-back { background: #64748b; color: white; } .btn-back:hover { background: #475569; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 0.9rem; }
        th { background: #0e2a47; color: white; text-align: left; padding: 12px; }
        td { padding: 12px; border-bottom: 1px solid #e2e8f0; vertical-align: middle; }
        tr:hover { background-color: #f8fafc; }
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
    <h2 style="margin-bottom: 20px; color: #0e2a47;">📅 Jadwal Matakuliah</h2>
    <a href="tambah_jadwal.php" class="btn btn-add" style="display: inline-block; margin-bottom: 20px;">➕ Tambah Jadwal</a>

    <table>
        <thead>
            <tr>
                <th style="width: 50px;">No</th>
                <th>Hari</th>
                <th>Jam</th>
                <th>Mata Kuliah</th>
                <th>SKS</th>
                <th>Dosen Pengampu</th>
                <th>Homebase</th>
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
                    <td><?= e($row['hari']) ?></td>
                    <td><?= e($row['jam_mulai']) ?> - <?= e($row['jam_selesai']) ?></td>
                    <td><strong><?= e($row['nama_mk']) ?></strong></td>
                    <td><?= e($row['sks']) ?></td>
                    <td><?= e($row['nama_dosen']) ?></td>
                    <td><?= e($row['homebase']) ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
