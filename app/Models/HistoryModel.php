<?php

namespace App\Models;

use CodeIgniter\Model;

class HistoryModel extends Model
{
    protected $table = 'history';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'input_text',
        'output_text',
        'method',
        'type',
        'created_at'
    ];
}




