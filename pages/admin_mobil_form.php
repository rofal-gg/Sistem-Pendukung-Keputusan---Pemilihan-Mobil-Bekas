<?php

$title = 'Form Mobil Publik';
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;
$item = $id ? one('SELECT * FROM mobil WHERE id = ? AND user_id IS NULL', [$id]) : null;
if ($id && !$item) {
    abortNotFound();
}

if (requestMethod() === 'POST') {
    $validasi = validasiMobil(null, $id);
    if ($validasi['errors']) {
        setErrors($validasi['errors']);
        redirect($id ? 'admin/mobil/edit' : 'admin/mobil/create', $id ? ['id' => $id] : []);
    }
    $data = $validasi['data'];
    $actor = (int) user()['id'];
    $data['updated_by'] = $actor;

    if ($id) {
        $data['user_id'] = null;
        updateRow('mobil', $data, 'id = ? AND user_id IS NULL', [$id]);
        audit('UPDATE', [
            'entity_type' => 'mobil',
            'entity_id' => (string) $id,
            'old_values' => json_encode(['kode_alternatif' => $item['kode_alternatif'], 'nama_mobil' => $item['nama_mobil']]),
            'new_values' => json_encode(['kode_alternatif' => $data['kode_alternatif'], 'nama_mobil' => $data['nama_mobil']]),
            'detail' => 'Mobil publik diperbarui',
        ]);
        flash('success', 'Mobil publik diperbarui.');
    } else {
        $data['user_id'] = null;
        $data['created_by'] = $actor;
        $baruId = insertRow('mobil', $data);
        audit('CREATE', [
            'entity_type' => 'mobil',
            'entity_id' => (string) $baruId,
            'new_values' => json_encode(['kode_alternatif' => $data['kode_alternatif'], 'nama_mobil' => $data['nama_mobil']]),
            'detail' => 'Mobil publik ditambahkan',
        ]);
        flash('success', 'Mobil publik ditambahkan.');
    }
    redirect('admin/mobil');
}

$jenis = all('SELECT id, nama_jenis FROM jenis_mobil ORDER BY nama_jenis');
$kriteria = kriteriaSemua();
$action = u($id ? 'admin/mobil/edit' : 'admin/mobil/create', $id ? ['id' => $id] : []);
$method = $id ? 'PUT' : 'POST';
$cancel = u('admin/mobil');

ob_start(); ?>
<h5 class="section-title mb-3"><?= $item ? 'Ubah Mobil Publik' : 'Tambah Mobil Publik' ?></h5>
<?php include __DIR__ . '/../templates/mobil_form.php'; ?>
<?php $content = ob_get_clean(); include __DIR__ . '/../templates/layout_dashboard.php';
