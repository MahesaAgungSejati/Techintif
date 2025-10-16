<?php

namespace App\Models;

use CodeIgniter\Model;

class TestimoniModel extends Model
{
    protected $table            = 'testimoni';
    protected $primaryKey       = 'testimoni_id';
    protected $returnType       = 'object';
    protected $allowedFields    = ['name','position','testimoni','image'];
    protected $useAutoIncrement = true;
    protected $useTimestamps    = true;

    protected $protectFields    = true;
}
