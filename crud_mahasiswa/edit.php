<?php
require_once 'db.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM mahasiswa WHERE id = ?");
$stmt->execute([$id]);
$mhs = $stmt->fetch();

if (!$mhs) die("Data tidak ditemukan!");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "UPDATE mahasiswa SET nim=?, nama=?, email=?, prodi=?, jenis_kelamin=?, alamat=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['nim'], $_POST['nama'], $_POST['email'], $_POST['prodi'], $_POST['jenis_kelamin'], $_POST['alamat'], $id]);
    header("Location: mahasiswa.php?msg=updated");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f1f5f9; color: #1e293b; padding: 0; }
        .navbar { background: #0e2a47; padding: 15px 30px; display: flex; gap: 20px; }
        .navbar a { color: white; text-decoration: none; font-weight: 600; font-size: 0.9rem; }
        .navbar a:hover { color: #f59e0b; }
        .container { max-width: 600px; margin: 30px auto; padding: 25px; background: white; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); border-top: 5px solid #0e2a47; }
        h2 { color: #0e2a47; font-size: 1.5rem; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: 600; color: #334155; }
        input, select, textarea { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 5px; font-size: 0.9rem; }
        .btn { display: inline-block; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-size: 0.9rem; font-weight: 600; transition: 0.2s; border: none; cursor: pointer; }
        .btn-submit { background: #f59e0b; color: #0e2a47; } .btn-submit:hover { background: #d97706; color: white; }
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
    <h2>✏️ Edit Mahasiswa</h2>
    
    <form method="POST">
        <div class="form-group">
            <label>NIM</label>
            <input type="text" name="nim" value="<?= e($mhs['nim']) ?>" required>
        </div>
        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" value="<?= e($mhs['nama']) ?>" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?= e($mhs['email']) ?>">
        </div>
        <div class="form-group">
            <label>Prodi</label>
            <select name="prodi">
                <option value="Teknik Informatika" <?= $mhs['prodi']=='Teknik Informatika' ? 'selected' : '' ?>>Teknik Informatika</option>
                <option value="Sistem Informasi" <?= $mhs['prodi']=='Sistem Informasi' ? 'selected' : '' ?>>Sistem Informasi</option>
            </select>
        </div>
        <div class="form-group">
            <label>Jenis Kelamin</label>
            <div style="display: flex; gap: 20px;">
                <label><input type="radio" name="jenis_kelamin" value="Laki-laki" <?= ($mhs['jenis_kelamin'] === 'Laki-laki') ? 'checked' : '' ?>> Laki-laki</label>
                <label><input type="radio" name="jenis_kelamin" value="Perempuan" <?= ($mhs['jenis_kelamin'] === 'Perempuan') ? 'checked' : '' ?>> Perempuan</label>
            </div>
        </div>
        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" rows="3"><?= e($mhs['alamat']) ?></textarea>
        </div>
        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-submit">Update Data</button>
            <a href="mahasiswa.php" class="btn btn-back">Batal</a>
        </div>
    </form>
</div>

</body>
</html>
