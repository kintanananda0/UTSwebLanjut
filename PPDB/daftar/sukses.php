<?php
include '../koneksi.php';

if (!isset($_GET['siswa_id'])) {
    die("Siswa ID tidak ditemukan.");
}

$siswa_id = $_GET['siswa_id'];

$sql = "SELECT 
            s.*,
            o.nama_ayah, o.pekerjaan_ayah, o.nama_ibu, o.pekerjaan_ibu, o.no_hp_ortu,
            d.jalur_pendaftaran, d.status,
            b.akte_kelahiran, b.kk, b.ijazah, b.pas_foto
        FROM tabel_siswa s
        LEFT JOIN tabel_ortu o ON o.siswa_id = s.siswa_id
        LEFT JOIN tabel_daftar d ON d.siswa_id = s.siswa_id
        LEFT JOIN tabel_berkas b ON b.siswa_id = s.siswa_id
        WHERE s.siswa_id = $siswa_id";

$q = mysqli_query($koneksi, $sql);
$data = mysqli_fetch_assoc($q);
?>

<!doctype html>
<html>
<head>
    <title>Pendaftaran Berhasil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-dark bg-dark px-3">
    <a class="navbar-brand text-white">PPDB SMA</a>
    <a href="../index.php" class="btn btn-outline-light btn-sm">Kembali</a>
</nav>

<div class="container mt-4">
    <h2 class="mb-4">Pendaftaran Berhasil</h2>

    <div class="alert alert-success">
        Selamat! Data Anda berhasil disimpan.
    </div>

    <h4 class="mt-4">Detail Data Pendaftaran</h4>

    <table class="table table-bordered mt-3">
        <tr><th>NISN</th><td><?= $data['nisn']; ?></td></tr>
        <tr><th>Nama Lengkap</th><td><?= $data['nama_lengkap']; ?></td></tr>
        <tr><th>Jenis Kelamin</th><td><?= $data['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?></td></tr>
        <tr><th>Tanggal Lahir</th><td><?= $data['tgl_lahir']; ?></td></tr>
        <tr><th>Alamat</th><td><?= $data['alamat']; ?></td></tr>
        <tr><th>No HP</th><td><?= $data['no_hp']; ?></td></tr>

        <tr><th>Nama Ayah</th><td><?= $data['nama_ayah']; ?></td></tr>
        <tr><th>Nama Ibu</th><td><?= $data['nama_ibu']; ?></td></tr>
        <tr><th>No HP Ortu</th><td><?= $data['no_hp_ortu']; ?></td></tr>

        <tr><th>Jalur Pendaftaran</th><td><?= $data['jalur_pendaftaran']; ?></td></tr>
        <tr><th>Status</th><td><?= $data['status']; ?></td></tr>
    </table>

    <a href="../index.php" class="btn btn-primary">Kembali ke Beranda</a>
</div>

</body>
</html>
