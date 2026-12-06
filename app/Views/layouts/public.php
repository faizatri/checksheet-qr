<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Checksheet') ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/style.css') ?>">
</head>
<body class="public">
<main class="container narrow-wide">
    <?= $this->include('layouts/flash') ?>
    <?= $this->renderSection('content') ?>
</main>
</body>
</html>
