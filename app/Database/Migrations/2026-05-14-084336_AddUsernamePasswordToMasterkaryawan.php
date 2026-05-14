<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class AddUsernamePasswordToMasterkaryawan extends Migration
{
    public function up()
    {
        $fields = [
            'password' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'username',
            ],
        ];

        $this->forge->addColumn('masterkaryawan', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('masterkaryawan', ['password']);
    }
}