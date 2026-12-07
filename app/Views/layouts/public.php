<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Checksheet') ?></title>
    <meta name="theme-color" content="#0b1220">
    <link rel="stylesheet" href="<?= base_url('assets/style.css') ?>">
</head>
<body class="public">
<main class="container narrow-wide">
    <div class="pub-head"><span class="logo"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3m4 0v4h-4m-3-3v3"/></svg></span>Checksheet QR</div>
    <?php if ($u = session()->get('user')): ?>
        <div class="pub-user">Masuk sebagai <strong><?= esc($u['name']) ?></strong> <a href="<?= site_url('logout') ?>">Keluar</a></div>
    <?php endif; ?>
    <?= $this->include('layouts/flash') ?>
    <?= $this->renderSection('content') ?>
</main>
</body>
</html>
