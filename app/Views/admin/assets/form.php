<?php
$isEdit = $asset !== null;
$val    = static fn (string $k, $default = '') => old($k, $isEdit ? ($asset[$k] ?? $default) : $default, false);
$action = $isEdit ? site_url('admin/assets/update/' . $asset['id']) : site_url('admin/assets/create');
$active = $isEdit ? (old('name', null, false) !== null ? (bool) old('is_active', null, false) : (bool) $asset['is_active']) : (old('name', null, false) !== null ? (bool) old('is_active', null, false) : true);
?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<h1><?= esc($title) ?></h1>

<form class="card form" method="post" action="<?= $action ?>">
    <?= csrf_field() ?>

    <label>Nama objek *
        <input type="text" name="name" maxlength="150" value="<?= esc($val('name')) ?>" required>
    </label>

    <label>Kode (untuk link QR)
        <input type="text" name="code" maxlength="50" value="<?= esc($val('code')) ?>" <?= $isEdit ? 'required' : '' ?> placeholder="<?= $isEdit ? '' : 'Kosongkan untuk dibuat otomatis' ?>">
        <small class="muted">Huruf, angka, minus, underscore. <?= $isEdit ? 'Mengubah kode berarti QR yang sudah dicetak tidak berlaku lagi.' : '' ?></small>
    </label>

    <label>Lokasi
        <input type="text" name="location" maxlength="150" value="<?= esc($val('location')) ?>">
    </label>

    <label>Template checksheet
        <select name="template_id">
            <option value="">- pilih template -</option>
            <?php foreach ($templates as $t): ?>
                <option value="<?= $t['id'] ?>" <?= (string) $val('template_id') === (string) $t['id'] ? 'selected' : '' ?>><?= esc($t['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>Keterangan
        <textarea name="description" rows="3"><?= esc($val('description')) ?></textarea>
    </label>

    <label class="check"><input type="checkbox" name="is_active" value="1" <?= $active ? 'checked' : '' ?>> Aktif (QR bisa dipakai mengisi)</label>

    <div class="form-actions">
        <button class="btn primary" type="submit">Simpan</button>
        <a class="btn" href="<?= site_url('admin/assets') ?>">Batal</a>
    </div>
</form>
<?= $this->endSection() ?>
