<?php

namespace App\Models;

use CodeIgniter\Model;

class AuditModel extends Model
{
    protected $table         = 'audits';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'audit_date', 'auditor_name', 's_seiri', 's_seiton', 's_seiso', 's_seiketsu', 's_shitsuke',
        'score_pct', 'notes', 'next_audit_date', 'created_at',
    ];

    /** Kategori 5S: kolom => [nama Jepang, arti] */
    public const CATEGORIES = [
        's_seiri'    => ['Seiri', 'Ringkas'],
        's_seiton'   => ['Seiton', 'Rapi'],
        's_seiso'    => ['Seiso', 'Resik'],
        's_seiketsu' => ['Seiketsu', 'Rawat'],
        's_shitsuke' => ['Shitsuke', 'Rajin'],
    ];

    /** Label & warna dari skor persen. @return array{0:string,1:string} [label, tone] */
    public static function grade(int $pct): array
    {
        if ($pct >= 85) {
            return ['Baik', 'good'];
        }
        if ($pct >= 70) {
            return ['Cukup', 'warn'];
        }

        return ['Kurang', 'bad'];
    }
}
