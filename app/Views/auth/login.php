<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Checksheet QR</title>
    <link rel="stylesheet" href="<?= base_url('assets/style.css') ?>">
</head>
<body class="center-page">
<div class="card narrow">
    <h1>Checksheet QR</h1>
    <p class="muted">Masuk sebagai admin / supervisor</p>

    <?= $this->include('layouts/flash') ?>

    <form method="post" action="<?= site_url('login') ?>">
        <?= csrf_field() ?>
        <label>Username
            <input type="text" name="username" value="<?= old('username') ?>" autocomplete="username" required autofocus>
        </label>
        <label>Password
            <input type="password" name="password" autocomplete="current-password" required>
        </label>
        <button class="btn primary block" type="submit">Masuk</button>
    </form>
</div>
</body>
</html>
