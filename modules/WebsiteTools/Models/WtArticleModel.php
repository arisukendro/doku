<?php

namespace Modules\WebsiteTools\Models;

use CodeIgniter\Model;

class WtArticleModel extends Model
{
    protected $table = 'wt_article';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = [
        'judul',
        'isi_teks',
        'created_by',
    ];
}
