<?php
require_once 'db.php';


// 1. Ambil ID dari URL
$id = $_GET['id'] ?? 0;

// 2. Ambil data mahasiswa berdasarkan ID
$stmt = $pdo->prepare("SELECT * FROM mahasiswa WHERE id = ?");
$stmt->execute([$id]);
$mhs = $stmt->fetch();

// 3. Jika data tidak ditemukan, redirect ke index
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
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen p-6">

    <div class="max-w-2xl mx-auto bg-white rounded-xl shadow-lg overflow-hidden border border-slate-200">
        <!-- Header Card -->
        <div class="bg-slate-900 p-6">
            <h2 class="text-white text-2xl font-bold">Detail Mahasiswa</h2>
            <p class="text-slate-400 text-sm">Informasi lengkap data diri mahasiswa</p>
        </div>

        <!-- Body Card -->
        <div class="p-6">
            <div class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-2 py-2 border-b">
                    <span class="font-semibold text-slate-500">NIM</span>
                    <span class="md:col-span-2 text-slate-900 font-mono font-bold"><?= e($mhs['nim']) ?></span>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-2 py-2 border-b">
                    <span class="font-semibold text-slate-500">Nama Lengkap</span>
                    <span class="md:col-span-2 text-slate-900"><?= e($mhs['nama']) ?></span>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-2 py-2 border-b">
                    <span class="font-semibold text-slate-500">Email</span>
                    <span class="md:col-span-2 text-slate-900"><?= e($mhs['email']) ?></span>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-2 py-2 border-b">
                    <span class="font-semibold text-slate-500">Program Studi</span>
                    <span class="md:col-span-2 text-slate-900"><?= e($mhs['prodi']) ?></span>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-2 py-2 border-b">
                    <span class="font-semibold text-slate-500">Jenis Kelamin</span>
                    <span class="md:col-span-2 text-slate-900"><?= e($mhs['jenis_kelamin']) ?></span>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-2 py-2">
                    <span class="font-semibold text-slate-500">Alamat</span>
                    <span class="md:col-span-2 text-slate-900 leading-relaxed"><?= e($mhs['alamat'] ?: 'Tidak ada alamat') ?></span>
                </div>
            </div>

            <!-- Button Action -->
            <div class="mt-8 flex gap-3">
                <a href="index.php" class="px-5 py-2 bg-slate-600 text-white rounded-lg hover:bg-slate-700 transition">Kembali</a>
                <a href="edit.php?id=<?= $mhs['id'] ?>" class="px-5 py-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition">Edit Data</a>
            </div>
        </div>
    </div>

</body>
</html>