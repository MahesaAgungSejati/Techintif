<?php

namespace App\Models;

use CodeIgniter\Model;

class PricingModel extends Model
{
    protected $table            = 'pricing';
    protected $primaryKey       = 'pricing_id';
    protected $returnType       = 'object';
    protected $allowedFields    = ['name', 'price', 'feature_1', 'feature_2', 'feature_3', 'feature_4', 'feature_5'];
    protected $useAutoIncrement = true;
    protected $useTimestamps    = true;

    protected $protectFields    = true;
}
