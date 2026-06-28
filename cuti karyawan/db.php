<?php
require_once __DIR__ . '/config.php';

function getDb() {
    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    try {
        return new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        throw new PDOException('Koneksi database gagal. Pastikan database ' . DB_NAME . ' sudah dibuat di hosting/XAMPP dan kredensial di config.php benar.');
    }
}

function initDb() {
    $db = getDb();
    $db->exec("
        CREATE TABLE IF NOT EXISTS requests (
            id INT AUTO_INCREMENT PRIMARY KEY,
            request_id VARCHAR(50) NOT NULL UNIQUE,
            nama VARCHAR(100) NOT NULL,
            jabatan VARCHAR(100) NOT NULL,
            departemen VARCHAR(100) NOT NULL,
            tanggal_mulai VARCHAR(20) NOT NULL,
            tanggal_selesai VARCHAR(20) NOT NULL,
            jenis_cuti VARCHAR(50) NOT NULL,
            alasan TEXT NOT NULL,
            atasan VARCHAR(100) NOT NULL,
            status VARCHAR(20) NOT NULL DEFAULT 'Pending',
            catatan TEXT DEFAULT '',
            submitted_at VARCHAR(30) NOT NULL,
            updated_at VARCHAR(30) NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $db->exec("
        CREATE TABLE IF NOT EXISTS daily_income (
            id INT AUTO_INCREMENT PRIMARY KEY,
            income_date VARCHAR(10) NOT NULL UNIQUE,
            amount DECIMAL(12,2) NOT NULL DEFAULT 0,
            note VARCHAR(255) DEFAULT '',
            created_at VARCHAR(30) NOT NULL,
            updated_at VARCHAR(30) NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $db->exec("
        CREATE TABLE IF NOT EXISTS attendance (
            id INT AUTO_INCREMENT PRIMARY KEY,
            attendance_date VARCHAR(10) NOT NULL,
            nama VARCHAR(100) NOT NULL,
            jabatan VARCHAR(100) NOT NULL,
            departemen VARCHAR(100) NOT NULL,
            status VARCHAR(20) NOT NULL DEFAULT 'Hadir',
            note VARCHAR(255) DEFAULT '',
            created_at VARCHAR(30) NOT NULL,
            updated_at VARCHAR(30) NOT NULL,
            UNIQUE KEY unique_attendance (attendance_date, nama)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    return $db;
}
