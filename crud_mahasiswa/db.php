<?php
// db.php - Konfigurasi Koneksi Database terpusat dengan PDO
$host     = 'localhost'; // bisa berupa IP Address atau nama host database
$dbname   = 'db_akademik'; // Nama Database yang akan digunakan di project ini
$username = 'root'; // username default MariaDB/MySQL di XAMPP/Laragon adalah 'root'
$password = 'password'; // Sesuaikan jika MySQL XAMPP/Laragon memiliki password

$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Lempar Exception jika terjadi error
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Hasil query otomatis berupa Array Asosiatif
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Gunakan Prepared Statement asli database (Anti SQLi)
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    die("Koneksi Database Gagal: " . $e->getMessage());
}

// Fungsi Helper Helper untuk Keamanan Output (Anti XSS)
function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}