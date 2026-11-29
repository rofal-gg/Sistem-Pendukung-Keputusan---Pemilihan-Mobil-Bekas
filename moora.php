<?php

require_once __DIR__ . '/db.php';

function kriteriaSemua(): array
{
    return all('SELECT * FROM kriteria ORDER BY kode_kriteria');
}

function mobilScope(?int $userId): array
{
    if ($userId === null) {
        return all('SELECT m.*, j.nama_jenis FROM mobil m JOIN jenis_mobil j ON j.id = m.id_jenis_mobil WHERE m.user_id IS NULL ORDER BY m.kode_alternatif');
    }
    return all('SELECT m.*, j.nama_jenis FROM mobil m JOIN jenis_mobil j ON j.id = m.id_jenis_mobil WHERE m.user_id = ? ORDER BY m.kode_alternatif', [$userId]);
}

function tahapanMoora(array $mobil, array $kriteria): array
{
    $penyebut = [];
    for ($i = 1; $i <= 7; $i++) {
        $jumlah = 0.0;
        foreach ($mobil as $m) {
            $jumlah += pow((float) $m['n' . $i], 2);
        }
        $penyebut[$i] = $jumlah > 0 ? sqrt($jumlah) : null;
    }

    $normalisasi = [];
    foreach ($mobil as $m) {
        $baris = [
            'id' => $m['id'],
            'kode_alternatif' => $m['kode_alternatif'],
            'nama_mobil' => $m['nama_mobil'],
        ];
        for ($i = 1; $i <= 7; $i++) {
            $baris['n' . $i] = $penyebut[$i] ? (float) $m['n' . $i] / $penyebut[$i] : 0.0;
        }
        $normalisasi[] = $baris;
    }

    return ['penyebut' => $penyebut, 'normalisasi' => $normalisasi];
}

function hitungMoora(?int $userId): array
{
    $mobil = mobilScope($userId);
    if (count($mobil) === 0) {
        return ['ok' => false, 'error' => 'Belum ada data mobil untuk dihitung.'];
    }

    $kriteria = kriteriaSemua();
    if (count($kriteria) < 7) {
        return ['ok' => false, 'error' => 'Data kriteria belum lengkap.'];
    }

    foreach ($mobil as $m) {
        for ($i = 1; $i <= 7; $i++) {
            if ($m['n' . $i] === null || $m['n' . $i] === '') {
                return [
                    'ok' => false,
                    'error' => 'Nilai K' . $i . ' (' . $kriteria[$i - 1]['nama_kriteria'] . ') pada mobil ' . $m['nama_mobil'] . ' belum diisi.',
                ];
            }
        }
    }

    $tahapan = tahapanMoora($mobil, $kriteria);
    $nilai = [];

    foreach ($tahapan['normalisasi'] as $baris) {
        $yi = 0.0;
        for ($i = 1; $i <= 7; $i++) {
            $k = $kriteria[$i - 1];
            $tanda = $k['jenis'] === 'benefit' ? 1 : -1;
            $yi += $tanda * (float) $k['bobot'] * $baris['n' . $i];
        }
        $baris['nilai_yi'] = round($yi, 8);
        $baris['id_mobil'] = $baris['id'];
        $nilai[] = $baris;
    }

    usort($nilai, function ($a, $b) {
        if ((float) $a['nilai_yi'] === (float) $b['nilai_yi']) {
            return strcmp($a['kode_alternatif'], $b['kode_alternatif']);
        }
        return $a['nilai_yi'] > $b['nilai_yi'] ? -1 : 1;
    });

    $inputMobil = [];
    foreach ($mobil as $m) {
        $baris = ['kode_alternatif' => $m['kode_alternatif'], 'nama_mobil' => $m['nama_mobil']];
        for ($i = 1; $i <= 7; $i++) {
            $baris['n' . $i] = $m['n' . $i];
        }
        $inputMobil[] = $baris;
    }
    $inputKriteria = [];
    foreach ($kriteria as $k) {
        $inputKriteria[] = [
            'kode' => $k['kode_kriteria'],
            'jenis' => $k['jenis'],
            'bobot' => $k['bobot'],
        ];
    }
    $flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;
    $snapshot = [
        'mobil' => $inputMobil,
        'kriteria' => $inputKriteria,
        'penyebut' => $tahapan['penyebut'],
        'normalisasi' => $tahapan['normalisasi'],
    ];
    $inputHash = hash('sha256', json_encode(['mobil' => $inputMobil, 'kriteria' => $inputKriteria], $flags));
    $snapshotJson = json_encode($snapshot, $flags);

    do {
        $kode = 'P' . date('YmdHis') . '-' . strtoupper(bin2hex(random_bytes(2)));
    } while (one('SELECT id FROM calculation_run WHERE kode_perhitungan = ?', [$kode]));

    $tanggal = date('Y-m-d H:i:s');
    $pdo = db();

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('INSERT INTO hasil_perhitungan (user_id, kode_perhitungan, id_mobil, tanggal, metode, jumlah_alternatif, jumlah_kriteria, nilai_yi, peringkat) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $peringkat = 0;
        foreach ($nilai as $baris) {
            $peringkat++;
            $stmt->execute([
                $userId, $kode, $baris['id_mobil'], $tanggal, 'MOORA',
                count($nilai), 7, $baris['nilai_yi'], $peringkat,
            ]);
        }
        $run = $pdo->prepare('INSERT INTO calculation_run (kode_perhitungan, user_id, started_at, finished_at, status, metode, jumlah_alternatif, jumlah_kriteria, input_hash, input_snapshot) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $run->execute([
            $kode, $userId, $tanggal, date('Y-m-d H:i:s'), 'success', 'MOORA',
            count($nilai), 7, $inputHash, $snapshotJson,
        ]);
        audit('CALC_RUN', [
            'user_id' => $userId,
            'entity_type' => 'calculation_run',
            'entity_id' => $kode,
            'detail' => 'Perhitungan MOORA berhasil: ' . count($nilai) . ' alternatif',
        ], $pdo);
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        audit('CALC_FAIL', [
            'user_id' => $userId,
            'status' => 'failure',
            'detail' => 'Perhitungan MOORA gagal: ' . $e->getMessage(),
        ]);
        throw $e;
    }

    return ['ok' => true, 'kode' => $kode, 'jumlah' => count($nilai), 'hasil' => $nilai];
}

function scopeWhere(?int $userId, string $alias = 'h'): array
{
    if ($userId === null) {
        return [$alias . '.user_id IS NULL', []];
    }
    return [$alias . '.user_id = ?', [$userId]];
}

function hasilTerakhir(?int $userId): array
{
    [$where, $params] = scopeWhere($userId);
    $terakhir = one('SELECT kode_perhitungan FROM hasil_perhitungan h WHERE ' . $where . ' ORDER BY tanggal DESC, id DESC LIMIT 1', $params);
    if (!$terakhir) {
        return [];
    }
    return hasilByKode($terakhir['kode_perhitungan'], $userId);
}

function hasilByKode(string $kode, ?int $userId): array
{
    [$where, $params] = scopeWhere($userId);
    return all(
        'SELECT h.*, m.kode_alternatif, m.nama_mobil, m.merek, m.tahun_produksi
         FROM hasil_perhitungan h JOIN mobil m ON m.id = h.id_mobil
         WHERE h.kode_perhitungan = ? AND ' . $where . ' ORDER BY h.peringkat',
        array_merge([$kode], $params)
    );
}

function detailHitung(?int $userId, ?string $kode = null): array
{
    if ($kode !== null) {
        [$where, $params] = scopeWhere($userId, 'cr');
        $run = one(
            'SELECT cr.input_snapshot FROM calculation_run cr WHERE cr.kode_perhitungan = ? AND ' . $where,
            array_merge([$kode], $params)
        );
        if ($run) {
            $snapshot = json_decode($run['input_snapshot'], true);
            if (is_array($snapshot) && isset($snapshot['penyebut'], $snapshot['normalisasi'])) {
                return [
                    'penyebut' => $snapshot['penyebut'],
                    'normalisasi' => $snapshot['normalisasi'],
                ];
            }
        }
    }

    $mobil = mobilScope($userId);
    $kriteria = kriteriaSemua();
    return tahapanMoora($mobil, $kriteria);
}

function riwayatHitung(?int $userId): array
{
    [$where, $params] = scopeWhere($userId);
    return all(
        'SELECT kode_perhitungan, MAX(tanggal) AS tanggal, COUNT(*) AS jumlah
         FROM hasil_perhitungan h WHERE ' . $where . '
         GROUP BY kode_perhitungan ORDER BY tanggal DESC',
        $params
    );
}
