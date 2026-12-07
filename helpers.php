<?php

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/moora.php';
require_once __DIR__ . '/nilai_kriteria.php';

function isHttps(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (strtolower($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
}

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => isHttps(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function u(string $route = 'home', array $params = []): string
{
    $params = array_merge(['r' => $route], $params);
    $parts = [];
    foreach ($params as $key => $value) {
        if ($value !== null && $value !== '') {
            $parts[] = rawurlencode($key) . '=' . rawurlencode((string) $value);
        }
    }
    return 'index.php?' . implode('&', $parts);
}

function redirect(string $route = 'home', array $params = []): void
{
    header('Location: ' . u($route, $params));
    exit;
}

function requestMethod(): string
{
    return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
}

function clientIp(): string
{
    return substr($_SERVER['REMOTE_ADDR'] ?? '', 0, 45);
}

function audit(string $action, array $context = [], ?PDO $pdo = null): void
{
    try {
        $actor = array_key_exists('user_id', $context)
            ? $context['user_id']
            : (user()['id'] ?? null);
        $data = [
            'occurred_at' => date('Y-m-d H:i:s'),
            'user_id' => $actor,
            'action' => substr($action, 0, 60),
            'entity_type' => isset($context['entity_type']) ? substr((string) $context['entity_type'], 0, 40) : null,
            'entity_id' => isset($context['entity_id']) ? substr((string) $context['entity_id'], 0, 40) : null,
            'route' => isset($context['route']) ? substr((string) $context['route'], 0, 100) : ($GLOBALS['r'] ?? null),
            'http_method' => requestMethod(),
            'ip_address' => clientIp(),
            'user_agent' => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
            'session_id' => substr(session_id(), 0, 64),
            'status' => $context['status'] ?? 'success',
            'detail' => isset($context['detail']) ? substr((string) $context['detail'], 0, 1000) : null,
            'old_values' => isset($context['old_values']) ? substr((string) $context['old_values'], 0, 2000) : null,
            'new_values' => isset($context['new_values']) ? substr((string) $context['new_values'], 0, 2000) : null,
        ];
        $connection = $pdo ?? db();
        $stmt = $connection->prepare('INSERT INTO audit_log (occurred_at, user_id, action, entity_type, entity_id, route, http_method, ip_address, user_agent, session_id, status, detail, old_values, new_values)
            VALUES (:occurred_at, :user_id, :action, :entity_type, :entity_id, :route, :http_method, :ip_address, :user_agent, :session_id, :status, :detail, :old_values, :new_values)');
        $stmt->execute($data);
    } catch (Throwable $exception) {
        error_log('Gagal menulis audit: ' . $exception->getMessage());
    }
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfField(): string
{
    return '<input type="hidden" name="_token" value="' . e(csrfToken()) . '">';
}

function verifyCsrf(): void
{
    $token = $_POST['_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!is_string($token) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        audit('CSRF_FAILURE', ['status' => 'failure', 'detail' => 'Token CSRF tidak valid']);
        http_response_code(419);
        echo '<div class="alert alert-danger m-4">Token keamanan tidak valid. Muat ulang halaman dan coba lagi.</div>';
        exit;
    }
}

function requirePost(): void
{
    if (requestMethod() !== 'POST') {
        audit('METHOD_NOT_ALLOWED', ['status' => 'failure', 'detail' => 'Endpoint hanya menerima POST']);
        http_response_code(405);
        echo '<div class="alert alert-warning m-4">Metode tidak diizinkan.</div>';
        exit;
    }
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][$type] = $message;
}

function flashes(): array
{
    $items = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $items;
}

function setErrors(array $errors): void
{
    $_SESSION['errors'] = $errors;
    $allowed = [
        'name', 'email', 'kode_jenis', 'nama_jenis', 'id_jenis_mobil', 'kode_alternatif',
        'nama_mobil', 'merek', 'tahun_produksi', 'harga_juta', 'kapasitas_mesin_cc',
        'kapasitas_penumpang', 'jarak_tempuh_km', 'transmisi', 'kepemilikan', 'asuransi',
        'k5_batas_1', 'k5_batas_2', 'k5_batas_3', 'k5_batas_4',
        'k6_batas_1', 'k6_batas_2', 'k6_batas_3', 'k7_ya', 'k7_tidak',
    ];
    for ($i = 1; $i <= 7; $i++) {
        $allowed[] = 'n' . $i;
    }
    $old = [];
    foreach ($allowed as $key) {
        if (isset($_POST[$key]) && is_string($_POST[$key])) {
            $old[$key] = $_POST[$key];
        }
    }
    $_SESSION['old'] = $old;
}

function errors(): array
{
    $items = $_SESSION['errors'] ?? [];
    unset($_SESSION['errors']);
    return $items;
}

function old(string $key, $default = '')
{
    $value = $_SESSION['old'][$key] ?? $default;
    return is_string($value) ? $value : $default;
}

function clearOld(): void
{
    unset($_SESSION['old']);
}

function user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    static $cached = null;
    if ($cached === null || $cached['id'] != $_SESSION['user_id']) {
        $cached = one('SELECT * FROM users WHERE id = ?', [$_SESSION['user_id']]);
    }
    return $cached ?: null;
}

function isAdmin(): bool
{
    $u = user();
    return $u !== null && $u['role'] === 'admin';
}

function requireLogin(): void
{
    if (user() === null) {
        audit('ACCESS_DENIED', ['status' => 'failure', 'detail' => 'Akses tanpa login']);
        redirect('login');
    }
}

function requireAdmin(): void
{
    requireLogin();
    if (!isAdmin()) {
        audit('ACCESS_DENIED', ['status' => 'failure', 'detail' => 'Akses admin ditolak']);
        http_response_code(403);
        echo '<div class="alert alert-danger m-4">Akses ini hanya untuk Admin.</div>';
        exit;
    }
}

function abortNotFound(): void
{
    audit('NOT_FOUND', ['status' => 'failure', 'detail' => 'Objek tidak ditemukan']);
    http_response_code(404);
    echo '<div class="alert alert-warning m-4">Data tidak ditemukan.</div>';
    exit;
}

function nf($value, int $decimals = 0): string
{
    return number_format((float) $value, $decimals, ',', '.');
}

function tgl($value): string
{
    if (!$value) {
        return '-';
    }
    return date('d M Y H:i', is_numeric($value) ? (int) $value : strtotime($value));
}

function input(string $key, $default = '')
{
    return $_POST[$key] ?? $default;
}

function setRememberCookie(string $token, int $expires): void
{
    setcookie('spk_remember', $token, [
        'expires' => $expires,
        'path' => '/',
        'secure' => isHttps(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function clearRememberCookie(): void
{
    setcookie('spk_remember', '', [
        'expires' => time() - 3600,
        'path' => '/',
        'secure' => isHttps(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function rememberTokenHash(string $token): string
{
    return hash('sha256', $token);
}

function restoreRememberedSession(): void
{
    if (!empty($_SESSION['user_id']) || empty($_COOKIE['spk_remember']) || !is_string($_COOKIE['spk_remember'])) {
        return;
    }

    $hash = rememberTokenHash($_COOKIE['spk_remember']);
    $row = one('SELECT id FROM users WHERE remember_token = ? AND remember_expires_at > NOW()', [$hash]);
    if (!$row) {
        clearRememberCookie();
        audit('REMEMBER_TOKEN_INVALID', ['status' => 'failure', 'detail' => 'Token ingat saya tidak valid atau kedaluwarsa']);
        return;
    }

    $userId = (int) $row['id'];
    $token = bin2hex(random_bytes(32));
    $expires = time() + 60 * 60 * 24 * 30;
    updateRow('users', [
        'remember_token' => rememberTokenHash($token),
        'remember_expires_at' => date('Y-m-d H:i:s', $expires),
    ], 'id = ?', [$userId]);
    setRememberCookie($token, $expires);

    $_SESSION['user_id'] = $userId;
    session_regenerate_id(true);
    audit('REMEMBER_LOGIN', ['user_id' => $userId, 'detail' => 'Login otomatis dari token']);
}

function validasiMobil(?int $userId, ?int $ignoreId = null): array
{
    $errors = [];
    $data = [];

    $jenisId = (int) input('id_jenis_mobil');
    if (!$jenisId || !one('SELECT id FROM jenis_mobil WHERE id = ?', [$jenisId])) {
        $errors[] = 'Jenis mobil tidak valid.';
    } else {
        $data['id_jenis_mobil'] = $jenisId;
    }

    $kode = trim((string) input('kode_alternatif'));
    if (!preg_match('/^[A-Z]\d{2}$/', $kode)) {
        $errors[] = 'Kode alternatif wajib berupa 1 huruf kapital diikuti 2 angka (contoh: A01).';
    } else {
        $sql = 'SELECT id FROM mobil WHERE kode_alternatif = ? AND ' . ($userId === null ? 'user_id IS NULL' : 'user_id = ?');
        $params = [$kode];
        if ($userId !== null) {
            $params[] = $userId;
        }
        $ada = one($sql, $params);
        if ($ada && (!$ignoreId || (int) $ada['id'] !== $ignoreId)) {
            $errors[] = 'Kode alternatif sudah digunakan.';
        }
        $data['kode_alternatif'] = $kode;
    }

    foreach ([
        'nama_mobil' => 'Nama mobil',
        'merek' => 'Merek',
        'transmisi' => 'Transmisi',
        'kepemilikan' => 'Kepemilikan',
        'asuransi' => 'Asuransi',
    ] as $field => $label) {
        $value = trim((string) input($field));
        if ($value === '' || mb_strlen($value) > 100) {
            $errors[] = $label . ' wajib diisi maksimal 100 karakter.';
        } else {
            $data[$field] = $value;
        }
    }

    $tahun = input('tahun_produksi');
    if (!ctype_digit((string) $tahun) || (int) $tahun < 1980 || (int) $tahun > 2030) {
        $errors[] = 'Tahun produksi harus antara 1980 dan 2030.';
    } else {
        $data['tahun_produksi'] = (int) $tahun;
    }

    foreach ([
        'harga_juta' => 'Harga',
        'kapasitas_mesin_cc' => 'Kapasitas mesin',
        'jarak_tempuh_km' => 'Jarak tempuh',
    ] as $field => $label) {
        $value = input($field);
        if (!is_numeric($value) || (float) $value < 0) {
            $errors[] = $label . ' harus berupa angka tidak negatif.';
        } else {
            $data[$field] = $value;
        }
    }

    $penumpang = input('kapasitas_penumpang');
    if (!ctype_digit((string) $penumpang) || (int) $penumpang < 1 || (int) $penumpang > 20) {
        $errors[] = 'Kapasitas penumpang harus antara 1 dan 20.';
    } else {
        $data['kapasitas_penumpang'] = (int) $penumpang;
    }

    if (!$errors) {
        $data = array_merge($data, hitungNilaiKriteria($data, $userId));
    }

    return ['data' => $data, 'errors' => $errors];
}
