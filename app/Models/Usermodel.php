<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['username', 'email', 'password'];

    // Let the DB handle created_at via DEFAULT CURRENT_TIMESTAMP
    protected $useTimestamps = false;

    protected $validationRules    = [];
    protected $validationMessages = [];
    protected $skipValidation     = true;

    public function findByEmail(string $email): ?array
    {
        return $this->where('email', $email)->first();
    }
}