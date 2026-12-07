<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="head-row">
    <h1>Pengguna</h1>
    <a class="btn primary" href="<?= site_url('admin/users/new') ?>">+ Tambah pengguna</a>
</div>

<div class="table-wrap">
<table>
    <thead><tr><th>Nama</th><th>Username</th><th>Role</th><th>Status</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($rows as $u): ?>
        <tr>
            <td><span class="avatar"><?= esc(mb_strtoupper(mb_substr($u['name'], 0, 1))) ?></span> <?= esc($u['name']) ?></td>
            <td><code><?= esc($u['username']) ?></code></td>
            <td><span class="pill role-<?= esc($u['role']) ?>"><?= ['admin' => 'Admin', 'supervisor' => 'Supervisor', 'user' => 'Operator'][$u['role']] ?? esc($u['role']) ?></span></td>
            <td><span class="pill <?= $u['is_active'] ? 'ok' : 'off' ?>"><?= $u['is_active'] ? 'Aktif' : 'Nonaktif' ?></span></td>
            <td><a href="<?= site_url('admin/users/edit/' . $u['id']) ?>">Ubah</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?= $this->endSection() ?>
