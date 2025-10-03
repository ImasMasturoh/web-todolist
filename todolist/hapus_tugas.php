<?php
include 'koneksi.php';  


if (isset($_GET['id'])) {
    $id_tugas = $_GET['id'];

    $query = "DELETE FROM tugas WHERE id_tugas = $id_tugas";

    if ($koneksi->query($query) === TRUE) {
        header("Location: dashboard.php");  
    } else {
        echo "Error: " . $query . "<br>" . $koneksi->error;
    }
} else {
    header("Location: dashboard.php"); 
    exit();
}
?>