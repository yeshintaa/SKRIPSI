<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama    = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $wa      = mysqli_real_escape_string($koneksi, $_POST['wa']);
    $kolom   = mysqli_real_escape_string($koneksi, $_POST['kolom']);
    $kegiatan = mysqli_real_escape_string($koneksi, $_POST['kegiatan']);
    
    // Menggabungkan array lomba menjadi string dipisah koma
    $lomba_dipilih = isset($_POST['lomba']) ? implode(", ", $_POST['lomba']) : "Belum memilih lomba";

    $query = "INSERT INTO pendaftaran (nama_lengkap, nomor_wa, kolom, nama_kegiatan, jenis_lomba) 
              VALUES ('$nama', '$wa', '$kolom', '$kegiatan', '$lomba_dipilih')";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Berhasil Daftar! Tunggu Verifikasi Admin.'); window.location='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>