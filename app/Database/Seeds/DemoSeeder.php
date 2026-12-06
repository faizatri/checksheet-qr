<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Data contoh: 1 template + 1 objek. Opsional, boleh dilewati.
 * Jalankan: php spark db:seed DemoSeeder
 */
class DemoSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $this->db->table('templates')->insert([
            'name'        => 'Pemeriksaan Harian Mesin',
            'description' => 'Contoh template checksheet harian.',
            'created_at'  => $now,
            'updated_at'  => $now,
        ]);
        $tplId = $this->db->insertID();

        $items = [
            ['Kondisi mesin bersih',        'ok_ng',  null, null, null, 1],
            ['Tidak ada kebocoran oli',     'ok_ng',  null, null, null, 1],
            ['Suhu mesin',                  'number', 'C',  40,   90,   1],
            ['Tekanan angin',               'number', 'bar', 5,   8,    1],
            ['Catatan kondisi lain',        'text',   null, null, null, 0],
            ['Foto kondisi mesin',          'photo',  null, null, null, 0],
        ];
        foreach ($items as $i => $it) {
            $this->db->table('template_items')->insert([
                'template_id' => $tplId,
                'label'       => $it[0],
                'type'        => $it[1],
                'unit'        => $it[2],
                'min_value'   => $it[3],
                'max_value'   => $it[4],
                'is_required' => $it[5],
                'sort_order'  => $i + 1,
            ]);
        }

        $this->db->table('assets')->insert([
            'code'        => 'MESIN-001',
            'name'        => 'Mesin Press 01',
            'location'    => 'Line 1',
            'description' => 'Objek contoh.',
            'template_id' => $tplId,
            'is_active'   => 1,
            'created_at'  => $now,
            'updated_at'  => $now,
        ]);
    }
}
