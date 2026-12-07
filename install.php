<?php

require_once __DIR__ . '/config.php';

$server = new PDO('mysql:host=' . DB_HOST . ';charset=utf8mb4', DB_USER, DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);
$server->exec('CREATE DATABASE IF NOT EXISTS ' . DB_NAME . ' CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/nilai_kriteria.php';

$db = db();

foreach (['v_ranking', 'v_hasil_moora', 'v_normalisasi', 'v_denominator', 'v_matriks_keputusan'] as $view) {
    $db->exec('DROP VIEW IF EXISTS ' . $view);
}
foreach (['cache', 'cache_locks', 'failed_jobs', 'jobs', 'job_batches', 'migrations', 'password_reset_tokens', 'sessions'] as $tabel) {
    $db->exec('DROP TABLE IF EXISTS ' . $tabel);
}

$db->exec("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    role ENUM('admin','pengguna') NOT NULL DEFAULT 'pengguna',
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(255) NULL,
    remember_expires_at DATETIME NULL,
    failed_login_count INT UNSIGNED NOT NULL DEFAULT 0,
    locked_until DATETIME NULL,
    last_login_at DATETIME NULL,
    last_login_ip VARCHAR(45) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$db->exec("CREATE TABLE IF NOT EXISTS jenis_mobil (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_jenis VARCHAR(20) NOT NULL UNIQUE,
    nama_jenis VARCHAR(100) NOT NULL,
    created_by INT NULL,
    updated_by INT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$db->exec("CREATE TABLE IF NOT EXISTS kriteria (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_kriteria VARCHAR(20) NOT NULL UNIQUE,
    nama_kriteria VARCHAR(100) NOT NULL,
    jenis ENUM('cost','benefit') NOT NULL,
    bobot DECIMAL(5,4) NOT NULL,
    satuan VARCHAR(50) NULL,
    keterangan TEXT NULL,
    created_by INT NULL,
    updated_by INT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$db->exec("CREATE TABLE IF NOT EXISTS range_kriteria (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    k5_batas_1 DECIMAL(12,2) NOT NULL DEFAULT 30000,
    k5_batas_2 DECIMAL(12,2) NOT NULL DEFAULT 50000,
    k5_batas_3 DECIMAL(12,2) NOT NULL DEFAULT 70000,
    k5_batas_4 DECIMAL(12,2) NOT NULL DEFAULT 90000,
    k6_batas_1 SMALLINT UNSIGNED NOT NULL DEFAULT 2018,
    k6_batas_2 SMALLINT UNSIGNED NOT NULL DEFAULT 2015,
    k6_batas_3 SMALLINT UNSIGNED NOT NULL DEFAULT 2012,
    k7_ya TINYINT UNSIGNED NOT NULL DEFAULT 5,
    k7_tidak TINYINT UNSIGNED NOT NULL DEFAULT 3,
    created_by INT NULL,
    updated_by INT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY range_user_unique (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$db->exec("CREATE TABLE IF NOT EXISTS mobil (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    id_jenis_mobil INT NOT NULL,
    kode_alternatif VARCHAR(3) NOT NULL,
    nama_mobil VARCHAR(100) NOT NULL,
    merek VARCHAR(100) NOT NULL,
    tahun_produksi SMALLINT UNSIGNED NOT NULL,
    harga_juta DECIMAL(12,2) NOT NULL,
    kapasitas_mesin_cc DECIMAL(10,2) NOT NULL,
    kapasitas_penumpang TINYINT UNSIGNED NOT NULL,
    jarak_tempuh_km DECIMAL(12,2) NOT NULL,
    transmisi VARCHAR(20) NOT NULL,
    kepemilikan VARCHAR(20) NOT NULL,
    asuransi VARCHAR(10) NOT NULL,
    n1 DECIMAL(18,4) NULL, n2 DECIMAL(18,4) NULL, n3 DECIMAL(18,4) NULL,
    n4 DECIMAL(18,4) NULL, n5 DECIMAL(18,4) NULL, n6 DECIMAL(18,4) NULL, n7 DECIMAL(18,4) NULL,
    created_by INT NULL,
    updated_by INT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY mobil_user_id_index (user_id),
    KEY mobil_kode_index (kode_alternatif),
    CONSTRAINT fk_mobil_jenis FOREIGN KEY (id_jenis_mobil) REFERENCES jenis_mobil(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$db->exec("CREATE TABLE IF NOT EXISTS hasil_perhitungan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    kode_perhitungan VARCHAR(60) NOT NULL,
    id_mobil INT NOT NULL,
    tanggal DATETIME NOT NULL,
    metode VARCHAR(20) NOT NULL DEFAULT 'MOORA',
    jumlah_alternatif INT UNSIGNED NOT NULL,
    jumlah_kriteria TINYINT UNSIGNED NOT NULL DEFAULT 7,
    nilai_yi DECIMAL(18,8) NOT NULL,
    peringkat INT UNSIGNED NOT NULL,
    catatan TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY hasil_kode_index (kode_perhitungan),
    KEY hasil_user_index (user_id),
    UNIQUE KEY hasil_kode_mobil_unique (kode_perhitungan, id_mobil),
    UNIQUE KEY hasil_kode_peringkat_unique (kode_perhitungan, peringkat),
    CONSTRAINT fk_hasil_mobil FOREIGN KEY (id_mobil) REFERENCES mobil(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$db->exec("CREATE TABLE IF NOT EXISTS audit_log (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    occurred_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    user_id INT NULL,
    action VARCHAR(60) NOT NULL,
    entity_type VARCHAR(40) NULL,
    entity_id VARCHAR(40) NULL,
    route VARCHAR(100) NULL,
    http_method VARCHAR(8) NULL,
    ip_address VARCHAR(45) NULL,
    user_agent VARCHAR(255) NULL,
    session_id VARCHAR(64) NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'success',
    detail TEXT NULL,
    old_values TEXT NULL,
    new_values TEXT NULL,
    KEY audit_occurred_index (occurred_at),
    KEY audit_user_index (user_id, occurred_at),
    KEY audit_action_index (action, occurred_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$db->exec("CREATE TABLE IF NOT EXISTS calculation_run (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    kode_perhitungan VARCHAR(60) NOT NULL UNIQUE,
    user_id INT NULL,
    started_at DATETIME NOT NULL,
    finished_at DATETIME NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'success',
    metode VARCHAR(20) NOT NULL DEFAULT 'MOORA',
    jumlah_alternatif INT UNSIGNED NOT NULL,
    jumlah_kriteria TINYINT UNSIGNED NOT NULL,
    input_hash CHAR(64) NOT NULL,
    input_snapshot MEDIUMTEXT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY calc_user_index (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

function tambahKolom(string $table, string $column, string $definisi): void
{
    if (!columnExists($table, $column)) {
        db()->exec('ALTER TABLE ' . $table . ' ADD COLUMN ' . $column . ' ' . $definisi);
    }
}

tambahKolom('users', 'remember_expires_at', 'DATETIME NULL');
tambahKolom('users', 'failed_login_count', "INT UNSIGNED NOT NULL DEFAULT 0");
tambahKolom('users', 'locked_until', 'DATETIME NULL');
tambahKolom('users', 'last_login_at', 'DATETIME NULL');
tambahKolom('users', 'last_login_ip', 'VARCHAR(45) NULL');
tambahKolom('jenis_mobil', 'created_by', 'INT NULL');
tambahKolom('jenis_mobil', 'updated_by', 'INT NULL');
tambahKolom('kriteria', 'created_by', 'INT NULL');
tambahKolom('kriteria', 'updated_by', 'INT NULL');
tambahKolom('mobil', 'created_by', 'INT NULL');
tambahKolom('mobil', 'updated_by', 'INT NULL');

$peringatanKode = (int) $db->query("SELECT COUNT(*) FROM mobil WHERE kode_alternatif IS NULL OR NOT (BINARY kode_alternatif REGEXP '^[A-Z][0-9]{2}$')")->fetchColumn();
if ($peringatanKode === 0) {
    $db->exec('ALTER TABLE mobil MODIFY kode_alternatif VARCHAR(3) NOT NULL');
}

if (!one('SELECT id FROM range_kriteria WHERE user_id IS NULL')) {
    insertRow('range_kriteria', ['user_id' => null]);
}

foreach (['users', 'jenis_mobil', 'kriteria', 'mobil', 'hasil_perhitungan'] as $tabel) {
    if (columnExists($tabel, 'created_at')) {
        db()->exec('ALTER TABLE ' . $tabel . ' MODIFY created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            MODIFY updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP');
    }
}

if (foreignKeyExists('hasil_perhitungan', 'fk_hasil_mobil')) {
    db()->exec('ALTER TABLE hasil_perhitungan DROP FOREIGN KEY fk_hasil_mobil');
}
if (!foreignKeyExists('hasil_perhitungan', 'fk_hasil_mobil')) {
    db()->exec('ALTER TABLE hasil_perhitungan ADD CONSTRAINT fk_hasil_mobil FOREIGN KEY (id_mobil) REFERENCES mobil(id) ON DELETE RESTRICT');
}

$passwordAwal = password_hash('password', PASSWORD_BCRYPT);
$stmt = $db->prepare('INSERT IGNORE INTO users (name, email, role, password) VALUES (?, ?, ?, ?)');
$stmt->execute(['Administrator', 'admin@spk.test', 'admin', $passwordAwal]);
$stmt->execute(['Calon Pembeli', 'pengguna@spk.test', 'pengguna', $passwordAwal]);
$userIdDemo = (int) $db->query("SELECT id FROM users WHERE email = 'pengguna@spk.test'")->fetchColumn();

$stmt = $db->prepare('INSERT IGNORE INTO jenis_mobil (kode_jenis, nama_jenis) VALUES (?, ?)');
foreach (['J1' => 'Sedan', 'J2' => 'SUV', 'J3' => 'MPV', 'J4' => 'Hatchback'] as $kode => $nama) {
    $stmt->execute([$kode, $nama]);
}

$stmt = $db->prepare('INSERT IGNORE INTO kriteria (kode_kriteria, nama_kriteria, jenis, bobot, satuan, keterangan) VALUES (?, ?, ?, ?, ?, ?)');
foreach ([
    ['K1', 'Harga', 'cost', '0.2106', 'juta'],
    ['K2', 'Tahun Produksi', 'benefit', '0.1952', 'tahun'],
    ['K3', 'Kapasitas Mesin', 'benefit', '0.0799', 'cc'],
    ['K4', 'Kapasitas Penumpang', 'benefit', '0.1333', 'orang'],
    ['K5', 'Pemeliharaan', 'benefit', '0.1679', 'skala 1-5'],
    ['K6', 'Suku Cadang', 'benefit', '0.1564', 'skala 1-5'],
    ['K7', 'Layanan Aftersales', 'benefit', '0.0567', 'skala 1-5'],
] as $k) {
    $stmt->execute([$k[0], $k[1], $k[2], $k[3], $k[4], 'Nilai mengikuti jurnal acuan']);
}

$jumlahMobil = (int) $db->query('SELECT COUNT(*) FROM mobil')->fetchColumn();
if ($jumlahMobil === 0) {
    $jenisId = [];
    foreach ($db->query('SELECT id, kode_jenis FROM jenis_mobil') as $row) {
        $jenisId[$row['kode_jenis']] = $row['id'];
    }

    $data = [
        ['A01', 'Suzuki APV', 'Suzuki', 2015, 85, 1500, 7, 60000, 'Matic', 'Pribadi', 'Tidak', 'J3', 85, 2015, 1500, 7, 4, 4, 4],
        ['A02', 'Toyota Avanza', 'Toyota', 2016, 95, 1300, 7, 55000, 'Matic', 'Pribadi', 'Ya', 'J3', 95, 2016, 1300, 7, 5, 5, 5],
        ['A03', 'Suzuki Ertiga', 'Suzuki', 2017, 110, 1400, 7, 45000, 'Matic', 'Pribadi', 'Ya', 'J3', 110, 2017, 1400, 7, 4, 4, 4],
        ['A04', 'Toyota Calya', 'Toyota', 2018, 85, 1200, 7, 35000, 'Matic', 'Pribadi', 'Ya', 'J3', 85, 2018, 1200, 7, 4, 4, 3],
        ['A05', 'Daihatsu Sigra', 'Daihatsu', 2018, 78, 1200, 7, 38000, 'Manual', 'Pribadi', 'Tidak', 'J3', 78, 2018, 1200, 7, 4, 4, 3],
        ['A06', 'Toyota Innova', 'Toyota', 2014, 140, 2500, 8, 90000, 'Matic', 'Pribadi', 'Ya', 'J3', 140, 2014, 2500, 8, 3, 3, 4],
        ['A07', 'Mitsubishi Xpander', 'Mitsubishi', 2019, 150, 1500, 7, 30000, 'Matic', 'Pribadi', 'Ya', 'J3', 150, 2019, 1500, 7, 4, 4, 4],
        ['A08', 'Honda Mobilio', 'Honda', 2016, 100, 1500, 7, 52000, 'Matic', 'Pribadi', 'Ya', 'J3', 100, 2016, 1500, 7, 4, 4, 4],
        ['A09', 'Toyota Yaris', 'Toyota', 2017, 105, 1500, 5, 40000, 'Matic', 'Pribadi', 'Ya', 'J4', 105, 2017, 1500, 5, 4, 5, 5],
        ['A10', 'Honda Jazz', 'Honda', 2016, 110, 1500, 5, 48000, 'Matic', 'Pribadi', 'Ya', 'J4', 110, 2016, 1500, 5, 4, 5, 5],
        ['A11', 'Toyota Vios', 'Toyota', 2015, 95, 1500, 5, 60000, 'Matic', 'Pribadi', 'Ya', 'J1', 95, 2015, 1500, 5, 4, 5, 4],
        ['A12', 'Honda City', 'Honda', 2016, 115, 1500, 5, 50000, 'Matic', 'Pribadi', 'Ya', 'J1', 115, 2016, 1500, 5, 4, 4, 4],
        ['A13', 'Toyota Corolla', 'Toyota', 2013, 90, 1800, 5, 85000, 'Matic', 'Pribadi', 'Tidak', 'J1', 90, 2013, 1800, 5, 3, 3, 4],
        ['A14', 'Honda Civic', 'Honda', 2014, 120, 1800, 5, 75000, 'Matic', 'Pribadi', 'Ya', 'J1', 120, 2014, 1800, 5, 3, 3, 4],
        ['A15', 'Toyota Rush', 'Toyota', 2018, 135, 1500, 7, 35000, 'Matic', 'Pribadi', 'Ya', 'J2', 135, 2018, 1500, 7, 4, 4, 4],
        ['A16', 'Daihatsu Terios', 'Daihatsu', 2017, 120, 1500, 7, 42000, 'Matic', 'Pribadi', 'Ya', 'J2', 120, 2017, 1500, 7, 4, 4, 4],
        ['A17', 'Mitsubishi Pajero Sport', 'Mitsubishi', 2015, 190, 2500, 7, 80000, 'Matic', 'Pribadi', 'Ya', 'J2', 190, 2015, 2500, 7, 3, 3, 4],
    ];

    $stmt = $db->prepare('INSERT INTO mobil (user_id, id_jenis_mobil, kode_alternatif, nama_mobil, merek, tahun_produksi, harga_juta, kapasitas_mesin_cc, kapasitas_penumpang, jarak_tempuh_km, transmisi, kepemilikan, asuransi, n1, n2, n3, n4, n5, n6, n7)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    foreach ($data as $m) {
        $stmt->execute([
            null, $jenisId[$m[11]], $m[0], $m[1], $m[2], $m[3], $m[4], $m[5], $m[6], $m[7],
            $m[8], $m[9], $m[10], $m[12], $m[13], $m[14], $m[15], $m[16], $m[17], $m[18],
        ]);
    }

    foreach ([
        ['B01', 'Toyota Avanza', 'Toyota', 2017, 92, 1300, 7, 50000, 'Matic', 'Pribadi', 'Ya', 'J3', 92, 2017, 1300, 7, 5, 5, 5],
        ['B02', 'Honda Brio', 'Honda', 2018, 88, 1200, 5, 38000, 'Matic', 'Pribadi', 'Ya', 'J4', 88, 2018, 1200, 5, 5, 5, 4],
    ] as $m) {
        $stmt->execute([
            $userIdDemo, $jenisId[$m[11]], $m[0], $m[1], $m[2], $m[3], $m[4], $m[5], $m[6], $m[7],
            $m[8], $m[9], $m[10], $m[12], $m[13], $m[14], $m[15], $m[16], $m[17], $m[18],
        ]);
    }
}

foreach (all('SELECT * FROM mobil') as $mobil) {
    $pemilik = $mobil['user_id'] === null ? null : (int) $mobil['user_id'];
    updateRow('mobil', hitungNilaiKriteria($mobil, $pemilik), 'id = ?', [$mobil['id']]);
}

echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Instalasi SPK MOORA</title>';
echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head><body>';
echo '<div class="container py-5" style="max-width:720px">';
echo '<div class="card card-soft"><div class="card-body p-4">';
echo '<h3 class="mb-3">Instalasi / pembaruan selesai</h3>';
echo '<p class="text-secondary">Database <code>' . htmlspecialchars(DB_NAME, ENT_QUOTES, 'UTF-8') . '</code> beserta tabel, kolom keamanan, dan data awal sudah siap.</p>';
echo '<ul class="small">';
echo '<li>Struktur audit log &amp; riwayat perhitungan tersedia.</li>';
echo '<li>Kata sandi dan peran pengguna yang sudah ada <strong>tidak ditimpa</strong>.</li>';
echo '<li>Nilai kriteria K1–K7 dihitung otomatis dari data mobil; ambang K5–K7 mengikuti range yang tersimpan.</li>';
echo '<li>Kredensial demo sengaja tidak ditampilkan demi keamanan.</li>';
if ($peringatanKode > 0) {
    echo '<li class="text-danger">Ada ' . $peringatanKode . ' kode alternatif lama di luar pola [A-Z]##; kolom belum dipendekkan. Perbaiki datanya lalu jalankan instalasi ulang.</li>';
}
echo '</ul>';
echo '<a class="btn btn-primary" href="index.php">Buka aplikasi</a>';
echo '</div></div></div></body></html>';
