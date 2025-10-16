<?php
session_start();
require 'db.php';

// Proteksi admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Ambil semua kamar
$sql = "SELECT * FROM rooms ORDER BY room_number ASC";
$stmt = $conn->prepare($sql);
$stmt->execute();
$rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fungsi gambar
function getRoomImage($type) {
    $type = strtolower($type);
    switch ($type) {
        case 'standard': return 'assets/img/room1.jpg';
        case 'deluxe': return 'assets/img/room2.jpg';
        case 'suite': return 'assets/img/room3.jpg';
        default: return 'assets/img/room-default.jpg';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kamar</title>
    <link rel="stylesheet" href="assets/css/dbduser.css">
    <style>
        .room-list {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: flex-start;
        }
        .room-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
            padding: 15px;
            width: 280px;
            text-align: center;
        }
        .room-img {
            width: 100%;
            height: 180px;
            border-radius: 10px;
            object-fit: cover;
        }
        .price {
            font-weight: bold;
            color: #1a73e8;
        }
    </style>
</head>
<body>
    <div class="container">
        <header class="header">
            <h2 class="welcome-title">Daftar Semua Kamar 🏨</h2>
            <a href="dashboard_admin.php" class="logout-btn">Kembali</a>
        </header>

        <main>
            <h3 class="section-title-rooms">Semua Data Kamar</h3>
            <div class="room-list">
                <?php foreach ($rooms as $room): ?>
                    <div class="room-card">
                        <img src="<?= getRoomImage($room['type']); ?>" alt="Kamar" class="room-img">
                        <h4>Kamar <?= htmlspecialchars($room['room_number']); ?> - <?= htmlspecialchars(ucfirst($room['type'])); ?></h4>
                        <p class="price">Harga: Rp<?= number_format($room['price'], 0, ',', '.'); ?></p>
                        <p>Status: <?= htmlspecialchars(ucfirst($room['status'])); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </main>
    </div>
</body>
</html>
