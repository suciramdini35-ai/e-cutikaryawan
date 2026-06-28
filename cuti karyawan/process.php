<?php
session_start();
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$required = ['nama', 'jabatan', 'departemen', 'tanggal_mulai', 'tanggal_selesai', 'jenis_cuti', 'alasan', 'atasan'];
$errors = [];

foreach ($required as $field) {
    if (empty($_POST[$field])) {
        $errors[] = 'Kolom ' . $field . ' wajib diisi.';
    }
}

if (empty($errors)) {
    $start = new DateTime($_POST['tanggal_mulai']);
    $end = new DateTime($_POST['tanggal_selesai']);

    if ($end < $start) {
        $errors[] = 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.';
    }
}

if (!empty($errors)) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => implode(' ', $errors)
    ];
    header('Location: index.php');
    exit;
}

$db = initDb();
$count = $db->query('SELECT COUNT(*) AS total FROM requests')->fetch()['total'];
$requestId = 'CT-' . date('Ymd') . '-' . str_pad((string) ($count + 1), 4, '0', STR_PAD_LEFT);
$now = date('d-m-Y H:i:s');

$stmt = $db->prepare('INSERT INTO requests (request_id, nama, jabatan, departemen, tanggal_mulai, tanggal_selesai, jenis_cuti, alasan, atasan, status, catatan, submitted_at, updated_at) VALUES (:request_id, :nama, :jabatan, :departemen, :tanggal_mulai, :tanggal_selesai, :jenis_cuti, :alasan, :atasan, :status, :catatan, :submitted_at, :updated_at)');
$stmt->execute([
    ':request_id' => $requestId,
    ':nama' => trim($_POST['nama']),
    ':jabatan' => trim($_POST['jabatan']),
    ':departemen' => trim($_POST['departemen']),
    ':tanggal_mulai' => $_POST['tanggal_mulai'],
    ':tanggal_selesai' => $_POST['tanggal_selesai'],
    ':jenis_cuti' => trim($_POST['jenis_cuti']),
    ':alasan' => trim($_POST['alasan']),
    ':atasan' => trim($_POST['atasan']),
    ':status' => 'Pending',
    ':catatan' => '',
    ':submitted_at' => $now,
    ':updated_at' => $now
]);

$_SESSION['flash'] = [
    'type' => 'success',
    'message' => 'Pengajuan cuti berhasil dikirim. ID Anda: ' . $requestId
];

header('Location: index.php');
exit;
