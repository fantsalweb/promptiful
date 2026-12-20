<?php

namespace App\Models;

use CodeIgniter\Model;

/** Usuarios registrados de Promptiful. */
class UserModel extends Model
{
    public const ROLE_USER       = 'user';
    public const ROLE_SUPERADMIN = 'superadmin';

    protected $table          = 'users';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = true;
    protected $allowedFields  = ['email', 'password_hash', 'role', 'is_active', 'tour_completed_at'];

    public function findByEmail(string $email): ?array
    {
        $row = $this->where('email', mb_strtolower(trim($email)))->first();

        return is_array($row) ? $row : null;
    }

    public function createUser(string $email, string $password, ?string $role = null, int $isActive = 1): array
    {
        if ($role === null) {
            $isFirst = $this->countAllResults() === 0;
            $role    = $isFirst ? self::ROLE_SUPERADMIN : self::ROLE_USER;
        } else {
            $role = $role === self::ROLE_SUPERADMIN ? self::ROLE_SUPERADMIN : self::ROLE_USER;
        }

        $id = $this->insert([
            'email'         => mb_strtolower(trim($email)),
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role'          => $role,
            'is_active'     => $isActive ? 1 : 0,
        ], true);

        return ['id' => (int) $id, 'role' => $role];
    }

    /** @return list<array<string,mixed>> */
    public function listAll(): array
    {
        return $this->select('id, email, role, is_active, created_at')
            ->orderBy('id', 'ASC')
            ->findAll();
    }
}
