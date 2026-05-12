<?php
include 'koneksi.php';

if (isset($_GET['nama'])) {
    $nama = mysqli_real_escape_string($koneksi, $_GET['nama']);
    
    // Sesuaikan nama kolom dengan tabel 'anggota' di data_anggota.php
    $query = mysqli_query($koneksi, "SELECT * FROM anggota WHERE nama_lengkap = '$nama' LIMIT 1");
    
    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        echo json_encode($data); 
    } else {
        echo json_encode(null);
    }
}
?>