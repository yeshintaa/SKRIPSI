<?php
include 'koneksi.php';
$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM anggota WHERE id_anggota = '$id'");
$d = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Anggota - TOP ADMIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container bg-white p-4 rounded shadow" style="max-width: 600px;">
        <h4 class="fw-bold mb-4">Edit Data Anggota</h4>
        <form action="proses_edit_anggota.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id_anggota" value="<?= $d['id_anggota'] ?>">
            
            <div class="mb-3">
                <label class="form-label small fw-bold">NAMA LENGKAP</label>
                <input type="text" name="nama_lengkap" class="form-control" value="<?= $d['nama_lengkap'] ?>" required>
            </div>
            
            <div class="row">
                <div class="col-6 mb-3">
                    <label class="form-label small fw-bold">JABATAN</label>
                    <select name="jabatan" class="form-select">
                        <option value="Remaja" <?= ($d['jabatan'] == 'Remaja') ? 'selected' : '' ?>>Remaja</option>
                        <option value="Koordinator UPK" <?= ($d['jabatan'] == 'Koordinator UPK') ? 'selected' : '' ?>>Koordinator UPK</option>
                        <option value="Sekretaris UPK" <?= ($d['jabatan'] == 'Sekretaris UPK') ? 'selected' : '' ?>>Sekretaris UPK</option>
                        <option value="Bendahara UPK" <?= ($d['jabatan'] == 'Bendahara UPK') ? 'selected' : '' ?>>Bendahara UPK</option>
                        <option value="Pembina Remaja" <?= ($d['jabatan'] == 'Pembina Remaja') ? 'selected' : '' ?>>Pembina Remaja</option>
                    </select>
                </div>
                <div class="col-6 mb-3">
                    <label class="form-label small fw-bold">KOLOM</label>
                    <input type="number" name="kolom" class="form-control" value="<?= $d['kolom'] ?>">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold">GANTI FOTO (Kosongkan jika tidak diganti)</label>
                <input type="file" name="foto" class="form-control">
                <small class="text-muted">Foto saat ini: <?= $d['foto_profil'] ?></small>
            </div>

            <div class="d-flex gap-2">
                <a href="data_anggota.php" class="btn btn-light w-100">Batal</a>
                <button type="submit" class="btn btn-primary w-100">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</body>
</html>