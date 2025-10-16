<?php
session_start();
require 'db.php';

// Proteksi
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'tamu') {
    header("Location: login.php");
    exit;
}

// Ambil room_id dari URL
if (!isset($_GET['room_id'])) {
    header("Location: dashboard_user.php");
    exit;
}

$room_id = (int) $_GET['room_id'];

// Ambil detail kamar (termasuk fasilitas jika ada, untuk ditampilkan)
$stmt = $conn->prepare("
    SELECT r.*, GROUP_CONCAT(f.facility_name SEPARATOR ', ') AS facilities 
    FROM rooms r 
    LEFT JOIN room_facilities f ON r.room_id=f.room_id
    WHERE r.room_id = :room_id AND r.status = 'available' 
    GROUP BY r.room_id
    LIMIT 1
");
$stmt->execute([':room_id' => $room_id]);
$room = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$room) {
    echo "<script>alert('Kamar tidak tersedia atau tidak ditemukan.'); window.location='dashboard_user.php';</script>";
    exit;
}

$error = null;

// Proses jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $check_in  = trim($_POST['check_in']);
    $check_out = trim($_POST['check_out']);
    $guests    = (int) $_POST['guests_count'];
    $notes     = trim($_POST['notes']);
    
    // PHP Logic Improvements: Check date validity
    $date1 = new DateTime($check_in);
    $date2 = new DateTime($check_out);
    $now = new DateTime();
    $now->setTime(0, 0, 0); // Set waktu ke awal hari untuk perbandingan

    if ($date1 >= $date2) {
        $error = "Tanggal check-out harus lebih besar dari check-in.";
    } else if ($date1 < $now) {
         $error = "Tanggal check-in tidak boleh di masa lalu.";
    } else {
        $days  = $date1->diff($date2)->days;
        $total_price = $days * $room['price'];

        try {
            // simpan ke tabel reservations
            $stmt = $conn->prepare("INSERT INTO reservations 
                (user_id, room_id, check_in, check_out, guests_count, notes, total_price, status, payment_status) 
                VALUES (:user_id, :room_id, :check_in, :check_out, :guests_count, :notes, :total_price, 'pending', 'unpaid')");
            
            $stmt->execute([
                ':user_id' => $_SESSION['user_id'],
                ':room_id' => $room_id,
                ':check_in' => $check_in,
                ':check_out' => $check_out,
                ':guests_count' => $guests,
                ':notes' => $notes,
                ':total_price' => $total_price
            ]);

            $_SESSION['success'] = "Reservasi berhasil dibuat! Total harga: Rp" . number_format($total_price, 0, ',', '.');
            header("Location: reservations_list.php");
            exit;
        } catch (PDOException $e) {
            $error = "Gagal menyimpan reservasi: Terjadi kesalahan database.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi Kamar</title>
    <link rel="stylesheet" href="assets/css/reservasi.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="form-container">
        <h2 class="form-title">Reservasi Kamar</h2>
        
        <div class="room-details">
            <h3><i class="fas fa-bed"></i> Kamar No. <?php echo htmlspecialchars($room['room_number']); ?> - <?php echo htmlspecialchars($room['type']); ?></h3>
            <p class="price-info"><i class="fas fa-tag"></i> Harga per malam: **Rp<?php echo number_format($room['price'], 0, ',', '.'); ?>**</p>
            <p><i class="fas fa-users"></i> Kapasitas Maks: **<?php echo htmlspecialchars($room['capacity']); ?> Tamu**</p>
            <p><i class="fas fa-wifi"></i> Fasilitas: <?php echo htmlspecialchars($room['facilities'] ?: 'Tidak ada fasilitas tambahan'); ?></p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="post" class="reservation-form">
            <div class="form-group">
                <label for="check_in"><i class="fas fa-calendar-alt"></i> Check-in:</label>
                <input type="date" id="check_in" name="check_in" required 
                       value="<?php echo isset($check_in) ? htmlspecialchars($check_in) : ''; ?>"
                       min="<?php echo date('Y-m-d'); ?>">
            </div>

            <div class="form-group">
                <label for="check_out"><i class="fas fa-calendar-check"></i> Check-out:</label>
                <input type="date" id="check_out" name="check_out" required 
                       value="<?php echo isset($check_out) ? htmlspecialchars($check_out) : ''; ?>"
                       min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
            </div>

            <div class="form-group">
                <label for="guests_count"><i class="fas fa-user-friends"></i> Jumlah Tamu:</label>
                <input type="number" id="guests_count" name="guests_count" value="<?php echo isset($guests) ? htmlspecialchars($guests) : '1'; ?>" 
                       min="1" max="<?php echo $room['capacity']; ?>" required>
            </div>

            <div class="form-group">
                <label for="notes"><i class="fas fa-clipboard"></i> Catatan (opsional):</label>
                <textarea id="notes" name="notes" rows="3"><?php echo isset($notes) ? htmlspecialchars($notes) : ''; ?></textarea>
            </div>

            <button type="submit" class="submit-btn">Pesan Sekarang</button>
        </form>
    </div>
</body>
</html>