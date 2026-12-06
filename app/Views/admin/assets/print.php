<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cetak QR</title>
    <link rel="stylesheet" href="<?= base_url('assets/style.css') ?>">
</head>
<body class="print-page">
<div class="no-print print-bar">
    <button class="btn primary" onclick="window.print()">Cetak</button>
    <span class="muted">Pastikan Base URL di .env sudah alamat yang bisa dibuka dari HP, sebelum QR dicetak.</span>
</div>

<div class="labels">
    <?php foreach ($items as $it): ?>
        <div class="label">
            <div class="qr"><?= $it['svg'] ?></div>
            <div class="l-name"><?= esc($it['asset']['name']) ?></div>
            <div class="l-code"><?= esc($it['asset']['code']) ?></div>
            <?php if (! empty($it['asset']['location'])): ?>
                <div class="l-loc"><?= esc($it['asset']['location']) ?></div>
            <?php endif; ?>
            <div class="l-url"><?= esc($it['url']) ?></div>
        </div>
    <?php endforeach; ?>
    <?php if (! $items): ?>
        <p>Tidak ada objek aktif.</p>
    <?php endif; ?>
</div>
</body>
</html>
