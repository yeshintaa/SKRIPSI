<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Menangkap data dari form
    $judul      = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $kategori   = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $tahun      = mysqli_real_escape_string($koneksi, $_POST['tahun']);
    $drive_link = mysqli_real_escape_string($koneksi, $_POST['drive_link']);
    $id_galeri  = isset($_POST['id_galeri']) ? $_POST['id_galeri'] : '';

    // Mengelola file foto
    $foto_name = $_FILES['sampul']['name'];
    $tmp_name  = $_FILES['sampul']['tmp_name'];

    if (!empty($id_galeri)) {
        // --- LOGIKA EDIT DATA ---
        if (!empty($foto_name)) {
            // 1. Ambil nama foto lama untuk dihapus
            $ambil = mysqli_query($koneksi, "SELECT sampul FROM galeri WHERE id_galeri='$id_galeri'");
            $data_lama = mysqli_fetch_assoc($ambil);
            
            // 2. Hapus file fisik foto lama jika ada
            if (file_exists("uploads/" . $data_lama['sampul'])) { 
                unlink("uploads/" . $data_lama['sampul']); 
            }

            // 3. Upload foto baru dengan nama unik
            $new_name = "TOP_" . time() . "_" . $foto_name;
            move_uploaded_file($tmp_name, "uploads/" . $new_name);
            
            // 4. Update dengan foto baru
            $query = "UPDATE galeri SET judul='$judul', kategori='$kategori', tahun='$tahun', sampul='$new_name', drive_link='$drive_link' WHERE id_galeri='$id_galeri'";
        } else {
            // Update tanpa mengganti foto
            $query = "UPDATE galeri SET judul='$judul', kategori='$kategori', tahun='$tahun', drive_link='$drive_link' WHERE id_galeri='$id_galeri'";
        }
        $pesan = "Koleksi berhasil diperbarui!";
    } else {
        // --- LOGIKA TAMBAH DATA BARU ---
        $new_name = "TOP_" . time() . "_" . $foto_name;
        
        if (move_uploaded_file($tmp_name, "uploads/" . $new_name)) {
            $query = "INSERT INTO galeri (judul, kategori, tahun, sampul, drive_link) VALUES ('$judul', '$kategori', '$tahun', '$new_name', '$drive_link')";
            $pesan = "Koleksi berhasil ditambahkan ke galeri!";
        } else {
            $_SESSION['notif_error'] = "Gagal mengunggah foto.";
            header("Location: atur_galeri.php");
            exit;
        }
    }

    // Eksekusi query dan set notifikasi gelembung
    if (mysqli_query($koneksi, $query)) {
        $_SESSION['notif'] = $pesan;
        header("Location: atur_galeri.php");
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>