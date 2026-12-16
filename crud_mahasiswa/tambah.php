<?php
require_once 'db.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    function cleanInput($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
        return $data;
    }
    
    $nim = cleanInput($_POST['nim']);
    $nama = cleanInput($_POST['nama']);
    $email = cleanInput($_POST['email']);
    $prodi = cleanInput($_POST['prodi']);
    $jk = cleanInput($_POST['jenis_kelamin']);
    $alamat = cleanInput($_POST['alamat']);

    if (empty($nim) || empty($nama)) {
        $error = "NIM dan Nama wajib diisi!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO mahasiswa (nim, nama, email, prodi, jenis_kelamin, alamat) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nim, $nama, $email, $prodi, $jk, $alamat]);
        header("Location: mahasiswa.php?msg=added");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Mahasiswa</title>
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
        .alert { padding: 12px; border-radius: 5px; margin-bottom: 20px; font-size: 0.9rem; font-weight: 500; background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }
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
    <h2>➕ Tambah Mahasiswa</h2>
    <?php if ($error): ?><div class="alert"><?= $error ?></div><?php endif; ?>
    
    <form method="POST">
        <div class="form-group">
            <label>NIM</label>
            <input type="text" name="nim" required>
        </div>
        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email">
        </div>
        <div class="form-group">
            <label>Prodi</label>
            <select name="prodi">
                <option>Teknik Informatika</option>
                <option>Sistem Informasi</option>
            </select>
        </div>
        <div class="form-group">
            <label>Jenis Kelamin</label>
            <div style="display: flex; gap: 20px;">
                <label><input type="radio" name="jenis_kelamin" value="Laki-laki" checked> Laki-laki</label>
                <label><input type="radio" name="jenis_kelamin" value="Perempuan"> Perempuan</label>
            </div>
        </div>
        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" rows="3"></textarea>
        </div>
        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-submit">Simpan Data</button>
            <a href="mahasiswa.php" class="btn btn-back">Batal</a>
        </div>
    </form>
</div>

</body>
</html>
