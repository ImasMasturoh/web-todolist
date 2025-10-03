<?php
include 'navbar.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akun Berhasil Dibuat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> 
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
            padding: 50px;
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
            margin-bottom: 40px;
            color: #555;
        }

        .btn-green {
            background-color: #28a745;
            border: none;
            padding: 15px 35px;
            font-size: 1.3rem;
            border-radius: 5px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            color: white; 
            width: auto;   
        }

        .btn-green:hover {
            background-color: #218838;
            transform: scale(1.05);
        }

        .btn-blue {
            background-color: #3f72af;
            border: none;
            padding: 15px 35px;
            font-size: 1.3rem;
            border-radius: 5px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            color: white; 
            width: auto;   
        }

        .btn-blue:hover {
            background-color: #2c4a7a;
            transform: scale(1.05);
        }

        .back-to-home {
            font-size: 1.1rem;
            margin-top: 30px;
            color: #3f72af;
            text-decoration: none;
            font-weight: bold;
        }

        .back-to-home:hover {
            color: #f1c40f;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="description">
        <h2>Akun Anda Berhasil Dibuat!</h2>
        <p>Selamat! Akun Anda telah berhasil dibuat dan sekarang dapat digunakan untuk login ke aplikasi To-Do List.</p>
        <p>Silakan pilih opsi di bawah ini untuk melanjutkan.</p>
    </div>
    <div class="button-container">
        <a href="login.php" class="btn btn-green">Login Sekarang</a>
        <a href="dashboard.php" class="btn btn-blue">Kembali ke Beranda</a>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.min.js"></script>
</body>
</html>