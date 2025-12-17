<?php include 'koneksi.php'; ?>
<!doctype html>
<html>

<head>
    <title>PPDB Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>

<body class="bg-light"
    style="min-height:100vh;
             margin:0;
             background: url('img/6.webp') no-repeat center center fixed;
             background-size: cover;
             image-rendering: auto;">

    <div class="hero">
        <div class="overlay"></div>

        <div class="container mt-5 text-center text-white hero-content">
            <h1>Selamat Datang di PPDB Online MAN 1 SIJUNJUNG</h1>
            <p class="text-light">Sistem Penerimaan Peserta Didik Baru</p>

            <a href="daftar/daftar.php" class="btn btn-primary m-2">Daftar Sekarang</a>
            <a href="admin/login.php?tab=user" class="btn btn-success m-2">Cek Status</a>
            <a href="admin/login.php?tab=admin" class="btn btn-dark m-2">Login Admin</a>

        </div>
    </div>
    <!-- <div class="container mt-5">
        <div class="text-center">
            <h1>Selamat Datang di PPDB Online</h1>
            <p class="text-muted">Sistem Penerimaan Peserta Didik Baru</p>

            <!-- <main class="flex-shrink-0">
                <div class="container">
                    
                    $page = isset($_GET['p']) ? $_GET['p'] : 'daftar';
                    if ($page == 'daftar') include 'daftar/daftar.php';
                    if ($page == 'cek') include 'daftar/cek_status.php';
                    if ($page == 'login') include 'login.php';
                    
                </div>
            </main> -->
    <!-- <a href="daftar/daftar.php" class="btn btn-primary m-2">Daftar Sekarang</a>
            <a href="daftar/cek_status.php" class="btn btn-success m-2">Cek Status</a>
            <a href="admin/login.php" class="btn btn-dark m-2">Login Admin</a> -->
    </div>
    </div> -->

</body>

</html>