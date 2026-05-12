<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul      = mysqli_real_escape_string($koneksi, $_POST['nama_kegiatan']);
    $tahun      = mysqli_real_escape_string($koneksi, $_POST['tahun']);
    $drive_link = mysqli_real_escape_string($koneksi, $_POST['drive_link']);
    $kategori   = "Dokumentasi"; // Default kategori agar muncul di halaman depan

    $nama_file = $_FILES['foto_sampul']['name'];
    $tmp_name  = $_FILES['foto_sampul']['tmp_name'];

    if ($_FILES['foto_sampul']['error'] === 0) {
        $ekstensi_file  = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
        $nama_file_baru = uniqid() . '.' . $ekstensi_file;
        
        // DISINKRONKAN: Simpan ke folder 'uploads/' sesuai galeri.php
        $tujuan = 'uploads/' . $nama_file_baru; 

        if (move_uploaded_file($tmp_name, $tujuan)) {
            $query = "INSERT INTO galeri (judul, tahun, sampul, drive_link, kategori) 
                      VALUES ('$judul', '$tahun', '$nama_file_baru', '$drive_link', '$kategori')";
            
            if (mysqli_query($koneksi, $query)) {
                header("Location: atur_galeri.php");
                exit;
            }
        }
    }
}
?>