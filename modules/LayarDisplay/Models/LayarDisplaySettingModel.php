<?php

namespace Modules\LayarDisplay\Models;

use CodeIgniter\Model;

class LayarDisplaySettingModel extends Model
{
    protected $table = 'layar_display_setting';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'slide_interval',
        'slide_effect',
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
}

