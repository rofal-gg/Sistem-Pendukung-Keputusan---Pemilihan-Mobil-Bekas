<?php

$title = 'Dashboard Saya';
$userId = (int) user()['id'];
$jumlahMobil = (int) one('SELECT COUNT(*) AS c FROM mobil WHERE user_id = ?', [$userId])['c'];
$hasil = hasilTerakhir($userId);

ob_start(); ?>
<div class="row g-3">
    <div class="col-md-4">
        <div class="stat-card h-100">
            <div class="stat-icon mb-3"><i class="bi bi-car-front"></i></div>
            <div class="stat-value"><?= $jumlahMobil ?></div>
            <div class="text-secondary small">Mobil milik Anda</div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card card-soft h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Aksi cepat</span>
                <a href="<?= e(u('saya/mobil/create')) ?>" class="btn btn-sm btn-primary rounded-3">Tambah Mobil</a>
            </div>
            <div class="card-body p-4 small">
                <ol class="mb-0">
                    <li class="mb-2">Tambah mobil beserta nilai K1–K7.</li>
                    <li class="mb-2">Buka <a href="<?= e(u('saya/perhitungan')) ?>" class="text-decoration-none">Hitung MOORA</a> untuk memeringkat data Anda.</li>
                    <li>Lihat <a href="<?= e(u('saya/hasil')) ?>" class="text-decoration-none">Hasil</a> dan <a href="<?= e(u('saya/riwayat')) ?>" class="text-decoration-none">Riwayat</a> perhitungan.</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="card card-soft mt-3">
    <div class="card-header">Hasil perhitungan terakhir Anda</div>
    <div class="table-responsive">
        <table class="table table-modern mb-0 align-middle small">
            <thead><tr><th class="ps-4">Peringkat</th><th>Mobil</th><th>Merek</th><th class="text-end pe-4">Nilai Yi</th></tr></thead>
            <tbody>
                <?php if ($hasil): ?>
                    <?php foreach ($hasil as $item): ?>
                        <tr>
                            <td class="ps-4"><span class="rank rank-<?= (int) $item['peringkat'] ?>"><?= (int) $item['peringkat'] ?></span></td>
                            <td><?= e($item['nama_mobil']) ?></td>
                            <td><?= e($item['merek']) ?></td>
                            <td class="text-end pe-4 fw-semibold text-success"><?= nf($item['nilai_yi'], 8) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="4" class="empty-state">Belum ada hasil. Tambah mobil lalu jalankan perhitungan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../templates/layout_dashboard.php';
