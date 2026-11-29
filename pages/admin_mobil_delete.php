<?php

requirePost();

$id = (int) ($_GET['id'] ?? 0);
$item = one('SELECT * FROM mobil WHERE id = ? AND user_id IS NULL', [$id]);
if (!$item) {
    abortNotFound();
}
run('DELETE FROM mobil WHERE id = ? AND user_id IS NULL', [$id]);
audit('DELETE', [
    'entity_type' => 'mobil',
    'entity_id' => (string) $id,
    'old_values' => json_encode($item),
    'detail' => 'Mobil publik ' . $item['kode_alternatif'] . ' dihapus',
]);
flash('success', 'Mobil publik dihapus.');
redirect('admin/mobil');
