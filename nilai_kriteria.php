<?php

function hitungNilaiKriteria(array $data): array
{
    $tahun = (int) ($data['tahun_produksi'] ?? 0);
    $jarak = (float) ($data['jarak_tempuh_km'] ?? 0);
    $asuransi = (string) ($data['asuransi'] ?? '');

    if ($jarak <= 30000) {
        $n5 = 5;
    } elseif ($jarak <= 50000) {
        $n5 = 4;
    } elseif ($jarak <= 70000) {
        $n5 = 3;
    } elseif ($jarak <= 90000) {
        $n5 = 2;
    } else {
        $n5 = 1;
    }

    if ($tahun >= 2018) {
        $n6 = 5;
    } elseif ($tahun >= 2015) {
        $n6 = 4;
    } elseif ($tahun >= 2012) {
        $n6 = 3;
    } else {
        $n6 = 2;
    }

    $n7 = $asuransi === 'Ya' ? 5 : 3;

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
