<?php

$title = 'Form Jenis Mobil';
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;
$item = $id ? one('SELECT * FROM jenis_mobil WHERE id = ?', [$id]) : null;
if ($id && !$item) {
    abortNotFound();
}

if (requestMethod() === 'POST') {
    $errors = [];
    $kode = trim((string) input('kode_jenis'));
    $nama = trim((string) input('nama_jenis'));

    if ($kode === '' || mb_strlen($kode) > 20) {
        $errors[] = 'Kode jenis wajib diisi maksimal 20 karakter.';
    } else {
        $ada = one('SELECT id FROM jenis_mobil WHERE kode_jenis = ?', [$kode]);
        if ($ada && (!$id || (int) $ada['id'] !== $id)) {
            $errors[] = 'Kode jenis sudah digunakan.';
        }
    }
    if ($nama === '' || mb_strlen($nama) > 100) {
        $errors[] = 'Nama jenis wajib diisi maksimal 100 karakter.';
    }

    if ($errors) {
        setErrors($errors);
        redirect($id ? 'admin/jenis-mobil/edit' : 'admin/jenis-mobil/create', $id ? ['id' => $id] : []);
    }

    $actor = (int) user()['id'];
    if ($id) {
        updateRow('jenis_mobil', [
            'kode_jenis' => $kode,
            'nama_jenis' => $nama,
            'updated_by' => $actor,
        ], 'id = ?', [$id]);
        audit('UPDATE', [
            'entity_type' => 'jenis_mobil',
            'entity_id' => (string) $id,
            'old_values' => json_encode($item),
            'new_values' => json_encode(['kode_jenis' => $kode, 'nama_jenis' => $nama]),
            'detail' => 'Jenis mobil diperbarui',
        ]);
        flash('success', 'Jenis mobil diperbarui.');
    } else {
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
    }
    redirect('admin/jenis-mobil');
}

ob_start(); ?>
<div class="card card-soft" style="max-width: 560px">
    <div class="card-header"><?= $item ? 'Ubah Jenis Mobil' : 'Tambah Jenis Mobil' ?></div>
    <div class="card-body p-4">
        <form method="post" action="<?= e(u($id ? 'admin/jenis-mobil/edit' : 'admin/jenis-mobil/create', $id ? ['id' => $id] : [])) ?>">
            <?= csrfField() ?>
            <div class="mb-3">
                <label class="form-label">Kode jenis</label>
                <input name="kode_jenis" class="form-control" value="<?= e(old('kode_jenis', $item['kode_jenis'] ?? '')) ?>" placeholder="J5" required>
            </div>
            <div class="mb-4">
                <label class="form-label">Nama jenis</label>
                <input name="nama_jenis" class="form-control" value="<?= e(old('nama_jenis', $item['nama_jenis'] ?? '')) ?>" placeholder="Wagon" required>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary rounded-3 px-4">Simpan</button>
                <a href="<?= e(u('admin/jenis-mobil')) ?>" class="btn btn-outline-secondary rounded-3 px-4">Batal</a>
            </div>
        </form>
    </div>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../templates/layout_dashboard.php';
