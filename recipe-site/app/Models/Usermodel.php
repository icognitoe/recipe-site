<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['username', 'email', 'password'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    //Validation rules used when registering 
    protected $validationRules = [
        'username' => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
        'email'    => 'required|valid_email|is_unique[users.email]',
        'password' => 'required|min_length[6]',
    ];

    protected $validationMessages = [
        'username' => ['is_unique' => 'That username is already taken.'],
        'email'    => ['is_unique' => 'An account with that email already exists.'],
    ];

    //Find a user by email for login
    public function findByEmail(string $email): ?array
    {
        return $this->where('email', $email)->first();
    }
}