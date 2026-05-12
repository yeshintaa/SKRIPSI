<?php
session_start();
include 'koneksi.php';

// Set zona waktu WITA agar hari sinkron[cite: 2]
date_default_timezone_set('Asia/Makassar');

// Proteksi Halaman Admin[cite: 10]
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: index.php");
    exit;
}

// Ambil Nama User asli untuk Header[cite: 3]
$uid_login = $_SESSION['username'];
$u_data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nama_user FROM users WHERE username = '$uid_login'"));
$display_name = $u_data['nama_user'] ?? $uid_login;

// Mengambil data galeri terurut berdasarkan tahun terbaru[cite: 10]
$query = mysqli_query($koneksi, "SELECT * FROM galeri ORDER BY tahun DESC, id_galeri DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Galeri - TOP ADMIN</title>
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

        body { font-family: 'Poppins', sans-serif; background-color: var(--soft-bg); margin: 0; color: #2d3436; overflow-x: hidden; }

        /* Sidebar Identik dengan Manajemen User[cite: 10] */
        .sidebar {
            width: var(--sidebar-width); height: 100vh; position: fixed; top: 0; left: 0;
            background: linear-gradient(180deg, var(--dark-purple) 0%, var(--primary-purple) 100%);
            padding: 30px 20px; z-index: 1000; color: white;
        }

        .main-content { margin-left: var(--sidebar-width); min-height: 100vh; padding: 0; }

        /* Top Header Identik dengan Manajemen User[cite: 10] */
        .top-header {
            background: white; padding: 15px 40px; display: flex;
            justify-content: space-between; align-items: center;
            position: sticky; top: 0; z-index: 999; box-shadow: 0 2px 15px rgba(0,0,0,0.03);
        }

        .user-nav { display: flex; align-items: center; gap: 12px; }
        .avatar-icon-wrapper { 
            width: 40px; height: 45px; border-radius: 12px; background: var(--soft-bg); 
            color: var(--primary-purple); display: flex; align-items: center; 
            justify-content: center; font-size: 1.2rem; 
        }

        .btn-logout-icon {
            width: 45px; height: 45px; border-radius: 14px; background-color: #fff8f8;
            color: #ff7675; border: none; display: flex; align-items: center; 
            justify-content: center; transition: 0.3s;
        }
        .btn-logout-icon:hover { background: #ff7675; color: white; }

        .nav-link-admin {
            display: flex; align-items: center; padding: 14px 18px; color: rgba(255,255,255,0.7);
            text-decoration: none; border-radius: 15px; margin-bottom: 5px; transition: 0.3s;
        }
        .nav-link-admin:hover, .nav-link-admin.active { background: rgba(255,255,255,0.15); color: white; }
        .nav-link-admin i { font-size: 1.2rem; margin-right: 12px; }
        .sidebar-divider { border-top: 1px solid rgba(255,255,255,0.1); margin: 15px 0; }

        /* Gallery Cards[cite: 10] */
        .content-body { padding: 40px; }
        .data-card { background: white; border-radius: 20px; padding: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); border: none; transition: 0.3s; height: 100%; }
        .data-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(111, 66, 193, 0.1); }

        .admin-gallery-img { width: 100%; height: 160px; object-fit: cover; border-radius: 15px; margin-bottom: 12px; }
        .form-control, .form-select { border-radius: 12px; padding: 12px 15px; border: 1px solid #eef2f6; }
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
            <a href="atur_galeri.php" class="nav-link-admin active"><i class="bi bi-images"></i> Galeri</a>
            
            <div class="sidebar-divider"></div>
            <a href="manajemen_user.php" class="nav-link-admin"><i class="bi bi-person-gear"></i> Manajemen User</a>
        </nav>
    </div>

    <div class="main-content">
        <header class="top-header">
            <div class="header-title"><h4 class="fw-bold m-0">Manajemen Galeri</h4></div>
            <div class="user-nav">
                <p class="small d-none d-md-block m-0 fw-bold"><?= htmlspecialchars($display_name); ?></p> 
                <div class="avatar-icon-wrapper"><i class="bi bi-person-circle"></i></div>
                <button onclick="konfirmasiLogout()" class="btn-logout-icon"><i class="bi bi-box-arrow-right"></i></button>
            </div>
        </header>

        <div class="content-body">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold m-0 text-dark">Koleksi Momen</h4>
                    <p class="text-muted small m-0">Kelola foto kegiatan (2022-2026)</p>
                </div>
                <button class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahFoto">
                    <i class="bi bi-plus-lg me-2"></i> Tambah Koleksi
                </button>
            </div>

            <div class="row g-4">
                <?php if(mysqli_num_rows($query) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($query)): ?>
                    <div class="col-md-4 col-lg-3">
                        <div class="data-card">
                            <img src="uploads/<?php echo $row['foto'] ?? $row['sampul']; ?>" class="admin-gallery-img" onerror="this.src='https://via.placeholder.com/400x300'">
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <h6 class="fw-bold m-0 small text-truncate" style="max-width: 70%;"><?php echo $row['kegiatan'] ?? $row['judul']; ?></h6>
                                <span class="badge bg-primary rounded-pill" style="font-size: 0.65rem;"><?php echo $row['tahun']; ?></span>
                            </div>
                            <p class="text-muted mb-2" style="font-size: 0.7rem;">ID: #GAL-<?php echo $row['id_galeri']; ?></p>
                            
                            <div class="d-flex gap-2">
                                <button class="btn btn-sm btn-light border w-100 text-primary" onclick='editGaleri(<?php echo json_encode($row); ?>)'><i class="bi bi-pencil-square"></i> Edit</button>
                                <button class="btn btn-sm btn-light border w-100 text-danger" onclick="hapusKoleksi(<?php echo $row['id_galeri']; ?>)"><i class="bi bi-trash"></i></button>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-5">
                        <p class="text-muted">Belum ada koleksi foto yang tersimpan.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Modals (Tetap Sama)[cite: 10] -->
    <div class="modal fade" id="modalTambahFoto" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow" style="border-radius: 25px;">
                <form action="proses_tambah_galeri.php" method="POST" enctype="multipart/form-data">
                    <div class="modal-header border-0 px-4 pt-4"><h5 class="fw-bold">Tambah Koleksi</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                    <div class="modal-body px-4">
                        <div class="mb-3"><label class="small fw-bold text-muted mb-2">Nama Kegiatan</label><input type="text" class="form-control" name="nama_kegiatan" required></div>
                        <div class="row mb-3">
                            <div class="col-6"><label class="small fw-bold text-muted mb-2">Tahun</label><select class="form-select" name="tahun"><?php for($y=2026; $y>=2022; $y--) echo "<option value='$y'>$y</option>"; ?></select></div>
                            <div class="col-6"><label class="small fw-bold text-muted mb-2">Link Drive</label><input type="url" class="form-control" name="drive_link"></div>
                        </div>
                        <div class="mb-2"><label class="small fw-bold text-muted mb-2">Foto Sampul</label><input type="file" name="foto_sampul" class="form-control" required></div>
                    </div>
                    <div class="modal-footer border-0 px-4 pb-4"><button type="submit" class="btn btn-primary rounded-pill w-100 fw-bold">Simpan Koleksi</button></div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEditGaleri" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow" style="border-radius: 25px;">
                <form action="proses_edit_galeri.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id_galeri" id="edit_id_galeri">
                    <div class="modal-header border-0 px-4 pt-4"><h5 class="fw-bold text-primary">Edit Koleksi</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                    <div class="modal-body px-4">
                        <div class="mb-3"><label class="small fw-bold text-muted mb-2">Nama Kegiatan</label><input type="text" class="form-control" name="nama_kegiatan" id="edit_judul" required></div>
                        <div class="row mb-3">
                            <div class="col-6"><label class="small fw-bold text-muted mb-2">Tahun</label><select class="form-select" name="tahun" id="edit_tahun"><?php for($y=2026; $y>=2022; $y--) echo "<option value='$y'>$y</option>"; ?></select></div>
                            <div class="col-6"><label class="small fw-bold text-muted mb-2">Link Drive</label><input type="url" class="form-control" name="drive_link" id="edit_drive"></div>
                        </div>
                        <div class="mb-2"><label class="small fw-bold text-muted mb-2">Ganti Foto (Opsional)</label><input type="file" name="foto_sampul" class="form-control"></div>
                    </div>
                    <div class="modal-footer border-0 px-4 pb-4"><button type="submit" class="btn btn-primary rounded-pill w-100 fw-bold">Simpan Perubahan</button></div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function editGaleri(data) {
            document.getElementById('edit_id_galeri').value = data.id_galeri;
            document.getElementById('edit_judul').value = data.kegiatan ?? data.judul;
            document.getElementById('edit_tahun').value = data.tahun;
            document.getElementById('edit_drive').value = data.drive_link;
            new bootstrap.Modal(document.getElementById('modalEditGaleri')).show();
        }

        function hapusKoleksi(id) {
            Swal.fire({ title: 'Hapus?', text: "Foto akan dihapus permanen!", icon: 'warning', showCancelButton: true, confirmButtonColor: '#ff7675', confirmButtonText: 'Ya, Hapus' })
            .then((res) => { if (res.isConfirmed) window.location.href = 'hapus_galeri.php?id=' + id; });
        }

        function konfirmasiLogout() {
            Swal.fire({ title: 'Logout?', text: "Sesi admin akan diakhiri.", icon: 'question', showCancelButton: true, confirmButtonColor: '#6f42c1', confirmButtonText: 'Logout' })
            .then((res) => { if (res.isConfirmed) window.location.href = "logout.php"; });
        }
    </script>
</body>
</html>