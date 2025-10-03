<?php
session_start();  // Memulai sesi
session_unset();  // Menghapus semua data sesi
session_destroy();  // Menghancurkan sesi

// Redirect pengguna ke halaman login setelah logout
header("Location: index.php");
exit();
?>