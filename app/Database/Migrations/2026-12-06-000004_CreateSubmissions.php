<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSubmissions extends Migration
{
    public function up()
    {
        // Satu baris = satu kali pengisian checksheet
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'asset_id'       => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'template_id'    => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'submitter_name' => ['type' => 'VARCHAR', 'constraint' => 100],
            'notes'          => ['type' => 'TEXT', 'null' => true],
            // OK | NG
            'overall_status' => ['type' => 'VARCHAR', 'constraint' => 5, 'default' => 'OK'],
            'submitted_at'   => ['type' => 'DATETIME'],
            'ip_address'     => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('asset_id');
        $this->forge->addKey('submitted_at');
        $this->forge->addForeignKey('asset_id', 'assets', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('submissions');

        // Jawaban per item. Label/tipe disalin (snapshot) supaya riwayat
        // tidak berubah walaupun template diedit di kemudian hari.
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'submission_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'item_id'       => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'item_label'    => ['type' => 'VARCHAR', 'constraint' => 255],
            'item_type'     => ['type' => 'VARCHAR', 'constraint' => 20],
            'item_unit'     => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'value'         => ['type' => 'TEXT', 'null' => true],
            // OK | NG | NULL (untuk teks/foto)
            'status'        => ['type' => 'VARCHAR', 'constraint' => 5, 'null' => true],
            'photo_path'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('submission_id');
        $this->forge->addForeignKey('submission_id', 'submissions', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('submission_answers');
    }

    public function down()
    {
        $this->forge->dropTable('submission_answers', true);
        $this->forge->dropTable('submissions', true);
    }
}
