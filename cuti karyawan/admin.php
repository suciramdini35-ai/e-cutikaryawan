<?php
session_start();
require_once __DIR__ . '/db.php';

if (!($_SESSION['admin_logged_in'] ?? false)) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Silakan login terlebih dahulu.'];
    header('Location: login.php');
    exit;
}

$db = null;
$requests = [];
$databaseError = null;
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

try {
    $db = initDb();

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
        $requestId = $_POST['request_id'] ?? '';
        $newStatus = $_POST['status'] ?? 'Pending';
        $catatan = trim($_POST['catatan'] ?? '');

        $stmt = $db->prepare('UPDATE requests SET status = :status, catatan = :catatan, updated_at = :updated_at WHERE request_id = :request_id');
        $updated = $stmt->execute([
            ':status' => $newStatus,
            ':catatan' => $catatan,
            ':updated_at' => date('d-m-Y H:i:s'),
            ':request_id' => $requestId
        ]);

        if ($updated) {
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Status berhasil diperbarui.'];
        } else {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Gagal menyimpan perubahan.'];
        }

        header('Location: admin.php');
        exit;
    }

    $requests = $db->query('SELECT * FROM requests ORDER BY updated_at DESC, submitted_at DESC')->fetchAll();
} catch (PDOException $e) {
    $databaseError = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Cuti</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="hero">
        <div class="container">
            <h1>Panel Admin Pengajuan Cuti</h1>
            <p>Ubah status pengajuan dari Pending, Disetujui, hingga Ditolak.</p>
            <div class="hero-actions">
                <a href="index.php" class="btn btn-light">Kembali</a>
                <a href="logout.php" class="btn btn-outline">Logout</a>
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

            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Jenis</th>
                        <th>Status</th>
                        <th>Catatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($requests as $req): ?>
                        <tr>
                            <td><?= htmlspecialchars($req['request_id']) ?></td>
                            <td><?= htmlspecialchars($req['nama']) ?></td>
                            <td><?= htmlspecialchars($req['jenis_cuti']) ?></td>
                            <td><span class="status-badge <?= strtolower($req['status'] ?? 'pending') ?>"><?= htmlspecialchars($req['status'] ?? 'Pending') ?></span></td>
                            <td><?= htmlspecialchars($req['catatan'] ?: '-') ?></td>
                            <td>
                                <form method="post" class="form-inline">
                                    <input type="hidden" name="action" value="update_status">
                                    <input type="hidden" name="request_id" value="<?= htmlspecialchars($req['request_id']) ?>">
                                    <input type="text" name="catatan" placeholder="Catatan" value="<?= htmlspecialchars($req['catatan'] ?? '') ?>">
                                    <button type="submit" name="status" value="Disetujui">Setujui</button>
                                    <button type="submit" name="status" value="Pending">Pending</button>
                                    <button type="submit" name="status" value="Ditolak">Tolak</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
