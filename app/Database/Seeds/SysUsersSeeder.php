<?php
namespace App\Database\Seeds;
use CodeIgniter\Database\Seeder;

class SysUsersSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'username'      => 'superadmin',
                'password_hash' => password_hash('password123', PASSWORD_BCRYPT),
                'role_id'       => 1,
                'is_active'     => 1,
                'is_protected'  => 1,
            ],
        ];

        $this->db->table('sys_users')->insertBatch($data);
    }
}