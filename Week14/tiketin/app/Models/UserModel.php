<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $allowedFields = ['role_id', 'name', 'email', 'password', 'phone', 'status', 'reset_token', 'reset_expires'];
    protected $useTimestamps = true;
}
