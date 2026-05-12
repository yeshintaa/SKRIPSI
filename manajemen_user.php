<?php
session_start();
include 'koneksi.php';

// Set zona waktu WITA[cite: 2]
date_default_timezone_set('Asia/Makassar');

// Proteksi Halaman: Cek Login[cite: 7]
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: index.php");
    exit;
}

// Ambil data user yang sedang login[cite: 3, 7]
$uid_login = $_SESSION['username'];
$query_user = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$uid_login'");
$u_data = mysqli_fetch_assoc($query_user);
$display_name = $u_data['nama_user'] ?? $uid_login;

// Logika Tambah User[cite: 7]
if (isset($_POST['tambah_user'])) {
    $nama_user = mysqli_real_escape_string($koneksi, $_POST['nama_user']); 
    $username  = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password  = mysqli_real_escape_string($koneksi, $_POST['password']);
    $level     = 'pembina'; 
    
    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Username sudah ada!');</script>";
    } else {
        mysqli_query($koneksi, "INSERT INTO users (nama_user, username, password, level) VALUES ('$nama_user', '$username', '$password', '$level')");
        header("Location: manajemen_user.php");
        exit;
    }
}

// Logika Edit User[cite: 7]
if (isset($_POST['edit_user'])) {
    $id_user   = $_POST['id_user'];
    $nama_user = mysqli_real_escape_string($koneksi, $_POST['nama_user']); 
    $username  = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password  = mysqli_real_escape_string($koneksi, $_POST['password']);
    
    $query = mysqli_query($koneksi, "UPDATE users SET nama_user='$nama_user', username='$username', password='$password' WHERE id_user='$id_user'");
    if ($query) {
        header("Location: manajemen_user.php");
        exit;
    }
}

// Logika Hapus User[cite: 7]
if (isset($_GET['hapus_id'])) {
    $id_user = mysqli_real_escape_string($koneksi, $_GET['hapus_id']);
    $query_hapus = mysqli_query($koneksi, "DELETE FROM users WHERE id_user = '$id_user'");
    if ($query_hapus) {
        echo "<script>window.location.href='manajemen_user.php';</script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User - TOP ADMIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root { 
            --primary-purple: #6f42c1; 
            --dark-purple: #4b2270; 
            --soft-bg: #f8f9ff; 
            --sidebar-width: 280px; 
        }
        body { font-family: 'Poppins', sans-serif; background-color: var(--soft-bg); margin: 0; color: #2d3436; }
        
        .sidebar { 
            width: var(--sidebar-width); height: 100vh; position: fixed; 
            background: linear-gradient(180deg, var(--dark-purple) 0%, var(--primary-purple) 100%); 
            padding: 30px 20px; color: white; z-index: 1000;
        }
        
        .main-content { 
            margin-left: var(--sidebar-width); 
            padding: 0; 
            min-height: 100vh; 
        }

        .top-header { background: white; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 15px rgba(0,0,0,0.03); position: sticky; top:0; z-index:999;}
        .content-body { padding: 40px; }
        .card-custom { background: white; border-radius: 25px; padding: 30px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.02); }
        .user-nav { display: flex; align-items: center; gap: 12px; }
        
        .avatar-icon-wrapper { width: 40px; height: 45px; border-radius: 12px; background: var(--soft-bg); color: var(--primary-purple); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }
        .btn-logout-icon { width: 45px; height: 45px; border-radius: 14px; background-color: #fff8f8; color: #ff7675; border: none; display: flex; align-items: center; justify-content: center; transition: 0.3s; }
        .btn-logout-icon:hover { background: #ff7675; color: white; }
        
        .nav-link-admin { display: flex; align-items: center; padding: 14px 18px; color: rgba(255,255,255,0.7); text-decoration: none; border-radius: 15px; margin-bottom: 5px; transition: 0.3s; }
        .nav-link-admin:hover, .nav-link-admin.active { background: rgba(255,255,255,0.15); color: white; }
        .nav-link-admin i { font-size: 1.2rem; margin-right: 12px; }
        .sidebar-divider { border-top: 1px solid rgba(255,255,255,0.1); margin: 15px 0; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="px-3 mb-5 text-center">
            <h4 class="fw-bold m-0 text-white">TOP ADMIN</h4>
            <p class="small opacity-50 m-0">Management System</p>
        </div>
        <nav>
            <a href="admin_dashboard.php" class="nav-link-admin"><i class="bi bi-grid-fill"></i> Dashboard</a>
            <a href="data_anggota.php" class="nav-link-admin"><i class="bi bi-people-fill"></i> Database Anggota</a>
            <a href="pelaporan_kehadiran.php" class="nav-link-admin"><i class="bi bi-clipboard-check-fill"></i> Kehadiran</a>
            <a href="data_kegiatan.php" class="nav-link-admin"><i class="bi bi-trophy-fill"></i> Pendaftaran</a>
            <a href="atur_jadwal.php" class="nav-link-admin"><i class="bi bi-calendar2-week-fill"></i> Jadwal</a>
            <a href="atur_materi.php" class="nav-link-admin"><i class="bi bi-folder-fill"></i> Materi</a>
            <a href="atur_galeri.php" class="nav-link-admin"><i class="bi bi-images"></i> Galeri</a>
            
            <div class="sidebar-divider"></div>
            <a href="manajemen_user.php" class="nav-link-admin active"><i class="bi bi-person-gear"></i> Manajemen User</a>
        </nav>
    </div>

    <div class="main-content">
        <header class="top-header">
            <div class="header-title"><h4 class="fw-bold m-0">Manajemen Pengguna</h4></div>
            <div class="user-nav">
                <p class="small d-none d-md-block m-0 fw-bold"><?= htmlspecialchars($display_name); ?></p> 
                <div class="avatar-icon-wrapper"><i class="bi bi-person-circle"></i></div>
                <button onclick="konfirmasiLogout()" class="btn-logout-icon"><i class="bi bi-box-arrow-right"></i></button>
            </div>
        </header>

        <div class="content-body">
            <div class="row g-4">
                <!-- FORM TAMBAH USER[cite: 7] -->
                <div class="col-lg-4">
                    <div class="card-custom shadow-sm">
                        <h5 class="fw-bold mb-4">Registrasi Pembina</h5>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Nama Lengkap</label>
                                <input type="text" name="nama_user" class="form-control rounded-3" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Username</label>
                                <input type="text" name="username" class="form-control rounded-3" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label small fw-bold">Password</label>
                                <input type="text" name="password" class="form-control rounded-3" required>
                            </div>
                            <button type="submit" name="tambah_user" class="btn btn-primary w-100 rounded-3 fw-bold py-2">Simpan Akun</button>
                        </form>
                    </div>
                </div>

                <!-- TABEL USER[cite: 7] -->
                <div class="col-lg-8">
                    <div class="card-custom shadow-sm">
                        <h5 class="fw-bold mb-4">Daftar Akun Sistem</h5>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr class="text-muted small">
                                        <th>NAMA LENGKAP</th>
                                        <th>USERNAME</th>
                                        <th>PASSWORD</th>
                                        <th class="text-center">AKSI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $data = mysqli_query($koneksi, "SELECT * FROM users ORDER BY level ASC, id_user DESC");
                                    while($d = mysqli_fetch_array($data)):
                                    ?>
                                    <tr>
                                        <td><span class="fw-bold text-dark"><?= htmlspecialchars($d['nama_user']); ?></span></td>
                                        <td class="small text-muted"><?= $d['username']; ?></td>
                                        <td><code class="text-dark"><?= $d['password']; ?></code></td>
                                        <td class="text-center">
                                            <div class="btn-group gap-1">
                                                <button class="btn btn-sm btn-outline-warning rounded-2" data-bs-toggle="modal" data-bs-target="#editModal<?= $d['id_user']; ?>"><i class="bi bi-pencil"></i></button>
                                                <?php if($d['username'] != $_SESSION['username']): ?>
                                                    <button class="btn btn-sm btn-outline-danger rounded-2" onclick="hapusUser('<?= $d['id_user']; ?>', '<?= $d['nama_user']; ?>')"><i class="bi bi-trash"></i></button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- MODAL EDIT[cite: 7] -->
                                    <div class="modal fade" id="editModal<?= $d['id_user']; ?>" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0" style="border-radius: 20px;">
                                                <form method="POST">
                                                    <div class="modal-header border-0 px-4 pt-4">
                                                        <h5 class="fw-bold m-0">Edit Pengguna</h5>
                                                    </div>
                                                    <div class="modal-body px-4">
                                                        <input type="hidden" name="id_user" value="<?= $d['id_user']; ?>">
                                                        <div class="mb-3">
                                                            <label class="form-label small fw-bold">Nama Lengkap</label>
                                                            <input type="text" name="nama_user" class="form-control" value="<?= $d['nama_user']; ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label small fw-bold">Username</label>
                                                            <input type="text" name="username" class="form-control" value="<?= $d['username']; ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label small fw-bold">Password</label>
                                                            <input type="text" name="password" class="form-control" value="<?= $d['password']; ?>" required>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-0 px-4 pb-4">
                                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" name="edit_user" class="btn btn-primary px-4">Update</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function hapusUser(id, nama) {
        Swal.fire({
            title: 'Hapus Akun?',
            text: "User '" + nama + "' akan dihapus permanen.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ff7675',
            confirmButtonText: 'Ya, Hapus'
        }).then((result) => { 
            if (result.isConfirmed) window.location.href = 'manajemen_user.php?hapus_id=' + id; 
        });
    }

    function konfirmasiLogout() {
        Swal.fire({
            title: 'Logout?',
            text: "Sesi admin akan diakhiri.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#6f42c1',
            confirmButtonText: 'Logout'
        }).then((res) => { 
            if (res.isConfirmed) window.location.href = "logout.php"; 
        });
    }
    </script>
</body>
</html>