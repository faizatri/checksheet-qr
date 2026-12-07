<?php
$authUser = session()->get('user') ?? ['name' => '', 'role' => ''];
$seg = service('request')->getUri()->getSegment(2);
$nav = fn (string $key) => $seg === $key ? 'active' : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Checksheet') ?> - Checksheet QR</title>
    <meta name="theme-color" content="#0b1220">
    <link rel="stylesheet" href="<?= base_url('assets/style.css') ?>">
</head>
<body class="has-tabs">
<header class="topbar">
    <a class="brand" href="<?= site_url('admin') ?>"><span class="logo"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3m4 0v4h-4m-3-3v3"/></svg></span>Checksheet QR</a>
    <nav>
        <a class="<?= $nav('') ?>" href="<?= site_url('admin') ?>">Dashboard</a>
        <?php if ($authUser['role'] === 'admin'): ?>
            <a class="<?= $nav('assets') ?>" href="<?= site_url('admin/assets') ?>">Objek &amp; QR</a>
            <a class="<?= $nav('templates') ?>" href="<?= site_url('admin/templates') ?>">Template</a>
        <?php endif; ?>
        <a class="<?= $nav('submissions') ?>" href="<?= site_url('admin/submissions') ?>">Riwayat</a>
        <?php if ($authUser['role'] === 'admin'): ?>
            <a class="<?= $nav('users') ?>" href="<?= site_url('admin/users') ?>">Pengguna</a>
        <?php endif; ?>
    </nav>
    <div class="who">
        <?= esc($authUser['name']) ?> <span class="badge"><?= esc($authUser['role']) ?></span>
        <a class="logout" href="<?= site_url('logout') ?>">Keluar</a>
    </div>
</header>

<main class="container">
    <?= $this->include('layouts/flash') ?>
    <?= $this->renderSection('content') ?>
</main>
</body>
</html>
