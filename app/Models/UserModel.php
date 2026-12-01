<?php

namespace App\Models;

use CodeIgniter\Model;

/** Usuarios registrados de Promptiful. */
class UserModel extends Model
{
    protected $table          = 'users';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = true;
    protected $allowedFields  = ['email', 'password_hash'];

    public function findByEmail(string $email): ?array
    {
        $row = $this->where('email', mb_strtolower(trim($email)))->first();

        return is_array($row) ? $row : null;
    }

    public function createUser(string $email, string $password): int
    {
        $id = $this->insert([
            'email'         => mb_strtolower(trim($email)),
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        ], true);

        return (int) $id;
    }
}
