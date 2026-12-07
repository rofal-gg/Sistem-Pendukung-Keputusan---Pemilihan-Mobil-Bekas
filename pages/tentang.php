<?php

$title = 'Metodologi';
$kriteria = kriteriaSemua();
$total = 0.0;
foreach ($kriteria as $k) {
    $total += (float) $k['bobot'];
}

$range = rangeKriteria(null);
$aturan = [
    'K1' => ['Harga (juta rupiah)', 'Dipakai langsung. Semakin rendah harga, semakin baik (cost).'],
    'K2' => ['Tahun produksi', 'Dipakai langsung. Tahun lebih baru bernilai lebih besar.'],
    'K3' => ['Kapasitas mesin (cc)', 'Dipakai langsung. Kapasitas lebih besar bernilai lebih besar.'],
    'K4' => ['Kapasitas penumpang (orang)', 'Dipakai langsung. Kapasitas lebih besar bernilai lebih besar.'],
    'K5' => ['Jarak tempuh (km)', 'Dikonversi terbalik: ≤' . nf($range['k5_batas_1']) . ' = 5, ≤' . nf($range['k5_batas_2']) . ' = 4, ≤' . nf($range['k5_batas_3']) . ' = 3, ≤' . nf($range['k5_batas_4']) . ' = 2, >' . nf($range['k5_batas_4']) . ' = 1. Makin rendah km, makin besar nilainya.'],
    'K6' => ['Tahun produksi', 'Dikonversi: ≥' . (int) $range['k6_batas_1'] . ' = 5, ≥' . (int) $range['k6_batas_2'] . ' = 4, ≥' . (int) $range['k6_batas_3'] . ' = 3, <' . (int) $range['k6_batas_3'] . ' = 2.'],
    'K7' => ['Asuransi', 'Ya = ' . (int) $range['k7_ya'] . ', Tidak = ' . (int) $range['k7_tidak'] . '.'],
];

$contohNilai = [
    1 => ['x' => 85, 'd' => 479.957290, 'r' => 0.177099, 'c' => -0.037297],
    2 => ['x' => 2015, 'd' => 8312.668645, 'r' => 0.242401, 'c' => 0.047317],
    3 => ['x' => 1500, 'd' => 6764.613810, 'r' => 0.221742, 'c' => 0.017717],
    4 => ['x' => 7, 'd' => 26.532998, 'r' => 0.263822, 'c' => 0.035168],
    5 => ['x' => 3, 'd' => 14.317821, 'r' => 0.209529, 'c' => 0.035180],
    6 => ['x' => 4, 'd' => 16.941074, 'r' => 0.236113, 'c' => 0.036928],
    7 => ['x' => 3, 'd' => 19.416488, 'r' => 0.154508, 'c' => 0.008761],
];

$sukuBenefit = [];
$sukuCost = [];
foreach ($kriteria as $index => $k) {
    $bagian = nf((float) $k['bobot'], 4) . ' × x*<sub>' . ($index + 1) . '</sub>';
    if ($k['jenis'] === 'benefit') {
        $sukuBenefit[] = $bagian;
    } else {
        $sukuCost[] = $bagian;
    }
}
$rumusYi = ($sukuBenefit ? implode(' + ', $sukuBenefit) : '0') . ' − (' . ($sukuCost ? implode(' + ', $sukuCost) : '0') . ')';

ob_start(); ?>
<div class="container">
    <div class="text-center mb-4">
        <h3 class="section-title">Metode MOORA</h3>
        <p class="text-secondary small mb-0">Multi-Objective Optimization on the basis of Ratio Analysis</p>
    </div>

    <div class="card card-soft mb-3">
        <div class="card-header">Alur perhitungan dari input hingga peringkat</div>
        <div class="card-body p-4">
            <p class="small">
                MOORA mengubah tujuh kriteria dengan satuan berbeda menjadi satu skor preferensi <strong>Yi</strong>.
                Prosesnya dilakukan empat tahap: data mobil diinputkan, nilai kriteria disusun menjadi matriks keputusan,
                setiap kolom dinormalisasi, lalu setiap baris dijumlahkan menjadi Yi dan diurutkan.
            </p>
            <div class="row g-2 small">
                <div class="col-md-3"><span class="badge badge-benefit rounded-pill me-2">1</span> Input mobil &amp; penilaian K1–K7</div>
                <div class="col-md-3"><span class="badge badge-benefit rounded-pill me-2">2</span> Matriks keputusan X</div>
                <div class="col-md-3"><span class="badge badge-benefit rounded-pill me-2">3</span> Normalisasi per kriteria</div>
                <div class="col-md-3"><span class="badge badge-benefit rounded-pill me-2">4</span> Skor Yi &amp; peringkat</div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card card-soft h-100">
                <div class="card-header">Tahap 1 — Dari input mobil menjadi nilai kriteria</div>
                <div class="card-body p-4">
                    <p class="small">
                        Setiap mobil yang diinputkan menghasilkan tujuh nilai kriteria. K1–K4 diambil langsung dari
                        kolom yang diisi pada form, sedangkan K5–K7 dihitung otomatis dari jarak tempuh, tahun produksi,
                        dan asuransi. Jenis dan bobot kriteria mengikuti jurnal acuan serta tidak dapat diubah,
                        tetapi ambang konversi K5–K7 dapat diatur pada menu Range Kriteria (global oleh admin, override per pengguna).
                    </p>
                    <div class="table-responsive">
                        <table class="table table-modern small mb-0 align-top">
                            <thead>
                                <tr><th>Kode</th><th>Kriteria</th><th>Sumber input</th><th>Aturan penilaian</th><th>Jenis</th><th class="text-end">Bobot</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($kriteria as $index => $k): ?>
                                    <?php $i = $index + 1; $info = $aturan[$k['kode_kriteria']] ?? ['-', '-']; ?>
                                    <tr>
                                        <td><span class="badge text-bg-light">K<?= $i ?></span></td>
                                        <td class="fw-semibold"><?= e($k['nama_kriteria']) ?></td>
                                        <td><?= e($info[0]) ?></td>
                                        <td class="text-secondary"><?= e($info[1]) ?></td>
                                        <td><span class="badge <?= $k['jenis'] === 'cost' ? 'badge-cost' : 'badge-benefit' ?>"><?= e($k['jenis']) ?></span></td>
                                        <td class="text-end fw-semibold"><?= nf($k['bobot'], 4) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <tr class="table-light fw-bold">
                                    <td colspan="5">Total bobot</td>
                                    <td class="text-end"><?= nf($total, 4) ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <p class="footer-note small mb-0 mt-3">
                        Perhatikan K5: nilai dihitung <strong>terbalik</strong> terhadap jarak tempuh. Mobil dengan km lebih rendah
                        mendapat nilai lebih besar, sehingga kriteria ini bernilai benefit.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card card-soft h-100">
                <div class="card-header">Tahap 2 — Matriks keputusan &amp; normalisasi</div>
                <div class="card-body p-4">
                    <p class="small mb-3">
                        Matriks keputusan <strong>X</strong> berisi baris alternatif mobil dan kolom K1–K7.
                        Nilai <em>x<sub>ij</sub></em> adalah nilai kriteria ke-<em>j</em> pada mobil ke-<em>i</em>.
                        Untuk A01 Suzuki APV, dengan range awal barisnya adalah: 85, 2015, 1500, 7, 3, 4, 3.
                    </p>
                    <div class="p-3 border rounded-3 bg-light small mb-3">
                        <div class="fw-semibold mb-2">Penyebut normalisasi per kolom</div>
                        <div>d<sub>j</sub> = √(Σ x<sub>ij</sub>²) &nbsp; untuk i = 1 … n</div>
                        <div class="mt-2">x*<sub>ij</sub> = x<sub>ij</sub> / d<sub>j</sub></div>
                    </div>
                    <p class="small">
                        Penyebut dihitung <strong>per kolom kriteria</strong>, bukan per mobil. Setelah dibagi, semua nilai
                        berada dalam skala sebanding sehingga harga (juta), tahun, cc, dan skala 1–5 bisa dibandingkan.
                    </p>
                    <div class="small fw-semibold mb-2">Penyebut pada data publik bawaan</div>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($contohNilai as $i => $v): ?>
                            <span class="badge text-bg-light border fw-semibold">d<?= $i ?> = <?= nf($v['d'], 6) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-soft my-3">
        <div class="card-header">Tahap 3 — Dari nilai ternormalisasi menjadi Yi</div>
        <div class="card-body p-4">
            <p class="small">
                Nilai preferensi <strong>Yi</strong> adalah jumlah kontribusi seluruh kriteria <em>benefit</em> dikurangi
                kontribusi kriteria <em>cost</em>. Setiap kontribusi merupakan hasil kali bobot dengan nilai ternormalisasi.
            </p>
            <div class="p-3 border rounded-3 bg-light mb-3">
                <div class="small fw-semibold mb-2">Rumus umum</div>
                <div class="small">Yi = Σ<sub>benefit</sub> (w<sub>j</sub> × x*<sub>ij</sub>) − Σ<sub>cost</sub> (w<sub>j</sub> × x*<sub>ij</sub>)</div>
                <div class="small mt-3 fw-semibold mb-2">Rumus untuk tujuh kriteria di aplikasi ini</div>
                <div class="small">Yi = <?= $rumusYi ?></div>
            </div>
            <div class="row g-3 small">
                <div class="col-md-6">
                    <div class="fw-semibold mb-1">Tanda kontribusi</div>
                    <p class="text-secondary mb-0">
                        K2–K7 bertanda positif karena benefit: nilai ternormalisasi lebih besar menaikkan Yi.
                        K1 (Harga) bertanda negatif karena cost: harga lebih besar justru menurunkan Yi.
                        Inilah sebabnya K5 perlu dibuat terbalik — km rendah memberi nilai K5 besar dan menaikkan Yi.
                    </p>
                </div>
                <div class="col-md-6">
                    <div class="fw-semibold mb-1">Penentuan peringkat</div>
                    <p class="text-secondary mb-0">
                        Alternatif diurutkan dari Yi terbesar; Yi tertinggi mendapat peringkat 1. Jika dua mobil memiliki
                        Yi sama, urutan ditentukan oleh kode alternatif agar hasil tetap konsisten.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-soft mb-3">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>Tahap 4 — Contoh perhitungan lengkap: A01 Suzuki APV</span>
            <span class="badge badge-benefit rounded-pill">Data publik bawaan</span>
        </div>
        <div class="table-responsive">
            <table class="table table-modern small mb-0 align-middle">
                <thead>
                    <tr>
                        <th class="ps-4">Kriteria</th><th class="text-end">Nilai x<sub>i</sub></th><th class="text-end">d<sub>j</sub></th>
                        <th class="text-end">x*<sub>ij</sub></th><th class="text-end">Bobot bertanda</th><th class="text-end pe-4">Kontribusi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($kriteria as $index => $k): ?>
                        <?php $i = $index + 1; $v = $contohNilai[$i]; ?>
                        <tr>
                            <td class="ps-4 fw-semibold">K<?= $i ?> <?= e($k['nama_kriteria']) ?></td>
                            <td class="text-end"><?= nf($v['x'], 0) ?></td>
                            <td class="text-end text-secondary"><?= nf($v['d'], 6) ?></td>
                            <td class="text-end"><?= nf($v['r'], 6) ?></td>
                            <td class="text-end"><?= $k['jenis'] === 'benefit' ? '+' : '−' ?> <?= nf(abs((float) $k['bobot']), 4) ?></td>
                            <td class="text-end pe-4 fw-semibold <?= $v['c'] < 0 ? 'text-danger' : 'text-success' ?>"><?= nf($v['c'], 6) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr class="table-light fw-bold">
                        <td class="ps-4" colspan="5">Nilai preferensi Yi</td>
                        <td class="text-end pe-4 text-success">0,14377288</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="card-body p-4 pt-3">
            <p class="footer-note small mb-0">
                Angka pada tabel dibulatkan menjadi enam desimal; Yi dihitung dari nilai penuh sebelum pembulatan.
                Contoh angka di atas memakai range awal: K5 = 3 karena jarak tempuh 60.000 km masuk rentang ≤70.000 km, K6 = 4 karena tahun produksi 2015,
                dan K7 = 3 karena mobil tidak berasuransi. Nilai pada tabel aturan dan contoh dapat berubah bila range diubah di menu Range Kriteria.
                Penjumlahan kontribusi yang sudah dibulatkan dapat berbeda beberapa digit terakhir dari Yi yang ditampilkan.
            </p>
        </div>
    </div>

    <p class="footer-note text-center mb-0">
        Sumber: jurnal Freddyandika dkk. (2024) tentang pemilihan mobil bekas berkualitas dengan metode MOORA.
    </p>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../templates/layout_public.php';
