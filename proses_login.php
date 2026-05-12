<?php
session_start();
include 'koneksi.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    // Query mencari user
    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    $cek = mysqli_num_rows($query);

    if ($cek > 0) {
        $data = mysqli_fetch_assoc($query);
        
        // Simpan data ke Session
        $_SESSION['status']     = "login";
        $_SESSION['username']   = $data['username'];
        $_SESSION['nama_user']  = $data['nama_user']; // Sesuaikan dengan tabel (nama_user)
        
        // SINKRONISASI: Ambil dari kolom 'role' (admin/pembina)
        $user_role = $data['role']; 
        $_SESSION['level'] = $user_role; // Disimpan sebagai 'level' untuk dashboard

        if ($user_role == "admin") {
            header("Location: admin_dashboard.php");
        } else if ($user_role == "pembina") {
            header("Location: pembina/pembina_dashboard.php");
        } else {
            header("Location: index.php");
        }
        exit();
    } else {
        // Jika gagal
        header("Location: login.php?pesan=gagal");
        exit();
    }
}
?>