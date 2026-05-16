<?php
namespace App\Models;

class MenuModel extends BaseModel
{
    protected $table      = 'sys_menu';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'appid', 'appname', 'link_app', 'is_active', 'package_tier', 'is_addon'
    ];

    // Ambil menu yang boleh diakses berdasarkan permissions
    public function getAccessibleMenus(array $permissions): array
    {
        $menus = $this->where('is_active', 1)->findAll();

        // Super admin akses semua
        if (isset($permissions['all']) && $permissions['all'] === true) {
            return $menus;
        }

        // Filter menu berdasarkan permissions
        return array_filter($menus, function($menu) use ($permissions) {
            return isset($permissions[$menu['appid']]);
        });
    }
}