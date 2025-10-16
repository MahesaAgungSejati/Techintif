<?php

namespace App\Models;

use CodeIgniter\Model;

class AboutModel extends Model
{
    protected $table            = 'about';
    protected $primaryKey       = 'about_id';
    protected $returnType       = 'object';
    protected $allowedFields    = ['title', 'content', 'visi', 'misi','image'];
    protected $useAutoIncrement = true;
    protected $useTimestamps    = true;

    protected $protectFields    = true;
}
