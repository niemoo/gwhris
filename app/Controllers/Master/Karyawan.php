<?php
namespace App\Controllers\Master;

use App\Controllers\BaseController;
use App\Models\KaryawanModel;
use App\Models\UserModel;
use App\Models\RoleModel;

class Karyawan extends BaseController
{
    protected $karyawanModel;
    protected $userModel;
    protected $roleModel;

    public function __construct()
    {
        $this->karyawanModel = new KaryawanModel();
        $this->userModel     = new UserModel();
        $this->roleModel     = new RoleModel();
        $this->db            = \Config\Database::connect(session()->get('active_pt'));
    }

    // ── List ──
    public function index()
    {
        if (!can('masterkaryawan', 'read')) {
            return redirect()->to('/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        $search  = $this->request->getGet('search');
        $perPage = 10;
        $page    = (int) ($this->request->getGet('page') ?? 1);
        $offset  = ($page - 1) * $perPage;

        $builder = $this->db->table('masterkaryawan mk')
            ->select('mk.nik, mk.nama_lengkap, mk.jkel, mk.agama, mk.tgl_lahir, mk.tipekaryawan, su.username, su.is_active as akun_aktif, sr.role_name')
            ->join('sys_users su', 'su.nik = mk.nik', 'left')
            ->join('sys_roles sr', 'sr.id = su.role_id', 'left');

        if ($search) {
            $builder->groupStart()
                ->like('mk.nik', $search)
                ->orLike('mk.nama_lengkap', $search)
                ->groupEnd();
        }

        $total     = $builder->countAllResults(false);
        $karyawan  = $builder->limit($perPage, $offset)->get()->getResultArray();
        $totalPage = ceil($total / $perPage);

        $data = [
            'title'      => 'Master Karyawan',
            'karyawan'   => $karyawan,
            'search'     => $search,
            'page'       => $page,
            'totalPage'  => $totalPage,
            'total'      => $total,
            'perPage'    => $perPage,
            'canWrite'   => can('masterkaryawan', 'write'),
            'canDelete'  => can('masterkaryawan', 'delete'),
        ];

        return view('master/karyawan/index', $data);
    }

    // ── Form tambah ──
    public function create()
    {
        if (!can('masterkaryawan', 'write')) {
            return redirect()->to('/master/karyawan')->with('error', 'Anda tidak memiliki akses ini.');
        }

        return view('master/karyawan/form', [
            'title'    => 'Tambah Karyawan',
            'karyawan' => null,
            'akun'     => null,
            'roles'    => $this->roleModel->getActiveRoles(),
        ]);
    }

    // ── Proses simpan ──
    public function store()
    {
        if (!can('masterkaryawan', 'write')) {
            return redirect()->to('/master/karyawan')->with('error', 'Anda tidak memiliki akses ini.');
        }

        $rules = [
            'nik'          => 'required|max_length[20]|is_unique[masterkaryawan.nik]',
            'idunique'     => 'required|max_length[36]',
            'nama_lengkap' => 'required|max_length[50]',
            'tempat_lahir' => 'permit_empty|max_length[30]',
            'tgl_lahir'    => 'permit_empty|valid_date',
            'jkel'         => 'permit_empty|max_length[5]',
            'agama'        => 'permit_empty|max_length[15]',
            'username'     => 'permit_empty|max_length[50]|is_unique[sys_users.username]',
            'password'     => 'permit_empty|min_length[6]',
            'role_id'      => 'permit_empty|integer',
        ];

        if (!$this->validate($rules)) {
            return view('master/karyawan/form', [
                'title'      => 'Tambah Karyawan',
                'karyawan'   => null,
                'akun'       => null,
                'roles'      => $this->roleModel->getActiveRoles(),
                'validation' => $this->validator,
            ]);
        }

        $nik = $this->request->getPost('nik');

        // Simpan data karyawan
        $this->karyawanModel->insert([
            'nik'          => $nik,
            'idunique'     => $this->request->getPost('idunique'),
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'tempat_lahir' => $this->request->getPost('tempat_lahir'),
            'tgl_lahir'    => $this->request->getPost('tgl_lahir') ?: null,
            'jkel'         => $this->request->getPost('jkel'),
            'agama'        => $this->request->getPost('agama'),
            'tipekaryawan' => 'TETAP',
        ]);

        // Simpan akun kalau username diisi
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        $roleId   = $this->request->getPost('role_id');

        if ($username && $password && $roleId) {
            $this->userModel->insert([
                'nik'           => $nik,
                'username'      => $username,
                'password_hash' => password_hash($password, PASSWORD_BCRYPT),
                'role_id'       => $roleId,
                'is_active'     => 1,
                'is_protected'  => 0,
            ]);
        }

        return redirect()->to('/master/karyawan')->with('success', 'Karyawan berhasil ditambahkan.');
    }

    // ── Form edit ──
    public function edit(string $nik)
    {
        if (!can('masterkaryawan', 'write')) {
            return redirect()->to('/master/karyawan')->with('error', 'Anda tidak memiliki akses ini.');
        }

        $karyawan = $this->karyawanModel->find($nik);
        if (!$karyawan) {
            return redirect()->to('/master/karyawan')->with('error', 'Data karyawan tidak ditemukan.');
        }

        $akun = $this->userModel->getByNik($nik);

        return view('master/karyawan/form', [
            'title'    => 'Edit Karyawan',
            'karyawan' => $karyawan,
            'akun'     => $akun,
            'roles'    => $this->roleModel->getActiveRoles(),
        ]);
    }

    // ── Proses update ──
    public function update(string $nik)
    {
        if (!can('masterkaryawan', 'write')) {
            return redirect()->to('/master/karyawan')->with('error', 'Anda tidak memiliki akses ini.');
        }

        $karyawan = $this->karyawanModel->find($nik);
        if (!$karyawan) {
            return redirect()->to('/master/karyawan')->with('error', 'Data tidak ditemukan.');
        }

        $akun        = $this->userModel->getByNik($nik);
        $excludeId   = $akun ? $akun['id'] : null;
        $usernameRule = $excludeId
            ? "permit_empty|max_length[50]|is_unique[sys_users.username,id,{$excludeId}]"
            : 'permit_empty|max_length[50]|is_unique[sys_users.username]';

        $rules = [
            'nama_lengkap' => 'required|max_length[50]',
            'tempat_lahir' => 'permit_empty|max_length[30]',
            'tgl_lahir'    => 'permit_empty|valid_date',
            'jkel'         => 'permit_empty|max_length[5]',
            'agama'        => 'permit_empty|max_length[15]',
            'username'     => $usernameRule,
            'password'     => 'permit_empty|min_length[6]',
            'role_id'      => 'permit_empty|integer',
        ];

        if (!$this->validate($rules)) {
            return view('master/karyawan/form', [
                'title'      => 'Edit Karyawan',
                'karyawan'   => $karyawan,
                'akun'       => $akun,
                'roles'      => $this->roleModel->getActiveRoles(),
                'validation' => $this->validator,
            ]);
        }

        // Update data karyawan
        $this->karyawanModel->update($nik, [
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'tempat_lahir' => $this->request->getPost('tempat_lahir'),
            'tgl_lahir'    => $this->request->getPost('tgl_lahir') ?: null,
            'jkel'         => $this->request->getPost('jkel'),
            'agama'        => $this->request->getPost('agama'),
        ]);

        // Update/insert akun
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        $roleId   = $this->request->getPost('role_id');

        if ($username && $roleId) {
            $akunData = [
                'nik'       => $nik,
                'username'  => $username,
                'role_id'   => $roleId,
                'is_active' => 1,
            ];

            // Hanya update password kalau diisi
            if ($password) {
                $akunData['password_hash'] = password_hash($password, PASSWORD_BCRYPT);
            }

            if ($akun) {
                $this->userModel->update($akun['id'], $akunData);
            } else {
                // Akun baru — password wajib
                if (!$password) {
                    return redirect()->back()->with('error', 'Password wajib diisi untuk membuat akun baru.');
                }
                $akunData['password_hash'] = password_hash($password, PASSWORD_BCRYPT);
                $akunData['is_protected']  = 0;
                $this->userModel->insert($akunData);
            }
        }

        return redirect()->to('/master/karyawan')->with('success', 'Data karyawan berhasil diupdate.');
    }

    // ── Hapus ──
    public function delete(string $nik)
    {
        if (!can('masterkaryawan', 'delete')) {
            return redirect()->to('/master/karyawan')->with('error', 'Anda tidak memiliki akses ini.');
        }

        $karyawan = $this->karyawanModel->find($nik);
        if (!$karyawan) {
            return redirect()->to('/master/karyawan')->with('error', 'Data tidak ditemukan.');
        }

        // Hapus akun dulu kalau ada
        $akun = $this->userModel->getByNik($nik);
        if ($akun) {
            $this->userModel->delete($akun['id']);
        }

        $this->karyawanModel->delete($nik);
        return redirect()->to('/master/karyawan')->with('success', 'Karyawan berhasil dihapus.');
    }
}