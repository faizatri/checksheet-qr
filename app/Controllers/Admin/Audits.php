<?php

namespace App\Controllers\Admin;

use App\Controllers\AppController;
use App\Models\AuditModel;
use App\Models\FindingModel;

class Audits extends AppController
{
    public function index()
    {
        if ($r = $this->guard()) {
            return $r;
        }

        return view('admin/audits/index', [
            'title' => 'Audit 5S',
            'rows'  => model(AuditModel::class)->orderBy('audit_date', 'DESC')->orderBy('id', 'DESC')->findAll(100),
        ]);
    }

    public function new()
    {
        if ($r = $this->guard()) {
            return $r;
        }

        return view('admin/audits/form', ['title' => 'Audit Baru']);
    }

    public function create()
    {
        if ($r = $this->guard()) {
            return $r;
        }

        $rules = [
            'audit_date'      => 'required|valid_date[Y-m-d]',
            'next_audit_date' => 'permit_empty|valid_date[Y-m-d]',
            'finding_due'     => 'permit_empty|valid_date[Y-m-d]',
            'notes'           => 'permit_empty|max_length[1000]',
            'findings'        => 'permit_empty|max_length[4000]',
        ];
        foreach (array_keys(AuditModel::CATEGORIES) as $col) {
            $rules[$col] = 'required|integer|greater_than_equal_to[1]|less_than_equal_to[5]';
        }
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $sum = 0;
        $row = [];
        foreach (array_keys(AuditModel::CATEGORIES) as $col) {
            $row[$col] = (int) $this->request->getPost($col);
            $sum      += $row[$col];
        }

        $user = $this->currentUser();
        $now  = date('Y-m-d H:i:s');
        $next = (string) $this->request->getPost('next_audit_date');
        $notes = trim((string) $this->request->getPost('notes'));

        $db = db_connect();
        $db->transStart();

        $audits = model(AuditModel::class);
        $audits->insert($row + [
            'audit_date'      => (string) $this->request->getPost('audit_date'),
            'auditor_name'    => (string) $user['name'],
            'score_pct'       => (int) round($sum / (count(AuditModel::CATEGORIES) * 5) * 100),
            'notes'           => $notes !== '' ? $notes : null,
            'next_audit_date' => $next !== '' ? $next : null,
            'created_at'      => $now,
        ]);
        $auditId = (int) $audits->getInsertID();

        // Satu baris pada kolom "temuan" = satu temuan follow-up
        $due = (string) $this->request->getPost('finding_due');
        if ($due === '') {
            $due = date('Y-m-d', strtotime('+7 days'));
        }
        $lines = preg_split('/\R/', (string) $this->request->getPost('findings')) ?: [];
        $n     = 0;
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || $n >= 20) {
                continue;
            }
            model(FindingModel::class)->insert([
                'audit_id'   => $auditId,
                'title'      => mb_substr($line, 0, 255),
                'due_date'   => $due,
                'status'     => 'open',
                'created_by' => (string) $user['name'],
                'created_at' => $now,
            ]);
            $n++;
        }

        $db->transComplete();
        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('errors', ['Gagal menyimpan audit. Coba lagi.']);
        }

        return redirect()->to(site_url('admin/audits'))
            ->with('success', 'Audit disimpan' . ($n ? " dengan {$n} temuan." : '.'));
    }
}
