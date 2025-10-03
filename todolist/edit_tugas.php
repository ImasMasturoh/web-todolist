<?php
include 'koneksi.php';
include 'navbar.php';

// Periksa session user
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id_tugas = $_GET['id'];
    $user_id = $_SESSION['user_id'];
    
    // Gunakan prepared statement untuk keamanan
    $stmt = $koneksi->prepare("SELECT * FROM tugas WHERE id_tugas = ? AND id_user = ?");
    $stmt->bind_param("ii", $id_tugas, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $tugas = $result->fetch_assoc();
    $stmt->close();
    
    if (!$tugas) {
        header("Location: dashboard.php");  
        exit();
    }
} else {
    header("Location: dashboard.php");  
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validasi dan sanitasi input
    $judul_tugas = mysqli_real_escape_string($koneksi, $_POST['judul_tugas']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);
    $tanggal_deadline = mysqli_real_escape_string($koneksi, $_POST['tanggal_deadline']);

    // Gunakan prepared statement untuk update
    $stmt = $koneksi->prepare("UPDATE tugas SET judul_tugas = ?, deskripsi = ?, 
              status = ?, tanggal_deadline = ? WHERE id_tugas = ? AND id_user = ?");
    $stmt->bind_param("ssssii", $judul_tugas, $deskripsi, $status, $tanggal_deadline, $id_tugas, $user_id);
    
    if ($stmt->execute()) {
        header("Location: dashboard.php"); 
        exit();
    } else {
        $error = "Error: " . $stmt->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tugas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.1.0/fonts/remixicon.css" rel="stylesheet">
    <style>
        :root {
            --primary: #4a6ea8;
            --secondary: #6a98d9;
            --success: #28a745;
            --warning: #ffc107;
            --danger: #dc3545;
            --light: #f8f9fa;
            --dark: #343a40;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding-top:0px;
        }
        
        .edit-container {
            max-width: 700px;
            margin: 0 auto;
            padding: 40 20px;
        }
        
        .edit-card {
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            padding: 30px;
            margin-bottom: 30px;
        }
        
        .edit-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .edit-header h2 {
            color: var(--primary);
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .edit-header p {
            color: #6c757d;
        }
        
        .form-label {
            font-weight: 500;
            color: var(--dark);
            margin-bottom: 8px;
        }
        
        .form-control, .form-select {
            border-radius: 8px;
            padding: 12px;
            border: 1px solid #e0e0e0;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(74, 110, 168, 0.2);
        }
        
        .btn-update {
            background-color: var(--success);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-update:hover {
            background-color: #3a5a88;
            transform: translateY(-2px);
        }
        
        .btn-back {
            background-color:rgb(91, 134, 171);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-back:hover {
            background-color: #5a6268;
            transform: translateY(-2px);
        }
        
        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        
        textarea {
            min-height: 120px;
            resize: vertical;
        }
        
        .error-message {
            color: var(--danger);
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            padding: 10px 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="edit-container">
        <div class="edit-card">
            <div class="edit-header">
                <h2><i class="ri-edit-line"></i> Edit Tugas</h2>
                <p class="text-muted">Perbarui detail tugas Anda</p>
            </div>
            <?php if (isset($error)): ?>
                <div class="error-message">
                    <i class="ri-error-warning-line"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-4">
                    <label for="judul_tugas" class="form-label">Judul Tugas</label>
                    <input type="text" class="form-control" id="judul_tugas" name="judul_tugas" 
                           value="<?php echo htmlspecialchars($tugas['judul_tugas']); ?>" required>
                </div>
                <div class="mb-4">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required><?php 
                        echo htmlspecialchars($tugas['deskripsi']); 
                    ?></textarea>
                </div>
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="belum selesai" <?php 
                                echo $tugas['status'] == 'belum selesai' ? 'selected' : ''; 
                            ?>>Belum Selesai</option>
                            <option value="selesai" <?php 
                                echo $tugas['status'] == 'selesai' ? 'selected' : ''; 
                            ?>>Selesai</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="tanggal_deadline" class="form-label">Tanggal Deadline</label>
                        <input type="datetime-local" class="form-control" id="tanggal_deadline" name="tanggal_deadline" 
                               value="<?php echo date('Y-m-d\TH:i', strtotime($tugas['tanggal_deadline'])); ?>" required>
                    </div>
                </div>
                <div class="action-buttons">
                    <button type="submit" class="btn btn-update">
                        <i class="ri-save-line"></i> Simpan Perubahan
                    </button>
                    <a href="dashboard.php" class="btn btn-back">
                        <i class="ri-arrow-left-line"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.min.js"></script>
</body>
</html>