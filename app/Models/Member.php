<?php

namespace App\Models;

use CodeIgniter\Model;

class Member extends Model
{
    protected $table            = 'members';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $protectFields = true;

    // Kolom yang boleh diisi melalui Model
    protected $allowedFields = [
        'registered_by',
        'member_code',
        'name',
        'gender',
        'address',
        'phone',
        'email',
        'registered_at',
        'status',
    ];

    // Pengaturan timestamp
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validasi
    protected $validationRules = [];
    protected $validationMessages = [];
    protected $skipValidation = false;
}
