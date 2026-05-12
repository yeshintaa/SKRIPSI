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
    <title>Kelola Materi - TOP ADMIN</title>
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

        /* Sidebar Identik dengan Manajemen User[cite: 9] */
        .sidebar {
            width: var(--sidebar-width); height: 100vh; position: fixed; 
            background: linear-gradient(180deg, var(--dark-purple) 0%, var(--primary-purple) 100%);
            padding: 30px 20px; z-index: 1000; color: white;
        }

        .main-content { margin-left: var(--sidebar-width); min-height: 100vh; padding: 0; }

        /* Top Header Identik dengan Manajemen User[cite: 9] */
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

        /* Konten Materi[cite: 9] */
        .content-body { padding: 40px; }
        .data-card { background: white; border-radius: 25px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); border: none; }
        
        .file-icon { width: 45px; height: 45px; border-radius: 12px; background: #f0f0f0; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }
        .bg-pdf { background: #fff1f0; color: #f5222d; }
        .bg-doc { background: #e6f7ff; color: #1890ff; }
        .bg-img { background: #f6ffed; color: #52c41a; }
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
            <a href="atur_materi.php" class="nav-link-admin active"><i class="bi bi-folder-fill"></i> Materi</a>
            <a href="atur_galeri.php" class="nav-link-admin"><i class="bi bi-images"></i> Galeri</a>
            
            <div class="sidebar-divider"></div>
            <a href="manajemen_user.php" class="nav-link-admin"><i class="bi bi-person-gear"></i> Manajemen User</a>
        </nav>
    </div>

    <div class="main-content">
        <header class="top-header">
            <div class="header-title"><h4 class="fw-bold m-0">Materi File</h4></div>
            <div class="user-nav">
                <p class="small d-none d-md-block m-0 fw-bold"><?= htmlspecialchars($display_name); ?></p> 
                <div class="avatar-icon-wrapper"><i class="bi bi-person-circle"></i></div>
                <button onclick="konfirmasiLogout()" class="btn-logout-icon shadow-sm"><i class="bi bi-box-arrow-right"></i></button>
            </div>
        </header>

        <div class="content-body">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold m-0 text-dark">Repositori Materi</h4>
                    <p class="text-muted small m-0">Unggah dan kelola file untuk anggota</p>
                </div>
                <button class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahMateri">
                    <i class="bi bi-cloud-arrow-up-fill me-2"></i> Unggah File
                </button>
            </div>

            <div class="data-card shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr class="small text-muted">
                                <th>FILE</th>
                                <th>NAMA MATERI</th>
                                <th>KATEGORI</th>
                                <th>TANGGAL UPLOAD</th>
                                <th class="text-end">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $q = mysqli_query($koneksi, "SELECT * FROM materi ORDER BY id_materi DESC");
                            if(mysqli_num_rows($q) > 0):
                                while($m = mysqli_fetch_assoc($q)): 
                                    $ext = pathinfo($m['nama_file'], PATHINFO_EXTENSION);
                                    $icon_class = 'bg-doc';
                                    if($ext == 'pdf') $icon_class = 'bg-pdf';
                                    if(in_array($ext, ['jpg','png','jpeg'])) $icon_class = 'bg-img';
                            ?>
                            <tr>
                                <td><div class="file-icon <?= $icon_class ?>"><i class="bi bi-file-earmark-text"></i></div></td>
                                <td><div class="fw-bold small text-dark"><?= htmlspecialchars($m['judul_materi']) ?></div><small class="text-muted"><?= htmlspecialchars($m['nama_file']) ?></small></td>
                                <td><span class="badge bg-light text-dark border rounded-pill px-3"><?= htmlspecialchars($m['kategori']) ?></span></td>
                                <td class="small text-muted"><?= date('d M Y', strtotime($m['tgl_upload'])) ?></td>
                                <td class="text-end">
                                    <div class="btn-group">
                                        <a href="uploads/materi/<?= $m['nama_file'] ?>" class="btn btn-sm btn-light border text-primary rounded-circle shadow-sm me-1" target="_blank"><i class="bi bi-eye"></i></a>
                                        <button onclick="hapusMateri(<?= $m['id_materi'] ?>)" class="btn btn-sm btn-light border text-danger rounded-circle shadow-sm"><i class="bi bi-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; else: ?>
                            <tr><td colspan="5" class="text-center py-4 text-muted small">Belum ada materi yang diunggah.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Unggah Materi[cite: 9] -->
    <div class="modal fade" id="modalTambahMateri" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow" style="border-radius: 25px;">
                <div class="modal-header border-0 px-4 pt-4">
                    <h5 class="fw-bold">Unggah Materi Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="proses_tambah_materi.php" method="POST" enctype="multipart/form-data">
                    <div class="modal-body px-4">
                        <div class="mb-3">
                            <label class="small fw-bold text-muted mb-2">Judul Materi</label>
                            <input type="text" name="judul" class="form-control rounded-3" required>
                        </div>
                        <div class="mb-3">
                            <label class="small fw-bold text-muted mb-2">Kategori</label>
                            <select name="kategori" class="form-select rounded-3">
                                <option value="Buku Panduan">Buku Panduan</option>
                                <option value="Materi Ibadah">Materi Ibadah</option>
                                <option value="Administrasi">Administrasi</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="small fw-bold text-muted mb-2">Pilih File</label>
                            <input type="file" name="file_materi" class="form-control rounded-3" required>
                        </div>
                    </div>
                    <div class="modal-footer border-0 px-4 pb-4">
                        <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-bold shadow-sm">Simpan Materi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function hapusMateri(id) {
            Swal.fire({ 
                title: 'Hapus Materi?', 
                text: "File akan dihapus permanen dari server.",
                icon: 'warning', 
                showCancelButton: true, 
                confirmButtonColor: '#ff7675',
                confirmButtonText: 'Ya, Hapus'
            }).then(r => { 
                if(r.isConfirmed) window.location.href='hapus_materi.php?id='+id; 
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
            }).then(r => { 
                if(r.isConfirmed) window.location.href='logout.php'; 
            });
        }
    </script>
</body>
</html>