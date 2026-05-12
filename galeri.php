<?php
include 'koneksi.php';

// Menangkap tahun dari URL, default ke tahun saat ini jika tidak ada
$tahun_aktif = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri - TEENS OF PINAESAAN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root { 
            --primary: #6f42c1; 
            --deep: #2d1350; 
            --soft: #f3effb; 
            --bg: #f8faff; 
        }
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: var(--bg); 
            color: var(--deep); 
            overflow-x: hidden;
        }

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
            font-weight: 700;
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
            padding: 150px 0 120px;
            text-align: center;
            border-radius: 0 0 60px 60px;
            margin-bottom: 50px;
        }

        /* Filter Button Modern */
        .filter-btn {
            border: 2px solid var(--primary);
            background: transparent;
            color: var(--primary);
            padding: 10px 28px;
            border-radius: 50px;
            font-weight: 800;
            margin: 5px;
            transition: 0.3s;
            text-decoration: none;
            display: inline-block;
            font-size: 0.9rem;
        }
        .filter-btn.active, .filter-btn:hover { 
            background: var(--primary); 
            color: white !important;
            box-shadow: 0 10px 20px rgba(111, 66, 193, 0.2);
        }

        /* Gallery Card Modern */
        .gallery-container {
            overflow: hidden;
            border-radius: 35px;
            background: white;
            transition: 0.4s;
            cursor: pointer;
            height: 100%;
            border: none;
        }
        .gallery-container:hover { 
            box-shadow: 0 25px 50px rgba(111, 66, 193, 0.15) !important; 
            transform: translateY(-10px); 
        }
        .img-gallery { 
            height: 300px; 
            object-fit: cover; 
            transition: transform 0.8s cubic-bezier(0.165, 0.84, 0.44, 1); 
        }
        .gallery-container:hover .img-gallery { 
            transform: scale(1.1); 
        }
        .gallery-info { 
            padding: 25px; 
            text-align: center; 
        }
        .gallery-info h6 { 
            font-weight: 800; 
            color: var(--deep); 
            margin-bottom: 10px;
            font-size: 1.1rem;
        }
        .badge-category {
            background: var(--soft);
            color: var(--primary);
            font-weight: 800;
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 0.75rem;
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
                    <li class="nav-item"><a class="nav-link px-3 text-dark" href="materi.php">Materi</a></li>
                    <li class="nav-item"><a class="nav-link px-3 text-dark active" href="galeri.php">Galeri</a></li>
                    <li class="nav-item">
                        <a class="nav-link btn-login-nav" href="login.php">LOGIN</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="page-header shadow-sm">
        <div class="container" data-aos="fade-down">
            <h1 class="fw-800 display-4">Galeri Pelayanan</h1>
            <p class="lead fw-600 opacity-75">Koleksi Dokumentasi Kegiatan Tahun <?php echo $tahun_aktif; ?></p>
        </div>
    </header>

    <main class="container mb-5">
        <div class="text-center mb-5" data-aos="fade-up">
            <?php for($y=2026; $y>=2022; $y--): ?>
                <a href="galeri.php?tahun=<?php echo $y; ?>" 
                   class="filter-btn <?php echo ($tahun_aktif == $y) ? 'active' : ''; ?>">
                    <?php echo $y; ?>
                </a>
            <?php endfor; ?>
        </div>

        <div class="row g-4">
            <?php
            // Ambil data dari database berdasarkan tahun yang dipilih
            $query = mysqli_query($koneksi, "SELECT * FROM galeri WHERE tahun = '$tahun_aktif' ORDER BY id_galeri DESC");
            
            if(mysqli_num_rows($query) > 0) {
                while($row = mysqli_fetch_assoc($query)) {
            ?>
            <div class="col-12 col-md-6 col-lg-4" data-aos="zoom-in">
                <a href="<?php echo $row['drive_link']; ?>" target="_blank" class="text-decoration-none">
                    <div class="gallery-container shadow-sm border-0">
                        <div class="overflow-hidden">
                            <img src="uploads/<?php echo $row['sampul']; ?>" class="img-gallery w-100" alt="Galeri" onerror="this.src='https://via.placeholder.com/600x400'">
                        </div>
                        <div class="gallery-info">
                            <h6><?php echo htmlspecialchars($row['judul']); ?></h6>
                            <span class="badge-category"><?php echo htmlspecialchars($row['kategori']); ?></span>
                        </div>
                    </div>
                </a>
            </div>
            <?php 
                } 
            } else {
                echo '<div class="col-12 text-center py-5">
                        <div class="bg-white p-5 rounded-5 shadow-sm">
                            <i class="bi bi-images text-muted display-1"></i>
                            <p class="text-muted fw-bold mt-3">Belum ada dokumentasi untuk tahun ini.</p>
                        </div>
                      </div>';
            }
            ?>
        </div>
    </main>

    <footer class="text-center py-5 mt-5" style="background-color: var(--deep); color: white; border-radius: 60px 60px 0 0;">
        <div class="container">
            <h5 class="fw-800 mb-3">TEENS OF PINAESAAN</h5>
            <p class="mb-0 small opacity-50">© <?php echo date('Y'); ?> Developed by Yeshinta Priscilla Rangian</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });
    </script>
</body>
</html>