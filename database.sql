CREATE DATABASE IF NOT EXISTS manajemen_karyawan;

USE manajemen_karyawan;

CREATE TABLE IF NOT EXISTS karyawan (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    jabatan VARCHAR(100) NOT NULL,
    status_pernikahan ENUM('Menikah', 'Lajang') NOT NULL,
    nama_pasangan VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS log_aktivitas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    karyawan_id INT UNSIGNED NULL,
    aksi ENUM('menambah', 'mengupdate', 'menghapus') NOT NULL,
    nama VARCHAR(100) NOT NULL,
    jabatan VARCHAR(100) NOT NULL,
    status_pernikahan ENUM('Menikah', 'Lajang') NOT NULL,
    nama_pasangan VARCHAR(100) DEFAULT NULL,
    waktu TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);