<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="head-row">
    <h1>Objek &amp; QR</h1>
    <div>
        <a class="btn" href="<?= site_url('admin/assets/print') ?>" target="_blank">Cetak semua QR</a>
        <a class="btn primary" href="<?= site_url('admin/assets/new') ?>">+ Tambah objek</a>
    </div>
</div>

<div class="table-wrap">
<table>
    <thead><tr><th>QR</th><th>Kode</th><th>Nama</th><th>Lokasi</th><th>Template</th><th>Status</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($rows as $a): ?>
        <tr>
            <td><img class="qr-thumb" src="<?= site_url('admin/assets/qr/' . $a['id']) ?>" alt="QR <?= esc($a['code']) ?>"></td>
            <td><code><?= esc($a['code']) ?></code></td>
            <td><?= esc($a['name']) ?></td>
            <td><?= esc($a['location'] ?? '-') ?></td>
            <td><?= $a['template_name'] ? esc($a['template_name']) : '<span class="muted">belum dipilih</span>' ?></td>
            <td><span class="pill <?= $a['is_active'] ? 'ok' : 'off' ?>"><?= $a['is_active'] ? 'Aktif' : 'Nonaktif' ?></span></td>
            <td class="actions">
                <a href="<?= site_url('c/' . $a['code']) ?>" target="_blank">Buka form</a>
                <a href="<?= site_url('admin/assets/print/' . $a['id']) ?>" target="_blank">Cetak</a>
                <a href="<?= site_url('admin/assets/edit/' . $a['id']) ?>">Ubah</a>
                <form method="post" action="<?= site_url('admin/assets/delete/' . $a['id']) ?>" onsubmit="return confirm('Hapus objek ini?')">
                    <?= csrf_field() ?>
                    <button class="link danger" type="submit">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (! $rows): ?>
        <tr><td colspan="7" class="muted">Belum ada objek.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</div>
<?= $this->endSection() ?>
