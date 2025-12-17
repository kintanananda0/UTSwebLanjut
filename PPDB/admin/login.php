<?php
session_start();
include '../koneksi.php';

// tab awal (TENTUKAN DULU)
$tab = (isset($_GET['tab']) && $_GET['tab'] === 'admin') ? 'admin' : 'user';

// Kalau sudah login admin → langsung ke dashboard
if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit;
}

// Kalau sudah login user → langsung ke cek status
// TAPI hanya jika tab yang dibuka adalah "user"
if ($tab === 'user' && isset($_SESSION['siswa_id'])) {
    header("Location: dashboard_user.php");
    exit;
}

$error_admin = '';
$error_user  = '';

// Jika form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // =======================
    // LOGIN USER (CALON SISWA)
    // =======================
    if (isset($_POST['login_user'])) {

        $tab = 'user'; // pastikan tetap di tab user

        $nisn    = trim($_POST['nisn'] ?? '');
        $tgl_lhr = trim($_POST['tanggal_lahir'] ?? '');

        if ($nisn === '' || $tgl_lhr === '') {
            $error_user = "NISN dan Tanggal Lahir wajib diisi.";
        } else {
            $nisn_safe = mysqli_real_escape_string($koneksi, $nisn);
            $tgl_safe  = mysqli_real_escape_string($koneksi, $tgl_lhr);

            // GANTI 'tgl_lahir' dengan nama kolom tanggal lahir di tabel_siswa kalau berbeda
            $sql = "SELECT * FROM tabel_siswa
                    WHERE nisn = '$nisn_safe'
                      AND tgl_lahir = '$tgl_safe'
                    LIMIT 1";
            $q   = mysqli_query($koneksi, $sql);

            if ($q && mysqli_num_rows($q) === 1) {
                $siswa = mysqli_fetch_assoc($q);

                $_SESSION['siswa_id']   = $siswa['siswa_id'];    // sesuaikan kalau nama kolom id berbeda
                $_SESSION['siswa_nisn'] = $siswa['nisn'];
                $_SESSION['siswa_nama'] = $siswa['nama_lengkap'];

                header("Location: ../daftar/cek_status.php");
                exit;
            } else {
                $error_user = "Data tidak ditemukan. Periksa kembali NISN dan Tanggal Lahir.";
            }
        }
    }

    // =======================
    // LOGIN ADMIN
    // =======================
    if (isset($_POST['login_admin'])) {

        $tab = 'admin'; // pastikan tetap di tab admin

        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            $error_admin = "Email/Nama dan password wajib diisi.";
        } else {
            $u = mysqli_real_escape_string($koneksi, $username);

            $sql = "SELECT * FROM admin 
                    WHERE email = '$u' OR nama = '$u'
                    LIMIT 1";
            $q   = mysqli_query($koneksi, $sql);

            if ($q && mysqli_num_rows($q) === 1) {
                $admin = mysqli_fetch_assoc($q);

                // password di DB disimpan MD5
                if (md5($password) === $admin['password']) {

                    $_SESSION['admin_id']    = $admin['id'];
                    $_SESSION['admin_nama']  = $admin['nama'];
                    $_SESSION['admin_email'] = $admin['email'];
                    $_SESSION['admin_level'] = $admin['level'];

                    header("Location: dashboard.php");
                    exit;
                } else {
                    $error_admin = "Password salah.";
                }
            } else {
                $error_admin = "Admin dengan email/nama tersebut tidak ditemukan.";
            }
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Login - PPDB Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">
    <div class="card shadow-sm" style="max-width: 480px; width:100%;">
        <div class="card-body">

            <h4 class="text-center mb-3">PPDB Online</h4>

            <!-- TAB -->
            <ul class="nav nav-pills nav-justified mb-3">
                <li class="nav-item">
                    <a class="nav-link <?= $tab === 'user' ? 'active' : ''; ?>"
                       href="login.php?tab=user">
                        Calon Siswa
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $tab === 'admin' ? 'active' : ''; ?>"
                       href="login.php?tab=admin">
                        Admin
                    </a>
                </li>
            </ul>

            <!-- ================= FORM USER ================= -->
            <?php if ($tab === 'user'): ?>
                <?php if ($error_user != ''): ?>
                    <div class="alert alert-danger"><?= $error_user; ?></div>
                <?php endif; ?>

                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">NISN</label>
                        <input type="text" name="nisn" class="form-control" required autocomplete="off">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control" required>
                    </div>

                    <button type="submit" name="login_user" class="btn btn-success w-100">
                        Login &amp; Cek Status
                    </button>
                </form>
            <?php endif; ?>

            <!-- ================= FORM ADMIN ================= -->
            <?php if ($tab === 'admin'): ?>
                <?php if ($error_admin != ''): ?>
                    <div class="alert alert-danger"><?= $error_admin; ?></div>
                <?php endif; ?>

                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Email / Nama</label>
                        <input type="text" name="username" class="form-control" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" name="login_admin" class="btn btn-primary w-100">
                        Login Admin
                    </button>
                </form>
            <?php endif; ?>

            <div class="text-center mt-3">
                <a href="../index.php" class="small">← Kembali ke Beranda</a>
            </div>

        </div>
    </div>
</div>

</body>
</html>
