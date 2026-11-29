<?php

$title = 'Masuk';

if (requestMethod() === 'POST') {
    $errors = [];
    $email = trim(input('email'));
    $password = (string) input('password');

    if ($email === '') {
        $errors[] = 'Kolom email wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid.';
    }
    if ($password === '') {
        $errors[] = 'Kolom kata sandi wajib diisi.';
    }

    if ($errors) {
        audit('LOGIN_FAILURE', ['status' => 'failure', 'detail' => 'Validasi login gagal']);
        setErrors($errors);
        redirect('login');
    }

    $akun = one('SELECT * FROM users WHERE email = ?', [$email]);
    $akunId = $akun ? (int) $akun['id'] : null;

    if ($akun && !empty($akun['locked_until']) && strtotime($akun['locked_until']) > time()) {
        audit('LOGIN_BLOCKED', [
            'user_id' => $akunId,
            'status' => 'failure',
            'detail' => 'Login ditolak karena akun terkunci',
        ]);
        setErrors(['Akun terkunci sementara. Coba lagi setelah ' . tgl($akun['locked_until']) . '.']);
        redirect('login');
    }

    if (!$akun || !password_verify($password, $akun['password'])) {
        $gagal = $akun ? (int) $akun['failed_login_count'] + 1 : 1;
        $kunci = $gagal >= 5 ? date('Y-m-d H:i:s', time() + 15 * 60) : null;
        if ($akun) {
            updateRow('users', [
                'failed_login_count' => $gagal,
                'locked_until' => $kunci,
            ], 'id = ?', [$akunId]);
        }
        audit('LOGIN_FAILURE', [
            'user_id' => $akunId,
            'status' => 'failure',
            'detail' => 'Kredensial salah untuk ' . $email . ' (percobaan ke-' . $gagal . ')',
        ]);
        setErrors(['Email atau kata sandi salah.']);
        redirect('login');
    }

    updateRow('users', [
        'failed_login_count' => 0,
        'locked_until' => null,
        'last_login_at' => date('Y-m-d H:i:s'),
        'last_login_ip' => clientIp(),
    ], 'id = ?', [$akunId]);

    session_regenerate_id(true);
    unset($_SESSION['csrf_token']);
    $_SESSION['user_id'] = $akunId;

    clearRememberCookie();
    updateRow('users', ['remember_token' => null, 'remember_expires_at' => null], 'id = ?', [$akunId]);

    if (!empty($_POST['remember'])) {
        $token = bin2hex(random_bytes(32));
        $expires = time() + 60 * 60 * 24 * 30;
        updateRow('users', [
            'remember_token' => rememberTokenHash($token),
            'remember_expires_at' => date('Y-m-d H:i:s', $expires),
        ], 'id = ?', [$akunId]);
        setRememberCookie($token, $expires);
    }

    audit('LOGIN_SUCCESS', ['user_id' => $akunId, 'detail' => 'Login berhasil']);
    flash('success', 'Selamat datang, ' . $akun['name'] . '.');
    redirect($akun['role'] === 'admin' ? 'admin' : 'saya');
}

ob_start(); ?>
<h4 class="section-title mb-1">Selamat datang kembali</h4>
<p class="text-secondary small mb-4">Masuk untuk mengelola data dan perhitungan MOORA.</p>

<form method="post" action="<?= e(u('login')) ?>">
    <?= csrfField() ?>
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input id="email" name="email" type="email" class="form-control" value="<?= e(old('email')) ?>" autocomplete="username" required autofocus>
    </div>
    <div class="mb-3">
        <label for="password" class="form-label">Kata sandi</label>
        <input id="password" name="password" type="password" class="form-control" autocomplete="current-password" required>
    </div>
    <div class="form-check mb-4">
        <input class="form-check-input" type="checkbox" name="remember" id="remember">
        <label class="form-check-label small" for="remember">Ingat saya</label>
    </div>
    <button type="submit" class="btn btn-primary w-100 rounded-3 py-2 fw-semibold">Masuk</button>
</form>

<p class="text-center small text-secondary mt-4 mb-0">
    Belum punya akun? <a href="<?= e(u('register')) ?>" class="text-decoration-none fw-semibold">Daftar sebagai Calon Pembeli</a>
</p>
<?php $content = ob_get_clean(); include __DIR__ . '/../templates/layout_auth.php';
