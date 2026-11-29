<?php

$title = 'Audit Log';

$filterAksi = trim((string) ($_GET['aksi'] ?? ''));
$filterStatus = trim((string) ($_GET['status'] ?? ''));
$halaman = max(1, (int) ($_GET['halaman'] ?? 1));
$perHalaman = 50;
$offset = ($halaman - 1) * $perHalaman;

$where = [];
$params = [];
if ($filterAksi !== '') {
    $where[] = 'a.action = ?';
    $params[] = $filterAksi;
}
if ($filterStatus !== '') {
    $where[] = 'a.status = ?';
    $params[] = $filterStatus;
}
$klausa = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$total = (int) one('SELECT COUNT(*) AS c FROM audit_log a ' . $klausa, $params)['c'];
$jumlahHalaman = max(1, (int) ceil($total / $perHalaman));
$halaman = min($halaman, $jumlahHalaman);
$offset = ($halaman - 1) * $perHalaman;

$log = all(
    'SELECT a.*, u.name AS nama_pengguna FROM audit_log a LEFT JOIN users u ON u.id = a.user_id '
    . $klausa . ' ORDER BY a.occurred_at DESC, a.id DESC LIMIT ' . $perHalaman . ' OFFSET ' . $offset,
    $params
);

$aksiTersedia = all('SELECT DISTINCT action FROM audit_log ORDER BY action');

ob_start(); ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h5 class="section-title mb-1">Audit Log</h5>
        <p class="text-secondary small mb-0">Catatan aktivitas sistem: autentikasi, akses, perubahan data, dan perhitungan.</p>
    </div>
    <span class="badge badge-benefit rounded-pill"><?= $total ?> entri</span>
</div>

<div class="card card-soft mb-3">
    <div class="card-body p-3">
        <form method="get" class="row g-2 align-items-end">
            <input type="hidden" name="r" value="admin/audit">
            <div class="col-md-4">
                <label class="form-label">Aksi</label>
                <select name="aksi" class="form-select">
                    <option value="">Semua aksi</option>
                    <?php foreach ($aksiTersedia as $a): ?>
                        <option value="<?= e($a['action']) ?>" <?= $filterAksi === $a['action'] ? 'selected' : '' ?>><?= e($a['action']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua status</option>
                    <option value="success" <?= $filterStatus === 'success' ? 'selected' : '' ?>>success</option>
                    <option value="failure" <?= $filterStatus === 'failure' ? 'selected' : '' ?>>failure</option>
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary rounded-3">Terapkan</button>
                <a href="<?= e(u('admin/audit')) ?>" class="btn btn-outline-secondary rounded-3">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card card-soft">
    <div class="table-responsive">
        <table class="table table-modern mb-0 align-middle small">
            <thead>
                <tr>
                    <th class="ps-4">Waktu</th><th>Pengguna</th><th>Aksi</th><th>Entitas</th>
                    <th>Rute</th><th>Status</th><th>IP</th><th class="pe-4">Detail</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($log): ?>
                    <?php foreach ($log as $row): ?>
                        <tr>
                            <td class="ps-4"><?= e(tgl($row['occurred_at'])) ?></td>
                            <td><?= e($row['nama_pengguna'] ?? '-') ?></td>
                            <td><span class="badge text-bg-light"><?= e($row['action']) ?></span></td>
                            <td>
                                <?php if ($row['entity_type']): ?>
                                    <?= e($row['entity_type']) ?><?= $row['entity_id'] ? ' #' . e($row['entity_id']) : '' ?>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td><?= e($row['route'] ?? '-') ?></td>
                            <td>
                                <span class="badge <?= $row['status'] === 'failure' ? 'badge-cost' : 'badge-benefit' ?>"><?= e($row['status']) ?></span>
                            </td>
                            <td><?= e($row['ip_address'] ?? '-') ?></td>
                            <td class="pe-4"><?= e($row['detail'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="8" class="empty-state">Belum ada entri audit.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if ($jumlahHalaman > 1): ?>
    <nav class="mt-3">
        <ul class="pagination pagination-sm">
            <?php for ($i = 1; $i <= $jumlahHalaman; $i++): ?>
                <li class="page-item <?= $i === $halaman ? 'active' : '' ?>">
                    <a class="page-link" href="<?= e(u('admin/audit', ['halaman' => $i, 'aksi' => $filterAksi, 'status' => $filterStatus])) ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
<?php endif; ?>
<?php $content = ob_get_clean(); include __DIR__ . '/../templates/layout_dashboard.php';
