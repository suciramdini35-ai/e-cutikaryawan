<?php
session_start();
require_once __DIR__ . '/db.php';

$db = null;
$databaseError = null;

try {
    $db = initDb();
} catch (PDOException $e) {
    $databaseError = $e->getMessage();
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pengajuan Cuti</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="hero small-hero">
        <div class="container">
            <h1>Form Pengajuan Cuti</h1>
            <p>Isi data cuti Anda di halaman terpisah agar dashboard tetap bersih.</p>
            <div class="hero-actions">
                <a href="index.php" class="btn btn-light">Kembali ke Dashboard</a>
            </div>
        </div>
    </header>

    <main class="container">
        <?php if ($flash): ?>
            <div class="alert <?= htmlspecialchars($flash['type']) ?>">
                <?= htmlspecialchars($flash['message']) ?>
            </div>
        <?php endif; ?>

        <?php if ($databaseError): ?>
            <div class="alert error">
                <?= htmlspecialchars($databaseError) ?>
            </div>
        <?php endif; ?>

        <section class="card form-page-card">
            <form action="process.php" method="post">
                <div class="form-row">
                    <label>Nama Karyawan</label>
                    <input type="text" name="nama" required>
                </div>
                <div class="form-row">
                    <label>Jabatan</label>
                    <input type="text" name="jabatan" required>
                </div>
                <div class="form-row">
                    <label>Departemen</label>
                    <input type="text" name="departemen" required>
                </div>
                <div class="form-row two-cols">
                    <div>
                        <label>Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" required>
                    </div>
                    <div>
                        <label>Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" required>
                    </div>
                </div>
                <div class="form-row">
                    <label>Jenis Cuti</label>
                    <select name="jenis_cuti" required>
                        <option value="">Pilih jenis cuti</option>
                        <option value="Tahunan">Tahunan</option>
                        <option value="Sakit">Sakit</option>
                        <option value="Melahirkan">Melahirkan</option>
                        <option value="Personal">Personal</option>
                    </select>
                </div>
                <div class="form-row">
                    <label>Alasan</label>
                    <textarea name="alasan" rows="4" required></textarea>
                </div>
                <div class="form-row">
                    <label>Atasan / Penanggung Jawab</label>
                    <input type="text" name="atasan" required>
                </div>
                <button type="submit">Kirim Pengajuan</button>
            </form>
        </section>
    </main>
</body>
</html>
