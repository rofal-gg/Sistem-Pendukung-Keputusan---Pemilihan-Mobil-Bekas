<?php

$title = 'Kriteria';
$kriteria = kriteriaSemua();
$total = 0.0;
foreach ($kriteria as $k) {
    $total += (float) $k['bobot'];
}

ob_start(); ?>
<div class="d-flex justify-content-between align-items-end mb-3">
    <div>
        <h5 class="section-title mb-1">Kriteria &amp; Bobot</h5>
        <p class="text-secondary small mb-0">Nama, jenis, dan bobot mengikuti jurnal acuan dan tidak dapat diubah. Ambang konversi K5–K7 diatur di menu Range Kriteria.</p>
    </div>
    <span class="badge badge-benefit rounded-pill">Terkunci</span>
</div>

<div class="card card-soft">
    <div class="table-responsive">
        <table class="table table-modern mb-0 align-middle small">
            <thead><tr><th class="ps-4">Kode</th><th>Kriteria</th><th>Jenis</th><th>Satuan</th><th class="text-end">Bobot</th><th class="text-end pe-4">Persentase</th></tr></thead>
            <tbody>
                <?php foreach ($kriteria as $k): ?>
                    <tr>
                        <td class="ps-4"><span class="badge text-bg-light"><?= e($k['kode_kriteria']) ?></span></td>
                        <td class="fw-semibold"><?= e($k['nama_kriteria']) ?></td>
                        <td><span class="badge <?= $k['jenis'] === 'cost' ? 'badge-cost' : 'badge-benefit' ?>"><?= e($k['jenis']) ?></span></td>
                        <td><?= e($k['satuan']) ?></td>
                        <td class="text-end"><?= nf($k['bobot'], 4) ?></td>
                        <td class="text-end pe-4 fw-semibold"><?= nf((float) $k['bobot'] * 100, 2) ?>%</td>
                    </tr>
                <?php endforeach; ?>
                <tr class="table-light fw-bold">
                    <td colspan="4" class="ps-4">Total</td>
                    <td class="text-end"><?= nf($total, 4) ?></td>
                    <td class="text-end pe-4"><?= nf($total * 100, 2) ?>%</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../templates/layout_dashboard.php';
