<?php
require_once 'db.php';

// 1. Ambil ID dari URL
$id = $_GET['id'] ?? 0;

// 2. Ambil data lama untuk ditampilkan di form
$stmt = $pdo->prepare("SELECT * FROM mahasiswa WHERE id = ?");
$stmt->execute([$id]);
$mhs = $stmt->fetch();

if (!$mhs) die("Data tidak ditemukan!");

// 3. Proses Update saat tombol Simpan diklik
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "UPDATE mahasiswa SET nim=?, nama=?, email=?, prodi=?, jenis_kelamin=?, alamat=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['nim'], $_POST['nama'], $_POST['email'], $_POST['prodi'], $_POST['jenis_kelamin'], $_POST['alamat'], $id]);
    
    header("Location: index.php?msg=updated");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-6">
    <div class="max-w-lg mx-auto bg-white p-8 rounded-xl shadow-md border-t-4 border-amber-500">
        <h2 class="text-2xl font-bold text-slate-900 mb-6">Edit Data Mahasiswa</h2>
        
        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-slate-700">NIM</label>
                <input type="text" name="nim" value="<?= e($mhs['nim']) ?>" required class="w-full mt-1 p-2 border border-slate-300 rounded-lg outline-none focus:ring-2 focus:ring-amber-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Nama</label>
                <input type="text" name="nama" value="<?= e($mhs['nama']) ?>" required class="w-full mt-1 p-2 border border-slate-300 rounded-lg outline-none focus:ring-2 focus:ring-amber-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Email</label>
                <input type="email" name="email" value="<?= e($mhs['email']) ?>" class="w-full mt-1 p-2 border border-slate-300 rounded-lg outline-none focus:ring-2 focus:ring-amber-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Prodi</label>
                <select name="prodi" class="w-full mt-1 p-2 border border-slate-300 rounded-lg outline-none focus:ring-2 focus:ring-amber-500">
                    <option value="Teknik Informatika" <?= $mhs['prodi']=='Teknik Informatika' ? 'selected' : '' ?>>Teknik Informatika</option>
                    <option value="Sistem Informasi" <?= $mhs['prodi']=='Sistem Informasi' ? 'selected' : '' ?>>Sistem Informasi</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Jenis Kelamin</label>
                <div class="flex gap-4 mt-2">
                    <label class="flex items-center gap-2">
                        <input type="radio" name="jenis_kelamin" value="Laki-laki" 
                            <?= ($mhs['jenis_kelamin'] === 'Laki-laki') ? 'checked' : '' ?> 
                            class="text-amber-500 focus:ring-amber-500"> Laki-laki
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="radio" name="jenis_kelamin" value="Perempuan" 
                            <?= ($mhs['jenis_kelamin'] === 'Perempuan') ? 'checked' : '' ?> 
                            class="text-amber-500 focus:ring-amber-500"> Perempuan
                    </label>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Alamat</label>
                <textarea name="alamat" rows="3" class="w-full mt-1 p-2 border border-slate-300 rounded-lg outline-none focus:ring-2 focus:ring-amber-500"><?= e($mhs['alamat']) ?></textarea>
            </div>
            <button type="submit" class="w-full mt-4 bg-amber-500 text-white py-2 rounded-lg hover:bg-amber-600 transition font-bold">
                Update Data
            </button>
        </form>
    </div>
</body>
</html>