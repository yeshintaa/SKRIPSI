<?php 
session_start();
include 'koneksi.php'; 

// Set zona waktu WITA agar hari sinkron[cite: 2]
date_default_timezone_set('Asia/Makassar');

// Proteksi Halaman[cite: 9]
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") { 
    header("Location: index.php"); 
    exit; 
}

// Ambil Nama User asli untuk Header[cite: 3]
$uid_login = $_SESSION['username'];
$u_data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nama_user FROM users WHERE username = '$uid_login'"));
$display_name = $u_data['nama_user'] ?? $uid_login;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Jadwal - TOP ADMIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root { 
            --primary-purple: #6f42c1; 
            --dark-purple: #4b2270; 
            --soft-bg: #f8f9ff;
            --soft-purple: #f3effb; 
            --sidebar-width: 280px; 
        }

        body { font-family: 'Poppins', sans-serif; background-color: var(--soft-bg); margin: 0; color: #2d3436; }

        /* Sidebar Identik dengan Manajemen User[cite: 9] */
        .sidebar { 
            width: var(--sidebar-width); height: 100vh; position: fixed; 
            background: linear-gradient(180deg, var(--dark-purple) 0%, var(--primary-purple) 100%); 
            padding: 30px 20px; color: white; z-index: 1000;
        }

        .main-content { margin-left: var(--sidebar-width); min-height: 100vh; padding: 0; }

        /* Top Header Identik dengan Manajemen User[cite: 9] */
        .top-header { background: white; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 15px rgba(0,0,0,0.03); position: sticky; top:0; z-index:999;}
        
        .user-nav { display: flex; align-items: center; gap: 12px; }
        .avatar-icon-wrapper { width: 40px; height: 45px; border-radius: 12px; background: var(--soft-bg); color: var(--primary-purple); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }
        .btn-logout-icon { width: 45px; height: 45px; border-radius: 14px; background-color: #fff8f8; color: #ff7675; border: none; display: flex; align-items: center; justify-content: center; transition: 0.3s; }
        .btn-logout-icon:hover { background: #ff7675; color: white; }

        .nav-link-admin {
            display: flex; align-items: center; padding: 14px 18px; color: rgba(255,255,255,0.7);
            text-decoration: none; border-radius: 15px; margin-bottom: 5px; transition: 0.3s;
        }
        .nav-link-admin:hover, .nav-link-admin.active { background: rgba(255,255,255,0.15); color: white; }
        .nav-link-admin i { font-size: 1.2rem; margin-right: 12px; }
        .sidebar-divider { border-top: 1px solid rgba(255,255,255,0.1); margin: 15px 0; }

        /* Konten[cite: 9] */
        .content-body { padding: 40px; }
        .data-card { background: white; border-radius: 25px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); border: none; }
        
        .dot { height: 10px; width: 10px; border-radius: 50%; display: inline-block; margin-right: 8px; }
        .dot-ibadah { background-color: #6f42c1; }
        .dot-latihan { background-color: #fd7e14; }
        .dot-rapat { background-color: #0ab39c; }
        
        .form-control, .form-select { border-radius: 12px; padding: 12px; border: 1px solid #eee; }
        .form-control:focus { border-color: var(--primary-purple); box-shadow: none; }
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
            <a href="atur_jadwal.php" class="nav-link-admin active"><i class="bi bi-calendar2-week-fill"></i> Jadwal</a>
            <a href="atur_materi.php" class="nav-link-admin"><i class="bi bi-folder-fill"></i> Materi</a>
            <a href="atur_galeri.php" class="nav-link-admin"><i class="bi bi-images"></i> Galeri</a>
            
            <div class="sidebar-divider"></div>
            <a href="manajemen_user.php" class="nav-link-admin"><i class="bi bi-person-gear"></i> Manajemen User</a>
        </nav>
    </div>

    <div class="main-content">
        <header class="top-header">
            <div class="header-title"><h4 class="fw-bold m-0">Atur Jadwal</h4></div>
            <div class="user-nav">
                <p class="small d-none d-md-block m-0 fw-bold"><?= htmlspecialchars($display_name); ?></p> 
                <div class="avatar-icon-wrapper"><i class="bi bi-person-circle"></i></div>
                <button onclick="konfirmasiLogout()" class="btn-logout-icon"><i class="bi bi-box-arrow-right"></i></button>
            </div>
        </header>

        <div class="content-body">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="data-card">
                        <h5 class="fw-bold mb-4">Tambah Jadwal</h5>
                        <form action="proses_jadwal.php" method="POST">
                            <div class="mb-3">
                                <label class="small fw-bold text-muted mb-2">Nama Kegiatan</label>
                                <input type="text" name="nama_kegiatan" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="small fw-bold text-muted mb-2">Tanggal</label>
                                <input type="date" name="tanggal" class="form-control" required>
                            </div>
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <label class="small fw-bold text-muted mb-2">Jam</label>
                                    <input type="time" name="jam" class="form-control" required>
                                </div>
                                <div class="col-6 mb-3">
                                    <label class="small fw-bold text-muted mb-2">Kategori</label>
                                    <select name="kategori" class="form-select">
                                        <option value="ibadah">Ibadah</option>
                                        <option value="latihan">Latihan</option>
                                        <option value="rapat">Rapat</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="small fw-bold text-muted mb-2">Lokasi</label>
                                <input type="text" name="lokasi" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-bold shadow-sm">Simpan Jadwal</button>
                        </form>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="data-card h-100">
                        <h5 class="fw-bold mb-4">Agenda Mendatang</h5>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr class="small text-muted">
                                        <th>KEGIATAN</th>
                                        <th>WAKTU</th>
                                        <th>LOKASI</th>
                                        <th class="text-center">AKSI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $q = mysqli_query($koneksi, "SELECT * FROM jadwal ORDER BY tanggal ASC");
                                    while($row = mysqli_fetch_assoc($q)): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold small">
                                                <span class="dot dot-<?= $row['kategori'] ?>"></span>
                                                <?= $row['nama_kegiatan'] ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="small fw-semibold"><?= date('d M Y', strtotime($row['tanggal'])) ?></div>
                                            <small class="text-muted"><?= $row['jam'] ?></small>
                                        </td>
                                        <td><small class="text-muted"><?= $row['lokasi'] ?></small></td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-light border text-danger rounded-circle shadow-sm" onclick="hapusJadwal(<?= $row['id_jadwal'] ?>)">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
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
        function hapusJadwal(id) {
            Swal.fire({ title: 'Hapus Jadwal?', text: "Tindakan ini tidak bisa dibatalkan!", icon: 'warning', showCancelButton: true, confirmButtonColor: '#ff7675', confirmButtonText: 'Ya, Hapus' })
            .then(r => { if(r.isConfirmed) window.location.href='hapus_jadwal.php?id='+id; });
        }
        function konfirmasiLogout() {
            Swal.fire({ title: 'Logout?', text: "Sesi admin akan diakhiri.", icon: 'warning', showCancelButton: true, confirmButtonColor: '#6f42c1', confirmButtonText: 'Logout' })
            .then(r => { if(r.isConfirmed) window.location.href='logout.php'; });
        }
    </script>
</body>
</html>