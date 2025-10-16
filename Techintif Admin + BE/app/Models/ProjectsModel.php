<?php

namespace App\Models;

use CodeIgniter\Model;

class ProjectsModel extends Model
{
    protected $table            = 'projects';
    protected $primaryKey       = 'project_id ';
    protected $returnType       = 'object';
    protected $allowedFields    = ['category_id', 'title', 'description', 'image', 'link'];
    protected $useAutoIncrement = true;
    protected $useTimestamps    = true;
    protected $protectFields    = true;

    public function getProjectsWithCategories()
    {
        return $this->select('projects.*, categories.name as category_name')
                    ->join('categories', 'categories.category_id = projects.category_id')
                    ->findAll();
    }

    function getAll() {
        $builder = $this->db->table('projects');
        $builder->join('categories', 'categories.category_id = projects.category_id');
        $builder->where('projects.deleted_at', null); // Filter data yang belum dihapus secara logis
        $query = $builder->get();
        return $query->getResult();
    }
}
