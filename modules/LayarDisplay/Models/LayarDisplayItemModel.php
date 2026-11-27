<?php

namespace Modules\LayarDisplay\Models;

use CodeIgniter\Model;

class LayarDisplayItemModel extends Model
{
    protected $table = 'layar_display_items';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'media_type',
        'filename',
        'rotation',
        'is_active',
        'urutan_no',
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
}

