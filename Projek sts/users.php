<?php
session_start();
require 'db.php';
// Cek jika user tidak login atau bukan 'tamu', redirect ke login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'tamu') { 
    header("Location: login.php"); 
    exit; 
}

// Query untuk mengambil daftar kamar yang tersedia
$sql = "SELECT r.*, GROUP_CONCAT(f.facility_name SEPARATOR ', ') AS facilities
        FROM rooms r 
        LEFT JOIN room_facilities f ON r.room_id=f.room_id
        WHERE r.status='available' 
        GROUP BY r.room_id 
        ORDER BY r.price ASC";

try {
    $stmt = $conn->prepare($sql); 
    $stmt->execute(); 
    $rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Tangani error database
    // Sebaiknya log error ini dan tampilkan pesan umum kepada user
    echo "<script>alert('Gagal mengambil data kamar.');</script>";
    $rooms = [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User</title>
    <link rel="stylesheet" href="assets/css/user.css">
</head>
<body>
    <div class="container">
        
        <header class="header">
            <h2 class="welcome-title">Selamat datang, <?= htmlspecialchars($_SESSION['username']); ?> 👋</h2>
            <a href="logout.php" class="logout-btn">Logout</a>
        </header>

        <main>
            <h3 class="section-title-rooms">Daftar Kamar Tersedia</h3>
            
            <div class="room-list">
                <?php if (count($rooms) > 0): ?>
                    <?php foreach($rooms as $room): ?>
                        <div class="room-card">
                            <h4>Kamar <?= htmlspecialchars($room['room_number']) ?> - <?= htmlspecialchars($room['type']) ?></h4>
                            
                            <p>Fasilitas: 
                                <?= htmlspecialchars(empty($room['facilities']) ? 'Tidak ada fasilitas' : $room['facilities']) ?>
                            </p>
                            
                            <p class="price">Harga: Rp<?= number_format($room['price'], 0, ',', '.') ?></p>
                            
                            <a href="reservasi.php?room_id=<?= $room['room_id'] ?>" class="book-btn">Pesan Sekarang</a>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Saat ini tidak ada kamar yang tersedia.</p>
                <?php endif; ?>
            </div>
            
            <a href="reservations_list.php" class="reservations-link">📌 Lihat Reservasi Saya</a>
        </main>
    </div>
</body>
</html>