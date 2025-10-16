<?php
session_start();
require 'db.php';

// Proteksi
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'tamu') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fungsi untuk menghitung lama inap
function calculateDays($check_in, $check_out) {
    try {
        $date1 = new DateTime($check_in);
        $date2 = new DateTime($check_out);
        return $date1->diff($date2)->days;
    } catch (Exception $e) {
        return 0;
    }
}

// ambil semua reservasi user
try {
    $stmt = $conn->prepare("
        SELECT r.*, rm.room_number, rm.type, rm.price
        FROM reservations r
        JOIN rooms rm ON r.room_id = rm.room_id
        WHERE r.user_id = :user_id
        ORDER BY r.created_at DESC
    ");
    $stmt->execute([':user_id' => $user_id]);
    $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $reservations = [];
    // Anda bisa menyimpan error_db untuk ditampilkan jika perlu
    $error_db = "Gagal memuat data reservasi: Terjadi kesalahan database.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Reservasi Saya</title>
    <link rel="stylesheet" href="assets/css/reservasi_list.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="container">
        
        <div class="header-list">
            <h2 class="page-title"><i class="fas fa-list-alt"></i> Daftar Reservasi Saya</h2>
            <a href="dashboard_user.php" class="btn back-btn"><i class="fas fa-arrow-left"></i> Kembali ke Dashboard</a>
        </div>
        
        <?php if (!empty($_SESSION['success'])): ?>
            <div class="message success-message">
                <?= $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($error_db)): ?>
            <div class="message error-message"><?= $error_db ?></div>
        <?php endif; ?>

        <?php if ($reservations): ?>
            <div class="table-card">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kamar</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Lama</th>
                            <th>Tamu</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th>Pembayaran</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reservations as $i => $res): ?>
                            <?php $days = calculateDays($res['check_in'], $res['check_out']); ?>
                            <tr>
                                <td><?= $i + 1; ?></td>
                                <td>**Kamar <?= htmlspecialchars($res['room_number']); ?>** (<?= htmlspecialchars($res['type']); ?>)</td>
                                <td><?= htmlspecialchars(date('d M Y', strtotime($res['check_in']))); ?></td>
                                <td><?= htmlspecialchars(date('d M Y', strtotime($res['check_out']))); ?></td>
                                <td><?= $days; ?> malam</td>
                                <td><?= $res['guests_count']; ?> org</td>
                                <td class="total-price">Rp<?= number_format($res['total_price'], 0, ',', '.'); ?></td>
                                <td>
                                    <span class="status-badge status-<?= $res['status']; ?>">
                                        <?= ucfirst($res['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="payment-badge payment-<?= $res['payment_status']; ?>">
                                        <?= ucfirst($res['payment_status']); ?>
                                    </span>
                                </td>
                                <td><?= $res['notes'] ? htmlspecialchars(substr($res['notes'], 0, 25)) . (strlen($res['notes']) > 25 ? '...' : '') : '-'; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="no-data-message">
                <p><i class="fas fa-info-circle"></i> Anda belum memiliki reservasi. Silakan pesan kamar dari Dashboard.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>