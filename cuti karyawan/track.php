<?php
session_start();
require_once __DIR__ . '/db.php';

$db = null;
$databaseError = null;
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$selected = null;
try {
    $db = initDb();
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['request_id'])) {
        $stmt = $db->prepare('SELECT * FROM requests WHERE request_id = :request_id LIMIT 1');
        $stmt->execute([':request_id' => trim($_POST['request_id'])]);
        $selected = $stmt->fetch();
        if (!$selected) {
            $flash = ['type' => 'error', 'message' => 'ID pengajuan tidak ditemukan.'];
        }
    }
} catch (PDOException $e) {
    $databaseError = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tracking Cuti</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="hero">
        <div class="container">
            <h1>Tracking Status Cuti</h1>
            <p>Masukkan ID pengajuan Anda untuk melihat status terkini.</p>
            <div class="hero-actions">
                <a href="index.php" class="btn btn-light">Kembali ke Form</a>
            </div>
        </div>
    </header>

    <main class="container">
        <section class="card">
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

            <form method="post" class="form-inline">
                <input type="text" name="request_id" placeholder="Contoh: CT-20260628-0001" required>
                <button type="submit">Cek Status</button>
            </form>

            <?php if ($selected): ?>
                <div class="track-box">
                    <h3><?= htmlspecialchars($selected['request_id']) ?></h3>
                    <p><strong>Nama:</strong> <?= htmlspecialchars($selected['nama']) ?></p>
                    <p><strong>Jenis Cuti:</strong> <?= htmlspecialchars($selected['jenis_cuti']) ?></p>
                    <p><strong>Periode:</strong> <?= htmlspecialchars($selected['tanggal_mulai']) ?> s.d <?= htmlspecialchars($selected['tanggal_selesai']) ?></p>
                    <p><strong>Status:</strong> <span class="status-badge <?= strtolower($selected['status'] ?? 'pending') ?>"><?= htmlspecialchars($selected['status'] ?? 'Pending') ?></span></p>
                    <p><strong>Catatan:</strong> <?= htmlspecialchars($selected['catatan'] ?: '-') ?></p>
                    <p class="meta">Diajukan pada <?= htmlspecialchars($selected['submitted_at']) ?></p>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
