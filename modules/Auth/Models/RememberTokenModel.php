<?php

namespace Modules\Auth\Models;

use CodeIgniter\Model;

class RememberTokenModel extends Model
{
    protected $table = 'user_remember_tokens';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'user_id',
        'selector',
        'validator_hash',
        'expires_at',
        'created_at',
        'last_used_at',
        'user_agent',
        'ip_address',
    ];

    protected $useTimestamps = false;
}
