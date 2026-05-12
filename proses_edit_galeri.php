<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Ambil data dari form
    $id_galeri  = mysqli_real_escape_string($koneksi, $_POST['id_galeri']);
    $judul      = mysqli_real_escape_string($koneksi, $_POST['nama_kegiatan']);
    $tahun      = mysqli_real_escape_string($koneksi, $_POST['tahun']);
    $drive_link = mysqli_real_escape_string($koneksi, $_POST['drive_link']);

    // 2. Cek apakah ada upload foto baru
    if (!empty($_FILES['foto_sampul']['name'])) {
        $nama_file = $_FILES['foto_sampul']['name'];
        $tmp_name  = $_FILES['foto_sampul']['tmp_name'];
        $ekstensi  = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
        $nama_baru = uniqid() . '.' . $ekstensi;
        $tujuan    = 'uploads/' . $nama_baru; // Sinkron dengan galeri.php

        if (move_uploaded_file($tmp_name, $tujuan)) {
            // Hapus file lama di folder uploads agar tidak menumpuk
            $lama = mysqli_query($koneksi, "SELECT sampul FROM galeri WHERE id_galeri='$id_galeri'");
            $d = mysqli_fetch_assoc($lama);
            if ($d && $d['sampul'] != "" && file_exists("uploads/" . $d['sampul'])) {
                unlink("uploads/" . $d['sampul']);
            }

            // Update dengan foto baru (Gunakan kolom 'judul' dan 'sampul')
            $query = "UPDATE galeri SET 
                        judul = '$judul', 
                        tahun = '$tahun', 
                        sampul = '$nama_baru', 
                        drive_link = '$drive_link' 
                      WHERE id_galeri = '$id_galeri'";
        }
    } else {
        // 3. Update tanpa mengganti foto
        $query = "UPDATE galeri SET 
                    judul = '$judul', 
                    tahun = '$tahun', 
                    drive_link = '$drive_link' 
                  WHERE id_galeri = '$id_galeri'";
    }

    // 4. Eksekusi dan Kembalikan ke halaman admin
    if (mysqli_query($koneksi, $query)) {
        header("Location: atur_galeri.php");
        exit;
    } else {
        die("Error Database: " . mysqli_error($koneksi));
    }
}
?>