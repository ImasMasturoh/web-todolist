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

// Ambil data pengguna berdasarkan user_id
$query = "SELECT * FROM users WHERE id_user = '$user_id'";
$result = $koneksi->query($query);
$user = $result->fetch_assoc();  // Ambil data pengguna

// Proses untuk update profil jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $nama = $_POST['nama'];  // Menyertakan input Nama Lengkap

    // Query untuk update data pengguna
    $update_query = "UPDATE users SET username = '$username', email = '$email', nama = '$nama' WHERE id_user = '$user_id'";

    if ($koneksi->query($update_query) === TRUE) {
        // Setelah berhasil update, arahkan kembali ke halaman informasi akun
        header("Location: profile.php");
    } else {
        echo "Error: " . $update_query . "<br>" . $koneksi->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #6a98d9, #ffffff); /* Gradien biru muda ke putih */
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

        .btn-update {
            background-color: #28a745;
            border: none;
            color: white;
            padding: 15px 35px;
            font-size: 1.2rem;
            border-radius: 5px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .btn-update:hover {
            background-color: #218838;
            transform: scale(1.05);
        }

        .form-label {
            font-weight: bold;
            color: #007bff;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="description">
        <h2>Edit Profil</h2>
        <p>Update informasi akun Anda di sini.</p>
    </div>

    <!-- Form Edit Profil -->
    <form method="POST">
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" id="nama" name="nama" value="<?php echo htmlspecialchars($user['nama']); ?>" required>
        </div>
        <button type="submit" class="btn btn-update">Update Profil</button>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.min.js"></script>
</body>
</html>