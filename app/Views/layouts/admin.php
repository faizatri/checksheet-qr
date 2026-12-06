<?php $authUser = session()->get('user') ?? ['name' => '', 'role' => '']; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Checksheet') ?> - Checksheet QR</title>
    <link rel="stylesheet" href="<?= base_url('assets/style.css') ?>">
</head>
<body>
<header class="topbar">
    <a class="brand" href="<?= site_url('admin') ?>">Checksheet QR</a>
    <nav>
        <a href="<?= site_url('admin') ?>">Dashboard</a>
        <?php if ($authUser['role'] === 'admin'): ?>
            <a href="<?= site_url('admin/assets') ?>">Objek &amp; QR</a>
            <a href="<?= site_url('admin/templates') ?>">Template</a>
        <?php endif; ?>
        <a href="<?= site_url('admin/submissions') ?>">Riwayat</a>
        <?php if ($authUser['role'] === 'admin'): ?>
            <a href="<?= site_url('admin/users') ?>">Pengguna</a>
        <?php endif; ?>
    </nav>
    <div class="who">
        <?= esc($authUser['name']) ?> <span class="badge"><?= esc($authUser['role']) ?></span>
        <a href="<?= site_url('logout') ?>">Keluar</a>
    </div>
</header>

<main class="container">
    <?= $this->include('layouts/flash') ?>
    <?= $this->renderSection('content') ?>
</main>
</body>
</html>
