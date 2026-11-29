<?php

requirePost();

$id = (int) ($_GET['id'] ?? 0);
$item = one('SELECT * FROM jenis_mobil WHERE id = ?', [$id]);
if (!$item) {
    abortNotFound();
}
run('DELETE FROM jenis_mobil WHERE id = ?', [$id]);
audit('DELETE', [
    'entity_type' => 'jenis_mobil',
    'entity_id' => (string) $id,
    'old_values' => json_encode($item),
    'detail' => 'Jenis mobil ' . $item['nama_jenis'] . ' dihapus',
]);
flash('success', 'Jenis mobil dihapus.');
redirect('admin/jenis-mobil');
