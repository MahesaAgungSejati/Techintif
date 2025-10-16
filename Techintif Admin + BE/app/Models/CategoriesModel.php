<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoriesModel extends Model
{
    protected $table            = 'categories';
    protected $primaryKey       = 'category_id';
    protected $returnType       = 'object';
    protected $allowedFields    = ['name'];
    protected $useAutoIncrement = true;
    protected $useTimestamps    = true;

    protected $protectFields    = true;
}
