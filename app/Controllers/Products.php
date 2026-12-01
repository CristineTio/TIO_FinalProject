<?php

namespace App\Controllers;

use App\Libraries\ImageUploader;
use App\Models\ProductModel;

class Products extends BaseController
{
    private ProductModel $model;

    public function __construct()
    {
        $this->model = new ProductModel();
    }

    public function index()
    {
        $showArchived = $this->request->getGet('archived') === '1';

        return view('products/index', [
            'title'        => 'Products',
            'products'     => $this->model->where('is_archived', $showArchived ? 1 : 0)->orderBy('name')->findAll(),
            'showArchived' => $showArchived,
        ]);
    }

    public function new()
    {
        return view('products/form', ['title' => 'Add Product', 'product' => null]);
    }

    public function create()
    {
        if (! $this->validate($this->rules(true))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data               = $this->payload();
        $data['created_at'] = date('Y-m-d H:i:s');

        $img = $this->request->getFile('image');
        if ($img && $img->isValid()) {
            $data['image'] = ImageUploader::store($img, 'products', 400, 400);
        }

        $this->model->insert($data);

        return redirect()->to('/products')->with('success', 'Product added.');
    }

    public function edit(int $id)
    {
        $product = $this->model->find($id) ?? throw new \CodeIgniter\Exceptions\PageNotFoundException();

        return view('products/form', ['title' => 'Edit Product', 'product' => $product]);
    }

    public function update(int $id)
    {
        $product = $this->model->find($id) ?? throw new \CodeIgniter\Exceptions\PageNotFoundException();

        if (! $this->validate($this->rules(false))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->payload();
        $img  = $this->request->getFile('image');
        if ($img && $img->isValid()) {
            $data['image'] = ImageUploader::store($img, 'products', 400, 400);
            ImageUploader::delete($product['image']);
        }

        $this->model->update($id, $data);

        return redirect()->to('/products')->with('success', 'Product updated.');
    }

    /**
     * Hard-deletes a product with no sales; archives it if sales reference it.
     */
    public function delete(int $id)
    {
        $product = $this->model->find($id) ?? throw new \CodeIgniter\Exceptions\PageNotFoundException();

        $hasSales = db_connect()->table('sales')->where('product_id', $id)->countAllResults() > 0;
        if ($hasSales) {
            $this->model->update($id, ['is_archived' => 1]);

            return redirect()->to('/products')->with('success', 'Product has sales history, so it was archived instead of deleted.');
        }

        $this->model->delete($id);
        ImageUploader::delete($product['image']);

        return redirect()->to('/products')->with('success', 'Product deleted.');
    }

    public function restore(int $id)
    {
        $this->model->update($id, ['is_archived' => 0]);

        return redirect()->to('/products')->with('success', 'Product restored.');
    }

    private function payload(): array
    {
        return [
            'name'           => trim((string) $this->request->getPost('name')),
            'price'          => $this->request->getPost('price'),
            'stock_quantity' => (int) $this->request->getPost('stock_quantity'),
        ];
    }

    private function rules(bool $creating): array
    {
        return [
            'name'           => 'required|max_length[100]',
            'price'          => 'required|decimal|greater_than_equal_to[0]',
            'stock_quantity' => 'required|integer|greater_than_equal_to[0]',
            'image'          => 'permit_empty|is_image[image]|max_size[image,2048]|mime_in[image,image/jpeg,image/png,image/webp,image/gif]',
        ];
    }
}
