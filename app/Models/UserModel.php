<?php
namespace App\Models;

class UserModel extends BaseModel
{
    protected $table         = 'sys_users';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'nik', 'username', 'password_hash',
        'role_id', 'last_login', 'is_active', 'is_protected'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getUserWithRole(string $username): ?array
    {
        return $this->select('sys_users.*, sys_roles.role_name, sys_roles.permissions')
                    ->join('sys_roles', 'sys_roles.id = sys_users.role_id')
                    ->where('sys_users.username', $username)
                    ->where('sys_users.is_active', 1)
                    ->first();
    }

    public function updateLastLogin(int $id): void
    {
        $this->update($id, ['last_login' => date('Y-m-d H:i:s')]);
    }

    public function getByNik(string $nik): ?array
    {
        return $this->where('nik', $nik)->first();
    }

    public function isUsernameTaken(string $username, ?int $excludeId = null): bool
    {
        $builder = $this->where('username', $username);
        if ($excludeId) {
            $builder = $builder->where('id !=', $excludeId);
        }
        return $builder->countAllResults() > 0;
    }
}