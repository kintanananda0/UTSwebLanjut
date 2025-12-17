<?php
include '../koneksi.php';

// Ambil semua data siswa + pendaftaran
$sql = "SELECT 
            s.siswa_id,
            s.nisn,
            s.nama_lengkap,
            d.jalur_pendaftaran,
            d.status
        FROM tabel_siswa s
        JOIN tabel_daftar d ON s.siswa_id = d.siswa_id
        ORDER BY s.siswa_id DESC";

$q = mysqli_query($koneksi, $sql);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Data Pendaftar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../style.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
    <div class="card shadow-soft p-4">
        <h2 class="mb-3">Data Siswa yang Sudah Mendaftar</h2>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>NISN</th>
                    <th>Nama Lengkap</th>
                    <th>Jalur</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php
            if (mysqli_num_rows($q) > 0) {
                $no = 1;
                while ($row = mysqli_fetch_assoc($q)) {
                    $badgeClass = "secondary";
                    if ($row['status'] == 'Menunggu') $badgeClass = "warning";
                    if ($row['status'] == 'Diterima') $badgeClass = "success";
                    if ($row['status'] == 'Ditolak')  $badgeClass = "danger";

                    echo "<tr>";
                    echo "<td>{$no}</td>";
                    echo "<td>{$row['nisn']}</td>";
                    echo "<td>{$row['nama_lengkap']}</td>";
                    echo "<td>{$row['jalur_pendaftaran']}</td>";
                    echo "<td><span class='badge bg-{$badgeClass}'>{$row['status']}</span></td>";
                    echo "<td>
                            <a href='detail_siswa.php?siswa_id={$row['siswa_id']}' class='btn btn-sm btn-primary'>
                                Detail
                            </a>
                          </td>";
                    echo "</tr>";

                    $no++;
                }
            } else {
                echo "<tr><td colspan='6' class='text-center'>Belum ada data pendaftar.</td></tr>";
            }
            ?>
            </tbody>
        </table>

    </div>
</div>

</body>
</html>
