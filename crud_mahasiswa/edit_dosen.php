<?php
require_once 'db.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM dosen WHERE id = ?");
$stmt->execute([$id]);
$dosen = $stmt->fetch();

if (isset($_POST['submit'])) {
    $nama = $_POST['nama_dosen'];
    $email = $_POST['email_dosen'];
    $homebase = $_POST['homebase'];

    $stmt = $pdo->prepare("UPDATE dosen SET nama_dosen=?, email_dosen=?, homebase=? WHERE id=?");
    $stmt->execute([$nama, $email, $homebase, $id]);
    header("Location: dosen.php?msg=updated");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Dosen</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-md mx-auto bg-white p-6 rounded shadow">
        <h2 class="text-xl font-bold mb-4">Edit Dosen</h2>
        <form method="POST">
            <div class="mb-3">
                <label>Nama Dosen</label>
                <input type="text" name="nama_dosen" value="<?= e($dosen['nama_dosen']) ?>" class="w-full border p-2 rounded" required>
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email_dosen" value="<?= e($dosen['email_dosen']) ?>" class="w-full border p-2 rounded" required>
            </div>
            <div class="mb-3">
                <label>Homebase</label>
                <input type="text" name="homebase" value="<?= e($dosen['homebase']) ?>" class="w-full border p-2 rounded" required>
            </div>
            <button type="submit" name="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
            <a href="dosen.php" class="text-gray-500 ml-2">Batal</a>
        </form>
    </div>
</body>
</html>
