<?php
require_once 'db.php';
$id = $_GET['id'];

try {
    $stmt = $pdo->prepare("DELETE FROM dosen WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: dosen.php?msg=deleted");
    exit;
} catch (PDOException $e) {
    // Handle foreign key constraint error (SQLSTATE 23000)
    if ($e->getCode() == '23000') {
        header("Location: dosen.php?msg=cannot_delete");
        exit;
    }
    header("Location: dosen.php?msg=error");
    exit;
}
// $pdo->prepare("DELETE FROM dosen WHERE id = ?")->execute([$id]);
// header("Location: dosen.php?msg=deleted");
exit;
