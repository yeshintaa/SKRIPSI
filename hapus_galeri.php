<?php
session_start();
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT sampul FROM galeri WHERE id_galeri='$id'"));
    
    // Hapus file fisik
    if (file_exists("uploads/" . $data['sampul'])) {
        unlink("uploads/" . $data['sampul']);
    }

    if (mysqli_query($koneksi, "DELETE FROM galeri WHERE id_galeri='$id'")) {
        $_SESSION['notif'] = "Koleksi telah dihapus!";
        header("Location: atur_galeri.php");
    }
}
?>