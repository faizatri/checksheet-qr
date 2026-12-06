<?php
$success = session()->getFlashdata('success');
$error   = session()->getFlashdata('error');
$errors  = session()->getFlashdata('errors');
?>
<?php if ($success): ?>
    <div class="alert ok"><?= esc($success) ?></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert ng"><?= esc($error) ?></div>
<?php endif; ?>
<?php if (! empty($errors)): ?>
    <div class="alert ng">
        <ul>
            <?php foreach ((array) $errors as $e): ?>
                <li><?= esc($e) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
