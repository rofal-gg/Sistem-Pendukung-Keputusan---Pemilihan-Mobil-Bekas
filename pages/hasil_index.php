<?php

$title = 'Hasil Peringkat';
$hasil = hasilTerakhir(null);
$kode = $hasil ? $hasil[0]['kode_perhitungan'] : null;

ob_start(); ?>
<div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
        <div>
            <h3 class="section-title mb-1">Hasil Peringkat MOORA</h3>
            <p class="text-secondary small mb-0">Data publik · diurutkan dari nilai preferensi Yi tertinggi</p>
        </div>
        <?php if ($kode): ?>
            <a href="<?= e(u('hasil/show', ['kode' => $kode])) ?>" class="btn btn-outline-primary btn-sm rounded-3">
                <i class="bi bi-eye me-1"></i> Detail perhitungan
            </a>
        <?php endif; ?>
    </div>

    <?php include __DIR__ . '/../templates/alerts.php'; ?>

    <div class="card card-soft">
        <div class="card-body p-0">
            <?php if ($hasil): ?>
                <div class="table-responsive">
                    <table class="table table-modern mb-0 align-middle">
                        <thead>
                            <tr>
                                <th class="ps-4">Peringkat</th>
                                <th>Kode</th>
                                <th>Mobil</th>
                                <th>Merek</th>
                                <th>Tahun</th>
                                <th class="text-end pe-4">Nilai Yi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($hasil as $item): ?>
                                <tr>
                                    <td class="ps-4"><span class="rank rank-<?= (int) $item['peringkat'] ?>"><?= (int) $item['peringkat'] ?></span></td>
                                    <td><span class="badge text-bg-light"><?= e($item['kode_alternatif']) ?></span></td>
                                    <td>
                                        <a class="fw-semibold text-decoration-none" href="<?= e(u('mobil/show', ['id' => $item['id_mobil']])) ?>">
                                            <?= e($item['nama_mobil']) ?>
                                        </a>
                                    </td>
                                    <td><?= e($item['merek']) ?></td>
                                    <td><?= e($item['tahun_produksi']) ?></td>
                                    <td class="text-end pe-4 fw-bold text-success"><?= nf($item['nilai_yi'], 8) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-inbox d-block mb-3"></i>
                    <h6>Belum ada hasil perhitungan</h6>
                    <p class="small mb-0">Hasil akan muncul setelah Admin menjalankan perhitungan MOORA.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../templates/layout_public.php';
