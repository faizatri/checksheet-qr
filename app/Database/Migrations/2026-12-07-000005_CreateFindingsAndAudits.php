<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFindingsAndAudits extends Migration
{
    public function up()
    {
        // Temuan / follow-up (otomatis dari checksheet NG, atau dari audit)
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'asset_id'      => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'submission_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'audit_id'      => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'title'         => ['type' => 'VARCHAR', 'constraint' => 255],
            'detail'        => ['type' => 'TEXT', 'null' => true],
            'due_date'      => ['type' => 'DATE'],
            // open | done
            'status'        => ['type' => 'VARCHAR', 'constraint' => 10, 'default' => 'open'],
            'created_by'    => ['type' => 'VARCHAR', 'constraint' => 100],
            'created_at'    => ['type' => 'DATETIME'],
            'closed_at'     => ['type' => 'DATETIME', 'null' => true],
            'closed_by'     => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['status', 'due_date']);
        $this->forge->createTable('findings');

        // Audit 5S: lima kategori, nilai 1-5 per kategori
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'audit_date'      => ['type' => 'DATE'],
            'auditor_name'    => ['type' => 'VARCHAR', 'constraint' => 100],
            's_seiri'         => ['type' => 'TINYINT', 'constraint' => 3, 'unsigned' => true],
            's_seiton'        => ['type' => 'TINYINT', 'constraint' => 3, 'unsigned' => true],
            's_seiso'         => ['type' => 'TINYINT', 'constraint' => 3, 'unsigned' => true],
            's_seiketsu'      => ['type' => 'TINYINT', 'constraint' => 3, 'unsigned' => true],
            's_shitsuke'      => ['type' => 'TINYINT', 'constraint' => 3, 'unsigned' => true],
            'score_pct'       => ['type' => 'TINYINT', 'constraint' => 3, 'unsigned' => true],
            'notes'           => ['type' => 'TEXT', 'null' => true],
            'next_audit_date' => ['type' => 'DATE', 'null' => true],
            'created_at'      => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('audit_date');
        $this->forge->createTable('audits');
    }

    public function down()
    {
        $this->forge->dropTable('audits', true);
        $this->forge->dropTable('findings', true);
    }
}
