<?php
// 1. Hubungkan ke database
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 2. Tangkap data dari form modal
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $jabatan  = $_POST['jabatan'];
    $tempat   = mysqli_real_escape_string($koneksi, $_POST['tempat_lahir']);
    $tgl      = $_POST['tanggal_lahir'];
    $wa       = $_POST['nomor_wa'];
    $kolom    = $_POST['kolom'];
    $alamat   = mysqli_real_escape_string($koneksi, $_POST['alamat_rumah']);

    // 3. Proses Upload Foto
    $foto_name = $_FILES['foto']['name'];
    $tmp_name  = $_FILES['foto']['tmp_name'];
    
    // Jika user mengupload foto, beri nama unik agar tidak bentrok
    if (!empty($foto_name)) {
        $ekstensi = pathinfo($foto_name, PATHINFO_EXTENSION);
        $foto_baru = "IMG_" . time() . "_" . rand(100, 999) . "." . $ekstensi;
        $path = "uploads/" . $foto_baru;
        move_uploaded_file($tmp_name, $path);
    } else {
        // Jika tidak upload foto, gunakan foto default
        $foto_baru = "default.jpg";
    }

    // 4. Jalankan Query Insert ke tabel anggota
    $query = "INSERT INTO anggota (nama_lengkap, jabatan, tempat_lahir, tanggal_lahir, nomor_wa, alamat_rumah, kolom, foto_profil) 
              VALUES ('$nama', '$jabatan', '$tempat', '$tgl', '$wa', '$alamat', '$kolom', '$foto_baru')";

    if (mysqli_query($koneksi, $query)) {
        // Jika berhasil, tampilkan pesan sukses dan kembali ke halaman data anggota
        echo "<script>
                alert('Anggota Berhasil Ditambahkan!');
                window.location.href = 'data_anggota.php';
              </script>";
    } else {
        // Jika gagal, tampilkan error
        echo "Error: " . mysqli_error($koneksi);
    }
} else {
    // Jika diakses langsung tanpa POST, arahkan balik
    header("Location: data_anggota.php");
}
?>