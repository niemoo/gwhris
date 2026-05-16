<?php
namespace App\Models;

class KaryawanModel extends BaseModel
{
    protected $table            = 'masterkaryawan';
    protected $primaryKey       = 'nik';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'nik', 'idunique', 'nama_lengkap', 'tempat_lahir',
        'tgl_lahir', 'jkel', 'agama', 'tipekaryawan',
        'kode_gol', 'kode_jab', 'kode_status',
        'tgl_diterima', 'tgl_keluar',
        'email', 'password',
    ];

    protected $useTimestamps = false;

    // Ambil karyawan beserta data akun dari sys_users
    public function getWithAccount(?string $search = null, int $perPage = 10): array
    {
        $builder = $this->db->table('masterkaryawan mk')
            ->select('mk.nik, mk.nama_lengkap, mk.jkel, mk.agama, mk.tgl_lahir, mk.tipekaryawan, su.username, su.role_id, su.is_active as akun_aktif, sr.role_name')
            ->join('sys_users su', 'su.nik = mk.nik', 'left')
            ->join('sys_roles sr', 'sr.id = su.role_id', 'left');

        if ($search) {
            $builder->groupStart()
                ->like('mk.nik', $search)
                ->orLike('mk.nama_lengkap', $search)
                ->groupEnd();
        }

        return $builder->get()->getResultArray();
    }
}