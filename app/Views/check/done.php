<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<div class="card center">
    <?php if ($result && $result['status'] === 'NG'): ?>
        <div class="big-icon ng">!</div>
        <h1>Terkirim - ada item NG</h1>
        <p>Terima kasih, <?= esc($result['name']) ?>. Hasil pemeriksaan <strong><?= esc($asset['name']) ?></strong> tercatat dan ada item yang tidak sesuai. Segera laporkan ke supervisor.</p>
    <?php elseif ($result): ?>
        <div class="big-icon ok">&#10003;</div>
        <h1>Terkirim</h1>
        <p>Terima kasih, <?= esc($result['name']) ?>. Hasil pemeriksaan <strong><?= esc($asset['name']) ?></strong> sudah tercatat.</p>
    <?php else: ?>
        <div class="big-icon ok">&#10003;</div>
        <h1>Selesai</h1>
        <p>Halaman ini hanya muncul setelah pengisian.</p>
    <?php endif; ?>

    <a class="btn primary block" href="<?= site_url('c/' . $asset['code']) ?>">Isi lagi</a>
</div>
<?= $this->endSection() ?>
