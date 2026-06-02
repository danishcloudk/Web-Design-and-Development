<?php
namespace App\Controllers;

use App\Models\UserModel;

class User extends BaseController
{
    // ─── READ: List all users ───────────────────────────────────────
    public function index()
    {
        $model = new UserModel();
        $data['users'] = $model->findAll();
        return view('users/index', $data);
    }

    // ─── CREATE: Show form + handle POST ────────────────────────────
    public function create()
    {
        if ($this->request->getMethod() === 'post') {

            $rules = [
                'name'  => 'required|min_length[3]',
                'email' => 'required|valid_email',
                'phone' => 'required|numeric|exact_length[11]'
            ];

            if (!$this->validate($rules)) {
                return view('users/create', [
                    'validation' => $this->validator,
                    'old'        => $this->request->getPost()
                ]);
            }

            $model = new UserModel();
            $model->save([
                'name'  => $this->request->getPost('name'),
                'email' => $this->request->getPost('email'),
                'phone' => $this->request->getPost('phone'),
            ]);

            return redirect()->to('/users')->with('success', 'User added successfully!');
        }

        return view('users/create');
    }

    // ─── UPDATE: Show pre-filled form + handle POST ──────────────────
    public function edit($id)
    {
        $model = new UserModel();

        if ($this->request->getMethod() === 'post') {

            $rules = [
                'name'  => 'required|min_length[3]',
                'email' => 'required|valid_email',
                'phone' => 'required|numeric|exact_length[11]'
            ];

            if (!$this->validate($rules)) {
                return view('users/edit', [
                    'validation' => $this->validator,
                    'user'       => $model->find($id),
                    'old'        => $this->request->getPost()
                ]);
            }

            $model->update($id, [
                'name'  => $this->request->getPost('name'),
                'email' => $this->request->getPost('email'),
                'phone' => $this->request->getPost('phone'),
            ]);

            return redirect()->to('/users')->with('success', 'User updated successfully!');
        }

        $data['user'] = $model->find($id);
        return view('users/edit', $data);
    }

    // ─── DELETE: Remove record ──────────────────────────────────────
    public function delete($id)
    {
        $model = new UserModel();
        $model->delete($id);
        return redirect()->to('/users')->with('success', 'User deleted successfully!');
    }
}
