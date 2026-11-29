<?php

$title = 'Riwayat Saya';
$userId = (int) user()['id'];
$riwayat = riwayatHitung($userId);

ob_start(); ?>
<div class="card card-soft">
    <div class="card-header">Riwayat perhitungan Anda</div>
    <div class="table-responsive">
        <table class="table table-modern mb-0 align-middle small">
            <thead><tr><th class="ps-4">Kode perhitungan</th><th>Waktu</th><th>Jumlah hasil</th><th class="text-end pe-4">Aksi</th></tr></thead>
            <tbody>
                <?php if ($riwayat): ?>
                    <?php foreach ($riwayat as $row): ?>
                        <tr>
                            <td class="ps-4"><span class="badge text-bg-light"><?= e($row['kode_perhitungan']) ?></span></td>
                            <td><?= e(tgl($row['tanggal'])) ?></td>
                            <td><?= e($row['jumlah']) ?> mobil</td>
                            <td class="text-end pe-4">
                                <a href="<?= e(u('saya/hasil/show', ['kode' => $row['kode_perhitungan']])) ?>" class="btn btn-sm btn-outline-primary rounded-3">Detail</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="4" class="empty-state">Belum ada riwayat perhitungan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../templates/layout_dashboard.php';
