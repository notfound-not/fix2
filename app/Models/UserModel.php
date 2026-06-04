<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['fullName', 'email', 'password', 'role'];

    public function checkLogin($email, $password)
    {
        $user = $this->where('email', $email)->first();
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return null;
    }

    public function registerUser($data)
    {
        $exists = $this->where('email', $data['email'])->first();
        if ($exists) {
            return false;
        }
        
        // Simpan password hash untuk keamanan, atau plaintext sesuai requirement user
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        return $this->insert($data);
    }
}
