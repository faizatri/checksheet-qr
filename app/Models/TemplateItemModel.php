<?php

namespace App\Models;

use CodeIgniter\Model;

class TemplateItemModel extends Model
{
    public const TYPES = [
        'ok_ng'  => 'OK / NG',
        'number' => 'Angka',
        'text'   => 'Teks',
        'photo'  => 'Foto',
    ];

    protected $table         = 'template_items';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['template_id', 'label', 'type', 'unit', 'min_value', 'max_value', 'is_required', 'sort_order'];

    public function forTemplate(int $templateId): array
    {
        return $this->where('template_id', $templateId)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();
    }
}
