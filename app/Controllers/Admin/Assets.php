<?php

namespace App\Controllers\Admin;

use App\Controllers\AppController;
use App\Libraries\QrMaker;
use App\Models\AssetModel;
use App\Models\SubmissionModel;
use App\Models\TemplateModel;

class Assets extends AppController
{
    public function index()
    {
        if ($r = $this->guard('admin')) {
            return $r;
        }

        $rows = model(AssetModel::class)
            ->select('assets.*, templates.name AS template_name')
            ->join('templates', 'templates.id = assets.template_id', 'left')
            ->orderBy('assets.name', 'ASC')
            ->findAll();

        return view('admin/assets/index', ['title' => 'Objek & QR', 'rows' => $rows]);
    }

    public function new()
    {
        if ($r = $this->guard('admin')) {
            return $r;
        }

        return view('admin/assets/form', [
            'title'     => 'Tambah Objek',
            'asset'     => null,
            'templates' => model(TemplateModel::class)->orderBy('name')->findAll(),
        ]);
    }

    public function create()
    {
        if ($r = $this->guard('admin')) {
            return $r;
        }

        $model = model(AssetModel::class);
        $code  = trim((string) $this->request->getPost('code'));

        $rules = [
            'name'        => 'required|max_length[150]',
            'code'        => 'permit_empty|max_length[50]|alpha_dash|is_unique[assets.code]',
            'location'    => 'permit_empty|max_length[150]',
            'template_id' => 'permit_empty|is_natural_no_zero',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model->insert([
            'code'        => $code !== '' ? $code : $model->generateCode(),
            'name'        => trim((string) $this->request->getPost('name')),
            'location'    => trim((string) $this->request->getPost('location')) ?: null,
            'description' => trim((string) $this->request->getPost('description')) ?: null,
            'template_id' => $this->request->getPost('template_id') ?: null,
            'is_active'   => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to(site_url('admin/assets'))->with('success', 'Objek ditambahkan.');
    }

    public function edit(int $id)
    {
        if ($r = $this->guard('admin')) {
            return $r;
        }

        $asset = model(AssetModel::class)->find($id);
        if (! $asset) {
            return redirect()->to(site_url('admin/assets'))->with('error', 'Objek tidak ditemukan.');
        }

        return view('admin/assets/form', [
            'title'     => 'Ubah Objek',
            'asset'     => $asset,
            'templates' => model(TemplateModel::class)->orderBy('name')->findAll(),
        ]);
    }

    public function update(int $id)
    {
        if ($r = $this->guard('admin')) {
            return $r;
        }

        $model = model(AssetModel::class);
        $asset = $model->find($id);
        if (! $asset) {
            return redirect()->to(site_url('admin/assets'))->with('error', 'Objek tidak ditemukan.');
        }

        $rules = [
            'name'        => 'required|max_length[150]',
            'code'        => 'required|max_length[50]|alpha_dash|is_unique[assets.code,id,' . $id . ']',
            'location'    => 'permit_empty|max_length[150]',
            'template_id' => 'permit_empty|is_natural_no_zero',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model->update($id, [
            'code'        => trim((string) $this->request->getPost('code')),
            'name'        => trim((string) $this->request->getPost('name')),
            'location'    => trim((string) $this->request->getPost('location')) ?: null,
            'description' => trim((string) $this->request->getPost('description')) ?: null,
            'template_id' => $this->request->getPost('template_id') ?: null,
            'is_active'   => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to(site_url('admin/assets'))->with('success', 'Objek diperbarui.');
    }

    public function delete(int $id)
    {
        if ($r = $this->guard('admin')) {
            return $r;
        }

        $used = model(SubmissionModel::class)->where('asset_id', $id)->countAllResults();
        if ($used > 0) {
            return redirect()->to(site_url('admin/assets'))
                ->with('error', 'Objek sudah punya riwayat pengisian dan tidak bisa dihapus. Nonaktifkan saja.');
        }

        model(AssetModel::class)->delete($id);

        return redirect()->to(site_url('admin/assets'))->with('success', 'Objek dihapus.');
    }

    /** Gambar QR (SVG) satu objek. */
    public function qr(int $id)
    {
        if ($r = $this->guard('admin')) {
            return $r;
        }

        $asset = model(AssetModel::class)->find($id);
        if (! $asset) {
            return $this->response->setStatusCode(404)->setBody('Not found');
        }

        $svg = (new QrMaker())->svg(site_url('c/' . $asset['code']), 400);

        return $this->response
            ->setHeader('Content-Type', 'image/svg+xml')
            ->setBody($svg);
    }

    /** Halaman cetak label QR: semua objek aktif, atau satu objek. */
    public function printLabels(?int $id = null)
    {
        if ($r = $this->guard('admin')) {
            return $r;
        }

        $model = model(AssetModel::class)->where('is_active', 1);
        if ($id !== null) {
            $model->where('id', $id);
        }
        $assets = $model->orderBy('name')->findAll();

        $qr    = new QrMaker();
        $items = [];
        foreach ($assets as $a) {
            $url     = site_url('c/' . $a['code']);
            $items[] = ['asset' => $a, 'url' => $url, 'svg' => $qr->inlineSvg($url, 300)];
        }

        return view('admin/assets/print', ['items' => $items]);
    }
}
