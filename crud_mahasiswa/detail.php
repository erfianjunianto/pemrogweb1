<?php
require_once 'db.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM mahasiswa WHERE id = ?");
$stmt->execute([$id]);
$mhs = $stmt->fetch();

if (!$mhs) {
    header("Location: index.php?msg=notfound");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Mahasiswa</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f1f5f9; color: #1e293b; padding: 0; }
        .navbar { background: #0e2a47; padding: 15px 30px; display: flex; gap: 20px; }
        .navbar a { color: white; text-decoration: none; font-weight: 600; font-size: 0.9rem; }
        .navbar a:hover { color: #f59e0b; }
        .container { max-width: 600px; margin: 30px auto; padding: 25px; background: white; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); border-top: 5px solid #0e2a47; }
        h2 { color: #0e2a47; font-size: 1.5rem; margin-bottom: 20px; }
        .detail-row { display: flex; padding: 10px 0; border-bottom: 1px solid #e2e8f0; }
        .detail-label { width: 150px; font-weight: 600; color: #64748b; }
        .btn { display: inline-block; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-size: 0.9rem; font-weight: 600; transition: 0.2s; border: none; cursor: pointer; }
        .btn-edit { background: #f59e0b; color: #0e2a47; } .btn-edit:hover { background: #d97706; color: white; }
        .btn-back { background: #64748b; color: white; } .btn-back:hover { background: #475569; }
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
    <h2>📋 Detail Mahasiswa</h2>
    
    <div class="detail-row">
        <div class="detail-label">NIM</div>
        <div><?= e($mhs['nim']) ?></div>
    </div>
    <div class="detail-row">
        <div class="detail-label">Nama</div>
        <div><?= e($mhs['nama']) ?></div>
    </div>
    <div class="detail-row">
        <div class="detail-label">Email</div>
        <div><?= e($mhs['email']) ?></div>
    </div>
    <div class="detail-row">
        <div class="detail-label">Prodi</div>
        <div><?= e($mhs['prodi']) ?></div>
    </div>
    <div class="detail-row">
        <div class="detail-label">Jenis Kelamin</div>
        <div><?= e($mhs['jenis_kelamin']) ?></div>
    </div>
    <div class="detail-row">
        <div class="detail-label">Alamat</div>
        <div><?= e($mhs['alamat'] ?: '-') ?></div>
    </div>

    <div style="margin-top: 20px; display: flex; gap: 10px;">
        <a href="mahasiswa.php" class="btn btn-back">Kembali</a>
        <a href="edit.php?id=<?= $mhs['id'] ?>" class="btn btn-edit">Edit Data</a>
    </div>
</div>

</body>
</html>
