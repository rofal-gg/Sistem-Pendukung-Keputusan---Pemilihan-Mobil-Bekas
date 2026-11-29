<?php

$title = 'Detail Mobil';
$id = (int) ($_GET['id'] ?? 0);
$mobil = one(
    'SELECT m.*, j.nama_jenis FROM mobil m JOIN jenis_mobil j ON j.id = m.id_jenis_mobil WHERE m.id = ? AND m.user_id IS NULL',
    [$id]
);
if (!$mobil) {
    abortNotFound();
}
$hasil = one('SELECT * FROM hasil_perhitungan WHERE id_mobil = ? AND user_id IS NULL ORDER BY tanggal DESC, id DESC LIMIT 1', [$id]);
$kriteria = kriteriaSemua();

ob_start(); ?>
<div class="container">
    <a href="<?= e(u('hasil')) ?>" class="btn btn-link text-decoration-none ps-0 small mb-2">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke peringkat
    </a>

    <div class="card card-soft mb-3">
        <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div>
                <span class="badge badge-benefit rounded-pill mb-2"><?= e($mobil['nama_jenis']) ?></span>
                <h3 class="section-title mb-1"><?= e($mobil['nama_mobil']) ?></h3>
                <p class="text-secondary small mb-0"><?= e($mobil['merek']) ?> · <?= e($mobil['tahun_produksi']) ?> · <?= e($mobil['kode_alternatif']) ?></p>
            </div>
            <?php if ($hasil): ?>
                <div class="text-end">
                    <span class="rank rank-<?= (int) $hasil['peringkat'] ?>"><?= (int) $hasil['peringkat'] ?></span>
                    <div class="small text-secondary mt-2">Peringkat MOORA</div>
                    <div class="fw-bold text-success"><?= nf($hasil['nilai_yi'], 8) ?></div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-5">
            <div class="card card-soft h-100">
                <div class="card-header">Data mobil</div>
                <div class="card-body">
                    <table class="table table-sm mb-0 small">
                        <tbody>
                            <tr><th class="text-secondary">Merek</th><td class="text-end"><?= e($mobil['merek']) ?></td></tr>
                            <tr><th class="text-secondary">Jenis</th><td class="text-end"><?= e($mobil['nama_jenis']) ?></td></tr>
                            <tr><th class="text-secondary">Tahun produksi</th><td class="text-end"><?= e($mobil['tahun_produksi']) ?></td></tr>
                            <tr><th class="text-secondary">Harga</th><td class="text-end"><?= nf($mobil['harga_juta'], 0) ?> juta</td></tr>
                            <tr><th class="text-secondary">Kapasitas mesin</th><td class="text-end"><?= nf($mobil['kapasitas_mesin_cc'], 0) ?> cc</td></tr>
                            <tr><th class="text-secondary">Kapasitas penumpang</th><td class="text-end"><?= e($mobil['kapasitas_penumpang']) ?> orang</td></tr>
                            <tr><th class="text-secondary">Jarak tempuh</th><td class="text-end"><?= nf($mobil['jarak_tempuh_km'], 0) ?> km</td></tr>
                            <tr><th class="text-secondary">Transmisi</th><td class="text-end"><?= e($mobil['transmisi']) ?></td></tr>
                            <tr><th class="text-secondary">Kepemilikan</th><td class="text-end"><?= e($mobil['kepemilikan']) ?></td></tr>
                            <tr><th class="text-secondary">Asuransi</th><td class="text-end"><?= e($mobil['asuransi']) ?></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card card-soft h-100">
                <div class="card-header">Nilai kriteria (matriks keputusan)</div>
                <div class="table-responsive">
                    <table class="table table-modern mb-0 small">
                        <thead><tr><th>Kode</th><th>Kriteria</th><th>Jenis</th><th>Bobot</th><th class="text-end">Nilai</th></tr></thead>
                        <tbody>
                            <?php foreach ($kriteria as $index => $k): ?>
                                <?php $i = $index + 1; ?>
                                <tr>
                                    <td><?= e($k['kode_kriteria']) ?></td>
                                    <td><?= e($k['nama_kriteria']) ?></td>
                                    <td><span class="badge <?= $k['jenis'] === 'cost' ? 'badge-cost' : 'badge-benefit' ?>"><?= e($k['jenis']) ?></span></td>
                                    <td><?= nf($k['bobot'], 4) ?></td>
                                    <td class="text-end fw-semibold"><?= nf($mobil['n' . $i], 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../templates/layout_public.php';
