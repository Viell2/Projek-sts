<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php"); exit;
}
$total_rooms = $conn->query("SELECT COUNT(*) FROM rooms")->fetchColumn();
$total_reservations = $conn->query("SELECT COUNT(*) FROM reservations")->fetchColumn();
$total_users = $conn->query("SELECT COUNT(*) FROM users WHERE role='tamu'")->fetchColumn();
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard Admin</title>
<link rel="stylesheet" href="assets/css/dbdadmin.css">
</head>
<body>
<h2>Dashboard Admin</h2>
<a href="logout.php" class="logout">Logout</a>
<div class="stats">
<div class="stat-box">
<h3><?= $total_rooms ?></h3><p>Total Kamar</p><a href="rooms.php">Kelola Kamar</a>
</div>
<div class="stat-box">
<h3><?= $total_reservations ?></h3><p>Total Reservasi</p><a href="manage_reservations.php">Kelola Reservasi</a>
</div>
<div class="stat-box">
<h3><?= $total_users ?></h3><p>Total Tamu</p><a href="users.php">Kelola User</a>
</div>
</div>
</body>
</html>
