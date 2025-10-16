<?php
session_start();
require 'db.php';

// Cek login user
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'tamu') {
    header("Location: login.php");
    exit;
}

// Ambil data kamar yang available
$sql = "SELECT r.*, GROUP_CONCAT(f.facility_name SEPARATOR ', ') AS facilities
        FROM rooms r
        LEFT JOIN room_facilities f ON r.room_id = f.room_id
        WHERE r.status = 'available'
        GROUP BY r.room_id
        ORDER BY r.price ASC";
$stmt = $conn->prepare($sql);
$stmt->execute();
$rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fungsi gambar kamar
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
    <title>Dashboard User</title>
    <link rel="stylesheet" href="assets/css/dbduser.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: #fff;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .welcome-title {
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 1.8rem;
            font-weight: bold;
        }

        .logout-btn {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
            color: #fff;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            transition: 0.3s;
        }

        .logout-btn:hover {
            opacity: 0.9;
        }

        .section-title-rooms {
            font-size: 1.6rem;
            margin-bottom: 25px;
            border-left: 5px solid #667eea;
            padding-left: 15px;
        }

        /* GRID KAMAR */
        .room-list {
            display: flex;
            flex-wrap: wrap;
            gap: 25px;
            justify-content: center; /* ✅ BIKIN TENGAH */
        }

        .room-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            padding: 20px;
            width: 280px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .room-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .room-img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 10px;
        }

        .room-card h4 {
            font-size: 1.2rem;
            margin: 10px 0;
            color: #333;
        }

        .price {
            font-weight: bold;
            color: #764ba2;
            margin-bottom: 8px;
        }

        .book-btn {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 14px;
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }

        .book-btn:hover {
            transform: scale(1.05);
        }

        .reservations-link {
            display: block;
            margin: 40px auto 0;
            text-align: center;
            background: #667eea;
            color: #fff;
            padding: 14px 30px;
            border-radius: 10px;
            text-decoration: none;
            width: fit-content;
            transition: 0.3s;
        }

        .reservations-link:hover {
            background: #764ba2;
            transform: scale(1.03);
        }
    </style>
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
                <?php if (!empty($rooms)): ?>
                    <?php foreach ($rooms as $room): ?>
                        <div class="room-card">
                            <img src="<?= getRoomImage($room['type']); ?>" alt="Kamar" class="room-img">
                            <h4>Kamar <?= htmlspecialchars($room['room_number']); ?> - <?= htmlspecialchars(ucfirst($room['type'])); ?></h4>
                            <p class="price">Harga: Rp<?= number_format($room['price'], 0, ',', '.'); ?></p>
                            <p>Fasilitas: <?= htmlspecialchars($room['facilities'] ?: 'Tidak ada fasilitas'); ?></p>
                            <a href="reservasi.php?room_id=<?= $room['room_id']; ?>" class="book-btn">Pesan</a>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="text-align:center;">Tidak ada kamar tersedia saat ini.</p>
                <?php endif; ?>
            </div>

            <a href="reservations_list.php" class="reservations-link">📌 Lihat Reservasi Saya</a>
        </main>
    </div>
</body>
</html>
