<?php

$title = 'Data Pengguna';
$pengguna = all("SELECT u.*, (SELECT COUNT(*) FROM mobil m WHERE m.user_id = u.id) AS mobil_count FROM users u WHERE u.role = 'pengguna' ORDER BY u.name");

ob_start(); ?>
<div class="card card-soft">
    <div class="card-header">Calon Pembeli terdaftar</div>
    <div class="table-responsive">
        <table class="table table-modern mb-0 align-middle small">
            <thead><tr><th class="ps-4">Nama</th><th>Email</th><th>Jumlah mobil</th><th>Bergabung</th></tr></thead>
            <tbody>
                <?php if ($pengguna): ?>
                    <?php foreach ($pengguna as $p): ?>
                        <tr>
                            <td class="ps-4 fw-semibold"><?= e($p['name']) ?></td>
                            <td><?= e($p['email']) ?></td>
                            <td><span class="badge badge-benefit rounded-pill"><?= e($p['mobil_count']) ?></span></td>
                            <td><?= e(date('d M Y', strtotime($p['created_at']))) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="4" class="empty-state">Belum ada pengguna terdaftar.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../templates/layout_dashboard.php';
