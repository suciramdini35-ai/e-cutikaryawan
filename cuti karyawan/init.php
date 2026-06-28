<?php
require_once __DIR__ . '/db.php';
try {
    initDb();
    echo 'Database siap.';
} catch (PDOException $e) {
    echo 'Gagal koneksi database: ' . htmlspecialchars($e->getMessage());
}
