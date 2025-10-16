<?php

namespace App\Models;

use CodeIgniter\Model;

class NewsModel extends Model
{
    protected $table            = 'news';
    protected $primaryKey       = 'news_id';
    protected $returnType       = 'object';
    protected $allowedFields    = ['title', 'description','content', 'image'];
    protected $useAutoIncrement = true;
    protected $useTimestamps    = true;

    protected $protectFields    = true;
}
