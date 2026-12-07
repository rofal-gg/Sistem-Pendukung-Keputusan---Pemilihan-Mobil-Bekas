<form method="post" action="<?= e($action) ?>">
    <?= csrfField() ?>

    <div class="card card-soft mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>K5 — Pemeliharaan (dari jarak tempuh)</span>
            <span class="badge badge-benefit rounded-pill">km</span>
        </div>
        <div class="card-body p-4">
            <p class="small text-secondary mb-3">Batas harus menaik. Jarak ≤ batas 1 = nilai 5, ≤ batas 2 = 4, ≤ batas 3 = 3, ≤ batas 4 = 2, di atas batas 4 = 1.</p>
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Batas 1 (nilai 5)</label>
                    <input name="k5_batas_1" type="number" step="0.01" min="0" class="form-control" value="<?= e(old('k5_batas_1', $values['k5_batas_1'] ?? '')) ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Batas 2 (nilai 4)</label>
                    <input name="k5_batas_2" type="number" step="0.01" min="0" class="form-control" value="<?= e(old('k5_batas_2', $values['k5_batas_2'] ?? '')) ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Batas 3 (nilai 3)</label>
                    <input name="k5_batas_3" type="number" step="0.01" min="0" class="form-control" value="<?= e(old('k5_batas_3', $values['k5_batas_3'] ?? '')) ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Batas 4 (nilai 2)</label>
                    <input name="k5_batas_4" type="number" step="0.01" min="0" class="form-control" value="<?= e(old('k5_batas_4', $values['k5_batas_4'] ?? '')) ?>" required>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-soft mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>K6 — Suku Cadang (dari tahun produksi)</span>
            <span class="badge badge-benefit rounded-pill">tahun</span>
        </div>
        <div class="card-body p-4">
            <p class="small text-secondary mb-3">Batas harus menurun. Tahun ≥ batas 1 = nilai 5, ≥ batas 2 = 4, ≥ batas 3 = 3, di bawah batas 3 = 2.</p>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Batas 1 (nilai 5)</label>
                    <input name="k6_batas_1" type="number" min="1900" max="2100" class="form-control" value="<?= e(old('k6_batas_1', $values['k6_batas_1'] ?? '')) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Batas 2 (nilai 4)</label>
                    <input name="k6_batas_2" type="number" min="1900" max="2100" class="form-control" value="<?= e(old('k6_batas_2', $values['k6_batas_2'] ?? '')) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Batas 3 (nilai 3)</label>
                    <input name="k6_batas_3" type="number" min="1900" max="2100" class="form-control" value="<?= e(old('k6_batas_3', $values['k6_batas_3'] ?? '')) ?>" required>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-soft mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>K7 — Layanan Aftersales (dari asuransi)</span>
            <span class="badge badge-benefit rounded-pill">skala 1–5</span>
        </div>
        <div class="card-body p-4">
            <p class="small text-secondary mb-3">Nilai untuk mobil berasuransi dan tidak berasuransi, masing-masing 1 sampai 5.</p>
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Asuransi Ya</label>
                    <input name="k7_ya" type="number" min="1" max="5" class="form-control" value="<?= e(old('k7_ya', $values['k7_ya'] ?? '')) ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Asuransi Tidak</label>
                    <input name="k7_tidak" type="number" min="1" max="5" class="form-control" value="<?= e(old('k7_tidak', $values['k7_tidak'] ?? '')) ?>" required>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary rounded-3 px-4">Simpan Range</button>
        <a href="<?= e($cancel) ?>" class="btn btn-outline-secondary rounded-3 px-4">Batal</a>
    </div>
</form>
