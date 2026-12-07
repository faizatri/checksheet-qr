<?php

namespace App\Controllers\Admin;

use App\Controllers\AppController;
use App\Libraries\Shift;
use App\Models\AssetModel;
use App\Models\AuditModel;
use App\Models\FindingModel;
use App\Models\SubmissionModel;

class Dashboard extends AppController
{
    public function index()
    {
        if ($r = $this->guard()) {
            return $r;
        }

        $now   = time();
        $today = date('Y-m-d', $now);
        $day   = Shift::slot(date('Y-m-d H:i:s', $now))[0]; // "hari ini" menurut shift (malam masih ikut hari kemarin)

        // Shift mana saja yang sudah terisi dalam 7 hari terakhir
        $from   = date('Y-m-d', strtotime($day . ' -6 days'));
        $filled = [];
        $rows   = model(SubmissionModel::class)->select('submitted_at')
            ->where('submitted_at >=', $from . ' 00:00:00')->findAll();
        foreach ($rows as $r) {
            [$d, $k] = Shift::slot($r['submitted_at']);
            $filled[$d . '|' . $k] = true;
        }

        $total = 0;
        $done  = 0;
        for ($i = 6; $i >= 0; $i--) {
            $d = date('Y-m-d', strtotime($day . " -{$i} days"));
            foreach (Shift::SHIFTS as $key => $s) {
                if (strtotime($d . ' ' . $s['start'] . ':00') > $now) {
                    continue; // shift yang belum dimulai tidak dihitung
                }
                $total++;
                $done += isset($filled[$d . '|' . $key]) ? 1 : 0;
            }
        }
        $pct = $total > 0 ? (int) round($done / $total * 100) : 0;

        $todayShifts = [];
        foreach (Shift::SHIFTS as $key => $s) {
            $started = strtotime($day . ' ' . $s['start'] . ':00') <= $now;
            $state   = isset($filled[$day . '|' . $key]) ? 'done' : ($started ? 'todo' : 'wait');
            $todayShifts[] = ['label' => $s['label'], 'state' => $state];
        }

        // Audit terakhir & jadwal berikutnya
        $audits = model(AuditModel::class)->orderBy('audit_date', 'DESC')->orderBy('id', 'DESC')->findAll(2);
        $last   = $audits[0] ?? null;
        $delta  = ($last && isset($audits[1])) ? (int) $last['score_pct'] - (int) $audits[1]['score_pct'] : null;
        $next   = $last['next_audit_date'] ?? null;
        $daysTo = $next ? (int) (new \DateTime($today))->diff(new \DateTime($next))->format('%r%a') : null;

        $findings = model(FindingModel::class);

        return view('admin/dashboard', [
            'title'       => 'Ringkasan',
            'day'         => $day,
            'todayShifts' => $todayShifts,
            'weekDone'    => $done,
            'weekTotal'   => $total,
            'weekPct'     => $pct,
            'lastAudit'   => $last,
            'auditDelta'  => $delta,
            'nextAudit'   => $next,
            'daysToAudit' => $daysTo,
            'openCount'   => $findings->openCount(),
            'overdue'     => model(FindingModel::class)->overdueCount(),
            'assetCount'  => model(AssetModel::class)->where('is_active', 1)->countAllResults(),
            'latest'      => model(SubmissionModel::class)->applyFilters([])->findAll(10),
        ]);
    }
}
