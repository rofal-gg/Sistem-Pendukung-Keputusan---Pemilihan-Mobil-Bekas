<!DOCTYPE html>
<html lang="id">
<head>
    <?php include __DIR__ . '/head.php'; ?>
</head>
<body>
<div class="container-fluid min-vh-100">
    <div class="row g-0 min-vh-100">
        <div class="col-lg-6 d-none d-lg-flex align-items-center justify-content-center text-white"
             style="background: radial-gradient(circle at 20% 20%, rgba(20,184,166,.35), transparent 45%), linear-gradient(135deg,#0f172a,#115e59);">
            <div class="p-5" style="max-width: 460px">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <span class="brand-mark">M</span>
                    <span class="fs-4 fw-bold">SPK MOORA</span>
                </div>
                <h1 class="fw-bold display-6">Keputusan yang lebih terarah untuk mobil bekas.</h1>
                <p class="text-white-50 mt-3">
                    Kelola alternatif mobil, isi nilai kriteria, dan lihat peringkat MOORA dalam satu tempat yang sederhana.
                </p>
                <div class="mt-5 d-flex gap-4">
                    <div><div class="fs-4 fw-bold">7</div><div class="small text-white-50">Kriteria</div></div>
                    <div><div class="fs-4 fw-bold">MOORA</div><div class="small text-white-50">Metode</div></div>
                    <div><div class="fs-4 fw-bold">MySQL</div><div class="small text-white-50">Basis data</div></div>
                </div>
            </div>
        </div>

        <div class="col-lg-6 d-flex align-items-center justify-content-center bg-white">
            <div class="w-100" style="max-width: 420px">
                <div class="d-lg-none mb-4 text-center">
                    <span class="brand-mark">M</span>
                </div>
                <?php include __DIR__ . '/alerts.php'; ?>
                <?= $content ?>
                <p class="footer-note text-center mt-4 mb-0">
                    SPK Pemilihan Mobil Bekas Berkualitas · Metode MOORA
                </p>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
