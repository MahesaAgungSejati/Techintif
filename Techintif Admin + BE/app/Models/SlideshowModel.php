<?php

namespace App\Models;

use CodeIgniter\Model;

class SlideshowModel extends Model
{
    protected $table            = 'slideshow';
    protected $primaryKey       = 'slideshow_id';
    protected $returnType       = 'object';
    protected $allowedFields    = ['title','description','image'];
    protected $useAutoIncrement = true;
    protected $useTimestamps    = true;

    protected $protectFields    = true;
}
