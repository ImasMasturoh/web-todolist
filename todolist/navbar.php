<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<style>
  /* Hover effect */
  .navbar .nav-link:hover {
    color: #ffc107 !important; /* Warna kuning saat hover */
    transition: 0.3s;
  }

  /* Halaman aktif */
  .navbar .nav-link.active {
    color: #ffc107 !important;
    font-weight: 700;
    border-bottom: 2px solid #ffc107;
  }
</style>

<nav class="navbar navbar-expand-lg px-4" style="background-color: #4a6ea8;">
  <div class="container-fluid px-0">
    <a class="navbar-brand fw-bold text-white" href="index.php" style="font-size: 1.7rem; letter-spacing: 2px;">to-dolist.</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
      <i class="ri-menu-line text-white"></i>
    </button>
    <div class="collapse navbar-collapse" id="mainNavbar">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link fw-medium text-white <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>" href="index.php">HOME</a>
        </li>
        <li class="nav-item">
          <a class="nav-link fw-medium text-white <?php echo ($current_page == 'about.php') ? 'active' : ''; ?>" href="about.php">ABOUT US</a>
        </li>
        <li class="nav-item">
          <a class="nav-link fw-medium text-white <?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>" href="contact.php">CONTACT</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle fw-medium text-white" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Profil
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="profile.php">Informasi Akun</a></li>
            <li><a class="dropdown-item" href="dashboard.php">Lihat Tugas</a></li>
            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
          </ul>
        </li>
      </ul>
      <div class="d-flex ms-lg-3 mt-2 mt-lg-0">
        <a href="login.php" class="btn btn-outline-light me-2">Login</a>
        <a href="register.php" class="btn btn-light">Register</a>
      </div>
    </div>
  </div>
</nav>
