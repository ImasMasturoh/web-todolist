<?php
session_start();  
include 'koneksi.php'; 
include 'navbar.php';  

// Pastikan pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");  // Arahkan ke halaman login jika belum login
    exit();
}

$user_id = $_SESSION['user_id'];  // Ambil user_id dari session

// Query untuk mengambil data pengguna berdasarkan user_id
$query = "SELECT * FROM users WHERE id_user = '$user_id'";
$result = $koneksi->query($query);
$user = $result->fetch_assoc();  // Ambil data pengguna
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Akun</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #6a98d9, #ffffff); 
            background-size: cover;
            background-attachment: fixed;
            height: 100vh;
            margin: 0;
            font-family: 'Arial', sans-serif;
        }

        .container {
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 20px;
            padding: 40px;
            margin-top: 100px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            max-width: 800px;
        }

        .description {
            text-align: center;
        }

        .user-info {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-top: 30px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .user-info h4 {
            color: #333;
        }

        .user-info p {
            font-size: 1.1rem;
            color: #555;
        }

        .btn-container {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }

        .btn-edit-profile, .btn-logout {
            padding: 10px 30px;
            font-size: 1.1rem;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .btn-edit-profile {
            background-color: #007bff;
            color: white;
        }

        .btn-edit-profile:hover {
            background-color: #0056b3;
            transform: scale(1.05);
        }

        .btn-logout {
            background-color: #dc3545;
            color: white;
        }

        .btn-logout:hover {
            background-color: #c82333;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="description">
        <h2>Informasi Akun</h2>
        <p>Berikut adalah informasi akun Anda yang sedang aktif.</p>
    </div>

    <!-- Tampilkan Data Pengguna -->
    <div class="user-info">
        <h4>Username: <?php echo htmlspecialchars($user['username']); ?></h4>
        <p><strong>Nama Lengkap:</strong> <?php echo htmlspecialchars($user['nama'] ?? 'Tidak tersedia'); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
    </div>

    <!-- Tombol Edit Profil dan Logout Sejajar Horizontal -->
    <div class="btn-container">
        <a href="edit_profil.php" class="btn btn-edit-profile">Edit Profil</a>
        <a href="logout.php" class="btn btn-logout">Logout</a>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.min.js"></script>
</body>
</html>