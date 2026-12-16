<?php
require_once 'db.php';
$id = $_GET['id'] ?? 0;

if ($id) {
    $stmt = $pdo->prepare("DELETE FROM mahasiswa WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: mahasiswa.php?msg=deleted");
exit;