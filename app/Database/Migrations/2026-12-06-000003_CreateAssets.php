<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAssets extends Migration
{
    public function up()
    {
        // Objek yang diperiksa (mesin / area / unit). Satu objek = satu QR code.
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'code'        => ['type' => 'VARCHAR', 'constraint' => 50],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 150],
            'location'    => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'description' => ['type' => 'TEXT', 'null' => true],
            'template_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'is_active'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->addKey('template_id');
        $this->forge->addForeignKey('template_id', 'templates', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('assets');
    }

    public function down()
    {
        $this->forge->dropTable('assets', true);
    }
}
