<?php 
include 'koneksi.php'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Kegiatan - TEENS OF PINAESAAN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --primary: #6f42c1;
            --deep: #2d1350;
            --gold: #FFD700;
            --bg: #f8faff;
        }

        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: var(--bg); 
            color: var(--deep);
            overflow-x: hidden;
        }

        /* Styling Navbar Modern */
.navbar {
    background: rgba(255, 255, 255, 0.8) !important;
    backdrop-filter: blur(20px); /* Efek kaca/blur modern */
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

/* Garis bawah saat hover (efek modern) */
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

.btn-login {
    background: linear-gradient(135deg, var(--primary), var(--deep));
    color: white !important;
    border-radius: 50px;
    padding: 10px 30px !important;
    box-shadow: 0 10px 20px rgba(111, 66, 193, 0.2);
    margin-left: 15px;
}

/* Perbaikan untuk Tampilan Mobile */
@media (max-width: 991px) {
    .navbar-collapse {
        background: white;
        margin-top: 15px;
        padding: 20px;
        border-radius: 25px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.1);
    }
    
    .btn-login {
        margin-left: 0;
        margin-top: 10px;
        width: 100%;
        text-align: center;
    }
    
    .nav-link::after { display: none; }
}

.navbar-toggler:focus {
    box-shadow: none;
}


        /* Page Header Modern */
        .page-header {
            background: linear-gradient(135deg, var(--primary), var(--deep));
            padding: 150px 0 100px;
            border-radius: 0 0 60px 60px;
            color: white;
            text-align: center;
            position: relative;
        }

        .header-badge {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 8px 20px;
            border-radius: 50px;
            font-weight: 800;
            font-size: 0.75rem;
            letter-spacing: 1px;
            margin-bottom: 15px;
            display: inline-block;
            border: 1px solid rgba(255,255,255,0.2);
        }

        /* Jadwal Card Modern */
        .jadwal-card {
            background: white;
            border-radius: 35px;
            padding: 30px;
            border: 1px solid rgba(0,0,0,0.02);
            transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            height: 100%;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .jadwal-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 25px 50px rgba(111, 66, 193, 0.1) !important;
        }

        .category-tag {
            background: #f1ebff;
            color: var(--primary);
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .time-box {
            text-align: right;
        }
        .time-box h4 { font-weight: 800; color: var(--primary); margin: 0; }
        .time-box small { font-weight: 700; color: #b2bec3; }

        .event-title { font-weight: 800; font-size: 1.4rem; color: var(--deep); margin: 20px 0 15px; }

        .info-row {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 10px;
            color: #636e72;
            font-weight: 600;
            font-size: 0.9rem;
        }
        .info-row i { color: var(--primary); font-size: 1.1rem; }

        .btn-calendar {
            background: linear-gradient(135deg, #2d3436, #000);
            color: white;
            border-radius: 20px;
            padding: 14px;
            font-weight: 800;
            border: none;
            transition: 0.3s;
            margin-top: auto;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        .btn-calendar:hover {
            background: var(--primary);
            color: white;
            transform: scale(1.02);
        }

        /* Mobile Optimization */
        @media (max-width: 991px) {
            .navbar-collapse {
                background: white;
                margin-top: 15px;
                padding: 20px;
                border-radius: 25px;
                box-shadow: 0 15px 40px rgba(0,0,0,0.1);
            }
            .btn-login-nav { margin-left: 0; margin-top: 10px; width: 100%; text-align: center; }
            .page-header { padding: 130px 0 60px; }
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg fixed-top" style="z-index: 9999; background: rgba(255, 255, 255, 0.8) !important; backdrop-filter: blur(20px);">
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
                    <li class="nav-item"><a class="nav-link px-3 text-dark" href="galeri.php">Galeri</a></li>
                    <li class="nav-item">
                        <a class="nav-link btn-login-nav" href="login.php" style="background: linear-gradient(135deg, #6f42c1, #2d1350); color: white !important; border-radius: 50px; padding: 8px 25px !important; margin-left: 15px; box-shadow: 0 8px 15px rgba(111, 66, 193, 0.2);">LOGIN</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="page-header shadow-sm">
        <div class="container" data-aos="zoom-out">
            <h1 class="fw-bold display-4">Jadwal Pelayanan</h1>
            <p class="opacity-75 fw-600">Simpan agenda kegiatan agar tidak ketinggalan momen berharga</p>
        </div>
    </header>

    <main class="container mb-5" style="margin-top: -60px;">
        <div class="row g-4">
            <?php 
            // Mengambil jadwal mendatang
            $q = mysqli_query($koneksi, "SELECT * FROM jadwal WHERE tanggal >= CURDATE() ORDER BY tanggal ASC");
            if(mysqli_num_rows($q) > 0):
                while($row = mysqli_fetch_assoc($q)): 
                    // Format Google Calendar
                    $tgl_cal = date('Ymd', strtotime($row['tanggal']));
                    $jam_cal = date('His', strtotime($row['jam']));
                    $waktu_google = $tgl_cal . 'T' . $jam_cal;
                    
                    $google_link = "https://www.google.com/calendar/render?action=TEMPLATE" .
                        "&text=" . urlencode($row['nama_kegiatan']) .
                        "&dates=" . $waktu_google . "/" . $waktu_google .
                        "&details=" . urlencode("Kegiatan Remaja GMIM Pinaesaan") .
                        "&location=" . urlencode($row['lokasi']) .
                        "&sf=true&output=xml";
            ?>
            <div class="col-md-6 col-lg-4" data-aos="fade-up">
                <div class="jadwal-card shadow-sm shadow">
                    <div class="d-flex justify-content-between align-items-start">
                        <span class="category-tag"><?= $row['kategori'] ?></span>
                        <div class="time-box">
                            <h4><?= date('H:i', strtotime($row['jam'])) ?></h4>
                            <small>WITA</small>
                        </div>
                    </div>

                    <h3 class="event-title"><?= htmlspecialchars($row['nama_kegiatan']) ?></h3>

                    <div class="mb-4">
                        <div class="info-row">
                            <i class="bi bi-calendar3"></i>
                            <span><?= date('d M Y', strtotime($row['tanggal'])) ?></span>
                        </div>
                        <div class="info-row">
                            <i class="bi bi-geo-alt-fill"></i>
                            <span><?= htmlspecialchars($row['lokasi']) ?></span>
                        </div>
                    </div>

                    <a href="<?= $google_link ?>" target="_blank" class="btn btn-calendar">
                        <i class="bi bi-calendar-plus-fill"></i> Ingatkan Saya
                    </a>
                </div>
            </div>
            <?php endwhile; else: ?>
                <div class="col-12 text-center py-5" data-aos="fade-up">
                    <div class="bg-white p-5 rounded-5 shadow-sm">
                        <i class="bi bi-calendar-x text-muted display-1"></i>
                        <p class="text-muted fw-bold mt-3">Belum ada jadwal kegiatan mendatang.</p>
                        <a href="index.php" class="btn btn-primary rounded-pill px-4 mt-2">Kembali ke Beranda</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });
    </script>
</body>
</html>