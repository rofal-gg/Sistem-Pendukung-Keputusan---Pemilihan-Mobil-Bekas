<?php

$title = 'Form Mobil Saya';
$userId = (int) user()['id'];
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;
$item = $id ? one('SELECT * FROM mobil WHERE id = ? AND user_id = ?', [$id, $userId]) : null;
if ($id && !$item) {
    abortNotFound();
}

if (requestMethod() === 'POST') {
    $validasi = validasiMobil($userId, $id);
    if ($validasi['errors']) {
        setErrors($validasi['errors']);
        redirect($id ? 'saya/mobil/edit' : 'saya/mobil/create', $id ? ['id' => $id] : []);
    }
    $data = $validasi['data'];
    $data['updated_by'] = $userId;

    if ($id) {
        updateRow('mobil', $data, 'id = ? AND user_id = ?', [$id, $userId]);
        audit('UPDATE', [
            'entity_type' => 'mobil',
            'entity_id' => (string) $id,
            'old_values' => json_encode(['kode_alternatif' => $item['kode_alternatif'], 'nama_mobil' => $item['nama_mobil']]),
            'new_values' => json_encode(['kode_alternatif' => $data['kode_alternatif'], 'nama_mobil' => $data['nama_mobil']]),
            'detail' => 'Data mobil dan nilai diperbarui',
        ]);
        flash('success', 'Data mobil dan nilai diperbarui.');
    } else {
        $data['user_id'] = $userId;
        $data['created_by'] = $userId;
        $baruId = insertRow('mobil', $data);
        audit('CREATE', [
            'entity_type' => 'mobil',
            'entity_id' => (string) $baruId,
            'new_values' => json_encode(['kode_alternatif' => $data['kode_alternatif'], 'nama_mobil' => $data['nama_mobil']]),
            'detail' => 'Mobil saya ditambahkan',
        ]);
        flash('success', 'Mobil ditambahkan. Lengkapi nilai K1–K7 sebelum menghitung.');
    }
    redirect('saya/mobil');
}

$jenis = all('SELECT id, nama_jenis FROM jenis_mobil ORDER BY nama_jenis');
$kriteria = kriteriaSemua();
$action = u($id ? 'saya/mobil/edit' : 'saya/mobil/create', $id ? ['id' => $id] : []);
$method = $id ? 'PUT' : 'POST';
$cancel = u('saya/mobil');

ob_start(); ?>
<h5 class="section-title mb-3"><?= $item ? 'Ubah Mobil' : 'Tambah Mobil' ?></h5>
<?php include __DIR__ . '/../templates/mobil_form.php'; ?>
<?php $content = ob_get_clean(); include __DIR__ . '/../templates/layout_dashboard.php';
