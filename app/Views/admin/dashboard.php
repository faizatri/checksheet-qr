<?php
use App\Libraries\Shift;
use App\Models\AuditModel;

[$gradeLabel, $gradeTone] = $lastAudit ? AuditModel::grade((int) $lastAudit['score_pct']) : ['', ''];
$weekTone = $weekPct >= 80 ? 'good' : ($weekPct >= 50 ? 'warn' : 'bad');
$shiftPill = ['done' => ['ok', 'Selesai'], 'todo' => ['warn', 'Belum'], 'wait' => ['off', 'Menunggu']];
?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<h1>Ringkasan</h1>
<p class="page-sub"><?= (int) $assetCount ?> objek aktif &middot; pantau checksheet, audit 5S, dan tindak lanjut temuan.</p>

<div class="card">
    <div class="card-head"><h2>Checklist hari ini</h2><span class="muted"><?= esc(Shift::dateId($day)) ?></span></div>
    <div class="shift-row">
        <?php foreach ($todayShifts as $s): ?>
            <div class="shift"><?= esc($s['label']) ?> <span class="pill <?= $shiftPill[$s['state']][0] ?>"><?= $shiftPill[$s['state']][1] ?></span></div>
        <?php endforeach; ?>
    </div>
</div>

<div class="stats">
    <a class="stat <?= $weekTone ?>" href="<?= site_url('admin/submissions') ?>">
        Checklist 7 hari<span><?= $weekPct ?>%</span><em><?= $weekDone ?> dari <?= $weekTotal ?> shift terisi</em>
    </a>
    <a class="stat <?= $gradeTone ?: '' ?>" href="<?= site_url('admin/audits') ?>">
        Skor audit terakhir
        <?php if ($lastAudit): ?>
            <span><?= (int) $lastAudit['score_pct'] ?>%</span>
            <em><?= esc($gradeLabel) ?><?= $auditDelta !== null ? ' &middot; ' . ($auditDelta >= 0 ? '+' : '') . $auditDelta . ' poin' : '' ?></em>
        <?php else: ?>
            <span>&ndash;</span><em>Belum ada audit</em>
        <?php endif; ?>
    </a>
    <a class="stat <?= $openCount > 0 ? '' : 'good' ?>" href="<?= site_url('admin/findings') ?>">
        Temuan terbuka<span class="plain"><?= (int) $openCount ?></span><em>belum selesai</em>
    </a>
    <a class="stat <?= $overdue > 0 ? 'bad' : 'good' ?>" href="<?= site_url('admin/findings') ?>">
        Terlambat<span><?= (int) $overdue ?></span><em>lewat tenggat</em>
    </a>
</div>

<div class="card next-audit">
    <div>
        <h2>Audit berikutnya</h2>
        <?php if ($nextAudit): ?>
            <div class="big-date"><?= esc(Shift::dateId($nextAudit)) ?></div>
        <?php else: ?>
            <div class="muted">Belum dijadwalkan. Isi tanggal audit berikutnya saat membuat audit.</div>
        <?php endif; ?>
    </div>
    <?php if ($nextAudit): ?>
        <span class="pill <?= $daysToAudit < 0 ? 'ng' : ($daysToAudit <= 3 ? 'warn' : 'off') ?>">
            <?= $daysToAudit < 0 ? abs($daysToAudit) . ' hari terlambat' : ($daysToAudit === 0 ? 'Hari ini' : $daysToAudit . ' hari lagi') ?>
        </span>
    <?php else: ?>
        <a class="btn primary" href="<?= site_url('admin/audits/new') ?>">+ Audit baru</a>
    <?php endif; ?>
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
