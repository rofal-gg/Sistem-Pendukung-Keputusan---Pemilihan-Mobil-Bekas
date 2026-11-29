<?php

$title = 'Daftar';

if (requestMethod() === 'POST') {
    $errors = [];
    $name = trim(input('name'));
    $email = trim(input('email'));
    $password = (string) input('password');
    $confirmation = (string) input('password_confirmation');

    if ($name === '' || mb_strlen($name) > 255) {
        $errors[] = 'Nama lengkap wajib diisi maksimal 255 karakter.';
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email wajib diisi dengan format yang benar.';
    } elseif (one('SELECT id FROM users WHERE email = ?', [$email])) {
        $errors[] = 'Email sudah terdaftar.';
    }
    if (mb_strlen($password) < 6 || mb_strlen($password) > 255) {
        $errors[] = 'Kata sandi minimal 6 karakter.';
    }
    if ($password !== $confirmation) {
        $errors[] = 'Konfirmasi kata sandi tidak cocok.';
    }

    if ($errors) {
        audit('REGISTER_FAILURE', ['status' => 'failure', 'detail' => 'Validasi pendaftaran gagal: ' . $email]);
        setErrors($errors);
        redirect('register');
    }

    $id = insertRow('users', [
        'name' => $name,
        'email' => $email,
        'password' => password_hash($password, PASSWORD_BCRYPT),
        'role' => 'pengguna',
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s'),
    ]);

    session_regenerate_id(true);
    unset($_SESSION['csrf_token']);
    $_SESSION['user_id'] = $id;
    audit('REGISTER', ['user_id' => $id, 'entity_type' => 'users', 'entity_id' => (string) $id, 'detail' => 'Pendaftaran akun: ' . $email]);
    flash('success', 'Akun berhasil dibuat. Silakan input mobil Anda.');
    redirect('saya');
}

ob_start(); ?>
<h4 class="section-title mb-1">Buat akun Calon Pembeli</h4>
<p class="text-secondary small mb-4">Data mobil dan hasil perhitungan Anda akan tersimpan terpisah dari data publik.</p>

<form method="post" action="<?= e(u('register')) ?>">
    <?= csrfField() ?>
    <div class="mb-3">
        <label for="name" class="form-label">Nama lengkap</label>
        <input id="name" name="name" type="text" class="form-control" value="<?= e(old('name')) ?>" required autofocus>
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input id="email" name="email" type="email" class="form-control" value="<?= e(old('email')) ?>" required>
    </div>
    <div class="mb-3">
        <label for="password" class="form-label">Kata sandi</label>
        <input id="password" name="password" type="password" class="form-control" minlength="6" required>
        <div class="form-text">Minimal 6 karakter.</div>
    </div>
    <div class="mb-4">
        <label for="password_confirmation" class="form-label">Ulangi kata sandi</label>
        <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary w-100 rounded-3 py-2 fw-semibold">Daftar &amp; Lanjutkan</button>
</form>

<p class="text-center small text-secondary mt-4 mb-0">
    Sudah punya akun? <a href="<?= e(u('login')) ?>" class="text-decoration-none fw-semibold">Masuk</a>
</p>
<?php $content = ob_get_clean(); include __DIR__ . '/../templates/layout_auth.php';
