<?php

namespace App\Controllers\Admin;

use App\Controllers\AppController;
use App\Models\FindingModel;

class Findings extends AppController
{
    public function index()
    {
        if ($r = $this->guard()) {
            return $r;
        }

        $filter = (string) $this->request->getGet('s');
        if (! in_array($filter, ['open', 'done', 'all'], true)) {
            $filter = 'open';
        }

        $model = model(FindingModel::class)
            ->select('findings.*, assets.name AS asset_name, assets.code AS asset_code')
            ->join('assets', 'assets.id = findings.asset_id', 'left');

        if ($filter !== 'all') {
            $model->where('findings.status', $filter);
        }
        $model->orderBy($filter === 'done' ? 'findings.closed_at' : 'findings.due_date', $filter === 'done' ? 'DESC' : 'ASC');

        return view('admin/findings/index', [
            'title'  => 'Follow-up',
            'rows'   => $model->findAll(200),
            'filter' => $filter,
            'today'  => date('Y-m-d'),
        ]);
    }

    public function close(int $id)
    {
        if ($r = $this->guard()) {
            return $r;
        }

        $model = model(FindingModel::class);
        if (! $model->find($id)) {
            return redirect()->to(site_url('admin/findings'))->with('error', 'Temuan tidak ditemukan.');
        }
        $model->update($id, [
            'status'    => 'done',
            'closed_at' => date('Y-m-d H:i:s'),
            'closed_by' => (string) $this->currentUser()['name'],
        ]);

        return redirect()->to(site_url('admin/findings'))->with('success', 'Temuan ditandai selesai.');
    }

    public function reopen(int $id)
    {
        if ($r = $this->guard()) {
            return $r;
        }

        $model = model(FindingModel::class);
        if (! $model->find($id)) {
            return redirect()->to(site_url('admin/findings'))->with('error', 'Temuan tidak ditemukan.');
        }
        $model->update($id, ['status' => 'open', 'closed_at' => null, 'closed_by' => null]);

        return redirect()->to(site_url('admin/findings?s=done'))->with('success', 'Temuan dibuka kembali.');
    }
}
