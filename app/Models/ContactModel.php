<?php

namespace App\Models;

use CodeIgniter\Model;

class ContactModel extends Model
{
    protected $table            = 'contacts';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;

    protected $allowedFields = [
        'name', 'email', 'phone', 'subject', 'message', 'is_read',
    ];

    protected $validationRules = [
        'name'    => 'required|min_length[3]|max_length[100]',
        'email'   => 'required|valid_email',
        'message' => 'required|min_length[10]',
    ];
}
