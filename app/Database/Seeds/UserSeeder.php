<?php
namespace App\Database\Seeds;
use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'nik'          => '00001',
            'idunique'     => '550e8400-e29b-41d4-a716-446655440000',
            'nama_lengkap' => 'Administrator',
            'tempat_lahir' => null,
            'tgl_lahir'    => null,
            'jkel'         => null,
            'kode_gol'     => null,
            'email'        => 'admin@hris.com',
            'password'     => password_hash('password123', PASSWORD_BCRYPT),
        ];

        $this->db->table('masterkaryawan')->insert($data);
    }
}