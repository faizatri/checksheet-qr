<?php

namespace App\Controllers\Admin;

use App\Controllers\AppController;
use App\Models\AssetModel;
use App\Models\SubmissionModel;

class Dashboard extends AppController
{
    public function index()
    {
        if ($r = $this->guard()) {
            return $r;
        }

        $today = date('Y-m-d');
        $subs  = model(SubmissionModel::class);

        $data = [
            'title'        => 'Dashboard',
            'assetCount'   => model(AssetModel::class)->where('is_active', 1)->countAllResults(),
            'todayCount'   => $subs->where('submitted_at >=', $today . ' 00:00:00')->countAllResults(),
            'todayNgCount' => $subs->where('submitted_at >=', $today . ' 00:00:00')
                                   ->where('overall_status', 'NG')->countAllResults(),
            'latest'       => model(SubmissionModel::class)->applyFilters([])->findAll(10),
        ];

        return view('admin/dashboard', $data);
    }
}
