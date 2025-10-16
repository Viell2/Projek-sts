<?php
session_start();
require 'db.php';

// proteksi: hanya admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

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

// Update status reservasi
if (isset($_GET['update']) && isset($_GET['status'])) {
    $reservation_id = (int)$_GET['update'];
    $status = $_GET['status'];

    $stmt = $conn->prepare("UPDATE reservations SET status = :status WHERE reservation_id = :id");
    $stmt->execute([':status'=>$status, ':id'=>$reservation_id]);

    $_SESSION['success'] = "Status reservasi **" . ucfirst($status) . "** berhasil diperbarui!";
    header("Location: manage_reservations.php");
    exit;
}

// Update pembayaran
if (isset($_GET['pay']) && isset($_GET['payment_status'])) {
    $reservation_id = (int)$_GET['pay'];
    $payment_status = $_GET['payment_status'];

    $stmt = $conn->prepare("UPDATE reservations SET payment_status = :pay WHERE reservation_id = :id");
    $stmt->execute([':pay'=>$payment_status, ':id'=>$reservation_id]);

    $_SESSION['success'] = "Status pembayaran **" . ucfirst($payment_status) . "** berhasil diperbarui!";
    header("Location: manage_reservations.php");
    exit;
}

// Ambil semua reservasi dengan data user dan kamar
try {
    $reservations = $conn->query("
        SELECT r.*, u.username, rm.room_number, rm.type
        FROM reservations r
        JOIN users u ON r.user_id = u.user_id
        JOIN rooms rm ON r.room_id = rm.room_id
        ORDER BY r.created_at DESC
    ")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $reservations = [];
    $error_db = "Gagal memuat data reservasi: Terjadi kesalahan database.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Reservasi</title>
    <link rel="stylesheet" href="assets/css/manage_reservations.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="container">
        
        <div class="header-content">
            <h2 class="page-title"><i class="fas fa-calendar-check"></i> Kelola Reservasi</h2>
            <a href="dashboard_admin.php" class="btn back-btn"><i class="fas fa-arrow-left"></i> Kembali</a>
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
                            <th>User</th>
                            <th>Kamar (Tipe)</th>
                            <th>Check-in/out</th>
                            <th>Lama</th>
                            <th>Total Harga</th>
                            <th>Status Reservasi</th>
                            <th>Status Bayar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($reservations as $i=>$res): ?>
                        <?php $days = calculateDays($res['check_in'], $res['check_out']); ?>
                        <tr>
                            <td><?= $i+1 ?></td>
                            <td><?= htmlspecialchars($res['username']) ?></td>
                            <td>**<?= htmlspecialchars($res['room_number']) ?>** (<?= htmlspecialchars($res['type'] ?? '-') ?>)</td>
                            <td>
                                <small>Masuk: <?= date('d M Y', strtotime($res['check_in'])) ?></small><br>
                                <small>Keluar: <?= date('d M Y', strtotime($res['check_out'])) ?></small>
                            </td>
                            <td><?= $days ?> malam</td>
                            <td class="price-cell">Rp<?= number_format($res['total_price'],0,',','.') ?></td>
                            <td>
                                <span class="status-badge status-<?= strtolower($res['status']) ?>">
                                    <?= ucfirst($res['status']) ?>
                                </span>
                            </td>
                            <td>
                                <span class="payment-badge payment-<?= strtolower($res['payment_status']) ?>">
                                    <?= ucfirst($res['payment_status']) ?>
                                </span>
                            </td>
                            <td class="action-buttons">
                                <?php if ($res['status'] == 'pending'): ?>
                                    <a href="?update=<?= $res['reservation_id'] ?>&status=confirmed" class="action-btn confirm-btn" title="Konfirmasi"><i class="fas fa-check"></i></a>
                                    <a href="?update=<?= $res['reservation_id'] ?>&status=cancelled" class="action-btn cancel-btn" title="Batalkan"><i class="fas fa-times"></i></a>
                                <?php elseif ($res['status'] == 'confirmed'): ?>
                                     <a href="?update=<?= $res['reservation_id'] ?>&status=cancelled" class="action-btn cancel-btn" title="Batalkan"><i class="fas fa-times"></i></a>
                                <?php else: ?>
                                    <span class="action-btn disabled-btn" title="Status Final"><i class="fas fa-info-circle"></i></span>
                                <?php endif; ?>
                                
                                <?php if ($res['payment_status'] == 'unpaid'): ?>
                                    <a href="?pay=<?= $res['reservation_id'] ?>&payment_status=paid" class="action-btn pay-btn" title="Tandai Sudah Bayar"><i class="fas fa-dollar-sign"></i></a>
                                <?php else: ?>
                                     <span class="action-btn disabled-btn" title="Sudah Lunas"><i class="fas fa-money-bill-alt"></i></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="no-data-message">
                <p><i class="fas fa-info-circle"></i> Belum ada reservasi yang tercatat.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>