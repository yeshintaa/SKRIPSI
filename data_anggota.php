<?php
session_start();
include 'koneksi.php';

// Set zona waktu WITA agar hari sinkron[cite: 2]
date_default_timezone_set('Asia/Makassar');

// Proteksi Halaman[cite: 7, 11]
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: index.php");
    exit;
}

// Ambil Nama User asli untuk Header[cite: 3, 7]
$uid_login = $_SESSION['username'];
$u_data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nama_user FROM users WHERE username = '$uid_login'"));
$display_name = $u_data['nama_user'] ?? $uid_login;

// Ambil data dari database
$query = mysqli_query($koneksi, "SELECT * FROM anggota ORDER BY kolom ASC, nama_lengkap ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Anggota - TOP ADMIN</title>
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

        body { font-family: 'Poppins', sans-serif; background-color: var(--soft-bg); margin: 0; color: #2d3436; }

        .sidebar {
            width: var(--sidebar-width); height: 100vh; position: fixed;
            background: linear-gradient(180deg, var(--dark-purple) 0%, var(--primary-purple) 100%);
            padding: 30px 20px; z-index: 1000; color: white;
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
        }

        .main-content { margin-left: var(--sidebar-width); min-height: 100vh; padding: 0; }

        .top-header {
            background: white; padding: 15px 40px; display: flex;
            justify-content: space-between; align-items: center;
            position: sticky; top: 0; z-index: 999; box-shadow: 0 2px 15px rgba(0,0,0,0.03);
        }

        .user-nav { display: flex; align-items: center; gap: 12px; }
        .avatar-icon-wrapper { 
            width: 40px; height: 45px; border-radius: 12px; background: var(--soft-bg); 
            color: var(--primary-purple); display: flex; align-items: center; 
            justify-content: center; font-size: 1.2rem; 
        }

        .btn-logout-icon {
            width: 45px; height: 45px; border-radius: 14px; background-color: #fff8f8;
            color: #ff7675; border: none; display: flex; align-items: center; 
            justify-content: center; transition: 0.3s;
        }
        .btn-logout-icon:hover { background: #ff7675; color: white; }

        .nav-link-admin {
            display: flex; align-items: center; padding: 14px 18px; color: rgba(255,255,255,0.7);
            text-decoration: none; border-radius: 15px; margin-bottom: 5px; transition: 0.3s;
        }
        .nav-link-admin:hover, .nav-link-admin.active { background: rgba(255,255,255,0.15); color: white; }
        .nav-link-admin i { font-size: 1.2rem; margin-right: 12px; }
        .sidebar-divider { border-top: 1px solid rgba(255,255,255,0.1); margin: 15px 0; }

        .content-body { padding: 40px; }
        .data-card { background: white; border-radius: 25px; padding: 30px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.02); }
        .column-divider { background-color: var(--soft-purple) !important; color: var(--dark-purple) !important; font-weight: 700; text-align: center; }
        .img-profile { width: 50px; height: 50px; object-fit: cover; border-radius: 12px; border: 2px solid white; }
        
        .badge-pembina { background-color: #fff3cd; color: #856404; }
        .badge-upk { background-color: #e0cffc; color: #6f42c1; }
        .badge-remaja { background-color: #d1e7ff; color: #084298; }
        .wa-link { color: #25D366; text-decoration: none; font-weight: 600; }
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
            <a href="data_anggota.php" class="nav-link-admin active"><i class="bi bi-people-fill"></i> Database Anggota</a>
            <a href="pelaporan_kehadiran.php" class="nav-link-admin"><i class="bi bi-clipboard-check-fill"></i> Kehadiran</a>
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
            <div class="header-title">
                <h4 class="fw-bold m-0">Database Anggota</h4>
            </div>
            
            <div class="user-nav">
                <p class="small d-none d-md-block m-0 fw-bold"><?= htmlspecialchars($display_name); ?></p> 
                <div class="avatar-icon-wrapper"><i class="bi bi-person-circle"></i></div>
                <button onclick="konfirmasiLogout()" class="btn-logout-icon" title="Logout">
                    <i class="bi bi-box-arrow-right"></i>
                </button>
            </div>
        </header>

        <div class="content-body">
            <div class="data-card">
                <div class="d-md-flex justify-content-between align-items-center mb-4">
                    <div class="input-group w-50">
                        <span class="input-group-text bg-light border-0 rounded-start-pill px-3"><i class="bi bi-search"></i></span>
                        <input type="text" id="searchInput" class="form-control bg-light border-0 rounded-end-pill py-2" onkeyup="searchFunction()" placeholder="Cari nama atau jabatan...">
                    </div>
                    <div class="d-flex gap-2 mt-3 mt-md-0">
                        <a href="export_excel.php" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm"><i class="bi bi-file-earmark-excel me-2"></i>Excel</a>
                        <button class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah"><i class="bi bi-plus-lg me-2"></i>Tambah</button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle" id="memberTable">
                        <thead>
                            <tr>
                                <th>Foto</th>
                                <th>Nama Lengkap</th>
                                <th>JK</th>
                                <th>Jabatan</th>
                                <th>TTL</th>
                                <th>No. WA</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $lastKolom = null;
                            while($row = mysqli_fetch_assoc($query)): 
                                if ($lastKolom !== $row['kolom']): ?>
                                    <tr class="no-filter">
                                        <td colspan="7" class="column-divider py-2 small">KOLOM <?php echo $row['kolom']; ?></td>
                                    </tr>
                                <?php $lastKolom = $row['kolom']; endif; ?>
                            <tr class="member-row">
                                <td>
                                    <div class="position-relative d-inline-block">
                                        <a href="uploads/<?php echo $row['foto_profil']; ?>" download="Foto_<?php echo str_replace(' ', '_', $row['nama_lengkap']); ?>.jpg">
                                            <img src="uploads/<?php echo $row['foto_profil']; ?>" class="img-profile shadow-sm" onerror="this.src='https://via.placeholder.com/100'">
                                            <div class="btn btn-sm btn-primary rounded-circle position-absolute border-white" style="bottom:-5px; right:-5px; padding:2px 5px; font-size:8px;"><i class="bi bi-download"></i></div>
                                        </a>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold name-data"><?php echo $row['nama_lengkap']; ?></div>
                                    <small class="text-muted">ID: TOP-<?php echo str_pad($row['id_anggota'], 3, '0', STR_PAD_LEFT); ?></small>
                                </td>
                                <!-- Kolom Jenis Kelamin[cite: 11] -->
                                <td class="small"><?php echo ($row['jenis_kelamin'] == 'L') ? 'L' : 'P'; ?></td>
                                <td>
                                    <?php $badge = (strpos($row['jabatan'], 'UPK') !== false) ? 'badge-upk' : (($row['jabatan'] == 'Remaja') ? 'badge-remaja' : 'badge-pembina'); ?>
                                    <span class="badge rounded-pill position-data <?php echo $badge; ?>" style="font-size: 0.75rem;"><?php echo $row['jabatan']; ?></span>
                                </td>
                                <td class="small"><?php echo $row['tempat_lahir'] . ", " . date('d-m-Y', strtotime($row['tanggal_lahir'])); ?></td>
                                <td><a href="https://wa.me/<?php echo $row['nomor_wa']; ?>" class="wa-link small" target="_blank"><i class="bi bi-whatsapp me-1"></i><?php echo $row['nomor_wa']; ?></a></td>
                                <td class="text-end">
                                    <div class="btn-group">
                                        <button onclick='editAnggota(<?php echo json_encode($row); ?>)' class="btn btn-sm btn-light text-primary rounded-circle me-1 shadow-sm"><i class="bi bi-pencil-square"></i></button>
                                        <button onclick="hapusData(<?php echo $row['id_anggota']; ?>)" class="btn btn-sm btn-light text-danger rounded-circle shadow-sm"><i class="bi bi-trash"></i></button>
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

    <!-- Modal Tambah Anggota[cite: 11] -->
    <div class="modal fade" id="modalTambah" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow" style="border-radius: 25px;">
                <div class="modal-header border-0 p-4 pb-0"><h5 class="fw-bold m-0">Tambah Anggota</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body p-4">
                    <form action="proses_tambah_anggota.php" method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6 mb-3"><label class="form-label small fw-bold text-dark">NAMA LENGKAP</label><input type="text" name="nama_lengkap" class="form-control rounded-pill px-3" required></div>
                            <div class="col-md-6 mb-3"><label class="form-label small fw-bold text-dark">JENIS KELAMIN</label>
                                <select name="jenis_kelamin" class="form-select rounded-pill px-3" required>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3"><label class="form-label small fw-bold text-dark">JABATAN</label><select name="jabatan" class="form-select rounded-pill px-3"><option value="Remaja">Remaja</option><option value="Koordinator UPK">Koordinator UPK</option><option value="Sekretaris UPK">Sekretaris UPK</option><option value="Bendahara UPK">Bendahara UPK</option><option value="Pembina Remaja">Pembina Remaja</option></select></div>
                            <div class="col-md-6 mb-3"><label class="form-label small fw-bold text-dark">TEMPAT LAHIR</label><input type="text" name="tempat_lahir" class="form-control rounded-pill px-3"></div>
                            <div class="col-md-6 mb-3"><label class="form-label small fw-bold text-dark">TANGGAL LAHIR</label><input type="date" name="tanggal_lahir" class="form-control rounded-pill px-3" required></div>
                            <div class="col-md-6 mb-3"><label class="form-label small fw-bold text-dark">NO WA</label><input type="text" name="nomor_wa" class="form-control rounded-pill px-3"></div>
                            <div class="col-md-6 mb-3"><label class="form-label small fw-bold text-dark">KOLOM</label><select name="kolom" class="form-select rounded-pill px-3"><?php for($i=1;$i<=43;$i++) echo "<option value='$i'>Kolom $i</option>"; ?></select></div>
                            <div class="col-md-12 mb-3"><label class="form-label small fw-bold text-dark">ALAMAT</label><textarea name="alamat_rumah" class="form-control rounded-4" rows="2"></textarea></div>
                            <div class="col-md-12 mb-4"><label class="form-label small fw-bold text-dark">FOTO</label><input type="file" name="foto" class="form-control rounded-pill px-3"></div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-bold">Simpan Anggota</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit Anggota[cite: 11] -->
    <div class="modal fade" id="modalEdit" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow" style="border-radius: 25px;">
                <div class="modal-header border-0 p-4 pb-0"><h5 class="fw-bold m-0 text-primary">Edit Data Anggota</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body p-4">
                    <form action="proses_edit_anggota.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id_anggota" id="edit_id">
                        <div class="row">
                            <div class="col-md-6 mb-3"><label class="form-label small fw-bold text-dark">NAMA LENGKAP</label><input type="text" name="nama_lengkap" id="edit_nama" class="form-control rounded-pill px-3" required></div>
                            <div class="col-md-6 mb-3"><label class="form-label small fw-bold text-dark">JENIS KELAMIN</label>
                                <select name="jenis_kelamin" id="edit_jk" class="form-select rounded-pill px-3" required>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3"><label class="form-label small fw-bold text-dark">JABATAN</label><select name="jabatan" id="edit_jabatan" class="form-select rounded-pill px-3"><option value="Remaja">Remaja</option><option value="Koordinator UPK">Koordinator UPK</option><option value="Sekretaris UPK">Sekretaris UPK</option><option value="Bendahara UPK">Bendahara UPK</option><option value="Pembina Remaja">Pembina Remaja</option></select></div>
                            <div class="col-md-6 mb-3"><label class="form-label small fw-bold text-dark">TEMPAT LAHIR</label><input type="text" name="tempat_lahir" id="edit_tempat" class="form-control rounded-pill px-3"></div>
                            <div class="col-md-6 mb-3"><label class="form-label small fw-bold text-dark">TANGGAL LAHIR</label><input type="date" name="tanggal_lahir" id="edit_tgl" class="form-control rounded-pill px-3"></div>
                            <div class="col-md-6 mb-3"><label class="form-label small fw-bold text-dark">NO WA</label><input type="text" name="nomor_wa" id="edit_wa" class="form-control rounded-pill px-3"></div>
                            <div class="col-md-6 mb-3"><label class="form-label small fw-bold text-dark">KOLOM</label><select name="kolom" id="edit_kolom" class="form-select rounded-pill px-3"><?php for($i=1;$i<=43;$i++) echo "<option value='$i'>Kolom $i</option>"; ?></select></div>
                            <div class="col-md-12 mb-3"><label class="form-label small fw-bold text-dark">ALAMAT</label><textarea name="alamat_rumah" id="edit_alamat" class="form-control rounded-4" rows="2"></textarea></div>
                            <div class="col-md-12 mb-4"><label class="form-label small fw-bold text-dark">GANTI FOTO</label><input type="file" name="foto" class="form-control rounded-pill px-3"></div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-bold">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function editAnggota(data) {
    document.getElementById('edit_id').value = data.id_anggota;
    document.getElementById('edit_nama').value = data.nama_lengkap;
    // Gunakan pengecekan agar tidak error jika data kosong
    document.getElementById('edit_jk').value = data.jenis_kelamin || 'L'; 
    document.getElementById('edit_jabatan').value = data.jabatan;
    document.getElementById('edit_tempat').value = data.tempat_lahir;
    document.getElementById('edit_tgl').value = data.tanggal_lahir;
    document.getElementById('edit_wa').value = data.nomor_wa;
    document.getElementById('edit_kolom').value = data.kolom;
    document.getElementById('edit_alamat').value = data.alamat_rumah;
    new bootstrap.Modal(document.getElementById('modalEdit')).show();
}

        function hapusData(id) {
            Swal.fire({ title: 'Hapus?', text: "Data hilang permanen!", icon: 'warning', showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Ya, Hapus!' })
            .then((res) => { if (res.isConfirmed) window.location.href = 'hapus_anggota.php?id=' + id; });
        }

        function searchFunction() {
            let input = document.getElementById("searchInput").value.toLowerCase();
            let rows = document.querySelectorAll(".member-row");
            let dividers = document.querySelectorAll(".no-filter");
            dividers.forEach(d => d.style.display = input === "" ? "" : "none");
            rows.forEach(r => {
                let name = r.querySelector(".name-data").innerText.toLowerCase();
                let job = r.querySelector(".position-data").innerText.toLowerCase();
                r.style.display = (name.includes(input) || job.includes(input)) ? "" : "none";
            });
        }

        function konfirmasiLogout() {
            Swal.fire({ title: 'Logout?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#6f42c1', confirmButtonText: 'Logout' })
            .then((res) => { if (res.isConfirmed) window.location.href = "logout.php"; });
        }
    </script>
</body>
</html>