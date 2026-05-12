<?php
session_start();
include 'koneksi.php';

// Set zona waktu ke WITA agar deteksi hari baru akurat[cite: 2]
date_default_timezone_set('Asia/Makassar');

// Proteksi Halaman
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: index.php");
    exit;
}

// --- LOGIKA HAPUS ---
if (isset($_GET['hapus_tgl'])) {
    $tgl_hapus = mysqli_real_escape_string($koneksi, $_GET['hapus_tgl']);
    $query_hapus = mysqli_query($koneksi, "DELETE FROM laporan_kehadiran WHERE tanggal = '$tgl_hapus'");
    
    if ($query_hapus) {
        echo "<script>
            setTimeout(function() {
                Swal.fire('Berhasil!', 'Data laporan tanggal $tgl_hapus telah dihapus.', 'success')
                .then(() => { window.location.href='pelaporan_kehadiran.php'; });
            }, 100);
        </script>";
    }
}

// Query Grafik Tren (Menghubungkan data real dari database)[cite: 8]
$query_grafik = mysqli_query($koneksi, "SELECT tanggal, SUM(jumlah_hadir) as total 
                                        FROM laporan_kehadiran 
                                        GROUP BY tanggal 
                                        ORDER BY tanggal DESC LIMIT 7");

$labels_tren = [];
$data_tren = [];

while($row = mysqli_fetch_assoc($query_grafik)) {
    $labels_tren[] = date('d M', strtotime($row['tanggal']));
    $data_tren[] = $row['total'];
}

$labels_tren = array_reverse($labels_tren);
$data_tren = array_reverse($data_tren);

// Ambil Nama User asli untuk Header
$uid_login = $_SESSION['username'];
$u_data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nama_user FROM users WHERE username = '$uid_login'"));
$display_name = $u_data['nama_user'] ?? $uid_login;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pelaporan Kehadiran - TOP ADMIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        :root {
            --primary-purple: #6f42c1;
            --dark-purple: #4b2270;
            --soft-bg: #f8f9ff;
            --sidebar-width: 280px;
        }
        body { font-family: 'Poppins', sans-serif; background-color: var(--soft-bg); margin: 0; color: #2d3436; }
        
        /* Sidebar Identik[cite: 8] */
        .sidebar { 
            width: var(--sidebar-width); height: 100vh; position: fixed; 
            background: linear-gradient(180deg, var(--dark-purple) 0%, var(--primary-purple) 100%); 
            padding: 30px 20px; color: white; z-index: 1000;
        }
        .main-content { margin-left: var(--sidebar-width); min-height: 100vh; padding: 0; }
        
        /* Top Header Identik[cite: 8] */
        .top-header { background: white; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 15px rgba(0,0,0,0.03); position: sticky; top:0; z-index:999;}
        
        .user-nav { display: flex; align-items: center; gap: 12px; }
        .avatar-icon-wrapper { width: 40px; height: 45px; border-radius: 12px; background: var(--soft-bg); color: var(--primary-purple); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }
        .btn-logout-icon { width: 45px; height: 45px; border-radius: 14px; background-color: #fff8f8; color: #ff7675; border: none; display: flex; align-items: center; justify-content: center; transition: 0.3s; }
        .btn-logout-icon:hover { background: #ff7675; color: white; }
        
        .nav-link-admin { display: flex; align-items: center; padding: 14px 18px; color: rgba(255,255,255,0.7); text-decoration: none; border-radius: 15px; margin-bottom: 5px; transition: 0.3s; }
        .nav-link-admin:hover, .nav-link-admin.active { background: rgba(255,255,255,0.15); color: white; }
        .nav-link-admin i { font-size: 1.2rem; margin-right: 12px; }
        .sidebar-divider { border-top: 1px solid rgba(255,255,255,0.1); margin: 15px 0; }
        
        .content-body { padding: 40px; }
        .data-card { background: white; border-radius: 25px; padding: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); margin-bottom: 25px; border:none; }
        .action-mode-card {
            background: white; border-radius: 25px; padding: 30px; text-align: center;
            transition: 0.4s; border: 2px solid transparent; text-decoration: none; display: block; height: 100%;
        }
        .action-mode-card:hover { transform: translateY(-10px); border-color: var(--primary-purple); box-shadow: 0 15px 30px rgba(111, 66, 193, 0.1); }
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
            <a href="pelaporan_kehadiran.php" class="nav-link-admin active"><i class="bi bi-clipboard-check-fill"></i> Kehadiran</a>
            <a href="data_kegiatan.php" class="nav-link-admin"><i class="bi bi-trophy-fill"></i> Pendaftaran</a>
            <a href="atur_jadwal.php" class="nav-link-admin"><i class="bi bi-calendar2-week-fill"></i> Jadwal</a>
            <a href="atur_materi.php" class="nav-link-admin"><i class="bi bi-folder-fill"></i> Materi</a>
            <a href="atur_galeri.php" class="nav-link-admin"><i class="bi bi-images"></i> Galeri</a>
            
            <div class="sidebar-divider"></div>
            <a href="manajemen_user.php" class="nav-link-admin"><i class="bi bi-person-gear"></i> Manajemen User</a>
        </nav>
    </div>

    <div class="main-content">
        <header class="top-header">
            <div class="header-title"><h4 class="fw-bold m-0">Kehadiran</h4></div>
            <div class="user-nav">
                <p class="m-0 small fw-bold d-none d-md-block"><?= htmlspecialchars($display_name); ?></p>
                <div class="avatar-icon-wrapper"><i class="bi bi-person-circle"></i></div>
                <button onclick="konfirmasiLogout()" class="btn-logout-icon shadow-sm"><i class="bi bi-box-arrow-right"></i></button>
            </div>
        </header>

        <div class="content-body">
            <!-- Grafik Tren -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="data-card shadow-sm">
                        <h6 class="fw-bold mb-4"><i class="bi bi-graph-up-arrow text-primary me-2"></i>Kehadiran Mingguan (Total Hadir)</h6>
                        <div style="height: 350px;"><canvas id="trendChart"></canvas></div>
                    </div>
                </div>
            </div>

            <!-- Statistik Per Kolom -->
            <div class="data-card mb-4 shadow-sm">
                <h6 class="fw-bold mb-4"><i class="bi bi-bar-chart-fill text-primary me-2"></i>Statistik Kehadiran Per Kolom (Laporan Terakhir)</h6>
                <div style="height: 300px;"><canvas id="columnChart"></canvas></div>
            </div>

            <!-- Tombol Mode Input[cite: 8] -->
            <div class="row g-4 mb-5">
                <div class="col-md-6">
                    <a href="input_jemaat.php" class="action-mode-card shadow-sm">
                        <i class="bi bi-building-up fs-1 text-primary mb-3 d-block"></i>
                        <h5 class="fw-bold text-dark">Mode Tingkat Jemaat</h5>
                        <p class="text-muted small">Input angka kolektif per kolom.</p>
                    </a>
                </div>
            </div>

            <!-- Tabel Riwayat[cite: 8] -->
            <div class="data-card shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold m-0"><i class="bi bi-journal-text text-primary me-2"></i>Riwayat Laporan Kehadiran</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr class="small text-uppercase">
                                <th>Hari & Tanggal</th>
                                <th class="text-center">Remaja</th>
                                <th class="text-center">Pembina</th>
                                <th class="text-center">Grand Total</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $riwayat = mysqli_query($koneksi, "SELECT tanggal, SUM(jml_remaja) as total_remaja, SUM(jml_pembina) as total_pembina, SUM(jumlah_hadir) as grand_total FROM laporan_kehadiran GROUP BY tanggal ORDER BY tanggal DESC");
                            if(mysqli_num_rows($riwayat) > 0):
                                while($r = mysqli_fetch_assoc($riwayat)):
                                    $tgl = $r['tanggal'];
                                    $hari_indo = ['Sunday'=>'Minggu','Monday'=>'Senin','Tuesday'=>'Selasa','Wednesday'=>'Rabu','Thursday'=>'Kamis','Friday'=>'Jumat','Saturday'=>'Sabtu'][date('l', strtotime($tgl))];
                            ?>
                            <tr>
                                <td class="fw-bold"><?= $hari_indo ?>, <?= date('d M Y', strtotime($tgl)) ?></td>
                                <td class="text-center"><?= $r['total_remaja'] ?></td>
                                <td class="text-center"><?= $r['total_pembina'] ?></td>
                                <td class="text-center"><span class="badge bg-primary rounded-pill px-3"><?= $r['grand_total'] ?></span></td>
                                <td class="text-center">
                                    <button onclick="hapusLaporan('<?= $tgl ?>')" class="btn btn-sm btn-outline-danger border-0"><i class="bi bi-trash3-fill"></i></button>
                                </td>
                            </tr>
                            <?php endwhile; else: ?>
                            <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada data laporan masuk.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Grafik Tren
        new Chart(document.getElementById('trendChart'), {
            type: 'line',
            data: {
                labels: <?= json_encode($labels_tren) ?>,
                datasets: [{
                    label: 'Total Hadir',
                    data: <?= json_encode($data_tren) ?>,
                    borderColor: '#6f42c1',
                    backgroundColor: 'rgba(111, 66, 193, 0.1)',
                    fill: true, tension: 0.4, borderWidth: 4, pointRadius: 5
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
        });

        // Statistik Bar Per Kolom[cite: 8]
        <?php 
        $q_kolom = mysqli_query($koneksi, "SELECT kolom, SUM(jumlah_hadir) as total_hadir FROM laporan_kehadiran WHERE tanggal = (SELECT MAX(tanggal) FROM laporan_kehadiran) GROUP BY kolom ORDER BY kolom ASC");
        $l_kolom = []; $d_kolom = [];
        while($rk = mysqli_fetch_assoc($q_kolom)){ $l_kolom[] = "K".$rk['kolom']; $d_kolom[] = $rk['total_hadir']; }
        ?>
        new Chart(document.getElementById('columnChart'), {
            type: 'bar',
            data: {
                labels: <?= json_encode($l_kolom) ?>,
                datasets: [{ label: 'Hadir', data: <?= json_encode($d_kolom) ?>, backgroundColor: '#6f42c1', borderRadius: 5 }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
        });

        function hapusLaporan(tgl) {
            Swal.fire({
                title: 'Hapus Laporan?',
                text: "Data tanggal " + tgl + " akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ff7675',
                confirmButtonText: 'Ya, Hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "pelaporan_kehadiran.php?hapus_tgl=" + tgl;
                }
            });
        }

        function konfirmasiLogout() {
            Swal.fire({ title: 'Logout?', text: "Sesi admin akan diakhiri.", icon: 'warning', showCancelButton: true, confirmButtonColor: '#6f42c1', confirmButtonText: 'Logout' })
            .then((res) => { if (res.isConfirmed) window.location.href = "logout.php"; });
        }
    </script>
</body>
</html>