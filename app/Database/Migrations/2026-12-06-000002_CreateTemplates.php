<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTemplates extends Migration
{
    public function up()
    {
        // Template checksheet (daftar pemeriksaan yang bisa dipakai banyak objek)
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 150],
            'description' => ['type' => 'TEXT', 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('templates');

        // Item pemeriksaan di dalam template
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'template_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'label'       => ['type' => 'VARCHAR', 'constraint' => 255],
            // ok_ng | number | text | photo
            'type'        => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'ok_ng'],
            'unit'        => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'min_value'   => ['type' => 'DECIMAL', 'constraint' => '12,3', 'null' => true],
            'max_value'   => ['type' => 'DECIMAL', 'constraint' => '12,3', 'null' => true],
            'is_required' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'sort_order'  => ['type' => 'INT', 'constraint' => 10, 'default' => 0],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('template_id');
        $this->forge->addForeignKey('template_id', 'templates', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('template_items');
    }

    public function down()
    {
        $this->forge->dropTable('template_items', true);
        $this->forge->dropTable('templates', true);
    }
}
