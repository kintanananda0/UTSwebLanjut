<?php include '../koneksi.php'; ?>
<!doctype html>
<html>
<head>
    <title>Pendaftaran Siswa Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../style.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
    <div class="card shadow-soft p-4">
        <h2 class="mb-3">Pendaftaran Siswa Baru</h2>

        <form action="proses_daftar.php" method="post" enctype="multipart/form-data">

            <!-- DATA SISWA -->
            <h4 class="form-section-title">Data Siswa</h4>

            <div class="row">
                <div class="col-md-6">
                    <label>NISN</label>
                    <input type="text" name="nisn" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control" required>
                </div>

                <div class="col-md-6 mt-2">
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select">
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>

                <div class="col-md-6 mt-2">
                    <label>Tanggal Lahir</label>
                    <input type="date" name="tgl_lahir" class="form-control" required>
                </div>

                <div class="col-12 mt-2">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control" required></textarea>
                </div>

                <div class="col-md-6 mt-2">
                    <label>No. HP</label>
                    <input type="text" name="no_hp" class="form-control" required>
                </div>
            </div>

            <hr class="my-4">

            <!-- DATA ORANG TUA -->
            <h4 class="form-section-title">Data Orang Tua</h4>

            <div class="row">
                <div class="col-md-6">
                    <label>Nama Ayah</label>
                    <input type="text" name="nama_ayah" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label>Pekerjaan Ayah</label>
                    <input type="text" name="pekerjaan_ayah" class="form-control" required>
                </div>

                <div class="col-md-6 mt-2">
                    <label>Nama Ibu</label>
                    <input type="text" name="nama_ibu" class="form-control" required>
                </div>

                <div class="col-md-6 mt-2">
                    <label>Pekerjaan Ibu</label>
                    <input type="text" name="pekerjaan_ibu" class="form-control" required>
                </div>

                <div class="col-md-6 mt-2">
                    <label>No. HP Ortu</label>
                    <input type="text" name="no_hp_ortu" class="form-control" required>
                </div>
            </div>

            <hr class="my-4">

            <!-- BERKAS -->
            <h4 class="form-section-title">Berkas Upload (PDF/JPG)</h4>

            <div class="row">
                <div class="col-md-6">
                    <label>Akte Kelahiran</label>
                    <input type="file" name="akte_kelahiran" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label>Kartu Keluarga</label>
                    <input type="file" name="kk" class="form-control" required>
                </div>

                <div class="col-md-6 mt-2">
                    <label>Ijazah</label>
                    <input type="file" name="ijazah" class="form-control" required>
                </div>

                <div class="col-md-6 mt-2">
                    <label>Pas Foto</label>
                    <input type="file" name="pas_foto" class="form-control" required>
                </div>
            </div>

            <hr class="my-4">

            <!-- JALUR -->
            <h4 class="form-section-title">Data Pendaftaran</h4>

            <div class="col-md-6">
                <label>Jalur Pendaftaran</label>
                <select name="jalur_pendaftaran" class="form-select">
                    <option value="Reguler">Reguler</option>
                    <option value="Prestasi">Prestasi</option>
                    <option value="Afirmasi">Afirmasi</option>
                </select>
            </div>

            <button type="submit" name="daftar" class="btn btn-primary mt-4">Kirim Pendaftaran</button>

            <!-- Tambahan: Kembali ke Beranda -->
            <div class="text-center mt-3">
                <a href="../index.php" class="btn btn-outline-secondary btn-sm">
                    ← Kembali ke Beranda
                </a>
            </div>

        </form>
    </div>
</div>

</body>
</html>