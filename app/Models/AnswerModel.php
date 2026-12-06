<?php

namespace App\Models;

use CodeIgniter\Model;

class AnswerModel extends Model
{
    protected $table         = 'submission_answers';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['submission_id', 'item_id', 'item_label', 'item_type', 'item_unit', 'value', 'status', 'photo_path'];
}
