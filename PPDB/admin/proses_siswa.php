<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php?tab=admin");
    exit;
}

include '../koneksi.php';

// --- cek parameter ---
if (!isset($_GET['siswa_id']) || !isset($_GET['action'])) {
    header("Location: dashboard.php");
    exit;
}

$siswa_id = (int) $_GET['siswa_id'];
$action   = $_GET['action'];

// =========================================================
// MODE DELETE
// =========================================================
if ($action === 'delete') {

    // Hapus berkas dahulu
    mysqli_query($koneksi, "DELETE FROM tabel_berkas WHERE siswa_id = $siswa_id");

    // Hapus data orang tua
    mysqli_query($koneksi, "DELETE FROM tabel_ortu WHERE siswa_id = $siswa_id");

    // Hapus data pendaftaran
    mysqli_query($koneksi, "DELETE FROM tabel_daftar WHERE siswa_id = $siswa_id");

    // Hapus data siswa
    mysqli_query($koneksi, "DELETE FROM tabel_siswa WHERE siswa_id = $siswa_id");

    echo "<script>
            alert('Data pendaftar berhasil dihapus');
            window.location.href = 'dashboard.php';
          </script>";
    exit;
}

// =========================================================
// MODE EDIT
// =========================================================

if ($action === 'edit') {

    // Ambil data untuk ditampilkan
    $sql = "SELECT 
                s.siswa_id,
                s.nisn,
                s.nama_lengkap,
                d.jalur_pendaftaran,
                d.status
            FROM tabel_siswa s
            JOIN tabel_daftar d ON s.siswa_id = d.siswa_id
            WHERE s.siswa_id = $siswa_id
            LIMIT 1";

    $q = mysqli_query($koneksi, $sql);
    $data = mysqli_fetch_assoc($q);

    if (!$data) {
        die("Data siswa tidak ditemukan.");
    }

    // Jika form disimpan
    if (isset($_POST['simpan'])) {

        $status = mysqli_real_escape_string($koneksi, $_POST['status'] ?? '');

        // jalur tetap, nama tetap → tidak diubah
        $jalur_lama = mysqli_real_escape_string($koneksi, $data['jalur_pendaftaran']);

        // UPDATE hanya tabel_daftar (status saja)
        mysqli_query($koneksi, "UPDATE tabel_daftar
                            SET status = '$status'
                            WHERE siswa_id = $siswa_id");

        echo "<script>
            alert('Status berhasil diupdate');
            window.location.href = 'dashboard.php';
          </script>";
        exit;
    }


?>

    <!doctype html>
    <html lang="id">

    <head>
        <meta charset="utf-8">
        <title>Edit Data Pendaftar</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>

    <body class="bg-light">

        <nav class="navbar navbar-dark bg-primary mb-4">
            <div class="container">
                <span class="navbar-brand">Edit Data Pendaftar</span>
                <a href="dashboard.php" class="btn btn-outline-light btn-sm">Kembali</a>
            </div>
        </nav>

        <div class="container">
            <div class="card shadow-sm">
                <div class="card-body">

                    <form method="post">

                        <div class="mb-3">
                            <label class="form-label">NISN</label>
                            <input type="text" class="form-control"
                                value="<?= htmlspecialchars($data['nisn']); ?>" disabled>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control"
                                value="<?= htmlspecialchars($data['nama_lengkap']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jalur Pendaftaran</label>
                            <input type="text"
                                class="form-control"
                                value="<?= htmlspecialchars($data['jalur_pendaftaran']); ?>"
                                readonly>
                        </div>


                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="Menunggu" <?= $data['status'] == 'Menunggu' ? 'selected' : ''; ?>>Menunggu</option>
                                <option value="Diterima" <?= $data['status'] == 'Diterima' ? 'selected' : ''; ?>>Diterima</option>
                                <option value="Ditolak" <?= $data['status'] == 'Ditolak'  ? 'selected' : ''; ?>>Ditolak</option>
                            </select>
                        </div>

                        <button type="submit" name="simpan" class="btn btn-primary">
                            Simpan Perubahan
                        </button>
                        <a href="dashboard.php" class="btn btn-secondary">Batal</a>
                    </form>

                </div>
            </div>
        </div>

    </body>

    </html>

<?php
    exit;
}
?>