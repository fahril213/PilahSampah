<?php
// Konfigurasi koneksi database untuk hosting InfinityFree
$host = 'sql305.infinityfree.com';
$dbname = 'if0_43736048_pilahsampah'; // Pastikan sama persis dengan nama di dashboard InfinityFree
$username = 'if0_43736048';
$password = 'Pilahsampah2026';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    die('Koneksi ke database gagal. Periksa konfigurasi database hosting.');
}
