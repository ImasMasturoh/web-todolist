<?php
session_start();  
include 'navbar.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>To-Do List | Beranda</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.1.0/fonts/remixicon.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- Konten Halaman Utama -->
  <main class="main-container">
    <section class="hero-section">
      <div class="hero-content">
        <h1 class="hero-title">Selamat Datang Di Website TO-DO LIST</h1>
        <p class="hero-subtitle">Kelola Tugas Harian Anda dengan
          Website To-Do List sederhana untuk meningkatkan produktivitas harian</p>
        
        <?php if(!isset($_SESSION['user_id'])): ?>
          <div class="hero-buttons">
            <a href="login.php" class="btn btn-primary btn-lg me-3">Login</a>
            <a href="register.php" class="btn btn-outline-primary btn-lg">Daftar Sekarang</a>
          </div>
        <?php else: ?>
          <div class="hero-buttons">
            <a href="dashboard.php" class="btn btn-success btn-lg">Lihat Tugas Saya</a>
          </div>
        <?php endif; ?>
      </div>
      <div class="container__right">
        <div class="images">
          <img src="assets/todo.webp" alt="tent-1" class="tent-1" />
        </div>
        <div class="content">
         <h4>Fokus | Produktivitas</h4>
          <h2>TO-DO LIST</h2>
          <h3>Atur Harimu Lebih Terarah</h3>
          <p>
            Website To-Do List kami dirancang untuk membantu Anda mengelola tugas harian dengan mudah, 
            meningkatkan fokus, dan mencapai target secara efisien tanpa kerumitan.
          </p>
        </div>
         </div>
    </section>

    <section class="features-section py-5">
      <div class="container">
        <h2 class="text-center mb-5">Fitur Unggulan Kami</h2>
        
        <div class="row g-4">
          <div class="col-md-4">
            <div class="feature-card">
              <div class="feature-icon">
                <i class="ri-task-line"></i>
              </div>
              <h3>Manajemen Tugas</h3>
              <p>Buat, edit, dan hapus tugas dengan antarmuka yang intuitif</p>
            </div>
          </div>
          
          <div class="col-md-4">
            <div class="feature-card">
              <div class="feature-icon">
                <i class="ri-notification-3-line"></i>
              </div>
              <h3>Pengingat</h3>
              <p>Atur pengingat untuk tugas penting Anda</p>
            </div>
          </div>
          
          <div class="col-md-4">
            <div class="feature-card">
              <div class="feature-icon">
                <i class="ri-user-3-line"></i>
              </div>
              <h3>Pengelolaan Pribadi</h3>
              <p>Atur dan kelola daftar tugas harian Anda secara mandiri dengan lebih terstruktur</p>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- Footer -->
  <footer class="footer py-4">
    <div class="container">
      <div class="row">
        <div class="col-md-6">
          <h5>Tentang Kami</h5>
          <p>Website To-Do List sederhana untuk membantu Anda mengorganisir tugas sehari-hari.</p>
        </div>
        <div class="col-md-3">
          <h5>Link Cepat</h5>
          <ul class="footer-links">
            <li><a href="index.php">Beranda</a></li>
            <li><a href="about.php">Tentang</a></li>
            <li><a href="contact.php">Kontak</a></li>
          </ul>
        </div>
        <div class="col-md-3">
          <h5>Sosial Media</h5>
          <div class="social-icons">
            <a href="#" class="social-icon"><i class="ri-facebook-fill"></i></a>
            <a href="#" class="social-icon"><i class="ri-instagram-line"></i></a>
            <a href="#" class="social-icon"><i class="ri-twitter-fill"></i></a>
          </div>
        </div>
      </div>
      <hr>
      <div class="text-center">
        <p class="copyright">&copy; <?php echo date('Y'); ?> To-Do List. All rights reserved.</p>
      </div>
    </div>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>