<?php
session_start();
require_once __DIR__ . '/db.php';

$db = null;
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
    <title>Pendapatan Harian</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="hero small-hero">
        <div class="container">
            <h1>Pendapatan Harian</h1>
            <p>Catat pemasukan harian dari halaman terpisah agar dashboard tetap fokus.</p>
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

        <section class="card income-page-card">
            <div class="income-summary">
                <div>
                    <p class="income-label">Hari ini</p>
                    <p class="income-value"><?= formatRupiah($todayIncome['amount']) ?></p>
                    <?php if (!empty($todayIncome['note'])): ?>
                        <p class="income-note"><?= htmlspecialchars($todayIncome['note']) ?></p>
                    <?php else: ?>
                        <p class="income-note">Belum ada keterangan pencatatan.</p>
                    <?php endif; ?>
                    <?php if (!empty($todayIncome['updated_at'])): ?>
                        <p class="meta">Terakhir diperbarui <?= htmlspecialchars($todayIncome['updated_at']) ?></p>
                    <?php endif; ?>
                </div>
                <form action="process_income.php" method="post" class="income-form">
                    <label>Jumlah</label>
                    <input type="number" name="amount" min="0" step="1000" value="<?= (int) $todayIncome['amount'] ?>" required>
                    <label>Keterangan</label>
                    <input type="text" name="note" maxlength="255" placeholder="Contoh: order dari pelanggan" value="<?= htmlspecialchars($todayIncome['note']) ?>">
                    <button type="submit">Simpan</button>
                </form>
            </div>
        </section>
    </main>
</body>
</html>
