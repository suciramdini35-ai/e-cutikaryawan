<?php
session_start();
require_once __DIR__ . '/db.php';

$db = null;
$databaseError = null;
$attendanceList = [];
$attendanceDate = date('Y-m-d');
$portalUrl = 'http://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . '/cuti%20karyawan/';

function formatStatus($status) {
    return htmlspecialchars($status ?? 'Hadir');
}

try {
    $db = initDb();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nama = trim($_POST['nama'] ?? '');
        $jabatan = trim($_POST['jabatan'] ?? '');
        $departemen = trim($_POST['departemen'] ?? '');
        $status = trim($_POST['status'] ?? 'Hadir');
        $note = trim($_POST['note'] ?? '');

        if ($nama !== '' && $jabatan !== '' && $departemen !== '') {
            $now = date('d-m-Y H:i:s');
            $stmt = $db->prepare('SELECT id FROM attendance WHERE attendance_date = :attendance_date AND nama = :nama LIMIT 1');
            $stmt->execute([':attendance_date' => $attendanceDate, ':nama' => $nama]);
            $existing = $stmt->fetch();

            if ($existing) {
                $update = $db->prepare('UPDATE attendance SET jabatan = :jabatan, departemen = :departemen, status = :status, note = :note, updated_at = :updated_at WHERE id = :id');
                $update->execute([
                    ':jabatan' => $jabatan,
                    ':departemen' => $departemen,
                    ':status' => $status,
                    ':note' => $note,
                    ':updated_at' => $now,
                    ':id' => $existing['id'],
                ]);
            } else {
                $insert = $db->prepare('INSERT INTO attendance (attendance_date, nama, jabatan, departemen, status, note, created_at, updated_at) VALUES (:attendance_date, :nama, :jabatan, :departemen, :status, :note, :created_at, :updated_at)');
                $insert->execute([
                    ':attendance_date' => $attendanceDate,
                    ':nama' => $nama,
                    ':jabatan' => $jabatan,
                    ':departemen' => $departemen,
                    ':status' => $status,
                    ':note' => $note,
                    ':created_at' => $now,
                    ':updated_at' => $now,
                ]);
            }

            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Absensi berhasil disimpan.'];
            header('Location: attendance.php');
            exit;
        }

        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Semua data wajib diisi.'];
        header('Location: attendance.php');
        exit;
    }

    $attendanceStmt = $db->prepare('SELECT * FROM attendance WHERE attendance_date = :attendance_date ORDER BY nama ASC');
    $attendanceStmt->execute([':attendance_date' => $attendanceDate]);
    $attendanceList = $attendanceStmt->fetchAll();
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
    <title>Absensi Karyawan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="hero small-hero">
        <div class="container">
            <h1>Absensi Karyawan</h1>
            <p>Catat kehadiran harian dengan status hadir, izin, atau sakit.</p>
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

        <section class="card qr-card">
            <h2>QR Portal Cuti</h2>
            <p class="intro">Scan kode ini dari HP untuk membuka portal cuti karyawan.</p>
            <div class="qr-wrapper">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=<?= rawurlencode($portalUrl) ?>" alt="QR Code Portal Cuti" class="qr-image">
            </div>
            <p class="meta">Link: <a href="<?= htmlspecialchars($portalUrl) ?>" target="_blank" rel="noopener noreferrer"><?= htmlspecialchars($portalUrl) ?></a></p>
        </section>

        <section class="card form-page-card">
            <h2>Input Absensi Hari Ini</h2>
            <form method="post">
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
                <div class="form-row">
                    <label>Status</label>
                    <select name="status" required>
                        <option value="Hadir">Hadir</option>
                        <option value="Izin">Izin</option>
                        <option value="Sakit">Sakit</option>
                        <option value="Alpha">Alpha</option>
                    </select>
                </div>
                <div class="form-row">
                    <label>Keterangan</label>
                    <input type="text" name="note" maxlength="255" placeholder="Opsional">
                </div>
                <button type="submit">Simpan Absensi</button>
            </form>
        </section>

        <section class="card">
            <h2>Daftar Absensi Hari Ini</h2>
            <?php if (empty($attendanceList)): ?>
                <p class="empty-state">Belum ada data absensi untuk hari ini.</p>
            <?php else: ?>
                <div class="request-list">
                    <?php foreach ($attendanceList as $item): ?>
                        <article class="request-item">
                            <div class="request-top">
                                <h3><?= htmlspecialchars($item['nama']) ?></h3>
                                <span class="status-badge <?= strtolower($item['status'] ?? 'hadir') ?>"><?= formatStatus($item['status']) ?></span>
                            </div>
                            <p><?= htmlspecialchars($item['jabatan']) ?> · <?= htmlspecialchars($item['departemen']) ?></p>
                            <?php if (!empty($item['note'])): ?>
                                <p class="meta">Keterangan: <?= htmlspecialchars($item['note']) ?></p>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
