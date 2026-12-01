<?php

namespace App\Controllers;

use App\Models\CustomerModel;

class Customers extends BaseController
{
    private CustomerModel $model;

    public function __construct()
    {
        $this->model = new CustomerModel();
    }

    public function index()
    {
        return view('customers/index', [
            'title'     => 'Customers',
            'customers' => $this->model->orderBy('full_name')->findAll(),
        ]);
    }

    public function new()
    {
        return view('customers/form', ['title' => 'Add Customer', 'customer' => null]);
    }

    public function create()
    {
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->model->insert($this->payload() + ['created_at' => date('Y-m-d H:i:s')]);

        return redirect()->to('/customers')->with('success', 'Customer added.');
    }

    public function edit(int $id)
    {
        $customer = $this->model->find($id) ?? throw new \CodeIgniter\Exceptions\PageNotFoundException();

        return view('customers/form', ['title' => 'Edit Customer', 'customer' => $customer]);
    }

    public function update(int $id)
    {
        $this->model->find($id) ?? throw new \CodeIgniter\Exceptions\PageNotFoundException();

        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->model->update($id, $this->payload());

        return redirect()->to('/customers')->with('success', 'Customer updated.');
    }

    public function delete(int $id)
    {
        if (db_connect()->table('sales')->where('customer_id', $id)->countAllResults() > 0) {
            return redirect()->to('/customers')->with('error', 'Cannot delete: this customer has recorded sales.');
        }

        $this->model->delete($id);

        return redirect()->to('/customers')->with('success', 'Customer deleted.');
    }

    private function payload(): array
    {
        $phone = trim((string) $this->request->getPost('phone'));

        return [
            'full_name' => trim((string) $this->request->getPost('full_name')),
            'email'     => trim((string) $this->request->getPost('email')),
            'phone'     => $phone === '' ? null : $phone,
        ];
    }

    private function rules(): array
    {
        return [
            'full_name' => 'required|max_length[100]',
            'email'     => 'required|valid_email|max_length[100]',
            'phone'     => 'permit_empty|max_length[20]|regex_match[/^[0-9+\-\s()]+$/]',
        ];
    }
}
