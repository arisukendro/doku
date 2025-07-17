<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama', 'username', 'password_hash','jabatan', 'level', 'created_at', 'updated_at', 'last_login'];
    protected $useTimestamps = true;
}
