<?php
session_start(); 
include 'koneksi.php'; 
include 'navbar.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE username = '$username'";
    $result = $koneksi->query($query);
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id_user']; 
        header("Location: index.php");
        exit();
    } else {
        echo "<script>alert('Username atau password salah!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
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
            max-width: 600px;
            text-align: center;
        }

        .description h2 {
            font-size: 2.5rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
        }

        .description p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            color: #555;
        }

        .btn-green {
            background-color: #28a745;
            border: none;
            color: white;
            padding: 15px 35px;
            font-size: 1.2rem;
            border-radius: 5px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .btn-green:hover {
            background-color: #218838;
            transform: scale(1.05);
        }

        .already-account {
            margin-top: 20px;
            font-size: 1rem;
        }

        .already-account a {
            color: #3f72af;
            font-weight: bold;
            text-decoration: none;
        }

        .already-account a:hover {
            color: #f1c40f;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="description">
        <h2>Login ke Akun Anda</h2>
        <p>Masukkan Username dan Password untuk login ke aplikasi To-Do List.</p>
    </div>

    <form method="POST">
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control" id="username" name="username" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-green">Login</button>
    </form>

    <div class="already-account">
        <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.min.js"></script>
</body>
</html>