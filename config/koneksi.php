<?php
// Konfigurasi koneksi database MySQL (bawaan XAMPP)
$host = 'localhost';
$dbname = 'pilahsampah';
$username = 'root';
$password = '';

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
    die('Koneksi ke database gagal. Pastikan MySQL di XAMPP sudah berjalan dan database "pilahsampah" sudah diimpor.');
}
