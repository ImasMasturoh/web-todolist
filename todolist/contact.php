<?php
session_start();  
include 'navbar.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kontak Kami | To-Do List App</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.1.0/fonts/remixicon.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="main-container">
    <!-- Contact -->
    <section class="contact-hero py-5">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6">
            <h1 class="display-6 fw-bold mb-6">Hubungi Kami</h1>
            <p class="lead" style="text-align: justify;">
              Punya pertanyaan, saran, atau mungkin mengalami kendala saat menggunakan Website kami? 
              Jangan ragu untuk menghubungi kami. Tim kami siap membantu Anda dengan sepenuh hati, baik 
              dalam hal teknis, umpan balik fitur, maupun informasi umum terkait layanan To-Do List Website. 
              Masukan dari Anda sangat berarti bagi kami untuk terus melakukan perbaikan dan menghadirkan 
              pengalaman terbaik bagi semua pengguna. Silakan isi formulir di bawah ini, dan kami akan merespons 
              secepat mungkin.
            </p>
          </div>
          <div class="col-lg-6">
           <img src="assets/contact.webp" alt="Hubungi Kami" class="img-fluid rounded w-75 mx-auto d-block">
          </div>
        </div>
      </div>
    </section>

    <!-- Contact Form -->
    <section class="contact-form py-5 bg-light">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-8">
            <div class="card shadow-sm">
              <div class="card-body p-5">
                <h2 class="text-center mb-4">Kirim Pesan</h2>
                <form>
                  <div class="row g-3">
                    <div class="col-md-6">
                      <label for="name" class="form-label">Nama Lengkap</label>
                      <input type="text" class="form-control" id="name" required>
                    </div>
                    <div class="col-md-6">
                      <label for="email" class="form-label">Alamat Email</label>
                      <input type="email" class="form-control" id="email" required>
                    </div>
                    <div class="col-12">
                      <label for="subject" class="form-label">Subjek</label>
                      <input type="text" class="form-control" id="subject" required>
                    </div>
                    <div class="col-12">
                      <label for="message" class="form-label">Pesan Anda</label>
                      <textarea class="form-control" id="message" rows="5" required></textarea>
                    </div>
                    <div class="col-12 text-center">
                      <button type="submit" class="btn btn-primary btn-lg">Kirim Pesan</button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Contact Info -->
    <section class="contact-info py-5">
      <div class="container">
        <h2 class="text-center fw-bold mb-5">Informasi Kontak</h2>
        <div class="row g-4">
          <div class="col-md-4">
            <div class="info-card text-center p-4 h-100">
              <div class="info-icon mb-3">
                <i class="ri-map-pin-line"></i>
              </div>
              <h3>Lokasi</h3>
              <p>Jl Siliwangi, Jombor Lor, Mlati Krajan, Sendangadi, Kec. Mlati, Kab. Sleman, Yogyakarta</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="info-card text-center p-4 h-100">
              <div class="info-icon mb-3">
                <i class="ri-mail-line"></i>
              </div>
              <h3>Email</h3>
              <p>info@todolistapp.com<br>support@todolistapp.com</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="info-card text-center p-4 h-100">
              <div class="info-icon mb-3">
                <i class="ri-phone-line"></i>
              </div>
              <h3>Telepon</h3>
              <p>+62 123 4567 890<br>+62 987 6543 210</p>
            </div>
          </div>
        </div>
      </div>
    </section>

   <!-- Map -->
<section class="map-section py-5 bg-light">
  <div class="container">
    <h2 class="text-center fw-bold mb-5">Temukan Kami</h2>
    <div class="ratio ratio-16x9">
      <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3952.9227487938533!2d110.3617072750627!3d-7.796366577105684!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a58467eacddff%3A0xada0a939c3bcf3c3!2sUniversitas%20Teknologi%20Yogyakarta%20(UTY)%20Kampus%201!5e0!3m2!1sen!2sid!4v1719223498592!5m2!1sen!2sid"
        allowfullscreen="" 
        loading="lazy" 
        referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>
  </div>
</section>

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