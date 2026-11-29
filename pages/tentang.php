<?php

$title = 'Metodologi';
$kriteria = kriteriaSemua();
$total = 0.0;
foreach ($kriteria as $k) {
    $total += (float) $k['bobot'];
}

ob_start(); ?>
<div class="container">
    <div class="text-center mb-4">
        <h3 class="section-title">Metode MOORA</h3>
        <p class="text-secondary small mb-0">Multi-Objective Optimization on the basis of Ratio Analysis</p>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card card-soft h-100">
                <div class="card-header">Ringkasan metode</div>
                <div class="card-body p-4">
                    <p class="small">
                        MOORA menyelesaikan persoalan multikriteria dengan menormalisasi setiap kolom kriteria
                        menggunakan akar jumlah kuadrat, lalu menjumlahkan nilai benefit tertimbang dan mengurangi nilai cost tertimbang.
                    </p>
                    <ol class="small">
                        <li class="mb-2">Matriks keputusan X berisi nilai setiap mobil pada setiap kriteria.</li>
                        <li class="mb-2">Penyebut normalisasi: d<sub>j</sub> = √(Σx<sub>ij</sub>²).</li>
                        <li class="mb-2">Nilai ternormalisasi: x*<sub>ij</sub> = x<sub>ij</sub> / d<sub>j</sub>.</li>
                        <li class="mb-2">Nilai preferensi: Yi = Σ benefit × bobot × x* − Σ cost × bobot × x*.</li>
                        <li>Peringkat: Yi terbesar menduduki peringkat pertama.</li>
                    </ol>
                    <p class="footer-note mb-0">
                        Sumber: jurnal Freddyandika dkk. (2024) tentang pemilihan mobil bekas berkualitas dengan MOORA.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card card-soft h-100">
                <div class="card-header">Kriteria &amp; bobot sesuai jurnal</div>
                <div class="table-responsive">
                    <table class="table table-modern small mb-0">
                        <thead><tr><th>Kode</th><th>Kriteria</th><th>Jenis</th><th class="text-end">Bobot</th></tr></thead>
                        <tbody>
                            <?php foreach ($kriteria as $k): ?>
                                <tr>
                                    <td><?= e($k['kode_kriteria']) ?></td>
                                    <td><?= e($k['nama_kriteria']) ?></td>
                                    <td><span class="badge <?= $k['jenis'] === 'cost' ? 'badge-cost' : 'badge-benefit' ?>"><?= e($k['jenis']) ?></span></td>
                                    <td class="text-end fw-semibold"><?= nf($k['bobot'], 4) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <tr class="fw-bold table-light">
                                <td colspan="3">Total</td>
                                <td class="text-end"><?= nf($total, 4) ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../templates/layout_public.php';
