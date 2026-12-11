<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'category_id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'category_name',
        'description'
    ];
}