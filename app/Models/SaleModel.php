<?php

namespace App\Models;

use CodeIgniter\Model;

class SaleModel extends Model
{
    protected $table         = 'sales';
    protected $allowedFields = ['product_id', 'customer_id', 'sold_by', 'quantity', 'total_price', 'created_at'];
    protected $returnType    = 'array';

    public function history()
    {
        return $this->select('sales.*, products.name AS product_name, products.image AS product_image,
                customers.full_name AS customer_name, users.full_name AS staff_name, users.avatar AS staff_avatar')
            ->join('products', 'products.id = sales.product_id')
            ->join('customers', 'customers.id = sales.customer_id', 'left')
            ->join('users', 'users.id = sales.sold_by')
            ->orderBy('sales.created_at', 'DESC')
            ->orderBy('sales.id', 'DESC');
    }
}
