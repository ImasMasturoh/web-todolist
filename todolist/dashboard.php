<?php
session_start();
include 'koneksi.php';
include 'navbar.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM tugas WHERE id_user = '$user_id' ORDER BY tanggal_deadline ASC";
$result = $koneksi->query($query);
$tugas = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard To-Do List</title>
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
        
        .dashboard-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 40 20px;
        }
        
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .dashboard-card {
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            padding: 30px;
            margin-bottom: 30px;
        }
        
        .task-list {
            margin-top: 20px;
        }
        
        .task-card {
            background-color: white;
            border-left: 4px solid var(--primary);
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }
        
        .task-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .task-title {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 8px;
        }
        
        .task-description {
            color: #6c757d;
            margin-bottom: 12px;
        }
        
        .task-meta {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }
        
        .task-badge {
            font-size: 0.8rem;
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: 500;
        }
        
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .status-selesai {
            background-color: #d4edda;
            color:rgb(28, 140, 54);
        }
        
        .deadline {
            background-color: #e2e3e5;
            color: #383d41;
        }
        
        .task-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .btn-add-task {
            background-color: var(--success);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-add-task:hover {
            background-color:rgb(58, 95, 146);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .empty-state {
            text-align: center;
            padding: 40px 0;
        }
        
        .empty-state i {
            font-size: 3rem;
            color: #adb5bd;
            margin-bottom: 15px;
        }
        
        .empty-state p {
            color: #6c757d;
            font-size: 1.1rem;
        }
    </style>
</head>
<body>
<div class="dashboard-container">
    <div class="dashboard-card">
        <div class="dashboard-header">
            <h2>Daftar Tugas Anda</h2>
            <a href="tambah_tugas.php" class="btn btn-add-task">
                <i class="ri-add-line"></i> Tambah Tugas Baru
            </a>
        </div>
        <?php if (empty($tugas)): ?>
            <div class="empty-state">
                <i class="ri-task-line"></i>
                <h4>Belum ada tugas</h4>
                <p>Mulai dengan menambahkan tugas pertama Anda</p>
                <a href="tambah_tugas.php" class="btn btn-add-task mt-3">
                    <i class="ri-add-line"></i> Tambah Tugas
                </a>
            </div>
        <?php else: ?>
            <div class="task-list">
                <?php foreach ($tugas as $task): ?>
                    <div class="task-card">
                        <h5 class="task-title"><?php echo htmlspecialchars($task['judul_tugas']); ?></h5>
                        <p class="task-description"><?php echo htmlspecialchars($task['deskripsi']); ?></p>
                        
                        <div class="task-meta">
                            <span class="task-badge status-<?php echo $task['status'] === 'Selesai' ? 'completed' : 'pending'; ?>">
                                <?php echo htmlspecialchars($task['status']); ?>
                            </span>
                            <span class="task-badge deadline">
                                <i class="ri-calendar-line"></i> <?php echo htmlspecialchars($task['tanggal_deadline']); ?>
                            </span>
                        </div>
                        
                        <div class="task-actions">
                            <button class="btn btn-warning btn-sm" onclick="setReminder('<?php echo $task['tanggal_deadline']; ?>')">
                                <i class="ri-alarm-line"></i> Ingatkan
                            </button>
                            <a href="edit_tugas.php?id=<?php echo $task['id_tugas']; ?>" class="btn btn-primary btn-sm">
                                <i class="ri-edit-line"></i> Edit
                            </a>
                            <a href="hapus_tugas.php?id=<?php echo $task['id_tugas']; ?>" class="btn btn-danger btn-sm">
                                <i class="ri-delete-bin-line"></i> Hapus
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.min.js"></script>
<script>
    function setReminder(deadline) {
        const deadlineDate = new Date(deadline);
        const now = new Date();
        const diffTime = deadlineDate - now;
        const oneDayBefore = new Date(deadlineDate);
        oneDayBefore.setDate(deadlineDate.getDate() - 1);
        
        if (diffTime <= 0 || (now >= oneDayBefore && now <= deadlineDate)) {
            if (Notification.permission === 'granted') {
                new Notification("⏰ Pengingat Tugas", {
                    body: "Deadline tugas Anda sudah dekat!",
                    icon: "https://cdn-icons-png.flaticon.com/512/3652/3652191.png"
                });
            } else if (Notification.permission !== 'denied') {
                Notification.requestPermission().then(permission => {
                    if (permission === 'granted') {
                        new Notification("⏰ Pengingat Tugas", {
                            body: "Deadline tugas Anda sudah dekat!",
                            icon: "https://cdn-icons-png.flaticon.com/512/3652/3652191.png"
                        });
                    }
                });
            }
            alert("Pengingat telah diatur untuk deadline ini!");
        } else {
            alert("Pengingat hanya tersedia H-1 dan hari H deadline!");
        }
    }
</script>
</body>
</html>