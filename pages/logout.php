<?php

if (requestMethod() === 'POST') {
    audit('LOGOUT', ['detail' => 'Pengguna keluar dari sistem']);
    if (!empty($_COOKIE['spk_remember'])) {
        $hash = rememberTokenHash((string) $_COOKIE['spk_remember']);
        updateRow('users', ['remember_token' => null, 'remember_expires_at' => null], 'remember_token = ?', [$hash]);
        clearRememberCookie();
    }
    $_SESSION = [];
    session_destroy();
    session_start();
    session_regenerate_id(true);
    unset($_SESSION['csrf_token']);
    flash('success', 'Anda telah keluar.');
}

redirect('home');
