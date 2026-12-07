<?php $area = str_starts_with($r, 'admin') ? 'admin' : 'saya'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php include __DIR__ . '/head.php'; ?>
</head>
<body>
    <aside class="sidebar">
        <a href="<?= e(u('home')) ?>" class="d-flex align-items-center gap-2 text-white text-decoration-none mb-4 px-2">
            <span class="brand-mark">M</span>
            <span class="fw-bold">SPK MOORA</span>
        </a>

        <div class="sidebar-label"><?= $area === 'admin' ? 'Area Administrator' : 'Area Calon Pembeli' ?></div>

        <?php if ($area === 'admin'): ?>
            <a class="<?= $r === 'admin' ? 'active' : '' ?>" href="<?= e(u('admin')) ?>"><i class="bi bi-grid-1x2"></i> Dashboard</a>
            <a class="<?= str_starts_with($r, 'admin/jenis-mobil') ? 'active' : '' ?>" href="<?= e(u('admin/jenis-mobil')) ?>"><i class="bi bi-tags"></i> Jenis Mobil</a>
            <a class="<?= str_starts_with($r, 'admin/mobil') ? 'active' : '' ?>" href="<?= e(u('admin/mobil')) ?>"><i class="bi bi-car-front"></i> Mobil Publik</a>
            <a class="<?= $r === 'admin/kriteria' ? 'active' : '' ?>" href="<?= e(u('admin/kriteria')) ?>"><i class="bi bi-list-check"></i> Kriteria</a>
            <a class="<?= $r === 'admin/range-kriteria' ? 'active' : '' ?>" href="<?= e(u('admin/range-kriteria')) ?>"><i class="bi bi-sliders2"></i> Range Kriteria</a>
            <a class="<?= str_starts_with($r, 'admin/perhitungan') ? 'active' : '' ?>" href="<?= e(u('admin/perhitungan')) ?>"><i class="bi bi-calculator"></i> Hitung MOORA</a>
            <a class="<?= str_starts_with($r, 'admin/riwayat') ? 'active' : '' ?>" href="<?= e(u('admin/riwayat')) ?>"><i class="bi bi-clock-history"></i> Riwayat</a>
            <a class="<?= $r === 'admin/pengguna' ? 'active' : '' ?>" href="<?= e(u('admin/pengguna')) ?>"><i class="bi bi-people"></i> Pengguna</a>
            <a class="<?= str_starts_with($r, 'admin/audit') ? 'active' : '' ?>" href="<?= e(u('admin/audit')) ?>"><i class="bi bi-shield-lock"></i> Audit Log</a>
        <?php else: ?>
            <a class="<?= $r === 'saya' ? 'active' : '' ?>" href="<?= e(u('saya')) ?>"><i class="bi bi-grid-1x2"></i> Dashboard</a>
            <a class="<?= str_starts_with($r, 'saya/mobil') ? 'active' : '' ?>" href="<?= e(u('saya/mobil')) ?>"><i class="bi bi-car-front"></i> Mobil Saya</a>
            <a class="<?= $r === 'saya/range-kriteria' ? 'active' : '' ?>" href="<?= e(u('saya/range-kriteria')) ?>"><i class="bi bi-sliders2"></i> Range Kriteria</a>
            <a class="<?= str_starts_with($r, 'saya/perhitungan') ? 'active' : '' ?>" href="<?= e(u('saya/perhitungan')) ?>"><i class="bi bi-calculator"></i> Hitung MOORA</a>
            <a class="<?= str_starts_with($r, 'saya/hasil') ? 'active' : '' ?>" href="<?= e(u('saya/hasil')) ?>"><i class="bi bi-trophy"></i> Hasil Saya</a>
            <a class="<?= $r === 'saya/riwayat' ? 'active' : '' ?>" href="<?= e(u('saya/riwayat')) ?>"><i class="bi bi-clock-history"></i> Riwayat</a>
        <?php endif; ?>

        <div class="sidebar-label">Navigasi</div>
        <a href="<?= e(u('home')) ?>"><i class="bi bi-house"></i> Lihat Situs Publik</a>
    </aside>

    <div class="main-content">
        <div class="topbar d-flex align-items-center justify-content-between">
            <h6 class="mb-0 fw-bold section-title"><?= e($title ?? 'Dashboard') ?></h6>
            <div class="d-flex align-items-center gap-3">
                <span class="small text-secondary d-none d-sm-inline"><?= e(user()['name']) ?></span>
                <form method="post" action="<?= e(u('logout')) ?>">
                    <?= csrfField() ?>
                    <button class="btn btn-outline-secondary btn-sm rounded-3" type="submit">
                        <i class="bi bi-box-arrow-right"></i> Keluar
                    </button>
                </form>
            </div>
        </div>

        <div class="container-fluid py-4">
            <?php include __DIR__ . '/alerts.php'; ?>
            <?= $content ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
