<?php

namespace App\Controllers\Admin;

use App\Controllers\AppController;
use App\Models\UserModel;

class Users extends AppController
{
    private const ROLES = ['admin', 'supervisor', 'user'];

    public function index()
    {
        if ($r = $this->guard('admin')) {
            return $r;
        }

        return view('admin/users/index', [
            'title' => 'Pengguna',
            'rows'  => model(UserModel::class)->orderBy('name')->findAll(),
            'me'    => $this->currentUser(),
        ]);
    }

    public function new()
    {
        if ($r = $this->guard('admin')) {
            return $r;
        }

        return view('admin/users/form', ['title' => 'Tambah Pengguna', 'user' => null]);
    }

    public function create()
    {
        if ($r = $this->guard('admin')) {
            return $r;
        }

        $rules = [
            'name'     => 'required|max_length[100]',
            'username' => 'required|alpha_dash|min_length[3]|max_length[50]|is_unique[users.username]',
            'password' => 'required|min_length[6]|max_length[100]',
            'role'     => 'required|in_list[' . implode(',', self::ROLES) . ']',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        model(UserModel::class)->insert([
            'name'          => trim((string) $this->request->getPost('name')),
            'username'      => trim((string) $this->request->getPost('username')),
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'          => $this->request->getPost('role'),
            'is_active'     => 1,
        ]);

        return redirect()->to(site_url('admin/users'))->with('success', 'Pengguna ditambahkan.');
    }

    public function edit(int $id)
    {
        if ($r = $this->guard('admin')) {
            return $r;
        }

        $user = model(UserModel::class)->find($id);
        if (! $user) {
            return redirect()->to(site_url('admin/users'))->with('error', 'Pengguna tidak ditemukan.');
        }

        return view('admin/users/form', ['title' => 'Ubah Pengguna', 'user' => $user]);
    }

    public function update(int $id)
    {
        if ($r = $this->guard('admin')) {
            return $r;
        }

        $model = model(UserModel::class);
        $user  = $model->find($id);
        if (! $user) {
            return redirect()->to(site_url('admin/users'))->with('error', 'Pengguna tidak ditemukan.');
        }

        $rules = [
            'name'     => 'required|max_length[100]',
            'username' => 'required|alpha_dash|min_length[3]|max_length[50]|is_unique[users.username,id,' . $id . ']',
            'password' => 'permit_empty|min_length[6]|max_length[100]',
            'role'     => 'required|in_list[' . implode(',', self::ROLES) . ']',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $isSelf   = (int) $this->currentUser()['id'] === $id;
        $role     = (string) $this->request->getPost('role');
        $isActive = $this->request->getPost('is_active') ? 1 : 0;

        // Jangan sampai admin mengunci dirinya sendiri
        if ($isSelf && ($role !== 'admin' || $isActive === 0)) {
            return redirect()->back()->withInput()
                ->with('errors', ['Anda tidak bisa menurunkan role atau menonaktifkan akun sendiri.']);
        }

        $data = [
            'name'      => trim((string) $this->request->getPost('name')),
            'username'  => trim((string) $this->request->getPost('username')),
            'role'      => $role,
            'is_active' => $isActive,
        ];
        $password = (string) $this->request->getPost('password');
        if ($password !== '') {
            $data['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $model->update($id, $data);

        if ($isSelf) {
            $u = $this->currentUser();
            $u['name']     = $data['name'];
            $u['username'] = $data['username'];
            session()->set('user', $u);
        }

        return redirect()->to(site_url('admin/users'))->with('success', 'Pengguna diperbarui.');
    }
}
