<?php
session_start();
include 'koneksi.php';

// Proteksi Halaman: Pastikan hanya admin yang bisa akses
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: index.php");
    exit;
}

// Menangkap ID pendaftar dan status baru dari URL
if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    $status_baru = mysqli_real_escape_string($koneksi, $_GET['status']);

    // Update status di database
    $query = "UPDATE pendaftaran SET status_verifikasi = '$status_baru' WHERE id_daftar = '$id'";

    if (mysqli_query($koneksi, $query)) {
        // Set notifikasi sukses untuk dimunculkan di halaman tujuan
        $_SESSION['notif'] = "Peserta berhasil diverifikasi!";
        header("Location: data_kegiatan.php");
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
} else {
    // Jika akses ilegal tanpa parameter, kembalikan ke dashboard
    header("Location: data_kegiatan.php");
}
?>