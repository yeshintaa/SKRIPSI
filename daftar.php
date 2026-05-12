<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran - TEENS OF PINAESAAN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        :root { 
            --primary: #6f42c1; 
            --deep: #2d1350; 
            --bg: #f8faff; 
        }
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: var(--bg); 
            color: var(--deep);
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

        /* Container Pendaftaran Modern */
        .reg-header {
            background: linear-gradient(135deg, var(--primary), var(--deep));
            padding: 120px 0 100px;
            border-radius: 0 0 60px 60px;
            color: white;
            text-align: center;
        }

        .card-registration {
            background: white;
            border-radius: 40px;
            border: none;
            box-shadow: 0 20px 50px rgba(0,0,0,0.05);
            margin-top: -60px;
            padding: 40px;
        }

        .form-label {
            font-weight: 700;
            font-size: 0.9rem;
            margin-bottom: 10px;
            color: var(--primary);
        }

        .form-control, .form-select {
            border-radius: 15px;
            padding: 12px 20px;
            border: 2px solid #f1f1f1;
            font-weight: 600;
            transition: 0.3s;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: none;
            background-color: #fcfaff;
        }

        .section-divider {
            border-left: 5px solid var(--primary);
            padding-left: 15px;
            margin: 30px 0 20px;
            font-weight: 800;
            color: var(--deep);
        }

        .btn-submit {
            background: linear-gradient(135deg, var(--primary), var(--deep));
            color: white;
            border: none;
            padding: 15px;
            border-radius: 20px;
            font-weight: 800;
            width: 100%;
            margin-top: 20px;
            transition: 0.3s;
            box-shadow: 0 10px 20px rgba(111, 66, 193, 0.3);
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(111, 66, 193, 0.4);
            color: white;
        }

        /* Mobile Responsive */
        @media (max-width: 991px) {
            .navbar-collapse {
                background: white;
                margin-top: 15px;
                padding: 20px;
                border-radius: 25px;
                box-shadow: 0 15px 40px rgba(0,0,0,0.1);
            }
            .btn-login-nav { margin-left: 0; margin-top: 10px; width: 100%; text-align: center; }
            .card-registration { padding: 25px; margin-left: 15px; margin-right: 15px; }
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

    <div class="reg-header">
        <div class="container" data-aos="zoom-out">
            <h1 class="fw-bold display-4">Formulir Pendaftaran</h1>
            <p class="opacity-75 fw-600">Silakan isi data kamu untuk bergabung dalam kegiatan</p>
        </div>
    </div>

    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card card-registration" data-aos="fade-up">
                    <form action="proses_daftar.php" method="POST">
                        
                        <div class="section-divider">DATA PRIBADI</div>
                        
                        <div class="mb-4">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" placeholder="Contoh: Yeshinta Priscilla" required oninput="cariDataAnggota(this.value)">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Nomor WhatsApp</label>
                                <input type="number" name="wa" id="inputWA" class="form-control" placeholder="08xxx" required>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Asal Kolom</label>
                                <select name="kolom" id="inputKolom" class="form-select" required>
                                    <option value="" selected disabled>Pilih Kolom...</option>
                                    <?php for($i=1; $i<=30; $i++) echo "<option value='$i'>Kolom $i</option>"; ?>
                                </select>
                            </div>
                        </div>

                        <div class="section-divider">DETAIL KEGIATAN</div>

                        <div class="mb-4">
                            <label class="form-label">Pilih Kegiatan</label>
                            <select name="id_jadwal" id="selectKegiatan" class="form-select" required onchange="updateLomba()">
                                <option value="" selected disabled>Pilih kegiatan yang ingin diikuti...</option>
                                <?php
                                $q_kegiatan = mysqli_query($koneksi, "SELECT * FROM jadwal WHERE tanggal >= CURDATE()");
                                while($k = mysqli_fetch_assoc($q_kegiatan)){
                                    echo "<option value='".$k['id_jadwal']."' data-lomba='".$k['lomba']."'>".$k['nama_kegiatan']." (".date('d M Y', strtotime($k['tanggal'])).")</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div id="lombaWrapper" style="display:none;">
                            <label class="form-label">Jenis Lomba / Sub-Kegiatan</label>
                            <div id="lombaContainer" class="p-3 rounded-4 bg-light border">
                                </div>
                        </div>

                        <button type="submit" class="btn btn-submit">
                            DAFTAR SEKARANG <i class="bi bi-arrow-right-circle ms-2"></i>
                        </button>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });

        // Fungsi AJAX Cari Data Anggota Otomatis
        function cariDataAnggota(nama) {
            if (nama.length > 3) {
                fetch('get_anggota.php?nama=' + encodeURIComponent(nama))
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'success') {
                            document.getElementById("inputWA").value = data.nomor_wa;
                            document.getElementById("inputKolom").value = data.kolom;
                            
                            const Toast = Swal.mixin({
                                toast: true,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 3000
                            });
                            Toast.fire({
                                icon: 'success',
                                title: 'Data ditemukan & diisi otomatis'
                            });
                        }
                    });
            }
        }

        // Fungsi Update Lomba Dinamis
        function updateLomba() {
            const select = document.getElementById("selectKegiatan");
            const option = select.options[select.selectedIndex];
            const wrapper = document.getElementById("lombaWrapper");
            const container = document.getElementById("lombaContainer");
            const dataLomba = option.getAttribute("data-lomba");

            container.innerHTML = ""; 

            if (dataLomba && dataLomba.trim() !== "") {
                wrapper.style.display = "block";
                const list = dataLomba.split(", ");
                list.forEach(l => {
                    let div = document.createElement("div");
                    div.className = "form-check mb-2";
                    div.innerHTML = `
                        <input class="form-check-input" type="checkbox" name="lomba[]" value="${l}" id="${l}">
                        <label class="form-check-label fw-semibold" style="cursor:pointer;" for="${l}">${l}</label>
                    `;
                    container.appendChild(div);
                });
            } else {
                wrapper.style.display = "none";
            }
        }
    </script>
</body>
</html>