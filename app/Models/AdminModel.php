<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminModel extends Model
{
    protected $table            = 'admin';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['username', 'email', 'mobile', 'subscriber', 'password', 'status', 'created_by'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_date';
    protected $updatedField     = 'updated_date';
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    // Removed beforeInsert and beforeUpdate hooks to avoid double-hashing
    // Password hashing will be handled in the controller

    public function validateUser(string $email, string $password): bool|array
    {
        $admin = $this->where('email', $email)
                      ->where('status', 'Active') // Match case with controller
                      ->first();

        if ($admin && password_verify($password, $admin['password'])) {
            return $admin;
        }

        return false;
    }
}