<?php
$isEdit = $user !== null;
$val    = static fn (string $k, $default = '') => old($k, $isEdit ? ($user[$k] ?? $default) : $default, false);
$action = $isEdit ? site_url('admin/users/update/' . $user['id']) : site_url('admin/users/create');
$role   = $val('role', 'user');
$posted = old('name', null, false) !== null;
$active = $posted ? (bool) old('is_active', null, false) : ($isEdit ? (bool) $user['is_active'] : true);
?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<h1><?= esc($title) ?></h1>

<form class="card form" method="post" action="<?= $action ?>">
    <?= csrf_field() ?>

    <label>Nama lengkap *
        <input type="text" name="name" maxlength="100" value="<?= esc($val('name')) ?>" required>
    </label>
    <label>Username *
        <input type="text" name="username" maxlength="50" value="<?= esc($val('username')) ?>" required autocomplete="off">
    </label>
    <label>Password <?= $isEdit ? '(kosongkan jika tidak diganti)' : '*' ?>
        <input type="password" name="password" minlength="6" <?= $isEdit ? '' : 'required' ?> autocomplete="new-password">
    </label>
    <label>Role
        <select name="role">
            <option value="user" <?= $role === 'user' ? 'selected' : '' ?>>Operator (hanya isi checksheet)</option>
            <option value="supervisor" <?= $role === 'supervisor' ? 'selected' : '' ?>>Supervisor (lihat riwayat)</option>
            <option value="admin" <?= $role === 'admin' ? 'selected' : '' ?>>Admin (semua akses)</option>
        </select>
    </label>
    <?php if ($isEdit): ?>
        <label class="check"><input type="checkbox" name="is_active" value="1" <?= $active ? 'checked' : '' ?>> Akun aktif</label>
    <?php endif; ?>

    <div class="form-actions">
        <button class="btn primary" type="submit">Simpan</button>
        <a class="btn" href="<?= site_url('admin/users') ?>">Batal</a>
    </div>
</form>
<?= $this->endSection() ?>
