<?php
// dashboard.php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php?tab=admin");
    exit;
}
include '../koneksi.php';

/*
    LOGIKA ROLE:
    - Jika admin sudah login → ada $_SESSION['admin_id']  => role = 'admin'
    - Jika tidak ada admin_id → dianggap role = 'user'
*/

$role = isset($_SESSION['admin_id']) ? 'admin' : 'user';

// ------------------------
// DATA UNTUK ADMIN (TABEL LIST PENDAFTAR)
// ------------------------
$daftar_list = [];
if ($role === 'admin') {
    $sql_list = "SELECT d.daftar_id, d.siswa_id, s.nisn, s.nama_lengkap, 
                        d.jalur_pendaftaran, d.status, d.tanggal_daftar
                 FROM tabel_daftar d
                 JOIN tabel_siswa s ON d.siswa_id = s.siswa_id
                 ORDER BY d.tanggal_daftar DESC";

    $q_list = mysqli_query($koneksi, $sql_list);
    while ($row = mysqli_fetch_assoc($q_list)) {
        $daftar_list[] = $row;
    }
}

// ------------------------
// DATA DETAIL SISWA (UNTUK USER & ADMIN)
// ------------------------
$siswa_id = isset($_GET['siswa_id']) ? intval($_GET['siswa_id']) : 0;
$data = null;

if ($siswa_id > 0) {
    $sql_detail = "SELECT 
                s.*,
                o.nama_ayah, o.pekerjaan_ayah, o.nama_ibu, o.pekerjaan_ibu, o.no_hp_ortu,
                b.akte_kelahiran, b.kk, b.ijazah, b.pas_foto, b.tanggal_upload,
                d.jalur_pendaftaran, d.tanggal_daftar, d.status
            FROM tabel_siswa s
            LEFT JOIN tabel_ortu   o ON o.siswa_id = s.siswa_id
            LEFT JOIN tabel_berkas b ON b.siswa_id = s.siswa_id
            LEFT JOIN tabel_daftar d ON d.siswa_id = s.siswa_id
            WHERE s.siswa_id = $siswa_id
            LIMIT 1";

    $q_detail = mysqli_query($koneksi, $sql_detail);
    $data = mysqli_fetch_assoc($q_detail);
}
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Dashboard PSB</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../style.css" rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <span class="navbar-brand">
                PSB SMA - Dashboard <?= $role === 'admin' ? 'Admin' : 'Calon Siswa'; ?>
            </span>
            <div class="d-flex">
                <?php if ($role === 'admin'): ?>
                    <a href="logout.php" class="btn btn-outline-light btn-sm">Logout Admin</a>
                <?php else: ?>
                    <span class="navbar-text text-white">
                        Mode: Calon Siswa
                    </span>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container my-4">
        <div class="row g-3">

            <?php if ($role === 'admin'): ?>

                <!-- ======================= -->
                <!-- BAGIAN ATAS: TABEL ADMIN (FULL LEBAR) -->
                <!-- ======================= -->
                <div class="col-12">
                    <div class="card shadow-sm mb-3">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Daftar Calon Siswa</h5>
                            <small class="text-muted">Klik "Detail" untuk melihat profil lengkap</small>
                        </div>
                        <div class="card-body table-responsive">
                            <table class="table table-sm table-striped align-middle">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>NISN</th>
                                        <th>Nama</th>
                                        <th>Jalur</th>
                                        <th>Status</th>
                                        <th>Tgl Daftar</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (count($daftar_list) == 0): ?>
                                        <tr>
                                            <td colspan="7" class="text-center">Belum ada pendaftar.</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php $no = 1;
                                        foreach ($daftar_list as $row): ?>
                                            <?php
                                            $badgeClass = 'secondary';
                                            if ($row['status'] == 'Menunggu') $badgeClass = 'warning';
                                            if ($row['status'] == 'Diterima') $badgeClass = 'success';
                                            if ($row['status'] == 'Ditolak')  $badgeClass = 'danger';
                                            ?>
                                            <tr>
                                                <td><?= $no++; ?></td>
                                                <td><?= htmlspecialchars($row['nisn']); ?></td>
                                                <td><?= htmlspecialchars($row['nama_lengkap']); ?></td>
                                                <td><?= htmlspecialchars($row['jalur_pendaftaran']); ?></td>
                                                <td>
                                                    <span class="badge bg-<?= $badgeClass; ?>">
                                                        <?= htmlspecialchars($row['status']); ?>
                                                    </span>
                                                </td>
                                                <td><?= htmlspecialchars($row['tanggal_daftar']); ?></td>
                                                <td>
                                                    <a href="dashboard.php?siswa_id=<?= $row['siswa_id']; ?>"
                                                       class="btn btn-sm btn-primary">
                                                        Detail
                                                    </a>

                                                    <a href="proses_siswa.php?action=edit&siswa_id=<?= $row['siswa_id']; ?>"
                                                       class="btn btn-sm btn-warning text-white mt-1">
                                                        Edit
                                                    </a>

                                                    <a href="proses_siswa.php?action=delete&siswa_id=<?= $row['siswa_id']; ?>"
                                                       class="btn btn-sm btn-danger mt-1"
                                                       onclick="return confirm('Yakin ingin menghapus data ini?');">
                                                        Hapus
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- ======================= -->
                <!-- BAGIAN BAWAH: DETAIL SISWA (FULL LEBAR) -->
                <!-- ======================= -->
                <div class="col-12">
                    <?php if ($siswa_id > 0 && $data): ?>
                        <?php include 'detail_siswa.php'; ?>
                    <?php else: ?>
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title">Detail Calon Siswa</h5>
                                <p class="text-muted mb-0">
                                    Pilih salah satu calon siswa dari tabel untuk melihat detail.
                                </p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

            <?php else: ?>
                <!-- ======================= -->
                <!-- MODE USER (CALON SISWA) -->
                <!-- ======================= -->
                <div class="col-12">
                    <?php if ($siswa_id > 0 && $data): ?>
                        <?php include 'panel_detail_siswa.php'; ?>
                    <?php else: ?>
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title">Data tidak ditemukan</h5>
                                <p class="text-muted mb-0">
                                    Pastikan Anda membuka link dengan format:
                                    <code>dashboard.php?siswa_id=ID_SISWA</code>
                                </p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

        </div>
    </div>

</body>
</html>
