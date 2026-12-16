<?php
require_once 'db.php';

$dosens = $pdo->query("SELECT id, nama_dosen FROM dosen ORDER BY nama_dosen")->fetchAll();
$matakuliahs = $pdo->query("SELECT id, nama_mk FROM mata_kuliah ORDER BY nama_mk")->fetchAll();

if (isset($_POST['submit'])) {
    $id_dosen = $_POST['id_dosen'];
    $id_mk = $_POST['id_mk'];
    $hari = $_POST['hari'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];

    $stmt = $pdo->prepare("INSERT INTO jadwal (id_dosen, id_mk, hari, jam_mulai, jam_selesai) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$id_dosen, $id_mk, $hari, $jam_mulai, $jam_selesai]);
    header("Location: jadwal.php?msg=added");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Jadwal - ARS University</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f1f5f9; color: #1e293b; padding: 0; }
        .navbar { background: #0e2a47; padding: 15px 30px; display: flex; gap: 20px; }
        .navbar a { color: white; text-decoration: none; font-weight: 600; font-size: 0.9rem; }
        .navbar a:hover { color: #f59e0b; }
        .container { max-width: 600px; margin: 30px auto; padding: 25px; background: white; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); border-top: 5px solid #0e2a47; }
        .header { margin-bottom: 20px; }
        h2 { color: #0e2a47; font-size: 1.5rem; }
        
        .btn { display: inline-block; padding: 8px 14px; text-decoration: none; border-radius: 5px; font-size: 0.85rem; font-weight: 600; transition: 0.2s; border: none; cursor: pointer; }
        .btn-submit { background: #f59e0b; color: #0e2a47; } .btn-submit:hover { background: #d97706; color: white; }
        .btn-back { background: #64748b; color: white; } .btn-back:hover { background: #475569; }
        
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: 600; color: #334155; }
        select, input { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 5px; font-size: 0.9rem; }
        .btn-group { display: flex; gap: 10px; }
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
    <h2>➕ Tambah Jadwal</h2>

    <form method="POST">
        <div class="form-group">
            <label>Dosen</label>
            <select name="id_dosen" required>
                <option value="">-- Pilih Dosen --</option>
                <?php foreach ($dosens as $dosen): ?>
                    <option value="<?= $dosen['id'] ?>"><?= e($dosen['nama_dosen']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Mata Kuliah</label>
            <select name="id_mk" required>
                <option value="">-- Pilih Mata Kuliah --</option>
                <?php foreach ($matakuliahs as $mk): ?>
                    <option value="<?= $mk['id'] ?>"><?= e($mk['nama_mk']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Hari</label>
            <select name="hari" required>
                <option value="">-- Pilih Hari --</option>
                <option value="Senin">Senin</option>
                <option value="Selasa">Selasa</option>
                <option value="Rabu">Rabu</option>
                <option value="Kamis">Kamis</option>
                <option value="Jumat">Jumat</option>
                <option value="Sabtu">Sabtu</option>
            </select>
        </div>

        <div class="form-group">
            <label>Jam Mulai</label>
            <input type="time" name="jam_mulai" required>
        </div>

        <div class="form-group">
            <label>Jam Selesai</label>
            <input type="time" name="jam_selesai" required>
        </div>

        <div class="btn-group">
            <button type="submit" name="submit" class="btn btn-submit">Simpan</button>
            <a href="jadwal.php" class="btn btn-back">Batal</a>
        </div>
    </form>
</div>

</body>
</html>
