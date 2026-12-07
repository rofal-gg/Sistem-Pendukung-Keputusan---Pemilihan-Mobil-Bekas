<?php

require_once __DIR__ . '/helpers.php';

$routes = [
    'home' => ['pages/home.php', 'public'],
    'tentang' => ['pages/tentang.php', 'public'],
    'hasil' => ['pages/hasil_index.php', 'public'],
    'hasil/show' => ['pages/hasil_show.php', 'public'],
    'mobil/show' => ['pages/hasil_mobil.php', 'public'],
    'login' => ['pages/auth_login.php', 'public'],
    'register' => ['pages/auth_register.php', 'public'],
    'logout' => ['pages/logout.php', 'auth'],

    'admin' => ['pages/admin_dashboard.php', 'admin'],
    'admin/jenis-mobil' => ['pages/admin_jenis_index.php', 'admin'],
    'admin/jenis-mobil/create' => ['pages/admin_jenis_form.php', 'admin'],
    'admin/jenis-mobil/edit' => ['pages/admin_jenis_form.php', 'admin'],
    'admin/jenis-mobil/delete' => ['pages/admin_jenis_delete.php', 'admin'],
    'admin/mobil' => ['pages/admin_mobil_index.php', 'admin'],
    'admin/mobil/create' => ['pages/admin_mobil_form.php', 'admin'],
    'admin/mobil/edit' => ['pages/admin_mobil_form.php', 'admin'],
    'admin/mobil/delete' => ['pages/admin_mobil_delete.php', 'admin'],
    'admin/kriteria' => ['pages/admin_kriteria.php', 'admin'],
    'admin/range-kriteria' => ['pages/admin_range_kriteria.php', 'admin'],
    'admin/perhitungan' => ['pages/admin_perhitungan.php', 'admin'],
    'admin/riwayat' => ['pages/admin_riwayat.php', 'admin'],
    'admin/riwayat/show' => ['pages/hasil_show.php', 'admin'],
    'admin/pengguna' => ['pages/admin_pengguna.php', 'admin'],
    'admin/audit' => ['pages/admin_audit.php', 'admin'],

    'saya' => ['pages/pengguna_dashboard.php', 'auth'],
    'saya/mobil' => ['pages/pengguna_mobil_index.php', 'auth'],
    'saya/mobil/create' => ['pages/pengguna_mobil_form.php', 'auth'],
    'saya/mobil/edit' => ['pages/pengguna_mobil_form.php', 'auth'],
    'saya/mobil/delete' => ['pages/pengguna_mobil_delete.php', 'auth'],
    'saya/range-kriteria' => ['pages/pengguna_range_kriteria.php', 'auth'],
    'saya/perhitungan' => ['pages/pengguna_perhitungan.php', 'auth'],
    'saya/hasil' => ['pages/pengguna_hasil.php', 'auth'],
    'saya/hasil/show' => ['pages/pengguna_hasil.php', 'auth'],
    'saya/riwayat' => ['pages/pengguna_riwayat.php', 'auth'],
];

$r = $_GET['r'] ?? 'home';

if (!isset($routes[$r])) {
    audit('NOT_FOUND', ['status' => 'failure', 'detail' => 'Rute tidak ditemukan: ' . (string) $r]);
    http_response_code(404);
    echo '<div class="alert alert-warning m-4">Halaman tidak ditemukan.</div>';
    exit;
}

[$file, $access] = $routes[$r];

try {
    restoreRememberedSession();

    if ($access === 'auth') {
        requireLogin();
    } elseif ($access === 'admin') {
        requireAdmin();
    }

    if (requestMethod() === 'POST') {
        verifyCsrf();
    }

    $path = __DIR__ . '/' . $file;
    if (!is_file($path)) {
        abortNotFound();
    }
    require $path;
    clearOld();
} catch (PDOException $exception) {
    error_log('Kesalahan database: ' . $exception->getMessage());
    audit('DB_ERROR', ['status' => 'failure', 'detail' => 'Kesalahan database pada halaman ' . (string) $r]);
    http_response_code(500);
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Kesalahan database</title>';
    echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head><body>';
    echo '<div class="container py-5" style="max-width:720px"><div class="alert alert-danger">';
    echo '<strong>Database belum siap.</strong> Jalankan <code>install.php</code> terlebih dahulu dan pastikan MySQL aktif.';
    echo '</div><p class="small text-secondary">Detail kesalahan hanya dicatat di log server.</p>';
    echo '<a class="btn btn-primary" href="install.php">Jalankan instalasi</a></div></body></html>';
}
