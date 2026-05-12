<?php 
include 'koneksi.php'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Materi Pelayanan - TEENS OF PINAESAAN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --primary: #6f42c1;
            --deep: #2d1350;
            --soft: #f3effb;
            --bg: #f8faff;
        }

        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--bg); color: #333; }

        /* Navbar Modern (Sesuai dengan Index) */
        .navbar {
            background: rgba(255, 255, 255, 0.8) !important;
            backdrop-filter: blur(20px);
            padding: 12px 0;
            transition: all 0.3s ease;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .brand-text span {
            color: var(--deep);
            line-height: 1;
        }

        .nav-link {
            color: var(--deep) !important;
            font-size: 0.95rem;
            transition: 0.3s;
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 5px;
            left: 15px;
            background-color: var(--primary);
            transition: 0.3s;
        }

        .nav-link:hover::after {
            width: 30%;
        }

        .btn-login-nav {
            background: linear-gradient(135deg, var(--primary), var(--deep));
            color: white !important;
            border-radius: 50px;
            padding: 8px 25px !important;
            margin-left: 15px;
            box-shadow: 0 8px 15px rgba(111, 66, 193, 0.2);
            font-weight: 700;
        }

        @media (max-width: 991px) {
            .navbar-collapse {
                background: white;
                margin-top: 15px;
                padding: 20px;
                border-radius: 25px;
                box-shadow: 0 15px 40px rgba(0,0,0,0.1);
            }
            .btn-login-nav {
                margin-left: 0;
                margin-top: 10px;
                width: 100%;
                text-align: center;
            }
            .nav-link::after { display: none; }
        }

        /* Page Header Modern */
        .page-header {
            background: linear-gradient(135deg, var(--primary), var(--deep));
            color: white;
            padding: 150px 0 140px;
            text-align: center;
            border-radius: 0 0 60px 60px;
        }

        /* Materi Card Modern */
        .materi-card {
            background: white;
            border-radius: 30px;
            border: none;
            transition: 0.4s;
            height: 100%;
            display: flex;
            flex-direction: column;
            padding: 30px;
        }

        .materi-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(111, 66, 193, 0.1) !important; }

        .icon-wrapper {
            width: 65px;
            height: 65px;
            background: var(--soft);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
            color: var(--primary);
            font-size: 2rem;
        }

        .file-type-badge {
            font-size: 0.75rem;
            font-weight: 800;
            padding: 6px 15px;
            border-radius: 50px;
            text-transform: uppercase;
        }

        .btn-lihat {
            background-color: var(--soft);
            color: var(--primary);
            border-radius: 15px;
            font-weight: 700;
            transition: 0.3s;
        }

        .btn-lihat:hover { background-color: var(--primary); color: white; }

        .btn-download {
            border-radius: 15px;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--deep));
            border: none;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg fixed-top" style="z-index: 9999;">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="assets/logotop.jpeg" width="45" height="45" class="rounded-circle me-3 shadow-sm" onerror="this.src='https://via.placeholder.com/45'">
                <div class="brand-text">
                    <span class="d-block fw-bold" style="color: #2d1350; line-height: 1;">TEENS OF PINAESAAN</span>
                </div>
            </a>
            
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navUtama">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navUtama">
                <ul class="navbar-nav ms-auto fw-bold align-items-center">
                    <li class="nav-item"><a class="nav-link px-3 text-dark" href="index.php">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link px-3 text-dark" href="daftar.php">Daftar</a></li>
                    <li class="nav-item"><a class="nav-link px-3 text-dark" href="jadwal.php">Jadwal</a></li>
                    <li class="nav-item"><a class="nav-link px-3 text-dark" href="sejarah.php">Sejarah</a></li>
                    <li class="nav-item"><a class="nav-link px-3 text-dark active" href="materi.php">Materi</a></li>
                    <li class="nav-item"><a class="nav-link px-3 text-dark" href="galeri.php">Galeri</a></li>
                    <li class="nav-item">
                        <a class="nav-link btn-login-nav" href="login.php">LOGIN</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="page-header shadow-sm">
        <div class="container">
            <h1 class="fw-bold display-4" data-aos="fade-down">Materi Pelayanan</h1>
            <p class="lead fw-600 opacity-75" data-aos="fade-up" data-aos-delay="200">Pusat materi panduan dan lomba untuk seluruh Remaja.</p>
        </div>
    </header>

    <main class="container mb-5" style="margin-top: -70px;">
        <div class="row g-4">

            <?php 
            $query = mysqli_query($koneksi, "SELECT * FROM materi ORDER BY id_materi DESC");
            if(mysqli_num_rows($query) > 0) {
                while($m = mysqli_fetch_assoc($query)):
                    $ext = strtoupper(pathinfo($m['nama_file'], PATHINFO_EXTENSION));
                    $icon = ($ext == 'PDF') ? 'bi-file-earmark-pdf-fill' : 'bi-file-earmark-image-fill';
            ?>
            <div class="col-md-6 col-lg-4" data-aos="fade-up">
                <div class="materi-card shadow-sm">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="icon-wrapper">
                            <i class="bi <?= $icon ?>"></i>
                        </div>
                        <span class="file-type-badge bg-primary text-white shadow-sm"><?= $ext ?></span>
                    </div>
                    <h5 class="fw-800 mb-2 text-dark"><?= $m['judul_materi'] ?></h5>
                    <div class="small fw-bold text-muted mb-3">
                        <span class="me-3"><i class="bi bi-tag-fill text-primary me-1"></i> <?= $m['kategori'] ?></span>
                        <span><i class="bi bi-hdd-fill text-primary me-1"></i> <?= $m['ukuran_file'] ?></span>
                    </div>
                    
                    <div class="mt-auto d-flex gap-2">
                        <a href="materi/<?= $m['nama_file'] ?>" target="_blank" class="btn btn-lihat flex-fill py-2">
                            <i class="bi bi-eye-fill me-1"></i> Lihat
                        </a>
                        <a href="materi/<?= $m['nama_file'] ?>" download="<?= $m['judul_materi'] ?>" class="btn btn-download btn-primary flex-fill py-2">
                            <i class="bi bi-download me-1"></i> Download
                        </a>
                    </div>
                </div>
            </div>
            <?php 
                endwhile;
            } else {
                echo '<div class="col-12 text-center py-5">
                        <div class="bg-white p-5 rounded-5 shadow-sm border-0">
                            <i class="bi bi-folder-x display-1 text-muted mb-3"></i>
                            <h5 class="fw-bold text-muted">Belum ada materi yang tersedia saat ini.</h5>
                        </div>
                      </div>';
            }
            ?>

        </div>
    </main>

    <footer class="text-center py-5 mt-5" style="background-color: var(--deep); color: white; border-radius: 60px 60px 0 0;">
        <div class="container">
            <h5 class="fw-800 mb-3">TEENS OF PINAESAAN</h5>
            <p class="mb-0 small opacity-50">© 2026 Developed by Yeshinta Priscilla Rangian</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({ duration: 800, once: true });</script>
</body>
</html>