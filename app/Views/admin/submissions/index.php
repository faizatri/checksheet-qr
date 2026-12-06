<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="head-row">
    <h1>Riwayat Pengisian</h1>
    <a class="btn" href="<?= site_url('admin/submissions/export') . '?' . http_build_query(array_filter($filters)) ?>">Export CSV (Excel)</a>
</div>

<form class="filters card" method="get" action="<?= site_url('admin/submissions') ?>">
    <label>Dari <input type="date" name="from" value="<?= esc($filters['from']) ?>"></label>
    <label>Sampai <input type="date" name="to" value="<?= esc($filters['to']) ?>"></label>
    <label>Objek
        <select name="asset_id">
            <option value="">Semua</option>
            <?php foreach ($assets as $a): ?>
                <option value="<?= $a['id'] ?>" <?= (string) $filters['asset_id'] === (string) $a['id'] ? 'selected' : '' ?>><?= esc($a['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Status
        <select name="status">
            <option value="">Semua</option>
            <option value="OK" <?= $filters['status'] === 'OK' ? 'selected' : '' ?>>OK</option>
            <option value="NG" <?= $filters['status'] === 'NG' ? 'selected' : '' ?>>NG</option>
        </select>
    </label>
    <div class="filter-actions">
        <button class="btn primary" type="submit">Terapkan</button>
        <a class="btn" href="<?= site_url('admin/submissions') ?>">Reset</a>
    </div>
</form>

<div class="table-wrap">
<table>
    <thead><tr><th>#</th><th>Waktu</th><th>Objek</th><th>Pengisi</th><th>Status</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($rows as $s): ?>
        <tr>
            <td><?= (int) $s['id'] ?></td>
            <td><?= esc($s['submitted_at']) ?></td>
            <td><?= esc($s['asset_name']) ?> <small class="muted">(<?= esc($s['asset_code']) ?>)</small></td>
            <td><?= esc($s['submitter_name']) ?></td>
            <td><span class="pill <?= $s['overall_status'] === 'NG' ? 'ng' : 'ok' ?>"><?= esc($s['overall_status']) ?></span></td>
            <td><a href="<?= site_url('admin/submissions/' . $s['id']) ?>">Detail</a></td>
        </tr>
    <?php endforeach; ?>
    <?php if (! $rows): ?>
        <tr><td colspan="6" class="muted">Tidak ada data.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</div>

<div class="pager"><?= $pager->links() ?></div>
<?= $this->endSection() ?>
