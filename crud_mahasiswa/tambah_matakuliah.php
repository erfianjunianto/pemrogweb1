<?php
require_once 'db.php';

if (isset($_POST['submit'])) {
    $nama = $_POST['nama_mk'];
    $email = $_POST['sks'];

    $stmt = $pdo->prepare("INSERT INTO mata_kuliah (nama_mk, sks) VALUES (?, ?)");
    $stmt->execute([$nama, $email]);
    header("Location: matakuliah.php?msg=added");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Matakuliah</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-md mx-auto bg-white p-6 rounded shadow">
        <h2 class="text-xl font-bold mb-4">Tambah Matakuliah</h2>
        <form method="POST">
            <div class="mb-3">
                <label>Nama Matakuliah</label>
                <input type="text" name="nama_mk" class="w-full border p-2 rounded" required>
            </div>
            <div class="mb-3">
                <label>SKS</label>
                <input type="number" name="sks" class="w-full border p-2 rounded" max="4" min="2" required>
            </div>
            <button type="submit" name="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
            <a href="matakuliah.php" class="text-gray-500 ml-2">Batal</a>
        </form>
    </div>
</body>
</html>
