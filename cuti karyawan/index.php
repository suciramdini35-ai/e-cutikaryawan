<?php
session_start();
require_once __DIR__ . '/db.php';

$db = null;
$requests = [];
$todayIncome = [
    'amount' => 0,
    'note' => '',
    'updated_at' => null,
];
$databaseError = null;

function formatRupiah($value) {
    return 'Rp ' . number_format((float) $value, 0, ',', '.');
}

try {
    $db = initDb();
    $requests = $db->query('SELECT * FROM requests ORDER BY submitted_at DESC LIMIT 6')->fetchAll();

    $today = date('Y-m-d');
    $incomeStmt = $db->prepare('SELECT amount, note, updated_at FROM daily_income WHERE income_date = :income_date LIMIT 1');
    $incomeStmt->execute([':income_date' => $today]);
    $incomeRow = $incomeStmt->fetch();

    if ($incomeRow) {
        $todayIncome = [
            'amount' => (float) $incomeRow['amount'],
            'note' => $incomeRow['note'] ?? '',
            'updated_at' => $incomeRow['updated_at'],
        ];
    }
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
    <title>Portal Cuti Karyawan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="hero">
        <div class="container">
            <h1>Portal Pengajuan Cuti Karyawan</h1>
            <p>Ajukan, pantau, dan kelola cuti dengan alur yang jelas.</p>
            <div class="hero-actions">
                <a href="track.php" class="btn btn-light">Lacak Status</a>
                <a href="login.php" class="btn btn-outline">Admin</a>
            </div>
        </div>
    </header>

    <main class="container">
        <section class="dashboard-summary">
            <div class="summary-card summary-blue">
                <p class="summary-label">Pendapatan Hari Ini</p>
                <h3><?= formatRupiah($todayIncome['amount']) ?></h3>
                <p class="summary-text">Catatan: <?= !empty($todayIncome['note']) ? htmlspecialchars($todayIncome['note']) : 'Belum ada catatan' ?></p>
            </div>
            <div class="summary-card summary-green">
                <p class="summary-label">Pengajuan Cuti</p>
                <h3><?= count($requests) ?></h3>
                <p class="summary-text">Status terbaru muncul di panel bawah.</p>
            </div>
            <div class="summary-card summary-gray">
                <p class="summary-label">Aksi Cepat</p>
                <div class="quick-links">
                    <a href="track.php" class="sub-link">Lacak status</a>
                    <a href="attendance.php" class="sub-link">Absensi karyawan</a>
                    <a href="login.php" class="sub-link">Halaman admin</a>
                </div>
            </div>
        </section>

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

        <section class="action-section">
            <div class="action-buttons">
                <a href="form_cuti.php" class="action-btn action-btn-blue">Buka Form Pengajuan Cuti</a>
                <a href="income.php" class="action-btn action-btn-orange">Buka Pendapatan Harian</a>
            </div>
        </section>

        <section class="card">
            <h2>Status Terbaru</h2>
            <p class="intro">Setiap pengajuan akan mendapatkan ID unik dan status yang bisa dilacak.</p>
            <?php if (empty($requests)): ?>
                <p class="empty-state">Belum ada pengajuan cuti.</p>
            <?php else: ?>
                <div class="request-list">
                    <?php foreach (array_slice($requests, 0, 6) as $req): ?>
                        <article class="request-item">
                            <div class="request-top">
                                <h3><?= htmlspecialchars($req['nama']) ?></h3>
                                <span class="status-badge <?= strtolower($req['status'] ?? 'pending') ?>"><?= htmlspecialchars($req['status'] ?? 'Pending') ?></span>
                            </div>
                            <p><strong><?= htmlspecialchars($req['request_id']) ?></strong> · <?= htmlspecialchars($req['jenis_cuti']) ?></p>
                            <p><?= htmlspecialchars($req['tanggal_mulai']) ?> s.d <?= htmlspecialchars($req['tanggal_selesai']) ?></p>
                            <p class="meta">Diajukan pada <?= htmlspecialchars($req['submitted_at']) ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
