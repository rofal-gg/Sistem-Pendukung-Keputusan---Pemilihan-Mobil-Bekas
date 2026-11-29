<!DOCTYPE html>
<html lang="id">
<head>
    <?php include __DIR__ . '/head.php'; ?>
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top" style="--bs-border-color: var(--line);">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="<?= e(u('home')) ?>">
                <span class="brand-mark">M</span>
                <span>SPK <span class="text-success">MOORA</span></span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navPublik">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navPublik">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                    <li class="nav-item">
                        <a class="nav-link <?= $r === 'home' ? 'active fw-semibold' : '' ?>" href="<?= e(u('home')) ?>">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= str_starts_with($r, 'hasil') ? 'active fw-semibold' : '' ?>" href="<?= e(u('hasil')) ?>">Hasil Peringkat</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $r === 'tentang' ? 'active fw-semibold' : '' ?>" href="<?= e(u('tentang')) ?>">Metodologi</a>
                    </li>
                    <?php $akun = user(); ?>
                    <?php if ($akun): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                                <span class="brand-mark" style="width:30px;height:30px;font-size:13px"><?= e(substr($akun['name'], 0, 1)) ?></span>
                                <?= e($akun['name']) ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                <li><a class="dropdown-item" href="<?= e(u(isAdmin() ? 'admin' : 'saya')) ?>">Dashboard</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="post" action="<?= e(u('logout')) ?>">
                                        <?= csrfField() ?>
                                        <button class="dropdown-item text-danger" type="submit">Keluar</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="<?= e(u('login')) ?>">Masuk</a></li>
                        <li class="nav-item"><a class="btn btn-primary btn-sm rounded-3 px-3" href="<?= e(u('register')) ?>">Daftar</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-4"><?= $content ?></main>

    <footer class="container py-4 mt-4 border-top footer-note">
        <div class="d-flex flex-wrap justify-content-between gap-2">
            <span>SPK Pemilihan Mobil Bekas Berkualitas — Metode MOORA</span>
            <span>Perancangan basis data &amp; implementasi web</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
