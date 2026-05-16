<?php
namespace App\Controllers\System;

use App\Controllers\BaseController;
use App\Models\RoleModel;
use App\Models\MenuModel;

class Roles extends BaseController
{
    protected $roleModel;
    protected $menuModel;

    public function __construct()
    {
        $this->roleModel = new RoleModel();
        $this->menuModel = new MenuModel();
    }

    // ── List roles ──
    public function index()
    {
        if (!can('sysroles', 'read')) {
            return redirect()->to('/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        $data = [
            'title'     => 'Manajemen Role',
            'roles'     => $this->roleModel->findAll(),
            'canWrite'  => can('sysroles', 'write'),
            'canDelete' => can('sysroles', 'delete'),
        ];

        return view('system/roles/index', $data);
    }

    // ── Form tambah ──
    public function create()
    {
        if (!can('sysroles', 'write')) {
            return redirect()->to('/system/roles')->with('error', 'Anda tidak memiliki akses ini.');
        }

        $data = [
            'title' => 'Tambah Role',
            'role'  => null,
            'menus' => $this->menuModel->where('is_active', 1)->findAll(),
        ];

        return view('system/roles/form', $data);
    }

    // ── Proses simpan ──
    public function store()
    {
        if (!can('sysroles', 'write')) {
            return redirect()->to('/system/roles')->with('error', 'Anda tidak memiliki akses ini.');
        }

        $rules = [
            'role_name'        => 'required|max_length[50]|is_unique[sys_roles.role_name]',
            'role_description' => 'permit_empty',
        ];

        if (!$this->validate($rules)) {
            return view('system/roles/form', [
                'title'      => 'Tambah Role',
                'role'       => null,
                'menus'      => $this->menuModel->where('is_active', 1)->findAll(),
                'validation' => $this->validator,
            ]);
        }

        $permissions = $this->buildPermissions();

        $this->roleModel->insert([
            'role_name'        => $this->request->getPost('role_name'),
            'role_description' => $this->request->getPost('role_description'),
            'permissions'      => json_encode($permissions),
            'is_active'        => 1,
        ]);

        return redirect()->to('/system/roles')->with('success', 'Role berhasil ditambahkan.');
    }

    // ── Form edit ──
    public function edit(int $id)
    {
        if (!can('sysroles', 'write')) {
            return redirect()->to('/system/roles')->with('error', 'Anda tidak memiliki akses ini.');
        }

        $role = $this->roleModel->find($id);
        if (!$role) {
            return redirect()->to('/system/roles')->with('error', 'Role tidak ditemukan.');
        }

        // Decode permissions
        $role['permissions'] = json_decode($role['permissions'], true) ?? [];

        $data = [
            'title' => 'Edit Role',
            'role'  => $role,
            'menus' => $this->menuModel->where('is_active', 1)->findAll(),
        ];

        return view('system/roles/form', $data);
    }

    // ── Proses update ──
    public function update(int $id)
    {
        if (!can('sysroles', 'write')) {
            return redirect()->to('/system/roles')->with('error', 'Anda tidak memiliki akses ini.');
        }

        $role = $this->roleModel->find($id);
        if (!$role) {
            return redirect()->to('/system/roles')->with('error', 'Role tidak ditemukan.');
        }

        $rules = [
            'role_name'        => "required|max_length[50]|is_unique[sys_roles.role_name,id,{$id}]",
            'role_description' => 'permit_empty',
        ];

        if (!$this->validate($rules)) {
            $role['permissions'] = json_decode($role['permissions'], true) ?? [];
            return view('system/roles/form', [
                'title'      => 'Edit Role',
                'role'       => $role,
                'menus'      => $this->menuModel->where('is_active', 1)->findAll(),
                'validation' => $this->validator,
            ]);
        }

        $permissions = $this->buildPermissions();

        $this->roleModel->update($id, [
            'role_name'        => $this->request->getPost('role_name'),
            'role_description' => $this->request->getPost('role_description'),
            'permissions'      => json_encode($permissions),
        ]);

        return redirect()->to('/system/roles')->with('success', 'Role berhasil diupdate.');
    }

    // ── Hapus ──
    public function delete(int $id)
    {
        if (!can('sysroles', 'delete')) {
            return redirect()->to('/system/roles')->with('error', 'Anda tidak memiliki akses ini.');
        }

        $role = $this->roleModel->find($id);
        if (!$role) {
            return redirect()->to('/system/roles')->with('error', 'Role tidak ditemukan.');
        }

        // Proteksi Super Admin (id 1) tidak bisa dihapus
        if ($id === 1) {
            return redirect()->to('/system/roles')->with('error', 'Role Super Admin tidak dapat dihapus.');
        }

        $this->roleModel->delete($id);
        return redirect()->to('/system/roles')->with('success', 'Role berhasil dihapus.');
    }

    // ── Helper build permissions dari POST ──
    private function buildPermissions(): array
    {
        $permissions = [];
        $menus       = $this->menuModel->where('is_active', 1)->findAll();
        $actions     = ['read', 'write', 'delete', 'print', 'excel', 'approve'];

        foreach ($menus as $menu) {
            $appid           = $menu['appid'];
            $selectedActions = $this->request->getPost("perm_{$appid}") ?? [];

            if (!empty($selectedActions)) {
                $permissions[$appid] = array_values(
                    array_intersect($actions, $selectedActions)
                );
            }
        }

        return $permissions;
    }
}