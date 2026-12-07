<?php
$tabs = ['open' => 'Terbuka', 'done' => 'Selesai', 'all' => 'Semua'];
?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="head-row">
    <h1>Follow-up</h1>
</div>
<p class="page-sub">Temuan dari checksheet yang NG dan dari audit 5S. Tandai selesai setelah ditindaklanjuti.</p>

<div class="tabs">
    <?php foreach ($tabs as $k => $label): ?>
        <a class="<?= $filter === $k ? 'active' : '' ?>" href="<?= site_url('admin/findings?s=' . $k) ?>"><?= $label ?></a>
    <?php endforeach; ?>
</div>

<?php foreach ($rows as $f): ?>
    <?php
    $late = $f['status'] === 'open' && $f['due_date'] < $today;
    $days = (int) (new \DateTime($today))->diff(new \DateTime($f['due_date']))->format('%r%a');
    ?>
    <div class="card finding <?= $late ? 'is-late' : '' ?>">
        <div class="finding-top">
            <div>
                <strong><?= esc($f['title']) ?></strong>
                <?php if ($f['asset_code']): ?><small class="muted">(<?= esc($f['asset_code']) ?>)</small><?php endif; ?>
            </div>
            <?php if ($f['status'] === 'done'): ?>
                <span class="pill ok">Selesai</span>
            <?php elseif ($late): ?>
                <span class="pill ng">Terlambat <?= abs($days) ?> hari</span>
            <?php else: ?>
                <span class="pill <?= $days <= 1 ? 'warn' : 'off' ?>"><?= $days === 0 ? 'Hari ini' : $days . ' hari lagi' ?></span>
            <?php endif; ?>
        </div>
        <?php if ($f['detail']): ?><div class="finding-detail"><?= nl2br(esc($f['detail'])) ?></div><?php endif; ?>
        <div class="finding-meta">
            <small class="muted">
                Tenggat <?= esc($f['due_date']) ?> &middot; dibuat <?= esc($f['created_by']) ?>, <?= esc(substr($f['created_at'], 0, 10)) ?>
                <?php if ($f['status'] === 'done'): ?> &middot; diselesaikan <?= esc((string) $f['closed_by']) ?>, <?= esc(substr((string) $f['closed_at'], 0, 10)) ?><?php endif; ?>
            </small>
            <div class="finding-actions">
                <?php if ($f['submission_id']): ?>
                    <a href="<?= site_url('admin/submissions/' . $f['submission_id']) ?>">Lihat checksheet</a>
                <?php endif; ?>
                <form method="post" action="<?= site_url('admin/findings/' . ($f['status'] === 'open' ? 'close/' : 'reopen/') . $f['id']) ?>">
                    <?= csrf_field() ?>
                    <?php if ($f['status'] === 'open'): ?>
                        <button class="btn primary" type="submit">Tandai selesai</button>
                    <?php else: ?>
                        <button class="btn" type="submit">Buka lagi</button>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<?php if (! $rows): ?>
    <div class="card center muted">Tidak ada temuan <?= $filter === 'open' ? 'terbuka. Bagus!' : 'pada tampilan ini.' ?></div>
<?php endif; ?>
<?= $this->endSection() ?>
