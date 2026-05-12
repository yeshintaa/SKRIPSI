<?php
session_start();

// Proteksi Halaman
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: index.php");
    exit;
}

// Cek Level
if ($_SESSION['level'] != "admin") {
    if ($_SESSION['level'] == "pembina") {
        header("Location: pembina/pembina_dashboard.php");
    } else {
        header("Location: index.php");
    }
    exit;
}

include 'koneksi.php';

// Ambil data user
$uid_login = $_SESSION['username'];
$query_user = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$uid_login'");
$u_data = mysqli_fetch_assoc($query_user);
$display_name = $u_data['nama_user'] ?? $uid_login;

date_default_timezone_set('Asia/Makassar');

// --- FUNGSI PEMBANTU ---
function getHariIndo($date) {
    $datetime = new DateTime($date);
    $hari = [
        'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
        'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
    ];
    return $hari[$datetime->format('l')];
}

// --- STATISTIK RINGKASAN ---
// 1. Total Remaja
$total_remaja = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_anggota FROM anggota WHERE jabatan = 'Remaja'"));
// 2. Total Pembina & Pengurus
$total_pembina = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_anggota FROM anggota WHERE jabatan != 'Remaja'"));
// 3. Total Keseluruhan
$total_semua = $total_remaja + $total_pembina;
// 4. Total Kegiatan Berjalan (Selain Ibadah)
$jadwal_kegiatan = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_jadwal FROM jadwal WHERE tanggal >= CURDATE() AND nama_kegiatan NOT LIKE '%Ibadah%'"));

// --- REVISI: REMAJA SIAP LULUS (18+) ---
$query_pemuda = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM anggota WHERE (YEAR(CURDATE()) - YEAR(tanggal_lahir)) >= 18 AND jabatan = 'Remaja'");
$data_pemuda = mysqli_fetch_assoc($query_pemuda);
$total_lulus_remaja = $data_pemuda['total'];

// --- DETAIL IBADAH MINGGU INI ---
$awal_minggu = date('Y-m-d', strtotime('sunday last week'));
$akhir_minggu = date('Y-m-d', strtotime('saturday this week'));

// Mengambil data dari tabel laporan & menghitung kehadiran dari tabel kehadiran
$query_detail_ibadah = mysqli_query($koneksi, "
    SELECT l.id_laporan, l.tanggal, l.khadim, l.tempat_ibadah, l.kolom, COUNT(k.id_kehadiran) as total_hadir
    FROM laporan l
    LEFT JOIN kehadiran k ON l.id_laporan = k.id_laporan
    WHERE l.tanggal BETWEEN '$awal_minggu' AND '$akhir_minggu'
    GROUP BY l.id_laporan
    ORDER BY l.tanggal DESC
");

// --- DATA GRAFIK MONITORING KEAKTIFAN KOLOM ---
$labels_kolom = [];
$data_kehadiran = [];
$query_grafik = mysqli_query($koneksi, "
    SELECT l.kolom, COUNT(k.id_kehadiran) as total 
    FROM laporan l
    JOIN kehadiran k ON l.id_laporan = k.id_laporan
    GROUP BY l.kolom 
    ORDER BY l.kolom ASC
");
while($g = mysqli_fetch_assoc($query_grafik)) {
    $labels_kolom[] = "Kolom " . $g['kolom'];
    $data_kehadiran[] = $g['total'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - TOP ADMIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        :root { --primary: #6f42c1; --dark: #2d1350; --soft-bg: #f8faff; --sidebar-width: 280px; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--soft-bg); margin: 0; }
        .sidebar { width: var(--sidebar-width); height: 100vh; position: fixed; background: var(--dark); padding: 35px 25px; color: white; z-index: 1050; transition: all 0.3s ease; }
        .sidebar-brand { font-size: 1.5rem; font-weight: 800; margin-bottom: 40px; display: block; text-decoration: none; color: white; }
        .nav-link-admin { display: flex; align-items: center; padding: 12px 18px; color: rgba(255,255,255,0.6); text-decoration: none; border-radius: 15px; margin-bottom: 8px; transition: 0.3s; font-weight: 600; }
        .nav-link-admin:hover, .nav-link-admin.active { background: var(--primary); color: white; }
        .nav-link-admin i { font-size: 1.2rem; margin-right: 15px; }
        .main-content { margin-left: var(--sidebar-width); transition: all 0.3s ease; }
        .top-header { background: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 1000; border-bottom: 1px solid #f1f1f1; }
        .avatar-circle { width: 42px; height: 42px; background: #f4f7fe; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--primary); font-weight: 800; }
        .btn-logout-header { width: 40px; height: 40px; border-radius: 12px; border: none; background: #fff0f0; color: #ff4d4d; transition: 0.3s; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }
        .btn-logout-header:hover { background: #ff4d4d; color: white; }
        .welcome-card { background: linear-gradient(135deg, var(--primary), #a29bfe); border-radius: 30px; padding: 40px; color: white; margin-bottom: 30px; }
        .stat-card { background: white; border-radius: 24px; padding: 25px; border: none; box-shadow: 0 4px 20px rgba(0,0,0,0.02); height: 100%; display: flex; flex-direction: column; justify-content: space-between; transition: 0.3s; }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-icon-box { width: 48px; height: 48px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; margin-bottom: 15px; }
        .stat-value { font-size: 2rem; font-weight: 700; color: #2d3436; margin: 0; }
        .stat-label-upper { font-size: 0.75rem; font-weight: 800; color: #b2bec3; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 5px; display: block; }
        .ibadah-item { border-bottom: 1px solid #f1f1f1; padding-bottom: 12px; margin-bottom: 12px; }
        @media (max-width: 991px) { .sidebar { left: -100%; } .sidebar.active { left: 0; } .main-content { margin-left: 0; } }
    </style>
</head>
<body>

    <div class="sidebar" id="sidebar">
        <a href="#" class="sidebar-brand">TOP ADMIN</a>
        <nav>
            <a href="admin_dashboard.php" class="nav-link-admin active"><i class="bi bi-grid-fill"></i> Dashboard</a>
            <a href="data_anggota.php" class="nav-link-admin"><i class="bi bi-people-fill"></i> Database</a>
            <a href="pelaporan_kehadiran.php" class="nav-link-admin"><i class="bi bi-clipboard2-check-fill"></i> Kehadiran</a>
            <a href="data_kegiatan.php" class="nav-link-admin"><i class="bi bi-trophy-fill"></i> Pendaftaran</a>
            <a href="atur_jadwal.php" class="nav-link-admin"><i class="bi bi-calendar-event-fill"></i> Jadwal</a>
            <a href="atur_materi.php" class="nav-link-admin"><i class="bi bi-folder-fill"></i> Materi</a>
        </nav>
    </div>

    <div class="main-content">
        <header class="top-header">
            <div class="d-flex align-items-center gap-3">
                <button class="btn d-lg-none" onclick="toggleMenu()"><i class="bi bi-list fs-3"></i></button>
                <h5 class="fw-bold m-0">Dashboard Overview</h5>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="text-end d-none d-md-block">
                    <p class="fw-800 m-0 small"><?= htmlspecialchars($display_name); ?></p>
                    <p class="text-muted m-0 small">Administrator</p>
                </div>
                <div class="avatar-circle"><i class="bi bi-person-fill"></i></div>
                <button class="btn-logout-header" onclick="konfirmasiLogout()"><i class="bi bi-box-arrow-right"></i></button>
            </div>
        </header>

        <div class="p-4 p-lg-5">
            <div class="welcome-card shadow-sm">
                <h2 class="fw-800">Shalom, Ka <?= htmlspecialchars($display_name); ?>! 👋</h2>
                <p class="opacity-75 m-0">Monitoring data dan keaktifan Remaja Pinaesaan secara real-time.</p>
            </div>

            <div class="row g-3 mb-5">
                <div class="col-6 col-md-3">
                    <div class="stat-card shadow-sm">
                        <div class="stat-icon-box" style="background: #f1ebff; color: #6f42c1;"><i class="bi bi-person-heart"></i></div>
                        <div><span class="stat-label-upper">REMAJA</span><h2 class="stat-value"><?= $total_remaja ?></h2></div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card shadow-sm">
                        <div class="stat-icon-box" style="background: #e7f3ff; color: #007bff;"><i class="bi bi-person-badge-fill"></i></div>
                        <div><span class="stat-label-upper">PEMBINA/UPK</span><h2 class="stat-value"><?= $total_pembina ?></h2></div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card shadow-sm">
                        <div class="stat-icon-box" style="background: #fff4e6; color: #fd7e14;"><i class="bi bi-people-fill"></i></div>
                        <div><span class="stat-label-upper">TOTAL ANGGOTA</span><h2 class="stat-value"><?= $total_semua ?></h2></div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card shadow-sm">
                        <div class="stat-icon-box" style="background: #e9f7ef; color: #27ae60;"><i class="bi bi-calendar2-event-fill"></i></div>
                        <div><span class="stat-label-upper">KEGIATAN AKTIF</span><h2 class="stat-value"><?= $jadwal_kegiatan ?></h2></div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="bg-white rounded-4 p-4 shadow-sm h-100">
                        <h6 class="fw-800 mb-4">Grafik Monitoring Keaktifan Per Kolom</h6>
                        <canvas id="monitoringChart" style="max-height: 300px;"></canvas>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="bg-white rounded-4 p-4 shadow-sm border-top border-primary border-4 h-100">
                        <h6 class="fw-800 mb-4">Ibadah Minggu Ini</h6>
                        <div class="ibadah-list">
                            <?php if(mysqli_num_rows($query_detail_ibadah) > 0): ?>
                                <?php while($row = mysqli_fetch_assoc($query_detail_ibadah)): ?>
                                    <div class="ibadah-item">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <span class="badge bg-primary rounded-pill">Kolom <?= $row['kolom'] ?></span>
                                            <small class="text-muted fw-bold"><?= getHariIndo($row['tanggal']) ?>, <?= date('d M', strtotime($row['tanggal'])) ?></small>
                                        </div>
                                        <div class="small mt-2">
                                            <p class="mb-1 text-truncate"><strong>Khadim:</strong> <?= htmlspecialchars($row['khadim']) ?></p>
                                            <p class="mb-1 text-truncate"><strong>Tempat:</strong> <?= htmlspecialchars($row['tempat_ibadah']) ?></p>
                                            <p class="mb-0 text-primary fw-bold">Kehadiran: <?= $row['total_hadir'] ?> Orang</p>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <p class="text-center text-muted py-5 small italic">Belum ada laporan ibadah minggu ini.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="bg-white rounded-4 p-4 shadow-sm">
                        <h6 class="fw-800 mb-4">Remaja Siap Jadi Pemuda (18+)</h6>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="small text-muted"><tr><th>NAMA LENGKAP</th><th>UMUR</th><th>STATUS</th></tr></thead>
                                <tbody>
                                    <?php 
                                    $q_lulus = mysqli_query($koneksi, "SELECT nama_lengkap, (YEAR(CURDATE()) - YEAR(tanggal_lahir)) as umur FROM anggota WHERE (YEAR(CURDATE()) - YEAR(tanggal_lahir)) >= 18 AND jabatan = 'Remaja' LIMIT 5");
                                    while($l = mysqli_fetch_assoc($q_lulus)): ?>
                                    <tr>
                                        <td class="fw-700"><?= htmlspecialchars($l['nama_lengkap']) ?></td>
                                        <td><span class="badge bg-light text-dark"><?= $l['umur'] ?> Tahun</span></td>
                                        <td><span class="badge bg-info-subtle text-info rounded-pill">Status: Pemuda</span></td>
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

    <script>
        function toggleMenu() { document.getElementById('sidebar').classList.toggle('active'); }
        function konfirmasiLogout() {
            Swal.fire({
                title: 'Logout?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#6f42c1',
                confirmButtonText: 'Ya, Logout'
            }).then((result) => { if (result.isConfirmed) window.location.href = "logout.php"; });
        }

        // --- CHART JS: MONITORING KEAKTIFAN KOLOM ---
        const ctx = document.getElementById('monitoringChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($labels_kolom) ?>,
                datasets: [{
                    label: 'Total Kehadiran Ibadah',
                    data: <?= json_encode($data_kehadiran) ?>,
                    backgroundColor: 'rgba(111, 66, 193, 0.6)',
                    borderColor: '#6f42c1',
                    borderWidth: 2,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                scales: { 
                    y: { 
                        beginAtZero: true, 
                        grid: { display: false },
                        ticks: { stepSize: 1 } 
                    }, 
                    x: { grid: { display: false } } 
                },
                plugins: { legend: { display: false } }
            }
        });
    </script>
</body>
</html>