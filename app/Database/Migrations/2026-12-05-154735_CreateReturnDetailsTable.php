<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateReturnDetailsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'return_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'loan_detail_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'quantity' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('return_id');
        $this->forge->addKey('loan_detail_id');

        $this->forge->addForeignKey(
            'return_id',
            'returns',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'loan_detail_id',
            'loan_details',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        $this->forge->createTable('return_details', true);
    }

    public function down()
    {
        $this->forge->dropTable('return_details', true);
    }
}
