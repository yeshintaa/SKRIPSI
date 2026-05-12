<?php
session_start();
include 'koneksi.php';

// Pastikan hanya admin yang bisa akses
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul    = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $tgl      = date('Y-m-d');

    // Mengambil informasi file
    $file_name = $_FILES['file_materi']['name'];
    $file_tmp  = $_FILES['file_materi']['tmp_name'];
    $file_size = $_FILES['file_materi']['size'];
    $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    // Validasi format file (PDF atau Gambar)
    $allowed_ext = array("pdf", "jpg", "jpeg", "png");

    if (in_array($file_ext, $allowed_ext)) {
        // Memberikan nama unik agar tidak duplikat
        $new_name = "MATERI_" . time() . "_" . $file_name;
        $target   = "materi/" . $new_name;

        // Konversi ukuran ke format yang mudah dibaca (MB/KB)
        if ($file_size >= 1048576) {
            $ukuran = number_format($file_size / 1048576, 2) . ' MB';
        } else {
            $ukuran = number_format($file_size / 1024, 2) . ' KB';
        }

        // Pindahkan file ke folder tujuan
        if (move_uploaded_file($file_tmp, $target)) {
            $query = "INSERT INTO materi (judul_materi, kategori, nama_file, ukuran_file, tgl_upload) 
                      VALUES ('$judul', '$kategori', '$new_name', '$ukuran', '$tgl')";
            
            if (mysqli_query($koneksi, $query)) {
                $_SESSION['notif'] = "Materi berhasil diunggah!";
                header("Location: atur_materi.php");
            } else {
                echo "Gagal menyimpan ke database: " . mysqli_error($koneksi);
            }
        } else {
            echo "Gagal mengunggah file ke folder.";
        }
    } else {
        echo "<script>alert('Format file tidak didukung! Gunakan PDF, JPG, atau PNG.'); window.location='atur_materi.php';</script>";
    }
}
?>