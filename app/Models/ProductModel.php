<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table         = 'products';
    protected $allowedFields = ['name', 'price', 'stock_quantity', 'image', 'is_archived', 'created_at'];
    protected $returnType    = 'array';

    public function active()
    {
        return $this->where('is_archived', 0)->orderBy('name')->findAll();
    }
}
