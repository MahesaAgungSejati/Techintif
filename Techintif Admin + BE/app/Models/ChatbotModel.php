<?php

namespace App\Models;

use CodeIgniter\Model;

class ChatbotModel extends Model
{
    protected $table            = 'chatbot';
    protected $primaryKey       = 'chatbot_id';
    protected $returnType       = 'object';
    protected $allowedFields    = ['keyword', 'answer'];
    protected $useAutoIncrement = true;
    protected $useTimestamps    = true;

    protected $protectFields    = true;

    public function getAnswerByKeyword($keyword)
    {
        return $this->like('LOWER(keyword)', strtolower($keyword))->first();
    }

    public function getAllKeywords()
    {
        return $this->select('keyword')->findAll();
    }


}
