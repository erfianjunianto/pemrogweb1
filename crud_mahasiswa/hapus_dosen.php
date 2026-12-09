<?php
require_once 'db.php';
$id = $_GET['id'];
$pdo->prepare("DELETE FROM dosen WHERE id = ?")->execute([$id]);
header("Location: dosen.php?msg=deleted");
exit;
