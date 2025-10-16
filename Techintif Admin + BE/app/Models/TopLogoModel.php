<?php

namespace App\Models;

use CodeIgniter\Model;

class TopLogoModel extends Model
{
    protected $table            = 'top_logo';
    protected $primaryKey       = 'top_logo_id';
    protected $returnType       = 'object';
    protected $allowedFields    = ['status', 'image'];
    protected $useAutoIncrement = true;
    protected $useTimestamps    = true;

    protected $protectFields    = true;
}
