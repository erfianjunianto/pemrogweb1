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
    
    // Sanitasi input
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
        header("Location: index.php?msg=added");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-6">
    <div class="max-w-lg mx-auto bg-white p-8 rounded-xl shadow-md border-t-4 border-slate-900">
        <h2 class="text-2xl font-bold text-slate-900 mb-6">Tambah Data Mahasiswa</h2>
        
        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-slate-700">NIM</label>
                <input type="text" name="nim" required class="w-full mt-1 p-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Nama</label>
                <input type="text" name="nama" required class="w-full mt-1 p-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Email</label>
                <input type="email" name="email" class="w-full mt-1 p-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Prodi</label>
                <select name="prodi" class="w-full mt-1 p-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                    <option>Teknik Informatika</option>
                    <option>Sistem Informasi</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Jenis Kelamin</label>
                <div class="flex gap-4 mt-2">
                    <label><input type="radio" name="jenis_kelamin" value="Laki-laki" checked> Laki-laki</label>
                    <label><input type="radio" name="jenis_kelamin" value="Perempuan"> Perempuan</label>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Alamat</label>
                <textarea name="alamat" rows="3" class="w-full mt-1 p-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"></textarea>
            </div>
            <button type="submit" class="w-full mt-4 bg-slate-900 text-white py-2 rounded-lg hover:bg-amber-600 transition duration-200 font-bold">
                Simpan Data
            </button>
        </form>
    </div>
</body>
</html>