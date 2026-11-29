<?php

$title = 'Dashboard Admin';
$jumlahJenis = (int) one('SELECT COUNT(*) AS c FROM jenis_mobil')['c'];
$jumlahMobil = (int) one('SELECT COUNT(*) AS c FROM mobil WHERE user_id IS NULL')['c'];
$jumlahKriteria = (int) one('SELECT COUNT(*) AS c FROM kriteria')['c'];
$jumlahPerhitungan = (int) one('SELECT COUNT(DISTINCT kode_perhitungan) AS c FROM hasil_perhitungan WHERE user_id IS NULL')['c'];
$jumlahPengguna = (int) one("SELECT COUNT(*) AS c FROM users WHERE role = 'pengguna'")['c'];

$statistik = [
    ['Jenis Mobil', $jumlahJenis, 'bi-tags'],
    ['Mobil Publik', $jumlahMobil, 'bi-car-front'],
    ['Kriteria', $jumlahKriteria, 'bi-list-check'],
    ['Perhitungan', $jumlahPerhitungan, 'bi-calculator'],
    ['Pengguna', $jumlahPengguna, 'bi-people'],
];

ob_start(); ?>
<div class="row g-3">
    <?php foreach ($statistik as $s): ?>
        <div class="col-6 col-lg-4 col-xl-3">
            <div class="stat-card h-100">
                <div class="stat-icon mb-3"><i class="bi <?= e($s[2]) ?>"></i></div>
                <div class="stat-value"><?= $s[1] ?></div>
                <div class="text-secondary small"><?= e($s[0]) ?></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-3 mt-1">
    <div class="col-lg-7">
        <div class="card card-soft h-100">
            <div class="card-header">Langkah kerja Admin</div>
            <div class="card-body p-4">
                <ol class="small mb-0">
                    <li class="mb-2">Kelola <a href="<?= e(u('admin/jenis-mobil')) ?>" class="text-decoration-none">Jenis Mobil</a> bila diperlukan.</li>
                    <li class="mb-2">Kelola <a href="<?= e(u('admin/mobil')) ?>" class="text-decoration-none">Mobil Publik</a> beserta nilai K1–K7.</li>
                    <li class="mb-2">Periksa <a href="<?= e(u('admin/kriteria')) ?>" class="text-decoration-none">Kriteria</a> dan bobot sesuai jurnal (tidak dapat diubah).</li>
                    <li class="mb-2">Jalankan <a href="<?= e(u('admin/perhitungan')) ?>" class="text-decoration-none">Hitung MOORA</a> untuk data publik.</li>
                    <li>Lihat <a href="<?= e(u('admin/riwayat')) ?>" class="text-decoration-none">Riwayat</a> atau data <a href="<?= e(u('admin/pengguna')) ?>" class="text-decoration-none">Pengguna</a>.</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card card-soft h-100">
            <div class="card-header">Peran &amp; data</div>
            <div class="card-body p-4 small">
                <p class="mb-2"><strong>Admin</strong> mengelola data publik dan melihat seluruh aktivitas.</p>
                <p class="mb-2"><strong>Pengguna</strong> menginput mobil &amp; nilai milik sendiri, lalu menghitung MOORA secara terpisah.</p>
                <p class="mb-0 text-secondary">Bobot dan jenis kriteria terkunci mengikuti jurnal acuan.</p>
            </div>
        </div>
    </div>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../templates/layout_dashboard.php';
