<?php

namespace App\Models;

use CodeIgniter\Model;

class MessageModel extends Model
{
    protected $table            = 'message';
    protected $primaryKey       = 'message_id';
    protected $returnType       = 'object';
    protected $allowedFields    = ['name', 'email', 'nama_perusahaan', 'jenis_industri','alamat_perusahaan','no_telepon','info','message_content'];
    protected $useAutoIncrement = true;
    protected $useTimestamps    = true;

    protected $protectFields    = true;
}
