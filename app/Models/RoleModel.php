<?php
namespace App\Models;

class RoleModel extends BaseModel
{
    protected $table         = 'sys_roles';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'role_name', 'role_description', 'permissions', 'is_active'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getActiveRoles(): array
    {
        return $this->where('is_active', 1)->findAll();
    }
}