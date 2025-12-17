<?php
// panel_detail_siswa.php
// file ini mengasumsikan variabel $data sudah ada

$status   = $data['status'] ?? 'Menunggu';
$badgeClass = 'secondary';
if ($status == 'Menunggu') $badgeClass = 'warning';
if ($status == 'Diterima') $badgeClass = 'success';
if ($status == 'Ditolak')  $badgeClass = 'danger';
?>
<div class="row g-3">

    <!-- Profil Siswa -->
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Profil Siswa</h5>
            </div>
            <div class="card-body">
                <p><strong>NISN:</strong> <?= htmlspecialchars($data['nisn']); ?></p>
                <p><strong>Nama:</strong> <?= htmlspecialchars($data['nama_lengkap']); ?></p>
                <p><strong>Jenis Kelamin:</strong> 
                    <?= $data['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?>
                </p>
                <p><strong>Tgl Lahir:</strong> <?= htmlspecialchars($data['tgl_lahir']); ?></p>
                <p><strong>No. HP:</strong> <?= htmlspecialchars($data['no_hp']); ?></p>
                <p><strong>Alamat:</strong><br><?= nl2br(htmlspecialchars($data['alamat'])); ?></p>
            </div>
        </div>
    </div>

    <!-- Info Pendaftaran -->
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Info Pendaftaran</h5>
            </div>
            <div class="card-body">
                <p><strong>Jalur Pendaftaran:</strong> 
                    <?= htmlspecialchars($data['jalur_pendaftaran'] ?? '-'); ?>
                </p>
                <p><strong>Tanggal Daftar:</strong> 
                    <?= htmlspecialchars($data['tanggal_daftar'] ?? '-'); ?>
                </p>
                <p><strong>Status:</strong>
                    <span class="badge bg-<?= $badgeClass; ?>">
                        <?= htmlspecialchars($status); ?>
                    </span>
                </p>
                <hr>
                <small class="text-muted">
                    • Status <b>Menunggu</b>: masih dalam proses seleksi.<br>
                    • Status <b>Diterima</b>: silakan ikuti instruksi lanjut dari sekolah.<br>
                    • Status <b>Ditolak</b>: silakan hubungi panitia bila perlu.
                </small>
            </div>
        </div>
    </div>

    <!-- Data Orang Tua & Berkas -->
    <div class="col-12">
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white">
                <h5 class="mb-0">Data Orang Tua</h5>
            </div>
            <div class="card-body">
                <p><strong>Nama Ayah:</strong> <?= htmlspecialchars($data['nama_ayah'] ?? '-'); ?></p>
                <p><strong>Pekerjaan Ayah:</strong> <?= htmlspecialchars($data['pekerjaan_ayah'] ?? '-'); ?></p>
                <p><strong>Nama Ibu:</strong> <?= htmlspecialchars($data['nama_ibu'] ?? '-'); ?></p>
                <p><strong>Pekerjaan Ibu:</strong> <?= htmlspecialchars($data['pekerjaan_ibu'] ?? '-'); ?></p>
                <p><strong>No. HP Ortu:</strong> <?= htmlspecialchars($data['no_hp_ortu'] ?? '-'); ?></p>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Berkas Upload</h5>
            </div>
            <div class="card-body">
                <ul class="mb-2">
                    <li>Akte Kelahiran :
                        <?= $data['akte_kelahiran'] ? 'Sudah' : '<span class="text-danger">Belum</span>'; ?>
                    </li>
                    <li>Kartu Keluarga :
                        <?= $data['kk'] ? 'Sudah' : '<span class="text-danger">Belum</span>'; ?>
                    </li>
                    <li>Ijazah :
                        <?= $data['ijazah'] ? 'Sudah' : '<span class="text-danger">Belum</span>'; ?>
                    </li>
                    <li>Pas Foto :
                        <?= $data['pas_foto'] ? 'Sudah' : '<span class="text-danger">Belum</span>'; ?>
                    </li>
                </ul>
                <small class="text-muted">
                    Terakhir upload: <?= htmlspecialchars($data['tanggal_upload'] ?? '-'); ?>
                </small>
            </div>
        </div>
    </div>

</div>
