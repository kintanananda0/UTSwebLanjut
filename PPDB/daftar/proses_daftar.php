<?php
include '../koneksi.php';   // pakai ../ karena file di dalam folder 'daftar'

if (isset($_POST['daftar'])) {

    // 1. SIMPAN KE tabel_siswa
    $nisn          = $_POST['nisn'];
    $nama_lengkap  = $_POST['nama_lengkap'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tgl_lahir     = $_POST['tgl_lahir'];
    $alamat        = $_POST['alamat'];
    $no_hp         = $_POST['no_hp'];

    $sql_siswa = "INSERT INTO tabel_siswa
        (nisn, nama_lengkap, jenis_kelamin, tgl_lahir, alamat, no_hp)
        VALUES ('$nisn', '$nama_lengkap', '$jenis_kelamin', '$tgl_lahir', '$alamat', '$no_hp')";
    mysqli_query($koneksi, $sql_siswa);

    $siswa_id = mysqli_insert_id($koneksi);

    // 2. SIMPAN KE tabel_ortu
    $nama_ayah      = $_POST['nama_ayah'];
    $pekerjaan_ayah = $_POST['pekerjaan_ayah'];
    $nama_ibu       = $_POST['nama_ibu'];
    $pekerjaan_ibu  = $_POST['pekerjaan_ibu'];
    $no_hp_ortu     = $_POST['no_hp_ortu'];

    $sql_ortu = "INSERT INTO tabel_ortu
        (siswa_id, nama_ayah, pekerjaan_ayah, nama_ibu, pekerjaan_ibu, no_hp_ortu)
        VALUES ($siswa_id, '$nama_ayah', '$pekerjaan_ayah', '$nama_ibu', '$pekerjaan_ibu', '$no_hp_ortu')";
    mysqli_query($koneksi, $sql_ortu);

    // 3. HANDLE UPLOAD BERKAS
    $folder = "../uploads/";

    function upload_file($field_name, $folder) {
        $nama_file = $_FILES[$field_name]['name'] ?? '';
        $tmp       = $_FILES[$field_name]['tmp_name'] ?? '';

        if ($nama_file !== '' && is_uploaded_file($tmp)) {
            $nama_baru = time() . '_' . preg_replace('/\s+/', '_', $nama_file);
            move_uploaded_file($tmp, $folder . $nama_baru);
            return $nama_baru;
        }
        return null;
    }

    $akte_kelahiran = upload_file('akte_kelahiran', $folder);
    $kk             = upload_file('kk', $folder);
    $ijazah         = upload_file('ijazah', $folder);
    $pas_foto       = upload_file('pas_foto', $folder);

    $sql_berkas = "INSERT INTO tabel_berkas
        (siswa_id, akte_kelahiran, kk, ijazah, pas_foto)
        VALUES ($siswa_id, '$akte_kelahiran', '$kk', '$ijazah', '$pas_foto')";
    mysqli_query($koneksi, $sql_berkas);

    // 4. SIMPAN KE tabel_daftar
    $jalur = $_POST['jalur_pendaftaran'];

    $sql_daftar = "INSERT INTO tabel_daftar (siswa_id, jalur_pendaftaran, status)
                   VALUES ($siswa_id, '$jalur', 'Menunggu')";
    mysqli_query($koneksi, $sql_daftar);

    // ================================
    // 🔥 GANTI BAGIAN INI SAJA:
    // ================================
    echo "<script>
            alert('Data berhasil dikirim!');
            window.location.href = 'sukses.php?siswa_id=$siswa_id';
          </script>";
    exit;

} else {
    header("Location: daftar.php");
    exit;
}
?>
