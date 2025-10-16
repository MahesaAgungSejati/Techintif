<?php

namespace App\Models;

use CodeIgniter\Model;

class ServiceLogoModel extends Model
{
    protected $table            = 'service_logo';
    protected $primaryKey       = 'service_logo_id';
    protected $returnType       = 'object';
    protected $allowedFields    = ['title', 'description', 'image'];
    protected $useAutoIncrement = true;
    protected $useTimestamps    = true;

    protected $protectFields    = true;
}
