<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_kegiatan']);
    $kategori = $_POST['kategori'];
    $tanggal = $_POST['tanggal'];
    $jam = $_POST['jam'];
    $lokasi = mysqli_real_escape_string($koneksi, $_POST['lokasi']);

    $query = "INSERT INTO jadwal (nama_kegiatan, kategori, tanggal, jam, lokasi) 
              VALUES ('$nama', '$kategori', '$tanggal', '$jam', '$lokasi')";

    if (mysqli_query($koneksi, $query)) {
        $_SESSION['notif'] = "Jadwal berhasil ditambahkan!";
        header("Location: atur_jadwal.php");
    }
}
?>