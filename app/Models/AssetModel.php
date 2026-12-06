<?php

namespace App\Models;

use CodeIgniter\Model;

class AssetModel extends Model
{
    protected $table         = 'assets';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['code', 'name', 'location', 'description', 'template_id', 'is_active'];

    /** Kode acak untuk objek baru bila admin tidak mengisi sendiri. */
    public function generateCode(): string
    {
        do {
            $code = 'OBJ-' . strtoupper(bin2hex(random_bytes(3)));
        } while ($this->where('code', $code)->countAllResults() > 0);

        return $code;
    }
}
