<?php

namespace App\Models;

use CodeIgniter\Model;

class BatchModel extends Model
{
    protected $table = 'course_batches';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'course_id',
        'name',
        'price',
        'schedule'
    ];
    protected $useTimestamps = false; // No created_at/updated_at in this table
}