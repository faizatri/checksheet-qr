<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<div class="card">
    <h1><?= esc($asset['name']) ?></h1>
    <p class="muted">
        <code><?= esc($asset['code']) ?></code>
        <?php if (! empty($asset['location'])): ?> &middot; <?= esc($asset['location']) ?><?php endif; ?>
    </p>
</div>

<form method="post" enctype="multipart/form-data" action="<?= site_url('c/' . $asset['code']) ?>" class="check-form">
    <?= csrf_field() ?>

    <div class="card">
        <label>Nama pengisi *
            <input type="text" name="submitter_name" maxlength="100" value="<?= esc(old('submitter_name', '', false)) ?>" required autocomplete="name">
        </label>
    </div>

    <?php foreach ($items as $n => $it): ?>
        <?php $id = (int) $it['id']; $req = (int) $it['is_required'] === 1; ?>
        <div class="card item">
            <div class="item-title">
                <span class="num"><?= $n + 1 ?></span>
                <?= esc($it['label']) ?>
                <?php if ($req): ?><span class="req">*</span><?php endif; ?>
            </div>

            <?php if ($it['type'] === 'ok_ng'): ?>
                <?php $old = old('item_' . $id, '', false); ?>
                <div class="choice">
                    <label class="opt ok"><input type="radio" name="item_<?= $id ?>" value="OK" <?= $old === 'OK' ? 'checked' : '' ?>><span>OK</span></label>
                    <label class="opt ng"><input type="radio" name="item_<?= $id ?>" value="NG" <?= $old === 'NG' ? 'checked' : '' ?>><span>NG</span></label>
                </div>

            <?php elseif ($it['type'] === 'number'): ?>
                <div class="num-wrap">
                    <input type="text" inputmode="decimal" name="item_<?= $id ?>" value="<?= esc(old('item_' . $id, '', false)) ?>" placeholder="0">
                    <?php if (! empty($it['unit'])): ?><span class="unit"><?= esc($it['unit']) ?></span><?php endif; ?>
                </div>
                <?php if ($it['min_value'] !== null || $it['max_value'] !== null): ?>
                    <small class="muted">Batas wajar:
                        <?= $it['min_value'] !== null ? rtrim(rtrim((string) $it['min_value'], '0'), '.') : '...' ?>
                        &ndash;
                        <?= $it['max_value'] !== null ? rtrim(rtrim((string) $it['max_value'], '0'), '.') : '...' ?>
                        <?= esc($it['unit'] ?? '') ?>
                    </small>
                <?php endif; ?>

            <?php elseif ($it['type'] === 'text'): ?>
                <textarea name="item_<?= $id ?>" rows="2" maxlength="1000"><?= esc(old('item_' . $id, '', false)) ?></textarea>

            <?php elseif ($it['type'] === 'photo'): ?>
                <input type="file" name="photo_<?= $id ?>" accept="image/*" capture="environment">
                <small class="muted">Maks 8 MB. Foto perlu dipilih ulang jika ada kesalahan pengisian.</small>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>

    <div class="card">
        <label>Catatan tambahan
            <textarea name="notes" rows="3" maxlength="1000"><?= esc(old('notes', '', false)) ?></textarea>
        </label>
    </div>

    <button class="btn primary block big" type="submit">Kirim</button>
</form>
<?= $this->endSection() ?>
