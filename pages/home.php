<?php

$title = 'Beranda';
$semuaHasil = hasilTerakhir(null);
$top = array_slice($semuaHasil, 0, 3);
$jumlahMobil = (int) one('SELECT COUNT(*) AS c FROM mobil WHERE user_id IS NULL')['c'];
$jumlahKriteria = (int) one('SELECT COUNT(*) AS c FROM kriteria')['c'];
$totalBobot = (float) one('SELECT COALESCE(SUM(bobot), 0) AS c FROM kriteria')['c'];

ob_start(); ?>
<div class="container">
    <div class="hero px-4 px-lg-5">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge rounded-pill text-bg-light text-success fw-semibold mb-3">
                    <i class="bi bi-stars me-1"></i> Sistem Pendukung Keputusan
                </span>
                <h1 class="display-5">Pilih mobil bekas berkualitas<br> dengan perhitungan yang transparan.</h1>
                <p class="lead mt-3 mb-4">
                    Metode MOORA membandingkan tujuh kriteria — harga, tahun produksi, kapasitas mesin,
                    kapasitas penumpang, pemeliharaan, suku cadang, dan layanan aftersales — menjadi satu peringkat yang mudah dipahami.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?= e(u('hasil')) ?>" class="btn btn-light btn-lg rounded-3 fw-semibold">Lihat Hasil Peringkat</a>
                    <a href="<?= e(u('register')) ?>" class="btn btn-outline-light btn-lg rounded-3">Buat Perhitungan Sendiri</a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card card-soft border-0 text-dark shadow-lg">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="fw-bold">Peringkat Teratas</span>
                            <span class="badge badge-benefit rounded-pill">MOORA</span>
                        </div>
                        <?php if ($top): ?>
                            <?php foreach ($top as $item): ?>
                                <div class="d-flex align-items-center gap-3 py-2 border-bottom">
                                    <span class="rank rank-<?= (int) $item['peringkat'] ?>"><?= (int) $item['peringkat'] ?></span>
                                    <div class="flex-grow-1">
                                        <div class="fw-semibold small"><?= e($item['nama_mobil']) ?></div>
                                        <div class="text-secondary small"><?= e($item['merek']) ?> · <?= e($item['tahun_produksi']) ?></div>
                                    </div>
                                    <span class="fw-bold small text-success"><?= nf($item['nilai_yi'], 4) ?></span>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-secondary small mb-0">Belum ada hasil perhitungan.</p>
                        <?php endif; ?>
                        <a href="<?= e(u('hasil')) ?>" class="btn btn-outline-primary btn-sm w-100 mt-3 rounded-3">Lihat semua peringkat</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mt-4">
        <div class="col-md-4">
            <div class="stat-card h-100">
                <div class="stat-icon mb-3"><i class="bi bi-car-front"></i></div>
                <div class="stat-value"><?= $jumlahMobil ?></div>
                <div class="text-secondary small">Alternatif mobil publik</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card h-100">
                <div class="stat-icon mb-3"><i class="bi bi-list-check"></i></div>
                <div class="stat-value"><?= $jumlahKriteria ?></div>
                <div class="text-secondary small">Kriteria penilaian</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card h-100">
                <div class="stat-icon mb-3"><i class="bi bi-percent"></i></div>
                <div class="stat-value"><?= nf($totalBobot, 4) ?></div>
                <div class="text-secondary small">Total bobot sesuai jurnal</div>
            </div>
        </div>
    </div>

    <div class="card card-soft mt-4">
        <div class="card-body p-4">
            <div class="row align-items-center g-3">
                <div class="col-lg-8">
                    <h5 class="section-title mb-1">Ingin mencoba dengan data mobil Anda sendiri?</h5>
                    <p class="text-secondary mb-0 small">
                        Daftar sebagai Calon Pembeli, input mobil beserta nilai K1–K7, lalu jalankan MOORA.
                        Data Anda tersimpan terpisah dari data publik.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="<?= e(u('register')) ?>" class="btn btn-primary rounded-3 px-4">Mulai Sekarang</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../templates/layout_public.php';
