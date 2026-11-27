<?php

namespace Modules\WebsiteTools\Models;

use CodeIgniter\Model;

class WtArticleImageModel extends Model
{
    protected $table = 'wt_article_image';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'article_id',
        'file_path',
        'original_name',
        'mime_type',
        'size_bytes',
        'created_at',
    ];
}
