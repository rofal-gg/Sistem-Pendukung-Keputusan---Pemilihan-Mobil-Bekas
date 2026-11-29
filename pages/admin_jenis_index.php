<?php

$title = 'Jenis Mobil';

if (requestMethod() === 'POST') {
    $errors = [];
    $kode = trim((string) input('kode_jenis'));
    $nama = trim((string) input('nama_jenis'));

    if ($kode === '' || mb_strlen($kode) > 20) {
        $errors[] = 'Kode jenis wajib diisi maksimal 20 karakter.';
    } elseif (one('SELECT id FROM jenis_mobil WHERE kode_jenis = ?', [$kode])) {
        $errors[] = 'Kode jenis sudah digunakan.';
    }
    if ($nama === '' || mb_strlen($nama) > 100) {
        $errors[] = 'Nama jenis wajib diisi maksimal 100 karakter.';
    }

    if ($errors) {
        setErrors($errors);
        redirect('admin/jenis-mobil');
    }

    $actor = (int) user()['id'];
    $baruId = insertRow('jenis_mobil', [
        'kode_jenis' => $kode,
        'nama_jenis' => $nama,
        'created_by' => $actor,
        'updated_by' => $actor,
    ]);
    audit('CREATE', [
        'entity_type' => 'jenis_mobil',
        'entity_id' => (string) $baruId,
        'new_values' => json_encode(['kode_jenis' => $kode, 'nama_jenis' => $nama]),
        'detail' => 'Jenis mobil ditambahkan',
    ]);
    flash('success', 'Jenis mobil ditambahkan.');
    redirect('admin/jenis-mobil');
}

$jenis = all('SELECT j.*, (SELECT COUNT(*) FROM mobil m WHERE m.id_jenis_mobil = j.id) AS mobil_count FROM jenis_mobil j ORDER BY kode_jenis');

ob_start(); ?>
<div class="d-flex justify-content-between align-items-end mb-3">
    <div>
        <h5 class="section-title mb-1">Jenis Mobil</h5>
        <p class="text-secondary small mb-0">Kategori kendaraan (entitas JL pada ERD revisi).</p>
    </div>
    <a href="<?= e(u('admin/jenis-mobil/create')) ?>" class="btn btn-primary btn-sm rounded-3">
        <i class="bi bi-plus-lg me-1"></i> Tambah
    </a>
</div>

<div class="card card-soft">
    <div class="table-responsive">
        <table class="table table-modern mb-0 align-middle">
            <thead><tr><th class="ps-4">Kode</th><th>Nama jenis</th><th>Jumlah mobil</th><th class="text-end pe-4">Aksi</th></tr></thead>
            <tbody>
                <?php if ($jenis): ?>
                    <?php foreach ($jenis as $j): ?>
                        <tr>
                            <td class="ps-4"><span class="badge text-bg-light"><?= e($j['kode_jenis']) ?></span></td>
                            <td class="fw-semibold"><?= e($j['nama_jenis']) ?></td>
                            <td><?= e($j['mobil_count']) ?></td>
                            <td class="text-end pe-4">
                                <a href="<?= e(u('admin/jenis-mobil/edit', ['id' => $j['id']])) ?>" class="btn btn-sm btn-outline-primary rounded-3">Ubah</a>
                                <form method="post" action="<?= e(u('admin/jenis-mobil/delete', ['id' => $j['id']])) ?>" class="d-inline" onsubmit="return confirm('Hapus jenis ini?')">
                                    <?= csrfField() ?>
                                    <button class="btn btn-sm btn-outline-danger rounded-3" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="4" class="empty-state">Belum ada jenis mobil.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../templates/layout_dashboard.php';
