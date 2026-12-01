<?php

namespace App\Controllers;

use App\Models\CustomerModel;
use App\Models\ProductModel;
use App\Models\SaleModel;

class Sales extends BaseController
{
    public function index()
    {
        $model = new SaleModel();

        return view('sales/index', [
            'title' => 'Sales History',
            'sales' => $model->history()->paginate(20),
            'pager' => $model->pager,
        ]);
    }

    public function new()
    {
        return view('sales/form', [
            'title'     => 'Record Sale',
            'products'  => (new ProductModel())->active(),
            'customers' => (new CustomerModel())->orderBy('full_name')->findAll(),
        ]);
    }

    public function create()
    {
        $rules = [
            'product_id'  => 'required|is_natural_no_zero',
            'customer_id' => 'permit_empty|is_natural_no_zero|is_not_unique[customers.id]',
            'quantity'    => 'required|is_natural_no_zero',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $productId  = (int) $this->request->getPost('product_id');
        $customerId = $this->request->getPost('customer_id') ?: null;
        $qty        = (int) $this->request->getPost('quantity');

        $db = db_connect();
        $db->transBegin();

        // Lock the product row so concurrent sales can't oversell.
        $product = $db->query('SELECT * FROM products WHERE id = ? AND is_archived = 0 FOR UPDATE', [$productId])->getRowArray();

        if (! $product) {
            $db->transRollback();

            return redirect()->back()->withInput()->with('error', 'Selected product does not exist or is archived.');
        }

        if ($qty > (int) $product['stock_quantity']) {
            $db->transRollback();

            return redirect()->back()->withInput()->with('error', sprintf(
                'Sale rejected: you requested %d × "%s", but only %d %s in stock.',
                $qty,
                $product['name'],
                $product['stock_quantity'],
                (int) $product['stock_quantity'] === 1 ? 'is' : 'are'
            ));
        }

        $total = round((float) $product['price'] * $qty, 2);

        $db->table('sales')->insert([
            'product_id'  => $productId,
            'customer_id' => $customerId,
            'sold_by'     => (int) session('user_id'),
            'quantity'    => $qty,
            'total_price' => $total,
            'created_at'  => date('Y-m-d H:i:s'),
        ]);
        $db->query('UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?', [$qty, $productId]);

        if ($db->transStatus() === false) {
            $db->transRollback();

            return redirect()->back()->withInput()->with('error', 'Could not record the sale. Please try again.');
        }
        $db->transCommit();

        return redirect()->to('/sales')->with('success', sprintf(
            'Sale recorded: %d × %s for ₱%s. Remaining stock: %d.',
            $qty,
            $product['name'],
            number_format($total, 2),
            $product['stock_quantity'] - $qty
        ));
    }
}
