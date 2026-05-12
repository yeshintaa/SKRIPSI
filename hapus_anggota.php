<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // 1. Ambil nama file foto sebelum data dihapus
    $ambil_data = mysqli_query($koneksi, "SELECT foto_profil FROM anggota WHERE id_anggota = '$id'");
    $data = mysqli_fetch_assoc($ambil_data);
    $foto = $data['foto_profil'];

    // 2. Hapus file fisik dari folder uploads (kecuali default.jpg)
    if ($foto != 'default.jpg' && file_exists("uploads/" . $foto)) {
        unlink("uploads/" . $foto);
    }

    // 3. Hapus data dari database
    $query = mysqli_query($koneksi, "DELETE FROM anggota WHERE id_anggota = '$id'");

    if ($query) {
        echo "<script>alert('Data Berhasil Dihapus!'); window.location='data_anggota.php';</script>";
    }
}
?>