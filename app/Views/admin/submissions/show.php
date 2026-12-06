<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="head-row">
    <h1>Detail Pengisian #<?= (int) $sub['id'] ?></h1>
    <a class="btn" href="<?= site_url('admin/submissions') ?>">&larr; Kembali</a>
</div>

<div class="card">
    <dl class="meta">
        <dt>Objek</dt><dd><?= esc($sub['asset_name']) ?> <small class="muted">(<?= esc($sub['asset_code']) ?>)</small></dd>
        <?php if (! empty($sub['asset_location'])): ?>
            <dt>Lokasi</dt><dd><?= esc($sub['asset_location']) ?></dd>
        <?php endif; ?>
        <dt>Pengisi</dt><dd><?= esc($sub['submitter_name']) ?></dd>
        <dt>Waktu</dt><dd><?= esc($sub['submitted_at']) ?></dd>
        <dt>Status</dt><dd><span class="pill <?= $sub['overall_status'] === 'NG' ? 'ng' : 'ok' ?>"><?= esc($sub['overall_status']) ?></span></dd>
        <?php if (! empty($sub['notes'])): ?>
            <dt>Catatan</dt><dd><?= nl2br(esc($sub['notes'])) ?></dd>
        <?php endif; ?>
    </dl>
</div>

<div class="table-wrap">
<table>
    <thead><tr><th>Item</th><th>Jawaban</th><th>Status</th></tr></thead>
    <tbody>
    <?php foreach ($answers as $a): ?>
        <tr>
            <td><?= esc($a['item_label']) ?></td>
            <td>
                <?php if (! empty($a['photo_path'])): ?>
                    <a href="<?= site_url('admin/photo/' . $a['id']) ?>" target="_blank">
                        <img class="photo-thumb" src="<?= site_url('admin/photo/' . $a['id']) ?>" alt="Foto">
                    </a>
                <?php elseif ($a['value'] === null || $a['value'] === ''): ?>
                    <span class="muted">-</span>
                <?php else: ?>
                    <?= nl2br(esc($a['value'])) ?> <?= esc($a['item_unit'] ?? '') ?>
                <?php endif; ?>
            </td>
            <td>
                <?php if ($a['status']): ?>
                    <span class="pill <?= $a['status'] === 'NG' ? 'ng' : 'ok' ?>"><?= esc($a['status']) ?></span>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?= $this->endSection() ?>
