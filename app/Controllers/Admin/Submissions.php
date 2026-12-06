<?php

namespace App\Controllers\Admin;

use App\Controllers\AppController;
use App\Models\AnswerModel;
use App\Models\AssetModel;
use App\Models\SubmissionModel;

class Submissions extends AppController
{
    private function filters(): array
    {
        return [
            'from'     => (string) $this->request->getGet('from'),
            'to'       => (string) $this->request->getGet('to'),
            'asset_id' => (string) $this->request->getGet('asset_id'),
            'status'   => (string) $this->request->getGet('status'),
        ];
    }

    public function index()
    {
        if ($r = $this->guard()) {
            return $r;
        }

        $filters = $this->filters();
        $model   = model(SubmissionModel::class);
        $rows    = $model->applyFilters($filters)->paginate(20);

        return view('admin/submissions/index', [
            'title'   => 'Riwayat Pengisian',
            'rows'    => $rows,
            'pager'   => $model->pager,
            'filters' => $filters,
            'assets'  => model(AssetModel::class)->orderBy('name')->findAll(),
        ]);
    }

    public function show(int $id)
    {
        if ($r = $this->guard()) {
            return $r;
        }

        $sub = model(SubmissionModel::class)
            ->select('submissions.*, assets.name AS asset_name, assets.code AS asset_code, assets.location AS asset_location')
            ->join('assets', 'assets.id = submissions.asset_id')
            ->find($id);

        if (! $sub) {
            return redirect()->to(site_url('admin/submissions'))->with('error', 'Data tidak ditemukan.');
        }

        $answers = model(AnswerModel::class)->where('submission_id', $id)->orderBy('id')->findAll();

        return view('admin/submissions/show', [
            'title'   => 'Detail Pengisian #' . $id,
            'sub'     => $sub,
            'answers' => $answers,
        ]);
    }

    /** Export CSV (format Excel Indonesia: pemisah titik-koma, UTF-8 BOM). */
    public function export()
    {
        if ($r = $this->guard()) {
            return $r;
        }

        $subs = model(SubmissionModel::class)->applyFilters($this->filters())->findAll();

        $answersBySub = [];
        if ($subs) {
            $ids = array_column($subs, 'id');
            foreach (model(AnswerModel::class)->whereIn('submission_id', $ids)->orderBy('id')->findAll() as $a) {
                $answersBySub[$a['submission_id']][] = $a;
            }
        }

        $fh = fopen('php://temp', 'r+');
        fwrite($fh, "\xEF\xBB\xBF");
        fputcsv($fh, ['ID', 'Waktu', 'Kode Objek', 'Objek', 'Pengisi', 'Status Keseluruhan', 'Item', 'Jawaban', 'Satuan', 'Status Item', 'Catatan'], ';');

        foreach ($subs as $s) {
            $list = $answersBySub[$s['id']] ?? [];
            if (! $list) {
                fputcsv($fh, [$s['id'], $s['submitted_at'], $s['asset_code'], $s['asset_name'], $s['submitter_name'], $s['overall_status'], '', '', '', '', $s['notes']], ';');
                continue;
            }
            foreach ($list as $a) {
                fputcsv($fh, [
                    $s['id'], $s['submitted_at'], $s['asset_code'], $s['asset_name'], $s['submitter_name'],
                    $s['overall_status'], $a['item_label'], $a['value'], $a['item_unit'], $a['status'], $s['notes'],
                ], ';');
            }
        }

        rewind($fh);
        $csv = stream_get_contents($fh);
        fclose($fh);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=utf-8')
            ->setHeader('Content-Disposition', 'attachment; filename="riwayat-checksheet-' . date('Ymd-His') . '.csv"')
            ->setBody($csv);
    }
}
