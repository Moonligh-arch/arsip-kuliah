<?php

// Konfigurasi database MySQL
$host = 'localhost';
$dbname = 'manajemen_karyawan';
$username = 'root';
$password = '';

// Koneksi ke database 
try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {
    // Catat detail error ke log dan tampilkan pesan
    error_log('Koneksi database gagal: ' . $e->getMessage());
    die('Terjadi kesalahan pada server. Silakan coba beberapa saat lagi.');
}