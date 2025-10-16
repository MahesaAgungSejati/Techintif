<?php

namespace App\Models;

use CodeIgniter\Model;

class FrameworkLogoModel extends Model
{
    protected $table            = 'framework_logo';
    protected $primaryKey       = 'framework_logo_id';
    protected $returnType       = 'object';
    protected $allowedFields    = ['image'];
    protected $useAutoIncrement = true;
    protected $useTimestamps    = true;

    protected $protectFields    = true;
}
