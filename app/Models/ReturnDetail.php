<?php

namespace App\Models;

use CodeIgniter\Model;

class ReturnDetail extends Model
{
    protected $table            = 'return_details';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $protectFields = true;

    protected $allowedFields = [
        'return_id',
        'loan_detail_id',
        'quantity',
        'created_at',
    ];

    // Tabel return_details hanya memiliki created_at.
    // Tanggal dibuat akan diisi oleh controller.
    protected $useTimestamps = false;
}
