<?php

$title = 'Hitung MOORA';

if (requestMethod() === 'POST') {
    $hasilHitung = hitungMoora(null);
    if (!$hasilHitung['ok']) {
        audit('CALC_FAIL', ['status' => 'failure', 'detail' => $hasilHitung['error']]);
        flash('error', $hasilHitung['error']);
        redirect('admin/perhitungan');
    }
    flash('success', 'Perhitungan berhasil. ' . $hasilHitung['jumlah'] . ' alternatif telah diperingkat.');
    redirect('hasil/show', ['kode' => $hasilHitung['kode']]);
}

$hasil = hasilTerakhir(null);

ob_start(); ?>
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card card-soft h-100">
            <div class="card-header">Jalankan perhitungan</div>
            <div class="card-body p-4">
                <p class="small text-secondary">
                    Sistem akan memvalidasi nilai K1–K7 untuk seluruh mobil publik, menghitung Yi,
                    lalu menyimpan hasil dan peringkat.
                </p>
                <form method="post" action="<?= e(u('admin/perhitungan')) ?>">
                    <?= csrfField() ?>
                    <button type="submit" class="btn btn-primary w-100 rounded-3 py-2 fw-semibold">
                        <i class="bi bi-calculator me-1"></i> Hitung Sekarang
                    </button>
                </form>
                <p class="footer-note mt-3 mb-0">Metode: MOORA · Kriteria: 7 · Data: publik</p>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card card-soft h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Hasil terakhir</span>
                <?php if ($hasil): ?>
                    <a href="<?= e(u('hasil/show', ['kode' => $hasil[0]['kode_perhitungan']])) ?>" class="btn btn-sm btn-outline-primary rounded-3">Lihat detail</a>
                <?php endif; ?>
            </div>
            <div class="table-responsive">
                <table class="table table-modern mb-0 align-middle small">
                    <thead><tr><th class="ps-4">Peringkat</th><th>Mobil</th><th>Merek</th><th class="text-end pe-4">Yi</th></tr></thead>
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
                            <tr><td colspan="4" class="empty-state">Belum ada perhitungan.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../templates/layout_dashboard.php';
