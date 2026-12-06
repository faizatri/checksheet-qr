<?php
use App\Models\TemplateItemModel;

$isEdit = $template !== null;
$action = $isEdit ? site_url('admin/templates/update/' . $template['id']) : site_url('admin/templates/create');

// Baris item: dari input lama (jika validasi gagal), dari database, atau 1 baris kosong
$rows = [];
$oldLabels = old('label', null, false);
if (is_array($oldLabels)) {
    $oldType = (array) old('type', [], false);
    $oldUnit = (array) old('unit', [], false);
    $oldMin  = (array) old('min', [], false);
    $oldMax  = (array) old('max', [], false);
    $oldReq  = (array) old('req', [], false);
    foreach ($oldLabels as $i => $l) {
        $rows[] = [
            'label' => $l, 'type' => $oldType[$i] ?? 'ok_ng', 'unit' => $oldUnit[$i] ?? '',
            'min_value' => $oldMin[$i] ?? '', 'max_value' => $oldMax[$i] ?? '', 'is_required' => $oldReq[$i] ?? '1',
        ];
    }
} else {
    foreach ($items as $it) {
        $rows[] = $it;
    }
}
if (! $rows) {
    $rows[] = ['label' => '', 'type' => 'ok_ng', 'unit' => '', 'min_value' => '', 'max_value' => '', 'is_required' => 1];
}
$nameVal = old('name', $isEdit ? $template['name'] : '', false);
$descVal = old('description', $isEdit ? ($template['description'] ?? '') : '', false);
$types   = TemplateItemModel::TYPES;

// Fungsi bantu untuk mencetak satu baris item (dipakai juga oleh <template> JS)
$renderRow = static function (array $r) use ($types): string {
    ob_start(); ?>
    <div class="item-row">
        <div class="f-label"><input type="text" name="label[]" placeholder="Nama item pemeriksaan" maxlength="255" value="<?= esc($r['label']) ?>"></div>
        <div class="f-type">
            <select name="type[]" class="type-select">
                <?php foreach ($types as $k => $name): ?>
                    <option value="<?= $k ?>" <?= $r['type'] === $k ? 'selected' : '' ?>><?= esc($name) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="f-num">
            <input type="text" name="unit[]" placeholder="Satuan" maxlength="20" value="<?= esc($r['unit'] ?? '') ?>">
            <input type="text" name="min[]" placeholder="Min" inputmode="decimal" value="<?= esc($r['min_value'] ?? '') ?>">
            <input type="text" name="max[]" placeholder="Maks" inputmode="decimal" value="<?= esc($r['max_value'] ?? '') ?>">
        </div>
        <div class="f-req">
            <select name="req[]">
                <option value="1" <?= (string) $r['is_required'] !== '0' ? 'selected' : '' ?>>Wajib</option>
                <option value="0" <?= (string) $r['is_required'] === '0' ? 'selected' : '' ?>>Opsional</option>
            </select>
        </div>
        <div class="f-act">
            <button type="button" class="link" data-up title="Naik">&uarr;</button>
            <button type="button" class="link" data-down title="Turun">&darr;</button>
            <button type="button" class="link danger" data-del title="Hapus">&times;</button>
        </div>
    </div>
    <?php
    return (string) ob_get_clean();
};
?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<h1><?= esc($title) ?></h1>

<form class="card form" method="post" action="<?= $action ?>">
    <?= csrf_field() ?>

    <label>Nama template *
        <input type="text" name="name" maxlength="150" value="<?= esc($nameVal) ?>" required>
    </label>
    <label>Keterangan
        <textarea name="description" rows="2"><?= esc($descVal) ?></textarea>
    </label>

    <h2>Item pemeriksaan</h2>
    <p class="muted">Tipe <b>Angka</b>: isi Min/Maks bila ada batas wajar (di luar batas otomatis dianggap NG). Kolom Satuan/Min/Maks hanya dipakai untuk tipe Angka.</p>

    <div id="items">
        <?php foreach ($rows as $r) { echo $renderRow($r); } ?>
    </div>

    <button type="button" class="btn" id="add-item">+ Tambah item</button>

    <div class="form-actions">
        <button class="btn primary" type="submit">Simpan</button>
        <a class="btn" href="<?= site_url('admin/templates') ?>">Batal</a>
    </div>
</form>

<template id="row-tpl">
    <?= $renderRow(['label' => '', 'type' => 'ok_ng', 'unit' => '', 'min_value' => '', 'max_value' => '', 'is_required' => 1]) ?>
</template>

<script>
(function () {
    var box = document.getElementById('items');
    var tpl = document.getElementById('row-tpl');

    function syncRow(row) {
        var isNum = row.querySelector('.type-select').value === 'number';
        row.querySelector('.f-num').style.display = isNum ? '' : 'none';
    }
    function syncAll() { box.querySelectorAll('.item-row').forEach(syncRow); }

    document.getElementById('add-item').addEventListener('click', function () {
        box.appendChild(tpl.content.cloneNode(true));
        syncAll();
    });

    box.addEventListener('change', function (e) {
        if (e.target.classList.contains('type-select')) { syncRow(e.target.closest('.item-row')); }
    });

    box.addEventListener('click', function (e) {
        var row = e.target.closest('.item-row');
        if (!row) { return; }
        if (e.target.hasAttribute('data-del')) {
            if (box.querySelectorAll('.item-row').length > 1) { row.remove(); }
            else { row.querySelector('input[name="label[]"]').value = ''; }
        } else if (e.target.hasAttribute('data-up') && row.previousElementSibling) {
            box.insertBefore(row, row.previousElementSibling);
        } else if (e.target.hasAttribute('data-down') && row.nextElementSibling) {
            box.insertBefore(row.nextElementSibling, row);
        }
    });

    syncAll();
})();
</script>
<?= $this->endSection() ?>
