<?php
session_start();
if (!isset($_SESSION['siswa_id'])) {
    header("Location: ../admin/login.php?tab=user");
    exit;
}
include '../koneksi.php';
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Cek Status Pendaftaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../style.css" rel="stylesheet">
</head>

<body>

    <div class="status-container"><!-- ganti: cek-status-container -> status-container -->

        <h2>Cek Status Pendaftaran</h2>

        <!-- Tombol Keluar (Logout User) -->
        <div class="mb-3 text-end">
            <a href="../admin/logout.php" class="btn btn-outline-danger btn-sm">Keluar</a>
        </div>

        <!-- Form -->
        <form method="get" class="status-form"><!-- ganti: cek-status-form -> status-form -->
            <input type="text" id="nisn" name="nisn" placeholder="Masukkan NISN..." required>
            <button type="submit">Cek</button>
        </form>

        <?php
        if (isset($_GET['nisn'])) {

            $nisn = $_GET['nisn'];

            $sql = "SELECT s.nama_lengkap, d.jalur_pendaftaran, d.status
                FROM tabel_siswa s
                JOIN tabel_daftar d ON s.siswa_id = d.siswa_id
                WHERE s.nisn = '$nisn'";

            $q = mysqli_query($koneksi, $sql);

            if (mysqli_num_rows($q) > 0) {
                $row = mysqli_fetch_assoc($q);

                echo '<div class="result-box">';
                echo "<p><span class='label'>Nama :</span> " . $row['nama_lengkap'] . "</p>";
                echo "<p><span class='label'>Jalur :</span> " . $row['jalur_pendaftaran'] . "</p>";
                echo "<p><span class='label'>Status :</span> <b>" . $row['status'] . "</b></p>";
                echo '</div>';
            } else {
                echo '<div class="not-found">Data tidak ditemukan.</div>';
            }
        }
        ?>

    </div>

</body>

</html>
