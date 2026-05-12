<?php
session_start();
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    
    if (mysqli_query($koneksi, "DELETE FROM pendaftaran WHERE id_daftar = '$id'")) {
        $_SESSION['notif'] = "Data pendaftar telah dihapus!";
        header("Location: data_kegiatan.php");
    }
}
?>