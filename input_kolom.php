<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Per Kolom - TOP ADMIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        :root {
            --primary-purple: #6f42c1;
            --dark-purple: #4b2270;
            --soft-purple: #f3effb;
            --sidebar-width: 260px;
            --accent-gold: #FFD700;
        }

        body { font-family: 'Poppins', sans-serif; background-color: #f4f7fe; margin: 0; }
        .sidebar {
            width: var(--sidebar-width); height: 100vh; position: fixed;
            background: linear-gradient(180deg, var(--dark-purple) 0%, var(--primary-purple) 100%);
            padding: 30px 20px; z-index: 1000; color: white;
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
        }
        .main-content { margin-left: var(--sidebar-width); padding: 30px; }
        
        .user-nav { display: flex; align-items: center; gap: 15px; }
        .user-info p { margin: 0; font-size: 0.85rem; font-weight: 600; color: #000; }
        .user-info span { font-size: 0.7rem; color: #636e72; display: block; }
        
        .nav-link-admin {
            display: flex; align-items: center; padding: 14px 18px; color: rgba(255,255,255,0.7);
            text-decoration: none; border-radius: 15px; margin-bottom: 8px; transition: 0.3s;
        }
        .nav-link-admin:hover, .nav-link-admin.active { background: rgba(255,255,255,0.15); color: white; }
        .nav-link-admin i { font-size: 1.3rem; margin-right: 15px; }

        .data-card { background: white; border-radius: 20px; padding: 25px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); border: none; }
        
        /* Select Styling */
        .form-select-lg { border-radius: 15px; border: 2px solid var(--soft-purple); font-weight: 600; color: var(--dark-purple); }
        .form-select-lg:focus { border-color: var(--primary-purple); box-shadow: none; }

        /* Table Styling */
        .table thead th { background-color: #f8f9fa; color: var(--dark-purple); border: none; padding: 15px; }
        .table tbody td { padding: 15px; vertical-align: middle; border-bottom: 1px solid #f1f1f1; }

        /* Checkbox Custom */
        .check-hadir { width: 1.8em; height: 1.8em; cursor: pointer; }
        .check-hadir:checked { background-color: var(--primary-purple); border-color: var(--primary-purple); }

        /* Summary Sticky Box */
        .summary-sticky-purple {
            background: var(--dark-purple);
            color: white;
            border-radius: 20px;
            padding: 20px 30px;
            position: sticky;
            bottom: 20px;
            z-index: 100;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 30px;
        }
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
            <a href="atur_jadwal.php" class="nav-link-admin"><i class="bi bi-calendar2-week-fill"></i> Atur Jadwal</a>
            <a href="atur_materi.php" class="nav-link-admin"><i class="bi bi-folder-fill"></i> Materi File</a>
            <a href="atur_galeri.php" class="nav-link-admin"><i class="bi bi-images"></i> Galeri</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="mb-4">
            <a href="pelaporan_kehadiran.php" class="text-decoration-none small fw-bold text-primary"><i class="bi bi-arrow-left"></i> Kembali</a>
            <div class="d-flex justify-content-between align-items-center mt-2">
                <h4 class="fw-bold m-0 text-dark">Mode Ibadah Per Kolom</h4>
                <div class="text-end">
                    <span class="badge bg-white text-dark border p-2 px-3 rounded-pill fw-bold">
                        <i class="bi bi-calendar3 me-2 text-primary"></i><?php echo date('d F Y'); ?>
                    </span>
                </div>
            </div>
        </div>

        <div class="data-card mb-4">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <label class="form-label small fw-bold text-muted">PILIH NOMOR KOLOM</label>
                    <select class="form-select form-select-lg" id="selectKolom" onchange="muatDaftarNama(this.value)">
                        <option value="" selected disabled>-- Pilih Kolom --</option>
                        <?php for($i=1; $i<=43; $i++) echo "<option value='$i'>Kolom $i</option>"; ?>
                    </select>
                </div>
                <div class="col-md-6 mt-3 mt-md-0">
                    <div class="p-3 border-start border-4 border-primary bg-light rounded-3">
                        <p class="small m-0 text-muted">Lakukan absensi dengan mencentang nama remaja dan pembina yang hadir pada ibadah kolom hari ini.</p>
                    </div>
                </div>
            </div>
        </div>

        <div id="areaDaftarNama" style="display: none;">
            <div class="data-card px-0 py-0 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover m-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Nama Lengkap</th>
                                <th>Jabatan</th>
                                <th width="100" class="text-center">Hadir</th>
                            </tr>
                        </thead>
                        <tbody id="tabelBody">
                            </tbody>
                    </table>
                </div>
            </div>

            <div class="summary-sticky-purple">
                <div class="d-flex gap-5 align-items-center">
                    <div>
                        <p class="m-0 small opacity-75 fw-semibold">REMAJA:</p>
                        <h3 class="fw-bold m-0" id="countRemaja">0</h3>
                    </div>
                    <div class="border-start border-white border-opacity-25 ps-4">
                        <p class="m-0 small opacity-75 fw-semibold">PEMBINA:</p>
                        <h3 class="fw-bold m-0" id="countPembina">0</h3>
                    </div>
                </div>
                
                <div class="text-end d-flex align-items-center gap-4">
                    <div class="me-2 text-center">
                        <p class="m-0 small opacity-75 fw-semibold text-uppercase">Grand Total:</p>
                        <h2 class="fw-extrabold m-0" style="color: var(--accent-gold);" id="countGrandTotal">0</h2>
                    </div>
                    <button class="btn btn-light rounded-pill px-5 fw-bold shadow-sm py-2" onclick="simpanAbsensi()">
                        Simpan Absensi
                    </button>
                </div>
            </div>
        </div>

        <div id="placeholderInput" class="text-center py-5">
            <i class="bi bi-people text-muted display-1 opacity-25"></i>
            <h5 class="text-muted mt-3">Silakan pilih kolom terlebih dahulu</h5>
        </div>
    </div>

    <script>
        // Simulasi Muat Data (Nantinya diganti dengan AJAX ke Database)
        function muatDaftarNama(kolom) {
            document.getElementById('placeholderInput').style.display = 'none';
            document.getElementById('areaDaftarNama').style.display = 'block';
            
            const tbody = document.getElementById('tabelBody');
            
            // Contoh data dummy berdasarkan kolom yang dipilih
            tbody.innerHTML = `
                <tr>
                    <td class="ps-4 fw-semibold text-dark">Ka Ronald Sumual</td>
                    <td class="text-dark small">Pembina</td>
                    <td class="text-center">
                        <input type="checkbox" class="form-check-input check-hadir" data-type="pembina" onchange="hitungKehadiran()">
                    </td>
                </tr>
                <tr>
                    <td class="ps-4 fw-semibold text-dark">Tesya Rangian</td>
                    <td class="text-dark small">Remaja</td>
                    <td class="text-center">
                        <input type="checkbox" class="form-check-input check-hadir" data-type="remaja" onchange="hitungKehadiran()">
                    </td>
                </tr>
                <tr>
                    <td class="ps-4 fw-semibold text-dark">Hizkia Christian</td>
                    <td class="text-dark small">Remaja</td>
                    <td class="text-center">
                        <input type="checkbox" class="form-check-input check-hadir" data-type="remaja" onchange="hitungKehadiran()">
                    </td>
                </tr>
            `;
            
            // Reset counter
            hitungKehadiran();
        }

        function hitungKehadiran() {
            const jmlRemaja = document.querySelectorAll('.check-hadir[data-type="remaja"]:checked').length;
            const jmlPembina = document.querySelectorAll('.check-hadir[data-type="pembina"]:checked').length;
            
            document.getElementById('countRemaja').innerText = jmlRemaja;
            document.getElementById('countPembina').innerText = jmlPembina;
            document.getElementById('countGrandTotal').innerText = jmlRemaja + jmlPembina;
        }

        function simpanAbsensi() {
            const total = document.getElementById('countGrandTotal').innerText;
            if(total == 0) {
                Swal.fire('Data Kosong', 'Harap centang minimal satu orang yang hadir.', 'warning');
                return;
            }

            Swal.fire({
                title: 'Simpan Absensi?',
                text: "Total yang hadir: " + total + " orang",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#6f42c1',
                confirmButtonText: 'Ya, Simpan'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire('Berhasil!', 'Data absensi kolom telah disimpan.', 'success')
                    .then(() => { window.location.href = "pelaporan_kehadiran.php"; });
                }
            });
        }

        function konfirmasiLogout() {
            Swal.fire({
                title: 'Konfirmasi Logout',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#6f42c1',
                confirmButtonText: 'Ya, Logout'
            }).then((result) => { if (result.isConfirmed) { window.location.href = "index.php"; } })
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>