<?php
session_start();
include 'koneksi.php';

// Proteksi akses admin


// Set zona waktu WITA
date_default_timezone_set('Asia/Makassar');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Ambil data informasi umum
    $tanggal   = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
    $khadim    = mysqli_real_escape_string($koneksi, $_POST['khadim']);
    $mc        = mysqli_real_escape_string($koneksi, $_POST['mc']);
    $tempat    = mysqli_real_escape_string($koneksi, $_POST['tempat']); // Sesuai input form
    $alkitab   = mysqli_real_escape_string($koneksi, $_POST['alkitab']);
    
    $pundi1    = (int)$_POST['pundi_1'];
    $pundi2    = (int)$_POST['pundi_2'];
    $tamu      = (int)$_POST['hadir_tamu'];

    // 2. Cek apakah sudah pernah input di tanggal ini agar tidak double
    $cek = mysqli_query($koneksi, "SELECT id_laporan FROM laporan_kehadiran WHERE tanggal = '$tanggal' LIMIT 1");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Laporan tanggal ini sudah ada!'); window.location='pelaporan_kehadiran.php';</script>";
        exit;
    }

    // 3. Looping untuk 43 Kolom
    $success = true;
    for ($i = 1; $i <= 43; $i++) {
        $remaja  = (int)$_POST["hadir_remaja_$i"];
        $pembina = (int)$_POST["hadir_pembina_$i"];
        $total   = $remaja + $pembina + $tamu;

        // Nama kolom disesuaikan dengan GAMBAR DATABASE Anda:
        // tempat -> tempat_ibadah | jml_tamu -> simpatisan
        $query = "INSERT INTO laporan_kehadiran (
                    tanggal, kolom, khadim, mc, tempat_ibadah, alkitab, 
                    persembahan_1, persembahan_2, jml_remaja, jml_pembina, simpatisan, jumlah_hadir
                  ) VALUES (
                    '$tanggal', '$i', '$khadim', '$mc', '$tempat', '$alkitab', 
                    '$pundi1', '$pundi2', '$remaja', '$pembina', '$tamu', '$total'
                  )";

        if (!mysqli_query($koneksi, $query)) {
            $success = false;
            break;
        }
    }

    if ($success) {
        header("Location: pelaporan_kehadiran.php?pesan=berhasil");
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>