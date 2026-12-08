<?php

namespace App\Models;

use CodeIgniter\Model;

class LoanDetail extends Model
{
    protected $table            = 'loan_details';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $protectFields = true;

    protected $allowedFields = [
        'loan_id',
        'book_id',
        'quantity',
        'returned_quantity',
        'status',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
