<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<div class="card asset-card">
    <h1>Mulai pemeriksaan</h1>
    <p class="muted">Scan QR di objek dengan kamera HP, atau masukkan kodenya di sini.</p>
    <form method="post" action="<?= site_url('scan') ?>" class="code-form">
        <?= csrf_field() ?>
        <input type="text" name="code" placeholder="Kode objek, mis. OBJ-1A2B3C" autocapitalize="characters" autocomplete="off" required>
        <button class="btn primary" type="submit">Buka</button>
    </form>
</div>

<h2>Daftar objek</h2>
<?php foreach ($assets as $a): ?>
    <a class="card asset-link" href="<?= site_url('c/' . $a['code']) ?>">
        <div>
            <strong><?= esc($a['name']) ?></strong>
            <div class="muted"><code><?= esc($a['code']) ?></code><?php if (! empty($a['location'])): ?> &middot; <?= esc($a['location']) ?><?php endif; ?></div>
        </div>
        <span class="chev">&rsaquo;</span>
    </a>
<?php endforeach; ?>
<?php if (! $assets): ?>
    <div class="card muted">Belum ada objek yang siap diperiksa.</div>
<?php endif; ?>
<?= $this->endSection() ?>
