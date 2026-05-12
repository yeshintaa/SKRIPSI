<?php
session_start();
include 'koneksi.php';

// Proteksi akses admin jemaat


// Ambil data user yang sedang login untuk Top Header
$uid_login = $_SESSION['username'];
$query_user = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$uid_login'");
$u_data = mysqli_fetch_assoc($query_user);
$display_name = $u_data['nama_user'] ?? $uid_login;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Input Kehadiran Jemaat - TOP ADMIN</title>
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
        
        /* SIDEBAR */
        .sidebar { 
            width: var(--sidebar-width); height: 100vh; position: fixed; 
            background: linear-gradient(180deg, var(--dark-purple) 0%, var(--primary-purple) 100%); 
            padding: 30px 20px; color: white; z-index: 1000; transition: 0.3s;
        }
        .main-content { margin-left: var(--sidebar-width); min-height: 100vh; transition: 0.3s; }
        .nav-link-admin { display: flex; align-items: center; padding: 14px 18px; color: rgba(255,255,255,0.7); text-decoration: none; border-radius: 15px; margin-bottom: 5px; transition: 0.3s; }
        .nav-link-admin:hover, .nav-link-admin.active { background: rgba(255,255,255,0.15); color: white; }
        .nav-link-admin i { font-size: 1.2rem; margin-right: 12px; }
        .sidebar-divider { border-top: 1px solid rgba(255,255,255,0.1); margin: 15px 0; }

        /* TOP HEADER */
        .top-header { background: white; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 15px rgba(0,0,0,0.03); position: sticky; top:0; z-index:999;}
        .user-nav { display: flex; align-items: center; gap: 12px; }
        .avatar-icon-wrapper { width: 40px; height: 45px; border-radius: 12px; background: var(--soft-bg); color: var(--primary-purple); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }
        .btn-logout-icon { width: 45px; height: 45px; border-radius: 14px; background-color: #fff8f8; color: #ff7675; border: none; display: flex; align-items: center; justify-content: center; transition: 0.3s; }
        .btn-logout-icon:hover { background: #ff7675; color: white; }

        /* WIZARD CONTENT */
        .wizard-step { display: none; }
        .wizard-step.active { display: block; animation: fadeIn 0.4s ease; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

        .section-card { background: white; border-radius: 25px; padding: 30px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.02); margin-bottom: 25px; }
        .grand-total-card { background: linear-gradient(135deg, var(--primary-purple), var(--dark-purple)); border-radius: 25px; padding: 30px; color: white; text-align: center; margin-bottom: 25px; }
        
        .kolom-container { max-height: 450px; overflow-y: auto; padding: 10px; }
        .kolom-box { background: #fff; border: 1px solid #f1f5f9; border-radius: 20px; padding: 15px; margin-bottom: 12px; }
        .input-num { border: none; border-bottom: 2px solid #e2e8f0; background: transparent; width: 100%; text-align: center; font-weight: 800; font-size: 1.2rem; border-radius: 0; }
        .input-num:focus { outline: none; border-bottom-color: var(--primary-purple); }

        @media (max-width: 992px) {
            .sidebar { left: -100%; }
            .sidebar.show { left: 0; }
            .main-content { margin-left: 0; }
            .top-header { padding: 15px 20px; }
        }
    </style>
</head>
<body>

    <div class="sidebar" id="mySidebar">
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
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm d-lg-none" onclick="toggleSidebar()"><i class="bi bi-list fs-4"></i></button>
                <h5 class="fw-bold m-0 d-none d-md-block">Buku Ibadah</h5>
            </div>
            
            <div class="user-nav">
                <div class="text-end d-none d-md-block">
                    <p class="small m-0 fw-bold"><?= htmlspecialchars($display_name); ?></p> 
                    <p class="text-muted m-0" style="font-size: 0.65rem;">Administrator</p>
                </div>
                <div class="avatar-icon-wrapper"><i class="bi bi-person-circle"></i></div>
                <button onclick="konfirmasiLogout()" class="btn-logout-icon"><i class="bi bi-box-arrow-right"></i></button>
            </div>
        </header>

        <div class="content-body" style="padding: 30px;">
            <form action="proses_input_jemaat.php" method="POST">
                
                <div class="wizard-step active" id="step1">
                    <div class="section-card">
                        <h5 class="fw-bold mb-4 text-primary">Informasi Ibadah</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Tanggal</label>
                                <input type="date" name="tanggal" class="form-control rounded-4" value="<?= date('Y-m-d') ?>" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-muted">Khadim</label>
                                <input type="text" name="khadim" class="form-control rounded-4" placeholder="Nama" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-muted">MC</label>
                                <input type="text" name="mc" class="form-control rounded-4" placeholder="Nama" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Tempat Ibadah</label>
                                <input type="text" name="tempat" class="form-control rounded-4" placeholder="Lokasi" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Pembacaan Alkitab</label>
                                <input type="text" name="alkitab" class="form-control rounded-4" placeholder="Contoh: Roma 12:1" required>
                            </div>
                        </div>
                    </div>

                    <div class="section-card">
                        <h5 class="fw-bold mb-4 text-success">Laporan Keuangan</h5>
                        <div class="row g-3">
                            <div class="col-4">
                                <label class="form-label small fw-bold text-muted">Pundi 1</label>
                                <input type="number" name="pundi_1" class="form-control rounded-4" placeholder="0">
                            </div>
                            <div class="col-4">
                                <label class="form-label small fw-bold text-muted">Pundi 2</label>
                                <input type="number" name="pundi_2" class="form-control rounded-4" placeholder="0">
                            </div>
                            <div class="col-4">
                                <label class="form-label small fw-bold text-warning">Pundi Ekstra (Jika ada)</label>
                                <input type="number" name="pundi_ekstra" class="form-control rounded-4 border-warning-subtle" placeholder="0">
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-primary w-100 py-3 rounded-4 fw-bold shadow" onclick="move(2)">
                        Lanjut ke Presensi <i class="bi bi-chevron-right ms-2"></i>
                    </button>
                </div>

                <div class="wizard-step" id="step2">
                    <div class="grand-total-card shadow-sm">
                        <span class="small fw-bold opacity-75">GRAND TOTAL KEHADIRAN</span>
                        <h1 class="fw-800 m-0" id="grandTotal">0</h1>
                        <span class="small opacity-75">Jiwa Terdata</span>
                    </div>

                    <div class="section-card">
                        <div class="kolom-container">
                            <?php for ($i = 1; $i <= 43; $i++) : ?>
                            <div class="kolom-box">
                                <span class="small fw-bold text-primary">KOLOM <?= $i ?></span>
                                <div class="row g-2 mt-2">
                                    <div class="col-6">
                                        <input type="number" name="hadir_remaja_<?= $i ?>" class="input-num count-remaja" placeholder="0">
                                        <label class="small d-block text-center text-muted">Remaja</label>
                                    </div>
                                    <div class="col-6">
                                        <input type="number" name="hadir_pembina_<?= $i ?>" class="input-num count-pembina" placeholder="0">
                                        <label class="small d-block text-center text-muted">Pembina</label>
                                    </div>
                                </div>
                            </div>
                            <?php endfor; ?>

                            <div class="kolom-box border-warning" style="background: #fffdf5;">
                                <span class="small fw-bold text-warning">KEHADIRAN TAMU</span>
                                <input type="number" name="hadir_tamu" class="input-num count-tamu" placeholder="0">
                            </div>
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="col-4">
                            <button type="button" class="btn btn-light w-100 py-3 rounded-4 border" onclick="move(1)">
                                <i class="bi bi-arrow-left"></i>
                            </button>
                        </div>
                        <div class="col-8">
                            <button type="submit" class="btn btn-success w-100 py-3 rounded-4 fw-bold">
                                Simpan Laporan <i class="bi bi-check-lg ms-2"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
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
        
        function toggleSidebar() { 
            document.getElementById('mySidebar').classList.toggle('show'); 
        }
        
        function move(s) { 
            document.querySelectorAll('.wizard-step').forEach(x => x.classList.remove('active')); 
            document.getElementById('step' + s).classList.add('active'); 
            window.scrollTo(0, 0); 
        }

        const inputs = document.querySelectorAll('.input-num');
        inputs.forEach(input => {
            input.addEventListener('input', () => {
                let total = 0;
                inputs.forEach(i => total += Number(i.value) || 0);
                document.getElementById('grandTotal').innerText = total;
            });
        });
    </script>
</body>
</html>