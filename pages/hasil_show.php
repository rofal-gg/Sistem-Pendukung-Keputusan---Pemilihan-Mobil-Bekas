<?php

$title = 'Detail Hasil';
$kode = $_GET['kode'] ?? '';
$hasil = hasilByKode($kode, null);
if (!$hasil) {
    abortNotFound();
}
$tanggal = $hasil[0]['tanggal'];
$tahapan = detailHitung(null, $kode);
$penyebut = $tahapan['penyebut'];
$normalisasi = $tahapan['normalisasi'];

ob_start(); ?>
<div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
        <div>
            <h3 class="section-title mb-1">Detail Perhitungan MOORA</h3>
            <p class="text-secondary small mb-0">
                Kode <?= e($kode) ?> · <?= e(tgl($tanggal)) ?> · <?= count($hasil) ?> alternatif
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= e(u('hasil')) ?>" class="btn btn-outline-secondary btn-sm rounded-3">Kembali</a>
            <button class="btn btn-primary btn-sm rounded-3" onclick="window.print()">
                <i class="bi bi-printer me-1"></i> Cetak
            </button>
        </div>
    </div>

    <ul class="nav nav-pills gap-2 mb-3" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active rounded-3" data-bs-toggle="pill" data-bs-target="#peringkat">Peringkat</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-3" data-bs-toggle="pill" data-bs-target="#tahapan">Matriks &amp; Normalisasi</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-3" data-bs-toggle="pill" data-bs-target="#rumus">Penjelasan Rumus</button>
        </li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="peringkat">
            <div class="card card-soft">
                <div class="table-responsive">
                    <table class="table table-modern mb-0 align-middle">
                        <thead>
                            <tr>
                                <th class="ps-4">Peringkat</th><th>Kode</th><th>Mobil</th><th>Merek</th>
                                <th class="text-end pe-4">Nilai Yi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($hasil as $item): ?>
                                <tr>
                                    <td class="ps-4"><span class="rank rank-<?= (int) $item['peringkat'] ?>"><?= (int) $item['peringkat'] ?></span></td>
                                    <td><?= e($item['kode_alternatif']) ?></td>
                                    <td><a href="<?= e(u('mobil/show', ['id' => $item['id_mobil']])) ?>" class="text-decoration-none fw-semibold"><?= e($item['nama_mobil']) ?></a></td>
                                    <td><?= e($item['merek']) ?></td>
                                    <td class="text-end pe-4 fw-bold text-success"><?= nf($item['nilai_yi'], 8) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="tahapan">
            <div class="card card-soft mb-3">
                <div class="card-header">1. Penyebut normalisasi (d<sub>j</sub> = √(Σx²))</div>
                <div class="card-body p-3">
                    <?php if ($penyebut): ?>
                        <div class="row g-2">
                            <?php for ($i = 1; $i <= 7; $i++): ?>
                                <div class="col-6 col-md-3 col-lg-auto">
                                    <span class="badge text-bg-light border fw-semibold">d<?= $i ?> = <?= nf($penyebut[$i], 4) ?></span>
                                </div>
                            <?php endfor; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-secondary small mb-0">Penyebut belum tersedia.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card card-soft">
                <div class="card-header">2. Matriks ternormalisasi (x*<sub>ij</sub> = x<sub>ij</sub> / d<sub>j</sub>)</div>
                <div class="table-responsive">
                    <table class="table table-modern small mb-0">
                        <thead><tr><th class="ps-4">Mobil</th><th>n1</th><th>n2</th><th>n3</th><th>n4</th><th>n5</th><th>n6</th><th>n7</th></tr></thead>
                        <tbody>
                            <?php foreach ($normalisasi as $baris): ?>
                                <tr>
                                    <td class="ps-4 fw-semibold"><?= e($baris['nama_mobil']) ?></td>
                                    <?php for ($i = 1; $i <= 7; $i++): ?>
                                        <td><?= nf($baris['n' . $i], 6) ?></td>
                                    <?php endfor; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="rumus">
            <div class="card card-soft p-4">
                <h6 class="section-title">Tahapan MOORA</h6>
                <ol class="mb-0 text-secondary">
                    <li class="mb-2">Matriks keputusan berisi nilai tujuh kriteria untuk setiap alternatif mobil.</li>
                    <li class="mb-2">Penyebut normalisasi dihitung per kriteria: d<sub>j</sub> = √(Σx<sub>ij</sub>²).</li>
                    <li class="mb-2">Nilai dinormalisasi: x*<sub>ij</sub> = x<sub>ij</sub> / d<sub>j</sub>.</li>
                    <li class="mb-2">Nilai preferensi: Yi = Σ(bobot benefit × x*) − Σ(bobot cost × x*). K1 (Harga) bertanda negatif; K2–K7 positif.</li>
                    <li>Peringkat diurutkan dari Yi terbesar; jika sama, kode alternatif terkecil didahulukan.</li>
                </ol>
                <p class="footer-note mt-3 mb-0">Bobot dan jenis kriteria dibaca langsung dari tabel kriteria, sehingga tidak ditulis sebagai konstanta di dalam view.</p>
            </div>
        </div>
    </div>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../templates/layout_public.php';
