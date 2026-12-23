<?php
require_once 'db.php';

// Get the jadwal ID from the URL
$jadwal_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Check if the jadwal exists
$stmt = $pdo->prepare("SELECT jadwal.*, dosen.nama_dosen, mata_kuliah.nama_mk
                       FROM jadwal
                       INNER JOIN dosen ON jadwal.id_dosen = dosen.id
                       INNER JOIN mata_kuliah ON jadwal.id_mk = mata_kuliah.id
                       WHERE jadwal.id = ?");
$stmt->execute([$jadwal_id]);
$jadwal = $stmt->fetch();

if (!$jadwal) {
    die("Jadwal tidak ditemukan.");
}

// Check if there are existing pertemuan for this jadwal
$stmt = $pdo->prepare("SELECT * FROM jadwal_detail WHERE id_jadwal = ? ORDER BY CAST(pertemuan AS UNSIGNED)");
$stmt->execute([$jadwal_id]);
$pertemuan = $stmt->fetchAll();

// If no pertemuan exists, generate 16 pertemuan
if (empty($pertemuan)) {
    // Get the room from the jadwal
    $ruang = $jadwal['ruang'] ?? 'Ruang Belum Ditentukan';

    // Generate 16 pertemuan
    for ($i = 1; $i <= 16; $i++) {
        $tipe = ($i == 8) ? 'UTS' : (($i == 16) ? 'UAS' : 'Reguler');

        $stmt = $pdo->prepare("INSERT INTO jadwal_detail (id_jadwal, pertemuan, tipe_pertemuan, ruang, status) VALUES (?, ?, ?, ?, 'Belum Dilaksanakan')");
        $stmt->execute([$jadwal_id, $i, $tipe, $ruang]);
    }

    // Refresh the pertemuan data
    $stmt = $pdo->prepare("SELECT * FROM jadwal_detail WHERE id_jadwal = ? ORDER BY CAST(pertemuan AS UNSIGNED)");
    $stmt->execute([$jadwal_id]);
    $pertemuan = $stmt->fetchAll();
}

// Update pertemuan status if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $pertemuan_id = intval($_POST['pertemuan_id']);
    $status = $_POST['status'];
    $tanggal = $_POST['tanggal'] ?? null;

    $updateFields = ['status' => $status];
    if ($tanggal) {
        $updateFields['tanggal'] = $tanggal;
    }

    $stmt = $pdo->prepare("UPDATE jadwal_detail SET status = ?, tanggal = ? WHERE id = ? AND id_jadwal = ?");
    $stmt->execute([$status, $tanggal, $pertemuan_id, $jadwal_id]);

    // Refresh the pertemuan data
    $stmt = $pdo->prepare("SELECT * FROM jadwal_detail WHERE id_jadwal = ? ORDER BY CAST(pertemuan AS UNSIGNED)");
    $stmt->execute([$jadwal_id]);
    $pertemuan = $stmt->fetchAll();
}

// Get the room from the jadwal
$ruang = $jadwal['ruang'] ?? 'Ruang Belum Ditentukan';

// Check if there's a message from the previous page
$msg = $_GET['msg'] ?? '';

// Function to get status class
function getStatusClass($status) {
    switch ($status) {
        case 'Dilaksanakan':
            return 'bg-success text-white';
        case 'Dibatalkan':
            return 'bg-danger text-white';
        default:
            return 'bg-warning text-dark';
    }
}

function getStatusText($status) {
    switch ($status) {
        case 'Dilaksanakan':
            return 'Dilaksanakan';
        case 'Dibatalkan':
            return 'Dibatalkan';
        default:
            return 'Belum Dilaksanakan';
    }
}

// Check if there's a message from the previous page
$alertMsg = '';
if ($msg == 'success') {
    $alertMsg = '<div class="alert alert-success">Pertemuan berhasil diupdate!</div>';
} elseif ($msg == 'error') {
    $alertMsg = '<div class="alert alert-danger">Gagal mengupdate pertemuan.</div>';
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pertemuan - <?= htmlspecialchars($jadwal['nama_mk'] ?? 'Jadwal') ?></title>
    <link rel="stylesheet" href="style.css">
    <style>
        .detail-container { max-width: 1380px; }
        .detail-title { margin-bottom: 20px; }
        .schedule-card {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 24px;
        }
        .schedule-item {
            min-height: 82px;
            padding: 14px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
        }
        .schedule-item span {
            display: block;
            margin-bottom: 6px;
            color: #64748b;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .schedule-item strong {
            color: #0e2a47;
            font-size: 0.95rem;
        }
        .detail-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }
        .detail-header h4 { color: #0e2a47; }
        .table-responsive { overflow-x: auto; border-radius: 6px; }
        .meeting-table th { white-space: nowrap; }
        .meeting-table td { vertical-align: middle; }
        .meeting-number { color: #0e2a47; font-weight: 700; }
        .type-badge {
            display: inline-block;
            padding: 4px 9px;
            border-radius: 999px;
            background: #e8eef5;
            color: #0e2a47;
            font-size: 0.78rem;
            font-weight: 700;
        }
        .type-badge.exam { background: #fff3cd; color: #856404; }
        .meeting-status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 700;
            white-space: nowrap;
        }
        .meeting-status.done { background: #dcfce7; color: #15803d; }
        .meeting-status.pending { background: #fff3cd; color: #856404; }
        .meeting-status.cancelled { background: #fee2e2; color: #b91c1c; }
        .meeting-form {
            display: grid;
            grid-template-columns: minmax(155px, 1fr) 155px auto;
            gap: 8px;
            align-items: center;
            min-width: 390px;
        }
        .meeting-form select,
        .meeting-form input {
            width: 100%;
            height: 38px;
            padding: 7px 9px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            background: white;
            color: #1e293b;
            font: inherit;
            font-size: 0.84rem;
        }
        .meeting-form select:focus,
        .meeting-form input:focus {
            border-color: #0e2a47;
            outline: 2px solid rgba(14, 42, 71, 0.12);
        }
        .btn-primary { background: #0e2a47; color: white; white-space: nowrap; }
        .btn-primary:hover { background: #174b7a; }
        .mb-4 { margin-bottom: 20px; }
        @media (max-width: 900px) {
            .detail-container { margin: 20px 12px; width: auto; }
            .schedule-card { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .schedule-item:last-child { grid-column: 1 / -1; }
        }
        @media (max-width: 600px) {
            .navbar { gap: 12px; padding: 14px; overflow-x: auto; justify-content: flex-start; }
            .navbar a { white-space: nowrap; }
            .schedule-card { grid-template-columns: 1fr; }
            .schedule-item:last-child { grid-column: auto; }
            .detail-header { align-items: flex-start; }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="index.php">Home</a>
        <a href="mahasiswa.php">Data Mahasiswa</a>
        <a href="dosen.php">Data Dosen</a>
        <a href="matakuliah.php">Data Matakuliah</a>
        <a href="jadwal.php">Data Jadwal</a>
    </nav>

    <div class="container detail-container mt-4">
        <?= $alertMsg ?>
        <h2 class="detail-title">Detail Pertemuan - <?= htmlspecialchars($jadwal['nama_mk'] ?? 'Jadwal') ?></h2>

        <div class="schedule-card">
            <div class="schedule-item">
                <span>Mata Kuliah</span>
                <strong><?= htmlspecialchars($jadwal['nama_mk'] ?? 'Tidak diketahui') ?></strong>
            </div>
            <div class="schedule-item">
                <span>Dosen</span>
                <strong><?= htmlspecialchars($jadwal['nama_dosen'] ?? 'Tidak diketahui') ?></strong>
            </div>
            <div class="schedule-item">
                <span>Ruang</span>
                <strong><?= htmlspecialchars($ruang) ?></strong>
            </div>
            <div class="schedule-item">
                <span>Hari</span>
                <strong><?= htmlspecialchars($jadwal['hari'] ?? 'Tidak diketahui') ?></strong>
            </div>
            <div class="schedule-item">
                <span>Jam</span>
                <strong><?= htmlspecialchars($jadwal['jam_mulai'] ?? 'Tidak diketahui') ?> - <?= htmlspecialchars($jadwal['jam_selesai'] ?? 'Tidak diketahui') ?></strong>
            </div>
        </div>

        <div class="detail-header">
            <h4>Daftar Pertemuan</h4>
            <a href="jadwal.php" class="btn btn-back">Kembali ke Daftar Jadwal</a>
        </div>
        <div class="table-responsive">
            <table class="meeting-table">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Pertemuan</th>
                        <th>Tipe</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pertemuan as $p): ?>
                    <tr>
                        <td class="meeting-number"><?= $p['pertemuan'] ?></td>
                        <td>Pertemuan <?= $p['pertemuan'] ?><?= ($p['pertemuan'] == 8 || $p['pertemuan'] == 16) ? ' (' . ($p['pertemuan'] == 8 ? 'UTS' : 'UAS') . ')' : '' ?></td>
                        <?php $tipe = htmlspecialchars($p['tipe_pertemuan'] ?? 'Reguler'); ?>
                        <td><span class="type-badge <?= ($tipe === 'UTS' || $tipe === 'UAS') ? 'exam' : '' ?>"><?= $tipe ?></span></td>
                        <td>
                            <?php
                                $currentStatus = $p['status'] ?? 'Belum Dilaksanakan';
                                $statusClass = $currentStatus === 'Dilaksanakan' ? 'done' : ($currentStatus === 'Dibatalkan' ? 'cancelled' : 'pending');
                            ?>
                            <span class="meeting-status <?= $statusClass ?>">
                                <?= getStatusText($p['status'] ?? 'Belum Dilaksanakan') ?>
                            </span>
                        </td>
                        <?php $tanggalPertemuan = $p['tanggal'] ?? ''; ?>
                        <td><?= $tanggalPertemuan ? htmlspecialchars(date('d/m/Y', strtotime($tanggalPertemuan))) : '-' ?></td>
                        <td>
                            <form method="post" class="meeting-form">
                                <input type="hidden" name="pertemuan_id" value="<?= $p['id'] ?>">
                                <select name="status" required>
                                    <option value="Belum Dilaksanakan" <?= ($p['status'] ?? 'Belum Dilaksanakan') == 'Belum Dilaksanakan' ? 'selected' : '' ?>>Belum Dilaksanakan</option>
                                    <option value="Dilaksanakan" <?= ($p['status'] ?? '') == 'Dilaksanakan' ? 'selected' : '' ?>>Dilaksanakan</option>
                                    <option value="Dibatalkan" <?= ($p['status'] ?? '') == 'Dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
                                </select>
                                <input type="date" name="tanggal" value="<?= $p['tanggal'] ?? '' ?>" placeholder="Tanggal pertemuan">
                                <button type="submit" name="update_status" class="btn btn-primary">Update</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>