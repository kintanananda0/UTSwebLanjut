<?php
session_start();

// Jika admin sedang login → logout admin
if (isset($_SESSION['admin_id'])) {
    unset($_SESSION['admin_id'], $_SESSION['admin_nama'], $_SESSION['admin_email'], $_SESSION['admin_level']);
    header("Location: login.php?tab=admin");
    exit;
}

// Jika user sedang login → logout user
if (isset($_SESSION['siswa_id'])) {
    unset($_SESSION['siswa_id'], $_SESSION['siswa_nisn'], $_SESSION['siswa_nama']);
    header("Location: ../index.php");
    exit;
}

// Jika tidak ada session apapun → kembali ke halaman login admin
header("Location: login.php?tab=admin");
exit;
?>
