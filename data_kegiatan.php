<?php
session_start();
include 'koneksi.php';

// Proteksi Halaman
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") { 
    header("Location: index.php"); 
    exit; 
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kegiatan - TOP ADMIN</title>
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

        /* Sidebar UI Gradient */
        .sidebar {
            width: var(--sidebar-width); height: 100vh; position: fixed; top: 0; left: 0;
            background: linear-gradient(180deg, var(--dark-purple) 0%, var(--primary-purple) 100%);
            padding: 30px 20px; z-index: 1000; color: white;
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
        }

        .main-content { margin-left: var(--sidebar-width); min-height: 100vh; width: calc(100% - var(--sidebar-width)); }

        /* Top Header - Disamakan Persis dengan Gambar */
        .top-header {
            background: white; padding: 15px 40px; display: flex;
            justify-content: space-between; align-items: center;
            position: sticky; top: 0; z-index: 999; box-shadow: 0 2px 15px rgba(0,0,0,0.03);
        }

        .user-nav { display: flex; align-items: center; gap: 12px; }
        
        .user-nav p { 
            margin: 0; 
            font-weight: 800; /* Extra Bold sesuai gambar */
            font-size: 1rem; 
            color: #000; 
            text-transform: lowercase; 
        }

        /* Kotak Ikon User */
        .avatar-icon-wrapper {
            width: 45px; height: 45px; border-radius: 14px; 
            background-color: #f8f7ff; color: var(--primary-purple);
            display: flex; align-items: center; justify-content: center; font-size: 1.5rem;
            box-shadow: 0 4px 12px rgba(111, 66, 193, 0.12);
        }

        /* Kotak Ikon Logout */
        .btn-logout-icon {
            width: 45px; height: 45px; border-radius: 14px;
            background-color: #fff8f8; color: #ff7675; border: none;
            display: flex; align-items: center; justify-content: center; font-size: 1.3rem;
            box-shadow: 0 4px 12px rgba(255, 118, 117, 0.12);
            transition: 0.3s;
        }

        /* Nav Link */
        .nav-link-admin {
            display: flex; align-items: center; padding: 14px 18px; color: rgba(255,255,255,0.7);
            text-decoration: none; border-radius: 15px; margin-bottom: 5px; transition: 0.3s;
        }
        .nav-link-admin:hover, .nav-link-admin.active { background: rgba(255,255,255,0.15); color: white; }
        .nav-link-admin i { font-size: 1.2rem; margin-right: 12px; }
        .sidebar-divider { border-top: 1px solid rgba(255,255,255,0.1); margin: 15px 0; }

        /* Konten Tabel */
        .content-body { padding: 35px; }
        .data-card { background: white; border-radius: 25px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); border: none; margin-bottom: 30px; }
        
        .badge-status { font-size: 0.7rem; padding: 5px 12px; border-radius: 50px; font-weight: 600; }
        .bg-active { background-color: #e7fbf3; color: #0ab39c; }
        .bg-pending { background-color: #fff5eb; color: #fd7e14; }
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
            <a href="data_kegiatan.php" class="nav-link-admin active"><i class="bi bi-trophy-fill"></i> Pendaftaran</a>
            <a href="atur_jadwal.php" class="nav-link-admin"><i class="bi bi-calendar2-week-fill"></i> Jadwal</a>
            <a href="atur_materi.php" class="nav-link-admin"><i class="bi bi-folder-fill"></i> Materi</a>
            <a href="atur_galeri.php" class="nav-link-admin"><i class="bi bi-images"></i> Galeri</a>
            
            <div class="sidebar-divider"></div>
            <a href="manajemen_user.php" class="nav-link-admin"><i class="bi bi-person-gear"></i> Manajemen User</a>
        </nav>
    </div>

    <div class="main-content">
        <header class="top-header">
            <div class="header-title"><h3 class="fw-bold m-0">Kegiatan</h3></div>
            <div class="user-nav">
                <p><?= $_SESSION['username']; ?></p>
                <div class="avatar-icon-wrapper"><i class="bi bi-person-fill"></i></div>
                <button onclick="konfirmasiLogout()" class="btn-logout-icon" title="Logout"><i class="bi bi-box-arrow-right"></i></button>
            </div>
        </header>

        <div class="content-body">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold m-0">Data Pendaftar</h4>
                    <p class="text-muted small m-0">Kelola verifikasi pendaftaran lomba</p>
                </div>
                <form method="GET" class="d-flex gap-2">
                    <select name="filter_lomba" class="form-select form-select-sm rounded-pill px-4" style="width: 220px;">
                        <option value="">-- Semua Lomba --</option>
                        <option value="Vocal Group">Vocal Group</option>
                        <option value="Bintang Vokalia">Bintang Vokalia</option>
                        <option value="CCA">CCA</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary rounded-pill px-4 fw-bold">Filter</button>
                </form>
            </div>

            <div class="data-card shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr class="text-muted small text-uppercase">
                                <th>Peserta</th>
                                <th>Kolom</th>
                                <th>Kegiatan</th>
                                <th>Lomba yang Diikuti</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $filter = isset($_GET['filter_lomba']) ? $_GET['filter_lomba'] : '';
                            $sql = "SELECT * FROM pendaftaran";
                            if ($filter != '') { $sql .= " WHERE jenis_lomba LIKE '%$filter%'"; }
                            $sql .= " ORDER BY id_daftar DESC";
                            
                            $res = mysqli_query($koneksi, $sql);
                            while($p = mysqli_fetch_assoc($res)): 
                                $badge_class = ($p['status_verifikasi'] == 'Menunggu') ? 'bg-pending' : 'bg-active';
                            ?>
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark small"><?= $p['nama_lengkap'] ?></div>
                                    <small class="text-muted"><?= $p['nomor_wa'] ?></small>
                                </td>
                                <td><span class="badge bg-light text-dark border rounded-pill px-3">Kolom <?= $p['kolom'] ?></span></td>
                                <td><span class="badge bg-soft-purple text-primary"><?= $p['nama_kegiatan'] ?></span></td>
                                <td>
                                    <?php 
                                    $lombas = explode(", ", $p['jenis_lomba']);
                                    foreach($lombas as $l) echo "<span class='badge bg-light text-dark border me-1 small'>$l</span>";
                                    ?>
                                </td>
                                <td><span class="badge-status <?= $badge_class ?>"><?= $p['status_verifikasi'] ?></span></td>
                                <td class="text-end">
                                    <div class="btn-group">
                                        <a href="verifikasi_peserta.php?id=<?= $p['id_daftar'] ?>&status=Terverifikasi" class="btn btn-sm btn-light text-success border me-1 shadow-sm rounded-circle"><i class="bi bi-check-circle"></i></a>
                                        <button onclick="hapusPendaftar(<?= $p['id_daftar'] ?>)" class="btn btn-sm btn-light text-danger border shadow-sm rounded-circle"><i class="bi bi-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        function hapusPendaftar(id) {
            Swal.fire({ title: 'Hapus pendaftar?', icon: 'warning', showCancelButton: true, confirmButtonText: 'Ya!', confirmButtonColor: '#ff7675' }).then(r => { if(r.isConfirmed) window.location.href='hapus_pendaftar.php?id='+id; });
        }
        function konfirmasiLogout() {
            Swal.fire({ title: 'Logout?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#6f42c1' }).then(r => { if(r.isConfirmed) window.location.href='logout.php'; });
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>