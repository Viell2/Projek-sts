<?php
session_start();
// Pastikan file 'db.php' ada dan berisi koneksi PDO
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize dan trim input
    $name     = trim($_POST['name']);
    $email    = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $username = trim($_POST['username']);
    
    // Hash password menggunakan algoritma default
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = trim($_POST['role']);

    // Validasi Role
    if(!in_array($role, ['tamu','admin'])){
        echo "<script>alert('Role tidak valid.'); window.location='register.php';</script>";
        exit;
    }
    
    // Validasi minimal (dapat ditambahkan lagi)
    if (empty($name) || empty($email) || empty($username) || empty($_POST['password'])) {
        echo "<script>alert('Semua kolom wajib diisi.'); window.location='register.php';</script>";
        exit;
    }

    try {
        // Menggunakan Prepared Statement untuk mencegah SQL Injection
        $stmt = $conn->prepare("INSERT INTO users (name, email, username, password, role, created_at) 
                                 VALUES (:name, :email, :username, :password, :role, NOW())");
        
        $stmt->execute([
            ':name'     => $name,
            ':email'    => $email,
            ':username' => $username,
            ':password' => $password,
            ':role'     => $role
        ]);
        
        // Redirect setelah berhasil
        echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location='login.php';</script>";
        exit;
        
    } catch (PDOException $e) {
        // Tangani error, misalnya duplikasi username/email
        $errorMessage = "Gagal registrasi: ";
        if ($e->getCode() == '23000') {
             $errorMessage .= "Username atau Email sudah terdaftar.";
        } else {
             $errorMessage .= $e->getMessage();
        }
        
        echo "<script>alert('" . addslashes($errorMessage) . "'); window.location='register.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register User</title>
    <link rel="stylesheet" href="assets/css/register.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="register-container">
        <h2>Registrasi User</h2>
        <form method="post">
            
            <div class="form-group input-icon">
                <i class="fas fa-user"></i>
                <input type="text" name="name" placeholder="Nama Lengkap" required>
            </div>
            
            <div class="form-group input-icon">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="Email" required>
            </div>
            
            <div class="form-group input-icon">
                <i class="fas fa-user-tag"></i>
                <input type="text" name="username" placeholder="Username" required>
            </div>
            
            <div class="form-group input-icon">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Password" required>
            </div>
            
            <div class="form-group input-icon">
                <i class="fas fa-users-cog"></i>
                <select name="role" required>
                    <option value="tamu">Tamu</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            
            <button type="submit" class="register-btn">Register</button>
        </form>
        
        <p class="login-link">Sudah punya akun? <a href="login.php">Login</a></p>
    </div>
</body>
</html>