<?php

$title = 'Range Kriteria Saya';
$userId = (int) user()['id'];
$row = one('SELECT * FROM range_kriteria WHERE user_id = ?', [$userId]);
$values = $row ?: rangeKriteria(null);

if (requestMethod() === 'POST') {
    if (!empty($_POST['_reset'])) {
        if ($row) {
            run('DELETE FROM range_kriteria WHERE user_id = ?', [$userId]);
            audit('DELETE', [
                'entity_type' => 'range_kriteria',
                'entity_id' => (string) $userId,
                'old_values' => json_encode($row),
                'detail' => 'Range kriteria pengguna dihapus, kembali ke global',
            ]);
        }
        $jumlah = hitungUlangNilaiKriteria($userId);
        flash('success', 'Range Anda kembali mengikuti pengaturan global. Nilai K5–K7 ' . $jumlah . ' mobil Anda diperbarui.');
        redirect('saya/range-kriteria');
    }

    $validasi = validasiRange($_POST);
    if ($validasi['errors']) {
        setErrors($validasi['errors']);
        redirect('saya/range-kriteria');
    }

    $data = $validasi['data'];
    if ($row) {
        $data['updated_by'] = $userId;
        updateRow('range_kriteria', $data, 'user_id = ?', [$userId]);
        audit('UPDATE', [
            'entity_type' => 'range_kriteria',
            'entity_id' => (string) $userId,
            'old_values' => json_encode(array_intersect_key($row, $data)),
            'new_values' => json_encode($data),
            'detail' => 'Range kriteria pengguna diperbarui',
        ]);
    } else {
        insertRow('range_kriteria', array_merge([
            'user_id' => $userId,
            'created_by' => $userId,
            'updated_by' => $userId,
        ], $data));
        audit('CREATE', [
            'entity_type' => 'range_kriteria',
            'entity_id' => (string) $userId,
            'new_values' => json_encode($data),
            'detail' => 'Range kriteria pengguna dibuat',
        ]);
    }

    $jumlah = hitungUlangNilaiKriteria($userId);
    flash('success', 'Range kriteria Anda disimpan. Nilai K5–K7 ' . $jumlah . ' mobil Anda diperbarui.');
    redirect('saya/range-kriteria');
}

$action = u('saya/range-kriteria');
$cancel = u('saya');

ob_start(); ?>
<h5 class="section-title mb-3">Range Kriteria Saya</h5>
<p class="small text-secondary mb-3">
    Aturan konversi K5–K7 untuk mobil milik Anda.
    <?php if (!$row): ?>
        Saat ini Anda <strong>mengikuti range global</strong>; mengisi form di bawah akan membuat range sendiri.
    <?php else: ?>
        Anda sedang memakai <strong>range sendiri</strong> dan tidak terpengaruh perubahan range global.
    <?php endif; ?>
</p>
<?php include __DIR__ . '/../templates/range_kriteria_form.php'; ?>

<?php if ($row): ?>
    <form method="post" action="<?= e(u('saya/range-kriteria')) ?>" class="mt-3">
        <?= csrfField() ?>
        <input type="hidden" name="_reset" value="1">
        <button type="submit" class="btn btn-outline-secondary rounded-3 px-4" onclick="return confirm('Kembali memakai range global? Nilai K5–K7 mobil Anda akan dihitung ulang.')">
            Pakai default global
        </button>
    </form>
<?php endif; ?>
<?php $content = ob_get_clean(); include __DIR__ . '/../templates/layout_dashboard.php';
