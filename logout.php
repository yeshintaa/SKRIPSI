<?php
session_start();
session_destroy(); // Ini akan menghapus paksa status lama kamu
header("Location: index.php"); // Kembali ke login
?>