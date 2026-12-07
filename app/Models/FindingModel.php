<?php

namespace App\Models;

use CodeIgniter\Model;

class FindingModel extends Model
{
    protected $table         = 'findings';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'asset_id', 'submission_id', 'audit_id', 'title', 'detail', 'due_date',
        'status', 'created_by', 'created_at', 'closed_at', 'closed_by',
    ];

    public function openCount(): int
    {
        return (int) $this->where('status', 'open')->countAllResults();
    }

    public function overdueCount(): int
    {
        return (int) $this->where('status', 'open')->where('due_date <', date('Y-m-d'))->countAllResults();
    }
}
