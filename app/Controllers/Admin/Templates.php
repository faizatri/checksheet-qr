<?php

namespace App\Controllers\Admin;

use App\Controllers\AppController;
use App\Models\AssetModel;
use App\Models\TemplateItemModel;
use App\Models\TemplateModel;

class Templates extends AppController
{
    public function index()
    {
        if ($r = $this->guard('admin')) {
            return $r;
        }

        $rows = db_connect()->table('templates t')
            ->select('t.*, (SELECT COUNT(*) FROM template_items i WHERE i.template_id = t.id) AS item_count, '
                . '(SELECT COUNT(*) FROM assets a WHERE a.template_id = t.id) AS asset_count', false)
            ->orderBy('t.name', 'ASC')
            ->get()->getResultArray();

        return view('admin/templates/index', ['title' => 'Template Checksheet', 'rows' => $rows]);
    }

    public function new()
    {
        if ($r = $this->guard('admin')) {
            return $r;
        }

        return view('admin/templates/form', [
            'title'    => 'Tambah Template',
            'template' => null,
            'items'    => [],
        ]);
    }

    public function create()
    {
        if ($r = $this->guard('admin')) {
            return $r;
        }

        [$items, $errors] = $this->parseItems();
        $name = trim((string) $this->request->getPost('name'));
        if ($name === '' || mb_strlen($name) > 150) {
            $errors[] = 'Nama template wajib diisi (maks 150 karakter).';
        }
        if (! $items) {
            $errors[] = 'Minimal harus ada 1 item pemeriksaan.';
        }
        if ($errors) {
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        $db = db_connect();
        $db->transStart();
        $tplModel = model(TemplateModel::class);
        $tplModel->insert([
            'name'        => $name,
            'description' => trim((string) $this->request->getPost('description')) ?: null,
        ]);
        $this->saveItems((int) $tplModel->getInsertID(), $items);
        $db->transComplete();

        return redirect()->to(site_url('admin/templates'))->with('success', 'Template dibuat.');
    }

    public function edit(int $id)
    {
        if ($r = $this->guard('admin')) {
            return $r;
        }

        $tpl = model(TemplateModel::class)->find($id);
        if (! $tpl) {
            return redirect()->to(site_url('admin/templates'))->with('error', 'Template tidak ditemukan.');
        }

        return view('admin/templates/form', [
            'title'    => 'Ubah Template',
            'template' => $tpl,
            'items'    => model(TemplateItemModel::class)->forTemplate($id),
        ]);
    }

    public function update(int $id)
    {
        if ($r = $this->guard('admin')) {
            return $r;
        }

        $tplModel = model(TemplateModel::class);
        if (! $tplModel->find($id)) {
            return redirect()->to(site_url('admin/templates'))->with('error', 'Template tidak ditemukan.');
        }

        [$items, $errors] = $this->parseItems();
        $name = trim((string) $this->request->getPost('name'));
        if ($name === '' || mb_strlen($name) > 150) {
            $errors[] = 'Nama template wajib diisi (maks 150 karakter).';
        }
        if (! $items) {
            $errors[] = 'Minimal harus ada 1 item pemeriksaan.';
        }
        if ($errors) {
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        $db = db_connect();
        $db->transStart();
        $tplModel->update($id, [
            'name'        => $name,
            'description' => trim((string) $this->request->getPost('description')) ?: null,
        ]);
        // Ganti seluruh item. Riwayat aman karena jawaban menyimpan salinan label/tipe.
        model(TemplateItemModel::class)->where('template_id', $id)->delete();
        $this->saveItems($id, $items);
        $db->transComplete();

        return redirect()->to(site_url('admin/templates'))->with('success', 'Template diperbarui.');
    }

    public function delete(int $id)
    {
        if ($r = $this->guard('admin')) {
            return $r;
        }

        $inUse = model(AssetModel::class)->where('template_id', $id)->countAllResults();
        if ($inUse > 0) {
            return redirect()->to(site_url('admin/templates'))
                ->with('error', "Template masih dipakai {$inUse} objek. Lepas dulu dari objek tersebut.");
        }

        model(TemplateModel::class)->delete($id);

        return redirect()->to(site_url('admin/templates'))->with('success', 'Template dihapus.');
    }

    /**
     * Baca array item dari form: label[], type[], unit[], min[], max[], req[].
     * @return array{0: array, 1: array} [items, errors]
     */
    private function parseItems(): array
    {
        $labels = (array) $this->request->getPost('label');
        $types  = (array) $this->request->getPost('type');
        $units  = (array) $this->request->getPost('unit');
        $mins   = (array) $this->request->getPost('min');
        $maxs   = (array) $this->request->getPost('max');
        $reqs   = (array) $this->request->getPost('req');

        $items  = [];
        $errors = [];
        $order  = 0;

        foreach ($labels as $i => $label) {
            $label = trim((string) $label);
            if ($label === '') {
                continue;
            }
            $type = (string) ($types[$i] ?? 'ok_ng');
            if (! array_key_exists($type, TemplateItemModel::TYPES)) {
                $errors[] = "Tipe item \"{$label}\" tidak valid.";
                continue;
            }
            if (mb_strlen($label) > 255) {
                $errors[] = 'Label item terlalu panjang (maks 255 karakter).';
                continue;
            }

            $min = null;
            $max = null;
            $unit = null;
            if ($type === 'number') {
                $unit = trim((string) ($units[$i] ?? '')) ?: null;
                $minRaw = str_replace(',', '.', trim((string) ($mins[$i] ?? '')));
                $maxRaw = str_replace(',', '.', trim((string) ($maxs[$i] ?? '')));
                if ($minRaw !== '' && ! is_numeric($minRaw)) {
                    $errors[] = "Batas minimum \"{$label}\" harus angka.";
                    continue;
                }
                if ($maxRaw !== '' && ! is_numeric($maxRaw)) {
                    $errors[] = "Batas maksimum \"{$label}\" harus angka.";
                    continue;
                }
                $min = $minRaw === '' ? null : $minRaw;
                $max = $maxRaw === '' ? null : $maxRaw;
                if ($min !== null && $max !== null && (float) $min > (float) $max) {
                    $errors[] = "Minimum \"{$label}\" lebih besar dari maksimum.";
                    continue;
                }
            }

            $items[] = [
                'label'       => $label,
                'type'        => $type,
                'unit'        => $unit !== null ? mb_substr($unit, 0, 20) : null,
                'min_value'   => $min,
                'max_value'   => $max,
                'is_required' => (string) ($reqs[$i] ?? '1') === '0' ? 0 : 1,
                'sort_order'  => ++$order,
            ];
        }

        return [$items, $errors];
    }

    private function saveItems(int $templateId, array $items): void
    {
        $itemModel = model(TemplateItemModel::class);
        foreach ($items as $item) {
            $item['template_id'] = $templateId;
            $itemModel->insert($item);
        }
    }
}
