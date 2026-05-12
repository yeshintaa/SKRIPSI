<?php
// Hubungkan ke database
include 'koneksi.php';

$nama_organisasi = "TEENS OF PINAESAAN";
$kontak_pnt = "0812 4411 0770 (Pnt. Hizkia)";

date_default_timezone_set('Asia/Makassar');

// Query Grafik Kehadiran (Tetap)
$query_grafik_db = mysqli_query($koneksi, "SELECT tanggal, SUM(jumlah_hadir) as total FROM laporan GROUP BY tanggal ORDER BY tanggal DESC LIMIT 7");
$labels_dashboard = []; $data_dashboard = [];
while($row = mysqli_fetch_assoc($query_grafik_db)) {
    $labels_dashboard[] = date('d M', strtotime($row['tanggal']));
    $data_dashboard[] = $row['total'];
}
$labels_dashboard = array_reverse($labels_dashboard);
$data_dashboard = array_reverse($data_dashboard);

// Hero Images (Tetap)
$query_hero_galeri = mysqli_query($koneksi, "SELECT sampul FROM galeri ORDER BY tgl_upload DESC LIMIT 5");
$hero_images = [];
while($img = mysqli_fetch_assoc($query_hero_galeri)) { $hero_images[] = 'uploads/' . $img['sampul']; }
if(empty($hero_images)) { $hero_images[] = 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?w=1920'; }

$ayat_list = [
    ["teks" => "Janganlah seorangpun menganggap engkau rendah karena engkau muda. Jadilah teladan bagi orang-orang percaya.", "ref" => "1 Timotius 4:12"],
    ["teks" => "Segala perkara dapat kutanggung di dalam Dia yang memberi kekuatan kepadaku.", "ref" => "Filipi 4:13"]
];
$ayat_hari_ini = $ayat_list[(int)date('z') % count($ayat_list)];

// --- LOGIKA ULANG TAHUN SESUAI TABEL ANGGOTA ---
$hari_ini = date('m-d');
$yang_ultah = [];
$query_ultah = mysqli_query($koneksi, "SELECT nama_lengkap, kolom, 
    (YEAR(CURDATE()) - YEAR(tanggal_lahir)) AS umur 
    FROM anggota 
    WHERE DATE_FORMAT(tanggal_lahir, '%m-%d') = '$hari_ini'");

if ($query_ultah && mysqli_num_rows($query_ultah) > 0) {
    while($u = mysqli_fetch_assoc($query_ultah)) { 
        $yang_ultah[] = $u; 
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - <?= $nama_organisasi ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        :root { --primary: #6f42c1; --deep: #4b2270; --gold: #FFD700; --bg: #f4f7fe; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--bg); color: #2d3436; }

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

        .hero-section { position: relative; height: 90vh; min-height: 650px; color: white; text-align: center; border-radius: 0 0 80px 80px; overflow: hidden; }
        .hero-slideshow, .hero-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; }
        .slide { position: absolute; width: 100%; height: 100%; background-size: cover; background-position: center; opacity: 0; transition: 1.5s ease-in-out; }
        .slide.active { opacity: 1; transform: scale(1.05); }
        .hero-overlay { background: linear-gradient(135deg, rgba(15,12,41,0.7), rgba(111,66,193,0.5)); z-index: 2; }
        .hero-content { position: relative; z-index: 3; top: 40%; transform: translateY(-50%); }
        .hero-title { font-size: clamp(3.5rem, 12vw, 6rem); font-weight: 800; letter-spacing: -3px; text-shadow: 0 10px 30px rgba(0,0,0,0.3); }

        .main-wrapper { margin-top: -100px; position: relative; z-index: 10; }
        section { padding: 45px 0; }

        .glass-verse { background: linear-gradient(135deg, var(--primary), var(--deep)); color: white; padding: 35px 40px; border-radius: 40px; box-shadow: 0 20px 45px rgba(111,66,193,0.3); margin-bottom: 30px; }
        .verse-label { font-weight: 800; text-transform: uppercase; letter-spacing: 2px; font-size: 0.85rem; margin-bottom: 15px; display: block; opacity: 0.9; }
        .verse-text { font-size: 1.5rem; font-weight: 700; line-height: 1.4; margin-bottom: 12px; }

        .agenda-card { background: #fff; border-radius: 25px; padding: 20px; margin-bottom: 15px; border-left: 6px solid var(--primary); transition: 0.3s; display: flex; align-items: center; box-shadow: 0 5px 15px rgba(0,0,0,0.02); }
        .agenda-card:hover { transform: translateX(10px); background: #fdfbff; }

        /* Desain Ulang Tahun yang Lucu & Ceria */
.bday-wrapper {
    padding: 10px 0 30px;
}

.bday-card-cute {
    background: #ffffff;
    border-radius: 35px;
    padding: 25px 35px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 15px 35px rgba(255, 182, 193, 0.2); /* Bayangan soft pink */
    position: relative;
    border: 3px solid #f8f0ff;
    background-image: radial-gradient(#6f42c1 0.5px, transparent 0.5px); /* Pola titik halus */
    background-size: 20px 20px;
}

.bday-info-left {
    display: flex;
    align-items: center;
    gap: 20px;
    position: relative;
    z-index: 2;
}

.bday-avatar-cute {
    font-size: 2.5rem;
    background: linear-gradient(135deg, #fff5f7, #f0e6ff);
    width: 70px;
    height: 70px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 25px;
    box-shadow: inset 0 0 10px rgba(111, 66, 193, 0.1);
    transform: rotate(-5deg);
}

.bday-text-main {
    line-height: 1.2;
}

.bday-label-cute {
    font-size: 0.8rem;
    font-weight: 800;
    color: #ff6b81; /* Warna pink ceria */
    text-transform: uppercase;
    letter-spacing: 2px;
    display: flex;
    align-items: center;
    gap: 5px;
}

.bday-name-bold {
    font-size: 1.8rem;
    font-weight: 800;
    color: var(--deep);
    margin: 5px 0;
    text-shadow: 2px 2px 0px #f0e6ff;
}

.bday-meta-badge {
    font-size: 0.85rem;
    font-weight: 700;
    color: #6f42c1;
    background: #f1ebff;
    padding: 4px 15px;
    border-radius: 50px;
    display: inline-block;
}

.bday-decoration {
    position: absolute;
    right: 30px;
    font-size: 3rem;
    opacity: 0.3;
    pointer-events: none;
}

@media (max-width: 768px) {
    .bday-card-cute { flex-direction: column; text-align: center; gap: 15px; }
    .bday-decoration { display: none; }
}

        .team-card-popup { background: white; border-radius: 35px; padding: 40px 25px 25px; text-align: center; transition: 0.4s; margin-top: 70px; position: relative; box-shadow: 0 15px 35px rgba(0,0,0,0.05); }
        .pop-img-wrapper { width: 160px; height: 160px; margin: -110px auto 20px; position: relative; z-index: 5; }
        .pop-img { width: 100%; height: 100%; object-fit: cover; border-radius: 40px; border: 3px solid white; box-shadow: 0 15px 35px rgba(0,0,0,0.15); transition: 0.4s; }
        .team-card-popup:hover .pop-img { transform: scale(1.08); border-color: var(--gold); }
        .social-links { display: flex; justify-content: center; gap: 15px; margin-top: 15px; }
        .social-links a { color: var(--primary); font-size: 1.25rem; transition: 0.3s; }
        .social-links a:hover { color: var(--gold); transform: scale(1.2); }

        .img-gallery { height: 280px; object-fit: cover; border-radius: 25px 25px 0 0; }
        .gallery-card { background: white; border-radius: 30px; overflow: hidden; box-shadow: 0 15px 40px rgba(0,0,0,0.06); transition: 0.3s; border: none; }
        footer { background: #0f0c29; color: white; padding: 60px 0 30px; border-radius: 60px 60px 0 0; margin-top: 50px; }
        .section-title { font-weight: 800; font-size: 2.2rem; color: var(--deep); margin-bottom: 35px; text-align: center; }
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

    <header class="hero-section">
        <div class="hero-slideshow">
            <?php foreach($hero_images as $index => $img_url): ?>
                <div class="slide <?= $index === 0 ? 'active' : '' ?>" style="background-image: url('<?= $img_url ?>');"></div>
            <?php endforeach; ?>
        </div>
        <div class="hero-overlay"></div>
        <div class="container hero-content" data-aos="zoom-out">
            <h1 class="hero-title">GODSPEED!</h1>
            <p class="opacity-75 lead fw-bold">Remaja GMIM Pinaesaan • Griya Paniki Indah</p>
        </div>
    </header>

    <div class="container main-wrapper">
        <div class="row justify-content-center">
            <div class="col-lg-11" data-aos="zoom-in">
                <div class="glass-verse text-center">
                    <span class="verse-label">Ayat Hari Ini</span>
                    <div class="verse-text">"<?= $ayat_hari_ini['teks'] ?>"</div>
                    <small class="fw-bold opacity-75">— <?= $ayat_hari_ini['ref'] ?></small>
                </div>
            </div>
        </div>

        <section>
            <div class="row g-4">
                <div class="col-lg-5" data-aos="fade-right">
                    <div class="bg-white p-4 rounded-4 shadow-sm h-100" style="border-radius: 35px !important;">
                        <h2 class="fw-800 mb-4" style="font-size: 1.5rem;">Agenda Terdekat</h2>
                        <?php
                        $query_jadwal = mysqli_query($koneksi, "SELECT * FROM jadwal WHERE tanggal >= CURDATE() ORDER BY tanggal ASC LIMIT 3");
                        while($j = mysqli_fetch_assoc($query_jadwal)) { ?>
                            <div class="agenda-card">
                                <div class="text-center me-3 px-3 border-end">
                                    <div class="fw-800 text-primary" style="font-size: 1.4rem;"><?= date('d', strtotime($j['tanggal'])) ?></div>
                                    <small class="fw-bold text-muted"><?= strtoupper(date('M', strtotime($j['tanggal']))) ?></small>
                                </div>
                                <div class="overflow-hidden">
                                    <div class="fw-bold text-truncate"><?= htmlspecialchars($j['nama_kegiatan']) ?></div>
                                    <div class="text-muted small"><i class="bi bi-geo-alt-fill text-danger"></i> <?= htmlspecialchars($j['lokasi']) ?></div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
                <div class="col-lg-7" data-aos="fade-left">
                    <div class="bg-white p-4 rounded-4 shadow-sm h-100" style="border-radius: 35px !important;">
                        <h2 class="fw-800 mb-4" style="font-size: 1.5rem;">Spirit Attendance</h2>
                        <div style="height: 250px;"><canvas id="attendanceChart"></canvas></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="bday-wrapper" data-aos="fade-down">
            <div class="container">
                <?php if(!empty($yang_ultah)): ?>
                    <?php foreach($yang_ultah as $person): ?>
                    <div class="bday-card-cute">
                        <div class="bday-info-left">
                            <div class="bday-avatar-cute">🎁</div> <div class="bday-text-main">
                                <span class="bday-label-cute">✨ Happy Birthday! ✨</span>
                                <h2 class="bday-name-bold"><?= htmlspecialchars($person['nama_lengkap']) ?></h2>
                                <div class="bday-meta-badge">
                                    Kolom <?= htmlspecialchars($person['kolom']) ?> • <?= $person['umur'] ?> Tahun
                                </div>
                            </div>
                        </div>
                        <div class="bday-decoration">🎈</div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="bday-card-cute" style="border-color: #eee; box-shadow: none; background-image: none;">
                        <div class="bday-info-left">
                            <div class="bday-avatar-cute" style="background: #f9f9f9;">☁️</div> <div class="bday-text-main">
                                <span class="bday-label-cute" style="color: #b2bec3;">Info Hari Ini</span>
                                <h2 class="bday-name-bold" style="font-size: 1.4rem; color: #b2bec3; text-shadow: none;">Belum ada yang ulang tahun hari ini</h2>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <section data-aos="fade-up">
            <h2 class="section-title">Struktur Pelayanan</h2>
            <div class="row g-4 justify-content-center">
                <div class="col-md-6 col-lg-3">
                    <div class="team-card-popup shadow-sm">
                        <div class="pop-img-wrapper">
                            <img src="assets/pnt_hizkia.jpg" class="pop-img" onerror="this.src='https://ui-avatars.com/api/?name=Hizkia+Lumintang&background=6f42c1&color=fff'">
                        </div>
                        <span class="badge rounded-pill bg-light text-primary px-3 mb-2 fw-bold" style="font-size: 10px;">KETUA</span>
                        <h5 class="fw-800 m-0">Pnt. Hizkia Lumintang</h5>
                        <div class="social-links">
                            <a href="https://instagram.com/hizkialumintang" target="_blank"><i class="bi bi-instagram"></i></a>
                            <a href="https://wa.me/6281244110770" target="_blank"><i class="bi bi-whatsapp"></i></a>
                            <a href="https://instagram.com/hizkialumintang" target="_blank"><i class="bi bi-facebook"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="team-card-popup shadow-sm">
                        <div class="pop-img-wrapper">
                            <img src="assets/wakil.jpg" class="pop-img" onerror="this.src='https://ui-avatars.com/api/?name=Wakil+Ketua&background=6f42c1&color=fff'">
                        </div>
                        <span class="badge rounded-pill bg-light text-primary px-3 mb-2 fw-bold" style="font-size: 10px;">WAKIL KETUA</span>
                        <h5 class="fw-800 m-0">Nama Wakil Ketua</h5>
                        <div class="social-links">
                            <a href="#"><i class="bi bi-instagram"></i></a>
                            <a href="#"><i class="bi bi-whatsapp"></i></a>
                            <a href="https://instagram.com/hizkialumintang" target="_blank"><i class="bi bi-facebook"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="team-card-popup shadow-sm">
                        <div class="pop-img-wrapper">
                            <img src="assets/sekretaris.jpg" class="pop-img" onerror="this.src='https://ui-avatars.com/api/?name=Sekretaris&background=6f42c1&color=fff'">
                        </div>
                        <span class="badge rounded-pill bg-light text-primary px-3 mb-2 fw-bold" style="font-size: 10px;">SEKRETARIS</span>
                        <h5 class="fw-800 m-0">Nama Sekretaris</h5>
                        <div class="social-links">
                            <a href="#"><i class="bi bi-instagram"></i></a>
                            <a href="#"><i class="bi bi-whatsapp"></i></a>
                            <a href="https://instagram.com/hizkialumintang" target="_blank"><i class="bi bi-facebook"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="team-card-popup shadow-sm">
                        <div class="pop-img-wrapper">
                            <img src="assets/bendahara.jpg" class="pop-img" onerror="this.src='https://ui-avatars.com/api/?name=Bendahara&background=6f42c1&color=fff'">
                        </div>
                        <span class="badge rounded-pill bg-light text-primary px-3 mb-2 fw-bold" style="font-size: 10px;">BENDAHARA</span>
                        <h5 class="fw-800 m-0">Nama Bendahara</h5>
                        <div class="social-links">
                            <a href="#"><i class="bi bi-instagram"></i></a>
                            <a href="#"><i class="bi bi-whatsapp"></i></a>
                            <a href="https://instagram.com/hizkialumintang" target="_blank"><i class="bi bi-facebook"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-5">
                <a href="struktur.php" class="btn btn-view-more shadow-sm" style="background: linear-gradient(135deg, var(--primary), var(--deep)); color: white !important; border-radius: 50px; padding: 16px 45px; font-weight: 800; border: none;">
                    Lihat Seluruh Struktur <i class="bi bi-arrow-right-circle-fill ms-2"></i>
                </a>
            </div>
        </section>

        <section>
            <h2 class="section-title">Momen Pelayanan</h2>
            <div class="row g-4">
                <?php
                $query_galeri = mysqli_query($koneksi, "SELECT * FROM galeri ORDER BY id_galeri DESC LIMIT 3");
                while($g = mysqli_fetch_assoc($query_galeri)) { ?>
                    <div class="col-md-4" data-aos="zoom-in">
                        <div class="gallery-card">
                            <img src="uploads/<?= $g['sampul'] ?>" class="img-gallery w-100" onerror="this.src='https://via.placeholder.com/600x400'">
                            <div class="p-4 text-center">
                                <h6 class="fw-bold mb-0"><?= htmlspecialchars($g['judul']) ?></h6>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </section>
    </div>

    <footer>
        <div class="container text-center">
            <h4 class="fw-800 mb-3"><?= $nama_organisasi ?></h4>
            <div class="d-flex justify-content-center gap-3 mb-4">
                <a href="#" class="text-white fs-4"><i class="bi bi-instagram"></i></a>
                <a href="#" class="text-white fs-4"><i class="bi bi-tiktok"></i></a>
                <a href="#" class="text-white fs-4"><i class="bi bi-facebook"></i></a>
            </div>
            <p class="small text-white-50 mb-0">© 2026 Developed by Yeshinta Priscilla Rangian</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });
        const slides = document.querySelectorAll('.slide');
        let cur = 0;
        setInterval(() => {
            slides[cur].classList.remove('active');
            cur = (cur + 1) % slides.length;
            slides[cur].classList.add('active');
        }, 5000);

        new Chart(document.getElementById('attendanceChart'), {
            type: 'line',
            data: {
                labels: <?= json_encode($labels_dashboard); ?>,
                datasets: [{
                    data: <?= json_encode($data_dashboard); ?>,
                    borderColor: '#6f42c1',
                    backgroundColor: 'rgba(111, 66, 193, 0.1)',
                    fill: true, tension: 0.4, borderWidth: 4, pointRadius: 5, pointBackgroundColor: '#FFD700'
                }]
            },
            options: { 
                responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true }, x: { grid: { display: false } } }
            }
        });
    </script>
</body>
</html>