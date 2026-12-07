<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Checksheet QR</title>
    <meta name="theme-color" content="#0b1220">
    <link rel="stylesheet" href="<?= base_url('assets/style.css') ?>">
</head>
<body class="center-page">
<div class="card narrow">
    <div class="login-brand">
        <span class="logo"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3m4 0v4h-4m-3-3v3"/></svg></span>
        <h1>Checksheet QR</h1>
        <p class="muted">Masuk sebagai admin / supervisor</p>
    </div>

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
