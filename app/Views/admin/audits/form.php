<?php
use App\Models\AuditModel;

$val = static fn (string $k, string $default = '') => old($k, $default, false);
?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<h1>Audit Baru</h1>

<form class="card form" method="post" action="<?= site_url('admin/audits/create') ?>">
    <?= csrf_field() ?>

    <label>Tanggal audit *
        <input type="date" name="audit_date" value="<?= esc($val('audit_date', date('Y-m-d'))) ?>" required>
    </label>

    <h2>Nilai 5S (1 = buruk, 5 = sangat baik)</h2>
    <?php foreach (AuditModel::CATEGORIES as $col => [$name, $mean]): ?>
        <label><?= esc($name) ?> <small class="muted">(<?= esc($mean) ?>)</small>
            <select name="<?= $col ?>" required>
                <?php $cur = (int) $val($col, '3'); ?>
                <?php for ($i = 5; $i >= 1; $i--): ?>
                    <option value="<?= $i ?>" <?= $cur === $i ? 'selected' : '' ?>><?= $i ?></option>
                <?php endfor; ?>
            </select>
        </label>
    <?php endforeach; ?>

    <label>Catatan
        <textarea name="notes" rows="3" maxlength="1000"><?= esc($val('notes')) ?></textarea>
    </label>

    <h2>Temuan (opsional)</h2>
    <label>Satu temuan per baris
        <textarea name="findings" rows="4" maxlength="4000" placeholder="Contoh:&#10;Rak alat di Line 1 berantakan&#10;Label area tidak terbaca"><?= esc($val('findings')) ?></textarea>
    </label>
    <label>Tenggat tindak lanjut
        <input type="date" name="finding_due" value="<?= esc($val('finding_due', date('Y-m-d', strtotime('+7 days')))) ?>">
    </label>

    <label>Audit berikutnya
        <input type="date" name="next_audit_date" value="<?= esc($val('next_audit_date', date('Y-m-d', strtotime('+14 days')))) ?>">
    </label>

    <div class="form-actions">
        <button class="btn primary" type="submit">Simpan audit</button>
        <a class="btn" href="<?= site_url('admin/audits') ?>">Batal</a>
    </div>
</form>
<?= $this->endSection() ?>
