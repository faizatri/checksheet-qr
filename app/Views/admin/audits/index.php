<?php
use App\Models\AuditModel;
?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="head-row">
    <h1>Audit 5S</h1>
    <a class="btn primary" href="<?= site_url('admin/audits/new') ?>">+ Audit baru</a>
</div>
<p class="page-sub">Nilai tiap kategori 1&ndash;5. Skor = jumlah nilai dibagi 25.</p>

<div class="table-wrap">
<table>
    <thead>
        <tr>
            <th>Tanggal</th><th>Auditor</th>
            <?php foreach (AuditModel::CATEGORIES as $c): ?><th title="<?= esc($c[1]) ?>"><?= esc($c[0]) ?></th><?php endforeach; ?>
            <th>Skor</th><th>Catatan</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($rows as $a): ?>
        <?php [$label, $tone] = AuditModel::grade((int) $a['score_pct']); ?>
        <tr>
            <td><?= esc($a['audit_date']) ?></td>
            <td><?= esc($a['auditor_name']) ?></td>
            <?php foreach (array_keys(AuditModel::CATEGORIES) as $col): ?><td><?= (int) $a[$col] ?></td><?php endforeach; ?>
            <td><span class="pill <?= $tone === 'good' ? 'ok' : ($tone === 'warn' ? 'warn' : 'ng') ?>"><?= (int) $a['score_pct'] ?>% &middot; <?= $label ?></span></td>
            <td><?= esc((string) $a['notes']) ?></td>
        </tr>
    <?php endforeach; ?>
    <?php if (! $rows): ?>
        <tr><td colspan="9" class="muted">Belum ada audit.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</div>
<?= $this->endSection() ?>
