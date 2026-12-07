<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<h1>Dashboard</h1>
<p class="page-sub">Ringkasan aktivitas pemeriksaan hari ini.</p>

<div class="stats">
    <div class="stat"><span><?= (int) $assetCount ?></span>Objek aktif</div>
    <div class="stat"><span><?= (int) $todayCount ?></span>Pengisian hari ini</div>
    <div class="stat <?= $todayNgCount > 0 ? 'bad' : 'good' ?>"><span><?= (int) $todayNgCount ?></span>NG hari ini</div>
</div>

<h2>10 pengisian terakhir</h2>
<div class="table-wrap">
<table>
    <thead><tr><th>Waktu</th><th>Objek</th><th>Pengisi</th><th>Status</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($latest as $s): ?>
        <tr>
            <td><?= esc($s['submitted_at']) ?></td>
            <td><?= esc($s['asset_name']) ?> <small class="muted">(<?= esc($s['asset_code']) ?>)</small></td>
            <td><?= esc($s['submitter_name']) ?></td>
            <td><span class="pill <?= $s['overall_status'] === 'NG' ? 'ng' : 'ok' ?>"><?= esc($s['overall_status']) ?></span></td>
            <td><a href="<?= site_url('admin/submissions/' . $s['id']) ?>">Detail</a></td>
        </tr>
    <?php endforeach; ?>
    <?php if (! $latest): ?>
        <tr><td colspan="5" class="muted">Belum ada pengisian.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</div>
<?= $this->endSection() ?>
