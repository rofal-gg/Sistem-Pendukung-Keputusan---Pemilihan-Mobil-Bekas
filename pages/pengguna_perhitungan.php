<?php

$title = 'Hitung MOORA Saya';
$userId = (int) user()['id'];

if (requestMethod() === 'POST') {
    $hasilHitung = hitungMoora($userId);
    if (!$hasilHitung['ok']) {
        audit('CALC_FAIL', ['status' => 'failure', 'detail' => $hasilHitung['error']]);
        flash('error', $hasilHitung['error']);
        redirect('saya/perhitungan');
    }
    flash('success', 'Perhitungan berhasil. ' . $hasilHitung['jumlah'] . ' alternatif telah diperingkat.');
    redirect('saya/hasil/show', ['kode' => $hasilHitung['kode']]);
}

$hasil = hasilTerakhir($userId);

ob_start(); ?>
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card card-soft h-100">
            <div class="card-header">Jalankan perhitungan</div>
            <div class="card-body p-4">
                <p class="small text-secondary">
                    MOORA akan dihitung hanya dari mobil milik Anda. Pastikan nilai K1–K7 sudah lengkap.
                </p>
                <form method="post" action="<?= e(u('saya/perhitungan')) ?>">
                    <?= csrfField() ?>
                    <button type="submit" class="btn btn-primary w-100 rounded-3 py-2 fw-semibold">
                        <i class="bi bi-calculator me-1"></i> Hitung Sekarang
                    </button>
                </form>
                <?php if ($hasil): ?>
                    <a href="<?= e(u('saya/hasil/show', ['kode' => $hasil[0]['kode_perhitungan']])) ?>" class="btn btn-outline-primary w-100 mt-2 rounded-3">
                        Lihat hasil terakhir
                    </a>
                <?php endif; ?>
                <p class="footer-note mt-3 mb-0">Bobot kriteria mengikuti jurnal dan tidak dapat diubah.</p>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card card-soft h-100">
            <div class="card-header">Hasil terakhir Anda</div>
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
                            <tr><td colspan="4" class="empty-state">Belum ada hasil perhitungan.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../templates/layout_dashboard.php';
