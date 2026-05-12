<?php
include 'koneksi.php';

$id     = $_POST['id_anggota'];
$nama   = $_POST['nama_lengkap'];
$jabatan= $_POST['jabatan'];
$kolom  = $_POST['kolom'];

$foto_name = $_FILES['foto']['name'];
$tmp_name  = $_FILES['foto']['tmp_name'];

if (!empty($foto_name)) {
    // Jika ganti foto, hapus foto lama dan upload baru
    $ekstensi = pathinfo($foto_name, PATHINFO_EXTENSION);
    $foto_baru = "IMG_" . time() . "." . $ekstensi;
    move_uploaded_file($tmp_name, "uploads/" . $foto_baru);
    
    $query = "UPDATE anggota SET nama_lengkap='$nama', jabatan='$jabatan', kolom='$kolom', foto_profil='$foto_baru' WHERE id_anggota='$id'";
} else {
    // Jika tidak ganti foto
    $query = "UPDATE anggota SET nama_lengkap='$nama', jabatan='$jabatan', kolom='$kolom' WHERE id_anggota='$id'";
}

if (mysqli_query($koneksi, $query)) {
    echo "<script>alert('Data Berhasil Diupdate!'); window.location='data_anggota.php';</script>";
}
?>