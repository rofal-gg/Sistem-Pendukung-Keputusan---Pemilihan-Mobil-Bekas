<?php

$title = 'Range Kriteria';
$row = one('SELECT * FROM range_kriteria WHERE user_id IS NULL');
$values = rangeKriteria(null);

if (requestMethod() === 'POST') {
    $validasi = validasiRange($_POST);
    if ($validasi['errors']) {
        setErrors($validasi['errors']);
        redirect('admin/range-kriteria');
    }

    $data = $validasi['data'];
    $actor = (int) user()['id'];

    if ($row) {
        $data['updated_by'] = $actor;
        updateRow('range_kriteria', $data, 'user_id IS NULL', []);
        audit('UPDATE', [
            'entity_type' => 'range_kriteria',
            'entity_id' => 'global',
            'old_values' => json_encode(array_intersect_key($row, $data)),
            'new_values' => json_encode($data),
            'detail' => 'Range kriteria global diperbarui',
        ]);
    } else {
        insertRow('range_kriteria', array_merge([
            'user_id' => null,
            'created_by' => $actor,
            'updated_by' => $actor,
        ], $data));
        audit('CREATE', [
            'entity_type' => 'range_kriteria',
            'entity_id' => 'global',
            'new_values' => json_encode($data),
            'detail' => 'Range kriteria global dibuat',
        ]);
    }

    $jumlah = hitungUlangNilaiKriteria();
    flash('success', 'Range kriteria disimpan. Nilai K5–K7 ' . $jumlah . ' mobil diperbarui.');
    redirect('admin/range-kriteria');
}

$action = u('admin/range-kriteria');
$cancel = u('admin');

ob_start(); ?>
<h5 class="section-title mb-3">Range Kriteria Global</h5>
<p class="small text-secondary mb-3">
    Aturan konversi K5–K7 ini dipakai oleh seluruh data publik dan oleh pengguna yang belum memiliki range sendiri.
    Perubahan langsung menghitung ulang nilai K5–K7 semua mobil; riwayat perhitungan lama tidak diubah.
</p>
<?php include __DIR__ . '/../templates/range_kriteria_form.php'; ?>
<?php $content = ob_get_clean(); include __DIR__ . '/../templates/layout_dashboard.php';
