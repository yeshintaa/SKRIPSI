<?php
include 'koneksi.php';

// Memberitahu browser format file
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Data_Pembina_dan_Remaja_TOP.xls");

// Ambil data dengan urutan Kolom Terkecil ke Terbesar
$query = mysqli_query($koneksi, "SELECT * FROM anggota ORDER BY kolom ASC, nama_lengkap ASC");
?>

<table border="1">
    <tr>
        <th colspan="8" style="background-color: #6f42c1; color: white; height: 30px;">
            DATA ANGGOTA TEENS OF PINAESAAN (TERURUT PER KOLOM)
        </th>
    </tr>
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th>No</th>
            <th>Kolom</th>
            <th>Nama Lengkap</th>
            <th>Jabatan</th>
            <th>Tempat Lahir</th>
            <th>Tanggal Lahir</th>
            <th>WhatsApp</th>
            <th>Alamat</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $no = 1;
        while($row = mysqli_fetch_assoc($query)){
        ?>
        <tr>
            <td align="center"><?php echo $no++; ?></td>
            <td align="center">Kolom <?php echo $row['kolom']; ?></td>
            <td><?php echo $row['nama_lengkap']; ?></td>
            <td><?php echo $row['jabatan']; ?></td>
            <td><?php echo $row['tempat_lahir']; ?></td>
            <td><?php echo date('d-m-Y', strtotime($row['tanggal_lahir'])); ?></td>
            <td><?php echo $row['nomor_wa']; ?></td>
            <td><?php echo $row['alamat_rumah']; ?></td>
        </tr>
        <?php } ?>
    </tbody>
</table>