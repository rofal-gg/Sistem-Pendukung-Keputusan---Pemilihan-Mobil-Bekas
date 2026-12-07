<?php

require_once __DIR__ . '/db.php';

function rangeKriteriaDefault(): array
{
    return [
        'k5_batas_1' => 30000,
        'k5_batas_2' => 50000,
        'k5_batas_3' => 70000,
        'k5_batas_4' => 90000,
        'k6_batas_1' => 2018,
        'k6_batas_2' => 2015,
        'k6_batas_3' => 2012,
        'k7_ya' => 5,
        'k7_tidak' => 3,
    ];
}

function rangeKriteria(?int $userId): array
{
    $hasil = rangeKriteriaDefault();
    if (!tableExists('range_kriteria')) {
        return $hasil;
    }

    $baris = null;
    if ($userId !== null) {
        $baris = one('SELECT * FROM range_kriteria WHERE user_id = ?', [$userId]);
    }
    if (!$baris) {
        $baris = one('SELECT * FROM range_kriteria WHERE user_id IS NULL');
    }
    if (!$baris) {
        return $hasil;
    }

    foreach (array_keys($hasil) as $kunci) {
        if ($baris[$kunci] !== null && $baris[$kunci] !== '') {
            $hasil[$kunci] = $baris[$kunci];
        }
    }
    return $hasil;
}

function validasiRange(array $post): array
{
    $errors = [];
    $data = [];

    foreach ([
        'k5_batas_1' => 'Batas jarak tempuh untuk nilai 5',
        'k5_batas_2' => 'Batas jarak tempuh untuk nilai 4',
        'k5_batas_3' => 'Batas jarak tempuh untuk nilai 3',
        'k5_batas_4' => 'Batas jarak tempuh untuk nilai 2',
    ] as $field => $label) {
        $value = trim((string) ($post[$field] ?? ''));
        if (!preg_match('/^\d+(?:\.\d+)?$/', $value)) {
            $errors[] = $label . ' harus berupa angka tidak negatif.';
        } else {
            $data[$field] = $value;
        }
    }

    foreach ([
        'k6_batas_1' => 'Batas tahun untuk nilai 5',
        'k6_batas_2' => 'Batas tahun untuk nilai 4',
        'k6_batas_3' => 'Batas tahun untuk nilai 3',
    ] as $field => $label) {
        $value = trim((string) ($post[$field] ?? ''));
        if (!ctype_digit($value) || (int) $value < 1900 || (int) $value > 2100) {
            $errors[] = $label . ' harus berupa tahun antara 1900 dan 2100.';
        } else {
            $data[$field] = (int) $value;
        }
    }

    foreach ([
        'k7_ya' => 'Nilai K7 untuk asuransi Ya',
        'k7_tidak' => 'Nilai K7 untuk asuransi Tidak',
    ] as $field => $label) {
        $value = trim((string) ($post[$field] ?? ''));
        if (!ctype_digit($value) || (int) $value < 1 || (int) $value > 5) {
            $errors[] = $label . ' harus berupa angka 1 sampai 5.';
        } else {
            $data[$field] = (int) $value;
        }
    }

    if (!$errors) {
        $b = [
            (float) $data['k5_batas_1'], (float) $data['k5_batas_2'],
            (float) $data['k5_batas_3'], (float) $data['k5_batas_4'],
        ];
        if (!($b[0] < $b[1] && $b[1] < $b[2] && $b[2] < $b[3])) {
            $errors[] = 'Batas jarak tempuh K5 harus menaik secara berurutan.';
        }
        $t = [(int) $data['k6_batas_1'], (int) $data['k6_batas_2'], (int) $data['k6_batas_3']];
        if (!($t[0] > $t[1] && $t[1] > $t[2])) {
            $errors[] = 'Batas tahun K6 harus menurun secara berurutan.';
        }
    }

    return ['data' => $data, 'errors' => $errors];
}

function hitungNilaiKriteria(array $data, ?int $userId = null): array
{
    $range = rangeKriteria($userId);
    $tahun = (int) ($data['tahun_produksi'] ?? 0);
    $jarak = (float) ($data['jarak_tempuh_km'] ?? 0);
    $asuransi = (string) ($data['asuransi'] ?? '');

    if ($jarak <= (float) $range['k5_batas_1']) {
        $n5 = 5;
    } elseif ($jarak <= (float) $range['k5_batas_2']) {
        $n5 = 4;
    } elseif ($jarak <= (float) $range['k5_batas_3']) {
        $n5 = 3;
    } elseif ($jarak <= (float) $range['k5_batas_4']) {
        $n5 = 2;
    } else {
        $n5 = 1;
    }

    if ($tahun >= (int) $range['k6_batas_1']) {
        $n6 = 5;
    } elseif ($tahun >= (int) $range['k6_batas_2']) {
        $n6 = 4;
    } elseif ($tahun >= (int) $range['k6_batas_3']) {
        $n6 = 3;
    } else {
        $n6 = 2;
    }

    $n7 = $asuransi === 'Ya' ? (int) $range['k7_ya'] : (int) $range['k7_tidak'];

    return [
        'n1' => $data['harga_juta'] ?? null,
        'n2' => $tahun > 0 ? $tahun : null,
        'n3' => $data['kapasitas_mesin_cc'] ?? null,
        'n4' => $data['kapasitas_penumpang'] ?? null,
        'n5' => $n5,
        'n6' => $n6,
        'n7' => $n7,
    ];
}

function hitungUlangNilaiKriteria(?int $userId = null): int
{
    if ($userId === null) {
        $mobil = all('SELECT * FROM mobil');
    } else {
        $mobil = all('SELECT * FROM mobil WHERE user_id = ?', [$userId]);
    }

    $pdo = db();
    $pdo->beginTransaction();
    try {
        foreach ($mobil as $m) {
            $pemilik = $m['user_id'] === null ? null : (int) $m['user_id'];
            updateRow('mobil', hitungNilaiKriteria($m, $pemilik), 'id = ?', [$m['id']]);
        }
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }

    return count($mobil);
}
