<form method="post" action="<?= e($action) ?>">
    <?= csrfField() ?>
    <?php if (strtoupper($method) !== 'POST'): ?>
        <input type="hidden" name="_method" value="<?= e($method) ?>">
    <?php endif; ?>

    <div class="card card-soft mb-3">
        <div class="card-header">Data mobil</div>
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Jenis mobil</label>
                    <select name="id_jenis_mobil" class="form-select" required>
                        <?php foreach ($jenis as $j): ?>
                            <option value="<?= e($j['id']) ?>" <?= old('id_jenis_mobil', $item['id_jenis_mobil'] ?? '') == $j['id'] ? 'selected' : '' ?>>
                                <?= e($j['nama_jenis']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Kode alternatif</label>
                    <input name="kode_alternatif" class="form-control" maxlength="3" pattern="[A-Z][0-9]{2}" placeholder="A01" title="1 huruf kapital diikuti 2 angka, misalnya A01" value="<?= e(old('kode_alternatif', $item['kode_alternatif'] ?? '')) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nama mobil</label>
                    <input name="nama_mobil" class="form-control" value="<?= e(old('nama_mobil', $item['nama_mobil'] ?? '')) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Merek</label>
                    <input name="merek" class="form-control" value="<?= e(old('merek', $item['merek'] ?? '')) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tahun produksi</label>
                    <input name="tahun_produksi" type="number" min="1980" max="2030" class="form-control" value="<?= e(old('tahun_produksi', $item['tahun_produksi'] ?? '')) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Harga (juta rupiah)</label>
                    <input name="harga_juta" type="number" step="0.01" min="0" class="form-control" value="<?= e(old('harga_juta', $item['harga_juta'] ?? '')) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Kapasitas mesin (cc)</label>
                    <input name="kapasitas_mesin_cc" type="number" step="0.01" min="0" class="form-control" value="<?= e(old('kapasitas_mesin_cc', $item['kapasitas_mesin_cc'] ?? '')) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Kapasitas penumpang</label>
                    <input name="kapasitas_penumpang" type="number" min="1" max="20" class="form-control" value="<?= e(old('kapasitas_penumpang', $item['kapasitas_penumpang'] ?? '')) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Jarak tempuh (km)</label>
                    <input name="jarak_tempuh_km" type="number" step="0.01" min="0" class="form-control" value="<?= e(old('jarak_tempuh_km', $item['jarak_tempuh_km'] ?? '')) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Transmisi</label>
                    <select name="transmisi" class="form-select" required>
                        <?php foreach (['Matic', 'Manual'] as $o): ?>
                            <option <?= old('transmisi', $item['transmisi'] ?? '') === $o ? 'selected' : '' ?>><?= $o ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Kepemilikan</label>
                    <select name="kepemilikan" class="form-select" required>
                        <?php foreach (['Pribadi', 'Konsesi', 'Lainnya'] as $o): ?>
                            <option <?= old('kepemilikan', $item['kepemilikan'] ?? '') === $o ? 'selected' : '' ?>><?= $o ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Asuransi</label>
                    <select name="asuransi" class="form-select" required>
                        <?php foreach (['Ya', 'Tidak'] as $o): ?>
                            <option <?= old('asuransi', $item['asuransi'] ?? '') === $o ? 'selected' : '' ?>><?= $o ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-soft mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Nilai kriteria MOORA</span>
            <span class="badge badge-benefit rounded-pill">Otomatis</span>
        </div>
        <div class="card-body p-4">
            <p class="text-secondary small mb-3">
                Nilai K1–K7 dihitung otomatis dari data mobil di atas. Anda tidak perlu mengisi nilai kriteria manual;
                nama, jenis, dan bobot kriteria tetap mengikuti jurnal acuan. Ambang konversi K5–K7 dapat diatur
                melalui menu Range Kriteria.
            </p>
            <div class="row g-2 small text-secondary">
                <div class="col-md-4">K1 Harga ← Harga (juta rupiah)</div>
                <div class="col-md-4">K2 Tahun Produksi ← Tahun produksi</div>
                <div class="col-md-4">K3 Kapasitas Mesin ← Kapasitas mesin (cc)</div>
                <div class="col-md-4">K4 Kapasitas Penumpang ← Kapasitas penumpang</div>
                <div class="col-md-4">K5 Pemeliharaan ← Jarak tempuh</div>
                <div class="col-md-4">K6 Suku Cadang ← Tahun produksi</div>
                <div class="col-md-4">K7 Layanan Aftersales ← Asuransi</div>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary rounded-3 px-4">Simpan</button>
        <a href="<?= e($cancel) ?>" class="btn btn-outline-secondary rounded-3 px-4">Batal</a>
    </div>
</form>
