<?php

namespace App\Controllers;

use App\Libraries\ImageUploader;
use App\Models\UserModel;

class Staff extends BaseController
{
    private UserModel $model;

    public function __construct()
    {
        $this->model = new UserModel();
    }

    public function index()
    {
        return view('staff/index', [
            'title' => 'Staff',
            'staff' => $this->model->orderBy('full_name')->findAll(),
        ]);
    }

    public function new()
    {
        return view('staff/form', ['title' => 'Add Staff', 'user' => null]);
    }

    public function create()
    {
        $rules = [
            'username'         => 'required|alpha_numeric_punct|min_length[3]|max_length[50]|is_unique[users.username]',
            'full_name'        => 'required|max_length[100]',
            'password'         => 'required|min_length[6]',
            'password_confirm' => 'matches[password]',
            'avatar'           => $this->avatarRule(),
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'username'   => trim((string) $this->request->getPost('username')),
            'full_name'  => trim((string) $this->request->getPost('full_name')),
            'password'   => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'created_at' => date('Y-m-d H:i:s'),
        ];
        $file = $this->request->getFile('avatar');
        if ($file && $file->isValid()) {
            $data['avatar'] = ImageUploader::store($file, 'avatars', 200, 200);
        }

        $this->model->insert($data);

        return redirect()->to('/staff')->with('success', 'Staff member added.');
    }

    public function edit(int $id)
    {
        $user = $this->model->find($id) ?? throw new \CodeIgniter\Exceptions\PageNotFoundException();

        return view('staff/form', ['title' => 'Edit Staff', 'user' => $user]);
    }

    public function update(int $id)
    {
        $user = $this->model->find($id) ?? throw new \CodeIgniter\Exceptions\PageNotFoundException();

        $rules = [
            'username'         => "required|alpha_numeric_punct|min_length[3]|max_length[50]|is_unique[users.username,id,{$id}]",
            'full_name'        => 'required|max_length[100]',
            'password'         => 'permit_empty|min_length[6]',
            'password_confirm' => 'matches[password]',
            'avatar'           => $this->avatarRule(),
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'username'  => trim((string) $this->request->getPost('username')),
            'full_name' => trim((string) $this->request->getPost('full_name')),
        ];
        $password = (string) $this->request->getPost('password');
        if ($password !== '') {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }
        $file = $this->request->getFile('avatar');
        if ($file && $file->isValid()) {
            $data['avatar'] = ImageUploader::store($file, 'avatars', 200, 200);
            ImageUploader::delete($user['avatar']);
        }

        $this->model->update($id, $data);

        // keep session in sync if editing self
        if ((int) session('user_id') === $id) {
            session()->set([
                'username'  => $data['username'],
                'full_name' => $data['full_name'],
                'avatar'    => $data['avatar'] ?? $user['avatar'],
            ]);
        }

        return redirect()->to('/staff')->with('success', 'Staff member updated.');
    }

    public function delete(int $id)
    {
        $user = $this->model->find($id) ?? throw new \CodeIgniter\Exceptions\PageNotFoundException();

        if ((int) session('user_id') === $id) {
            return redirect()->to('/staff')->with('error', 'You cannot delete your own account while logged in.');
        }
        if (db_connect()->table('sales')->where('sold_by', $id)->countAllResults() > 0) {
            return redirect()->to('/staff')->with('error', 'Cannot delete: this staff member has recorded sales.');
        }

        $this->model->delete($id);
        ImageUploader::delete($user['avatar']);

        return redirect()->to('/staff')->with('success', 'Staff member deleted.');
    }

    private function avatarRule(): string
    {
        return 'permit_empty|is_image[avatar]|max_size[avatar,2048]|mime_in[avatar,image/jpeg,image/png,image/webp,image/gif]';
    }
}
