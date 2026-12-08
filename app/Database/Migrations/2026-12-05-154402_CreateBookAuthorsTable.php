<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBookAuthorsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'book_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'author_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
        ]);

        $this->forge->addPrimaryKey([
            'book_id',
            'author_id'
        ]);

        $this->forge->addForeignKey(
            'book_id',
            'books',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'author_id',
            'authors',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        $this->forge->createTable('book_authors', true);
    }

    public function down()
    {
        $this->forge->dropTable('book_authors', true);
    }
}
