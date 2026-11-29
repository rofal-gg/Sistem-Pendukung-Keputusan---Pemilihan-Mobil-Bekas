<?php

requirePost();

$userId = (int) user()['id'];
$id = (int) ($_GET['id'] ?? 0);
$item = one('SELECT * FROM mobil WHERE id = ? AND user_id = ?', [$id, $userId]);
if (!$item) {
    abortNotFound();
}
run('DELETE FROM mobil WHERE id = ? AND user_id = ?', [$id, $userId]);
audit('DELETE', [
    'entity_type' => 'mobil',
    'entity_id' => (string) $id,
    'old_values' => json_encode($item),
    'detail' => 'Mobil saya ' . $item['kode_alternatif'] . ' dihapus',
]);
flash('success', 'Mobil dihapus.');
redirect('saya/mobil');
