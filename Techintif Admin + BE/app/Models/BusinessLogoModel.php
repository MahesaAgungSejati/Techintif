<?php

namespace App\Models;

use CodeIgniter\Model;

class BusinessLogoModel extends Model
{
    protected $table            = 'business_logo';
    protected $primaryKey       = 'business_logo_id';
    protected $returnType       = 'object';
    protected $allowedFields    = ['title', 'image'];
    protected $useAutoIncrement = true;
    protected $useTimestamps    = true;

    protected $protectFields    = true;
}
