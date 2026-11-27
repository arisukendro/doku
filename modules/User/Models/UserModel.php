<?php

namespace Modules\User\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = [ 'pegawai_id', 'username', 'password_hash', 'level', 'status', 'created_at', 'updated_at', 'last_login'];

    protected $useTimestamps = true;
}
