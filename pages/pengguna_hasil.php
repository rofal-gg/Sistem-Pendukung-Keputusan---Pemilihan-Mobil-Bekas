<?php

$title = 'Hasil Saya';
$userId = (int) user()['id'];
$detail = $r === 'saya/hasil/show';
$kode = $detail ? ($_GET['kode'] ?? '') : null;

if ($detail) {
    $hasil = hasilByKode($kode, $userId);
    if (!$hasil) {
        abortNotFound();
    }
    $tanggal = $hasil[0]['tanggal'];
    $tahapan = detailHitung($userId, $kode);
    $penyebut = $tahapan['penyebut'];
    $normalisasi = $tahapan['normalisasi'];
} else {
    $hasil = hasilTerakhir($userId);
}

ob_start(); ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h5 class="section-title mb-1">Hasil Perhitungan Anda</h5>
        <p class="text-secondary small mb-0">
            <?php if ($detail): ?>
                Kode <?= e($kode) ?> · <?= e(tgl($tanggal)) ?> · <?= count($hasil) ?> alternatif
            <?php else: ?>
                Diurutkan dari nilai Yi tertinggi
            <?php endif; ?>
        </p>
    </div>
    <?php if ($hasil): ?>
        <a href="<?= e(u('saya/riwayat')) ?>" class="btn btn-outline-secondary btn-sm rounded-3">Lihat riwayat</a>
    <?php endif; ?>
</div>

<div class="card card-soft">
    <div class="table-responsive">
        <table class="table table-modern mb-0 align-middle small">
            <thead><tr><th class="ps-4">Peringkat</th><th>Kode</th><th>Mobil</th><th>Merek</th><th class="text-end pe-4">Nilai Yi</th></tr></thead>
            <tbody>
                <?php if ($hasil): ?>
                    <?php foreach ($hasil as $item): ?>
                        <tr>
                            <td class="ps-4"><span class="rank rank-<?= (int) $item['peringkat'] ?>"><?= (int) $item['peringkat'] ?></span></td>
                            <td><?= e($item['kode_alternatif']) ?></td>
                            <td class="fw-semibold"><?= e($item['nama_mobil']) ?></td>
                            <td><?= e($item['merek']) ?></td>
                            <td class="text-end pe-4 fw-bold text-success"><?= nf($item['nilai_yi'], 8) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="empty-state">Belum ada hasil. Tambah mobil lalu jalankan perhitungan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if ($detail): ?>
    <div class="row g-3 mt-1">
        <div class="col-lg-4">
            <div class="card card-soft h-100">
                <div class="card-header">Penyebut normalisasi</div>
                <div class="card-body p-3">
                    <?php if ($penyebut): ?>
                        <div class="d-flex flex-wrap gap-2">
                            <?php for ($i = 1; $i <= 7; $i++): ?>
                                <span class="badge text-bg-light border fw-semibold">d<?= $i ?> = <?= nf($penyebut[$i], 4) ?></span>
                            <?php endfor; ?>
                        </div>
                    <?php else: ?>
                        <p class="small text-secondary mb-0">Belum tersedia.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card card-soft h-100">
                <div class="card-header">Matriks ternormalisasi</div>
                <div class="table-responsive">
                    <table class="table table-modern small mb-0">
                        <thead><tr><th class="ps-3">Mobil</th><?php for ($i = 1; $i <= 7; $i++): ?><th>n<?= $i ?></th><?php endfor; ?></tr></thead>
                        <tbody>
                            <?php foreach ($normalisasi as $baris): ?>
                                <tr>
                                    <td class="ps-3 fw-semibold"><?= e($baris['nama_mobil']) ?></td>
                                    <?php for ($i = 1; $i <= 7; $i++): ?><td><?= nf($baris['n' . $i], 6) ?></td><?php endfor; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php $content = ob_get_clean(); include __DIR__ . '/../templates/layout_dashboard.php';
