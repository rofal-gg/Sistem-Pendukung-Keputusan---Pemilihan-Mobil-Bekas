<?php

$title = 'Mobil Saya';
$userId = (int) user()['id'];

if (requestMethod() === 'POST') {
    $validasi = validasiMobil($userId);
    if ($validasi['errors']) {
        setErrors($validasi['errors']);
        redirect('saya/mobil');
    }
    $data = $validasi['data'];
    $data['user_id'] = $userId;
    $data['created_by'] = $userId;
    $data['updated_by'] = $userId;
    $baruId = insertRow('mobil', $data);
    audit('CREATE', [
        'entity_type' => 'mobil',
        'entity_id' => (string) $baruId,
        'new_values' => json_encode(['kode_alternatif' => $data['kode_alternatif'], 'nama_mobil' => $data['nama_mobil']]),
        'detail' => 'Mobil saya ditambahkan',
    ]);
    flash('success', 'Mobil ditambahkan. Lengkapi nilai K1–K7 sebelum menghitung.');
    redirect('saya/mobil');
}

$mobil = all('SELECT m.*, j.nama_jenis FROM mobil m JOIN jenis_mobil j ON j.id = m.id_jenis_mobil WHERE m.user_id = ? ORDER BY m.kode_alternatif', [$userId]);

ob_start(); ?>
<div class="d-flex justify-content-between align-items-end mb-3">
    <div>
        <h5 class="section-title mb-1">Mobil Saya</h5>
        <p class="text-secondary small mb-0">Data alternatif milik Anda, terpisah dari data publik.</p>
    </div>
    <a href="<?= e(u('saya/mobil/create')) ?>" class="btn btn-primary btn-sm rounded-3">
        <i class="bi bi-plus-lg me-1"></i> Tambah Mobil
    </a>
</div>

<div class="card card-soft">
    <div class="table-responsive">
        <table class="table table-modern mb-0 align-middle small">
            <thead>
                <tr>
                    <th class="ps-4">Kode</th><th>Mobil</th><th>Jenis</th><th>Tahun</th>
                    <th>Harga</th><th>Kapasitas Mesin</th><th>Kapasitas Penumpang</th>
                    <th>Jarak Tempuh</th><th>Transmisi</th><th>Kepemilikan</th><th>Asuransi</th>
                    <th>Nilai K1–K7</th><th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($mobil): ?>
                    <?php foreach ($mobil as $m): ?>
                        <?php $lengkap = true; for ($i = 1; $i <= 7; $i++) { if ($m['n' . $i] === null) { $lengkap = false; break; } } ?>
                        <tr>
                            <td class="ps-4"><span class="badge text-bg-light"><?= e($m['kode_alternatif']) ?></span></td>
                            <td class="fw-semibold"><?= e($m['nama_mobil']) ?><div class="text-secondary"><?= e($m['merek']) ?></div></td>
                            <td><?= e($m['nama_jenis']) ?></td>
                            <td><?= e($m['tahun_produksi']) ?></td>
                            <td><?= nf($m['harga_juta'], 0) ?> jt</td>
                            <td><?= nf($m['kapasitas_mesin_cc'], 0) ?> cc</td>
                            <td><?= e($m['kapasitas_penumpang']) ?> orang</td>
                            <td><?= nf($m['jarak_tempuh_km'], 0) ?> km</td>
                            <td><?= e($m['transmisi']) ?></td>
                            <td><?= e($m['kepemilikan']) ?></td>
                            <td><?= e($m['asuransi']) ?></td>
                            <td><span class="badge <?= $lengkap ? 'badge-benefit' : 'badge-cost' ?>"><?= $lengkap ? 'Lengkap' : 'Belum lengkap' ?></span></td>
                            <td class="text-end pe-4">
                                <a href="<?= e(u('saya/mobil/edit', ['id' => $m['id']])) ?>" class="btn btn-sm btn-outline-primary rounded-3">Ubah</a>
                                <form method="post" action="<?= e(u('saya/mobil/delete', ['id' => $m['id']])) ?>" class="d-inline" onsubmit="return confirm('Hapus mobil ini?')">
                                    <?= csrfField() ?>
                                    <button class="btn btn-sm btn-outline-danger rounded-3" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="13" class="empty-state">Belum ada mobil. Tambahkan mobil pertama Anda.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../templates/layout_dashboard.php';
