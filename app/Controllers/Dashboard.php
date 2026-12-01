<?php

namespace App\Controllers;

use App\Models\CustomerModel;
use App\Models\ProductModel;
use App\Models\SaleModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = db_connect();

        return view('dashboard', [
            'title'        => 'Dashboard',
            'productCount' => (new ProductModel())->where('is_archived', 0)->countAllResults(),
            'customerCount'=> (new CustomerModel())->countAllResults(),
            'saleCount'    => (new SaleModel())->countAllResults(),
            'revenue'      => (float) ($db->table('sales')->selectSum('total_price')->get()->getRow()->total_price ?? 0),
            'lowStock'     => (new ProductModel())->where('is_archived', 0)->where('stock_quantity <=', 5)->orderBy('stock_quantity')->findAll(5),
            'recent'       => (new SaleModel())->history()->findAll(5),
        ]);
    }
}
