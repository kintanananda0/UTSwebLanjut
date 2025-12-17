<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['siswa_id'])) {
    header("Location: login.php?tab=user");
    exit;
}

$siswa_id = $_SESSION['siswa_id'];

// Ambil data siswa lengkap
$sql = "SELECT 
            s.*,
            o.nama_ayah, o.pekerjaan_ayah, o.nama_ibu, o.pekerjaan_ibu, o.no_hp_ortu,
            b.akte_kelahiran, b.kk, b.ijazah, b.pas_foto,
            d.jalur_pendaftaran, d.tanggal_daftar, d.status
        FROM tabel_siswa s
        LEFT JOIN tabel_ortu o ON o.siswa_id = s.siswa_id
        LEFT JOIN tabel_berkas b ON b.siswa_id = s.siswa_id
        LEFT JOIN tabel_daftar d ON d.siswa_id = s.siswa_id
        WHERE s.siswa_id = $siswa_id
        LIMIT 1";

$q = mysqli_query($koneksi, $sql);
$data = mysqli_fetch_assoc($q);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Dashboard Calon Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary mb-3">
    <div class="container">
        <span class="navbar-brand">Dashboard Calon Siswa</span>
        <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
</nav>

<div class="container">

    <div class="card shadow-sm mb-3">
        <div class="card-header bg-white">
            <h5 class="mb-0">Data Diri</h5>
        </div>
        <div class="card-body">
            <p><b>NISN:</b> <?= $data['nisn'] ?></p>
            <p><b>Nama:</b> <?= $data['nama_lengkap'] ?></p>
            <p><b>Jenis Kelamin:</b> <?= $data['jenis_kelamin'] ?></p>
            <p><b>Tanggal Lahir:</b> <?= $data['tgl_lahir'] ?></p>
            <p><b>Alamat:</b> <?= $data['alamat'] ?></p>
            <p><b>No HP:</b> <?= $data['no_hp'] ?></p>
        </div>
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-header bg-white">
            <h5 class="mb-0">Data Orang Tua</h5>
        </div>
        <div class="card-body">
            <p><b>Nama Ayah:</b> <?= $data['nama_ayah'] ?></p>
            <p><b>Pekerjaan Ayah:</b> <?= $data['pekerjaan_ayah'] ?></p>
            <p><b>Nama Ibu:</b> <?= $data['nama_ibu'] ?></p>
            <p><b>Pekerjaan Ibu:</b> <?= $data['pekerjaan_ibu'] ?></p>
            <p><b>No HP Ortu:</b> <?= $data['no_hp_ortu'] ?></p>
        </div>
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-header bg-white">
            <h5 class="mb-0">Berkas Upload</h5>
        </div>
        <div class="card-body">
            <p><b>Akte Kelahiran:</b> <?= $data['akte_kelahiran'] ? "<a href='../uploads/{$data['akte_kelahiran']}' target='_blank'>Lihat</a>" : "Belum upload"; ?></p>
            <p><b>Kartu Keluarga:</b> <?= $data['kk'] ? "<a href='../uploads/{$data['kk']}' target='_blank'>Lihat</a>" : "Belum upload"; ?></p>
            <p><b>Ijazah:</b> <?= $data['ijazah'] ? "<a href='../uploads/{$data['ijazah']}' target='_blank'>Lihat</a>" : "Belum upload"; ?></p>
            <p><b>Pas Foto:</b> <?= $data['pas_foto'] ? "<a href='../uploads/{$data['pas_foto']}' target='_blank'>Lihat</a>" : "Belum upload"; ?></p>
        </div>
    </div>

    <div class="card shadow-sm mb-5">
        <div class="card-header bg-white">
            <h5 class="mb-0">Status Pendaftaran</h5>
        </div>
        <div class="card-body">
            <p><b>Jalur:</b> <?= $data['jalur_pendaftaran'] ?></p>
            <p><b>Tanggal Daftar:</b> <?= $data['tanggal_daftar'] ?></p>
            <p><b>Status:</b> 
                <?php
                $color = "secondary";
                if ($data['status'] == "Menunggu") $color = "warning";
                if ($data['status'] == "Diterima") $color = "success";
                if ($data['status'] == "Ditolak")  $color = "danger";
                ?>
                <span class="badge bg-<?= $color ?>"><?= $data['status'] ?></span>
            </p>
        </div>
    </div>

</div>

</body>
</html>
