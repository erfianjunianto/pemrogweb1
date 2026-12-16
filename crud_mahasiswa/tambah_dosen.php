<?php
require_once 'db.php';

if (isset($_POST['kirim'])) { // cek apakah tombol submit sudah ditekan
    $nama = $_POST['nama_dosen']; // data yang ditangkap dari form name="nama_dosen"
    $email = $_POST['email_dosen']; // data yang ditangkap dari form name="email_dosen"
    $homebase = $_POST['homebase']; // data yang ditangkap dari form name="homebase"

    $stmt = $pdo->prepare("INSERT INTO dosen (nama_dosen, email_dosen, homebase) VALUES (?, ?, ?)");
    $stmt->execute([$nama, $email, $homebase]);
    header("Location: dosen.php?msg=added");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Dosen</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-md mx-auto bg-white p-6 rounded shadow">
        <h2 class="text-xl font-bold mb-4">Tambah Dosen</h2>
        <form method="POST">
            <div class="mb-3">
                <label>Nama Dosen</label>
                <input type="text" name="nama_dosen" class="w-full border p-2 rounded" required>
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email_dosen" class="w-full border p-2 rounded" required>
            </div>
            <div class="mb-3">
                <label>Homebase</label>
                <input type="text" name="homebase" class="w-full border p-2 rounded" required>
            </div>
            <button type="submit" name="kirim" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
            <a href="dosen.php" class="text-gray-500 ml-2">Batal</a>
        </form>
    </div>
</body>
</html>
