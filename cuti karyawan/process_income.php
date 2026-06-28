<?php
session_start();
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$amount = filter_input(INPUT_POST, 'amount', FILTER_VALIDATE_FLOAT);
$note = trim($_POST['note'] ?? '');

if ($amount === false || $amount < 0) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Jumlah pendapatan tidak valid.'
    ];
    header('Location: index.php');
    exit;
}

$db = initDb();
$today = date('Y-m-d');
$now = date('d-m-Y H:i:s');

$stmt = $db->prepare('SELECT id FROM daily_income WHERE income_date = :income_date LIMIT 1');
$stmt->execute([':income_date' => $today]);
$row = $stmt->fetch();

if ($row) {
    $update = $db->prepare('UPDATE daily_income SET amount = :amount, note = :note, updated_at = :updated_at WHERE id = :id');
    $update->execute([
        ':amount' => number_format($amount, 2, '.', ''),
        ':note' => $note,
        ':updated_at' => $now,
        ':id' => $row['id'],
    ]);
} else {
    $insert = $db->prepare('INSERT INTO daily_income (income_date, amount, note, created_at, updated_at) VALUES (:income_date, :amount, :note, :created_at, :updated_at)');
    $insert->execute([
        ':income_date' => $today,
        ':amount' => number_format($amount, 2, '.', ''),
        ':note' => $note,
        ':created_at' => $now,
        ':updated_at' => $now,
    ]);
}

$_SESSION['flash'] = [
    'type' => 'success',
    'message' => 'Pendapatan harian berhasil disimpan.'
];

header('Location: index.php');
exit;
