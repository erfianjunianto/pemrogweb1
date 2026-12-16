<?php
require_once 'db.php';

$id = $_GET['id'] ?? null;

if ($id) {
    try { // untuk mengatasi jika terjadi eror saat hapus data
        $stmt = $pdo->prepare("DELETE FROM mata_kuliah WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: matakuliah.php?msg=deleted");
        exit;
    } catch (PDOException $e) {
        // Handle foreign key constraint error (SQLSTATE 23000)
        if ($e->getCode() == '23000') {
            header("Location: matakuliah.php?msg=cannot_delete");
            exit;
        }
        header("Location: matakuliah.php?msg=error");
        exit;
    }
} else {
    header("Location: matakuliah.php");
    exit;
}
