<?php

namespace App\Models;

use CodeIgniter\Model;

class SubmissionModel extends Model
{
    protected $table         = 'submissions';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['asset_id', 'template_id', 'submitter_name', 'notes', 'overall_status', 'submitted_at', 'ip_address'];

    /**
     * Terapkan filter dari query string (from, to, asset_id, status)
     * ke model ini. Dipakai oleh halaman riwayat dan export.
     */
    public function applyFilters(array $f): self
    {
        $this->select('submissions.*, assets.name AS asset_name, assets.code AS asset_code')
            ->join('assets', 'assets.id = submissions.asset_id');

        if (! empty($f['from'])) {
            $this->where('submissions.submitted_at >=', $f['from'] . ' 00:00:00');
        }
        if (! empty($f['to'])) {
            $this->where('submissions.submitted_at <=', $f['to'] . ' 23:59:59');
        }
        if (! empty($f['asset_id'])) {
            $this->where('submissions.asset_id', (int) $f['asset_id']);
        }
        if (! empty($f['status']) && in_array($f['status'], ['OK', 'NG'], true)) {
            $this->where('submissions.overall_status', $f['status']);
        }

        return $this->orderBy('submissions.id', 'DESC');
    }
}
