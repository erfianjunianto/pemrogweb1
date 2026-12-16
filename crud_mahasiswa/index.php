<?php
require_once 'db.php';

// Hitung jumlah data
$jml_mhs = $pdo->query("SELECT COUNT(*) FROM mahasiswa")->fetchColumn();
$jml_dosen = $pdo->query("SELECT COUNT(*) FROM dosen")->fetchColumn();
$jml_mk = $pdo->query("SELECT COUNT(*) FROM mata_kuliah")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Akademik</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f1f5f9; color: #1e293b; padding: 0; }
        .navbar { background: #0e2a47; padding: 15px 30px; display: flex; gap: 20px; justify-content: center; }
        .navbar a { color: white; text-decoration: none; font-weight: 600; font-size: 0.9rem; }
        .navbar a:hover { color: #f59e0b; }
        .container { max-width: 1000px; margin: 30px auto; padding: 0 15px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }
        .card { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); text-align: center; border-top: 4px solid #0e2a47; }
        .card h3 { font-size: 1rem; color: #64748b; }
        .card p { font-size: 2rem; font-weight: bold; color: #0e2a47; margin-top: 10px; }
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
    <h2 style="margin-bottom: 20px; color: #0e2a47;">Dashboard Akademik</h2>
    <div class="grid">
        <div class="card">
            <h3>Jumlah Mahasiswa</h3>
            <p><?= $jml_mhs ?></p>
        </div>
        <div class="card">
            <h3>Jumlah Dosen</h3>
            <p><?= $jml_dosen ?></p>
        </div>
        <div class="card">
            <h3>Jumlah Matakuliah</h3>
            <p><?= $jml_mk ?></p>
        </div>
    </div>
</div>

</body>
</html>
