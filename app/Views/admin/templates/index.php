<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="head-row">
    <h1>Template Checksheet</h1>
    <a class="btn primary" href="<?= site_url('admin/templates/new') ?>">+ Tambah template</a>
</div>

<div class="table-wrap">
<table>
    <thead><tr><th>Nama</th><th>Jumlah item</th><th>Dipakai objek</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($rows as $t): ?>
        <tr>
            <td><strong><?= esc($t['name']) ?></strong><br><small class="muted"><?= esc($t['description'] ?? '') ?></small></td>
            <td><?= (int) $t['item_count'] ?></td>
            <td><?= (int) $t['asset_count'] ?></td>
            <td class="actions">
                <a href="<?= site_url('admin/templates/edit/' . $t['id']) ?>">Ubah</a>
                <form method="post" action="<?= site_url('admin/templates/delete/' . $t['id']) ?>" onsubmit="return confirm('Hapus template ini?')">
                    <?= csrf_field() ?>
                    <button class="link danger" type="submit">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (! $rows): ?>
        <tr><td colspan="4" class="muted">Belum ada template.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</div>
<?= $this->endSection() ?>
