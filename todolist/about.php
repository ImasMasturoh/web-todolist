<?php
session_start();  
include 'navbar.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tentang Kami | To-Do List App</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.1.0/fonts/remixicon.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="main-container">
    <!-- Tentang kami -->
    <section class="about-hero py-5">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6">
           <h2 class="display-6 fw-bold mb-6">Tentang Kami</h2>
            <p style="text-align: justify;">Sejak didirikan pada tahun 2025, Website To-Do List hadir untuk membantu 
              individu dan tim dalam mengelola waktu secara efisien serta meningkatkan produktivitas harian. 
              Kami percaya bahwa manajemen tugas yang baik adalah kunci untuk mencapai tujuan, baik dalam kehidupan 
              pribadi maupun profesional. Dengan antarmuka yang sederhana namun kuat, Website ini dirancang agar 
              mudah digunakan oleh siapa pun, dari pelajar hingga profesional. Kami terus mengembangkan fitur-fitur inovatif 
              untuk memastikan pengalaman pengguna yang maksimal dalam merencanakan, mengatur, dan menyelesaikan pekerjaan dengan 
              lebih teratur dan terukur.</p>
          </div>
          <div class="col-lg-6">
            <img src="assets/tentang.webp" alt="Cerita Kami" class="img-fluid rounded w-75 mx-auto d-block">
          </div>
        </div>
      </div>
    </section>

    <!-- cerita kami -->
    <section class="our-story py-5 bg-light">
      <div class="container">
        <div class="row">
          <div class="col-lg-6 order-lg-2">
            <h2 class="fw-bold mb-4">Cerita Kami</h2>
            <p style="text-align: justify;">
                Website To-Do List bermula dari pengalaman pribadi kami dalam menghadapi rutinitas harian yang 
                padat dan serba cepat. Dalam kesibukan tersebut, sering kali tugas-tugas penting terlupakan 
                atau tertunda, yang akhirnya memengaruhi produktivitas dan keseimbangan hidup. Dari situlah 
                muncul ide sederhana: bagaimana jika ada alat yang ringan, intuitif, dan bisa membantu siapa 
                pun dalam merencanakan hari mereka dengan lebih baik?
              </p>
              <p style="text-align: justify;">
                Kami menyadari bahwa tantangan mengatur waktu bukan hanya dialami oleh profesional, tetapi juga oleh pelajar, 
                ibu rumah tangga, pekerja lepas, hingga tim kecil yang butuh koordinasi harian. Dengan semangat kolaborasi 
                dan keinginan untuk menciptakan dampak positif, kami mulai merancang Website To-Do List sebagai solusi yang mudah
                 diakses, responsif di berbagai perangkat, dan cukup fleksibel untuk disesuaikan dengan kebutuhan setiap pengguna.
              </p>
          </div><div class="col-lg-6 order-lg-1">
            <img src="assets/cerita.webp" alt="Cerita Kami" class="img-fluid rounded w-75 mx-auto d-block">
          </div>
        </div>
      </div>
    </section>

    <!-- visi misi -->
    <section class="our-mission py-5">
      <div class="container">
        <h2 class="text-center fw-bold mb-5">Misi & Visi Kami</h2>
        <div class="row g-4">
          <div class="col-md-6">
            <div class="mission-card p-4 h-100">
              <div class="mission-icon mb-3">
                <i class="ri-flashlight-line"></i>
              </div>
              <h3>Misi</h3>
              <p>Menyediakan alat manajemen tugas yang sederhana, intuitif, dan efektif untuk membantu setiap individu mencapai produktivitas maksimal dalam kehidupan sehari-hari.</p>
            </div>
          </div>
          <div class="col-md-6">
            <div class="mission-card p-4 h-100">
              <div class="mission-icon mb-3">
                <i class="ri-eye-line"></i>
              </div>
              <h3>Visi</h3>
              <p>Menjadi platform manajemen tugas pilihan utama yang dapat diandalkan oleh jutaan orang di seluruh dunia untuk mengatur kehidupan mereka dengan lebih baik.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Team Section -->
    <section class="team-section py-5 bg-light">
      <div class="container">
        <h2 class="text-center fw-bold mb-5">Tim Kami</h2>
        <div class="row g-4">
          <div class="col-md-4">
            <div class="team-card text-center p-4">
              <img src="assets/fanny.webp" alt="Team Member" class="img-fluid rounded-circle mb-3" width="150">
              <h4>Fanny</h4>
              <p class="text-muted">Founder & CEO</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="team-card text-center p-4">
              <img src="assets/imas.webp" alt="Team Member" class="img-fluid rounded-circle mb-3" width="150">
              <h4>Imas</h4>
              <p class="text-muted">Lead Developer</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="team-card text-center p-4">
              <img src="assets/lutfi.webp" alt="Team Member" class="img-fluid rounded-circle mb-3" width="150">
              <h4>Lutfiah</h4>
              <p class="text-muted">UI/UX Designer</p>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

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