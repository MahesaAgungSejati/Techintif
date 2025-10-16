<?php

namespace App\Models;

use CodeIgniter\Model;

class LogoModel extends Model
{
    protected $table            = 'logo';
    protected $primaryKey       = 'logo_id';
    protected $returnType       = 'object';
    protected $allowedFields    = ['image'];
    protected $useAutoIncrement = true;
    protected $useTimestamps    = true;

    protected $protectFields    = true;
}
