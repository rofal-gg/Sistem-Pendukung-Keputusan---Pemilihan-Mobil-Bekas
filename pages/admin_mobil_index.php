<?php

$title = 'Mobil Publik';

if (requestMethod() === 'POST') {
    $validasi = validasiMobil(null);
    if ($validasi['errors']) {
        setErrors($validasi['errors']);
        redirect('admin/mobil');
    }
    $data = $validasi['data'];
    $actor = (int) user()['id'];
    $data['user_id'] = null;
    $data['created_by'] = $actor;
    $data['updated_by'] = $actor;
    $baruId = insertRow('mobil', $data);
    audit('CREATE', [
        'entity_type' => 'mobil',
        'entity_id' => (string) $baruId,
        'new_values' => json_encode(['kode_alternatif' => $data['kode_alternatif'], 'nama_mobil' => $data['nama_mobil']]),
        'detail' => 'Mobil publik ditambahkan',
    ]);
    flash('success', 'Mobil publik ditambahkan.');
    redirect('admin/mobil');
}

$mobil = all('SELECT m.*, j.nama_jenis FROM mobil m JOIN jenis_mobil j ON j.id = m.id_jenis_mobil WHERE m.user_id IS NULL ORDER BY m.kode_alternatif');

ob_start(); ?>
<div class="d-flex justify-content-between align-items-end mb-3">
    <div>
        <h5 class="section-title mb-1">Mobil Publik</h5>
        <p class="text-secondary small mb-0">Data alternatif yang dipakai pada peringkat publik.</p>
    </div>
    <a href="<?= e(u('admin/mobil/create')) ?>" class="btn btn-primary btn-sm rounded-3">
        <i class="bi bi-plus-lg me-1"></i> Tambah Mobil
    </a>
</div>

<div class="card card-soft">
    <div class="table-responsive">
        <table class="table table-modern mb-0 align-middle small">
            <thead>
                <tr>
                    <th class="ps-4">Kode</th><th>Mobil</th><th>Jenis</th><th>Tahun</th>
                    <th>Harga</th><th>Nilai K1–K7</th><th class="text-end pe-4">Aksi</th>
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
                            <td>
                                <span class="badge <?= $lengkap ? 'badge-benefit' : 'badge-cost' ?>">
                                    <?= $lengkap ? 'Lengkap' : 'Belum lengkap' ?>
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <a href="<?= e(u('admin/mobil/edit', ['id' => $m['id']])) ?>" class="btn btn-sm btn-outline-primary rounded-3">Ubah</a>
                                <form method="post" action="<?= e(u('admin/mobil/delete', ['id' => $m['id']])) ?>" class="d-inline" onsubmit="return confirm('Hapus mobil ini?')">
                                    <?= csrfField() ?>
                                    <button class="btn btn-sm btn-outline-danger rounded-3" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="empty-state">Belum ada mobil publik.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../templates/layout_dashboard.php';
