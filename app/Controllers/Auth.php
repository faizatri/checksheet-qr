<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends AppController
{
    public function index()
    {
        return redirect()->to(site_url($this->currentUser() ? 'admin' : 'login'));
    }

    public function login()
    {
        if ($this->currentUser()) {
            return redirect()->to(site_url('admin'));
        }

        return view('auth/login');
    }

    public function attempt()
    {
        // Batasi percobaan login: 8x per menit per IP
        $throttler = service('throttler');
        if ($throttler->check('login_' . md5($this->request->getIPAddress()), 8, MINUTE) === false) {
            return redirect()->back()->withInput()->with('error', 'Terlalu banyak percobaan. Coba lagi sebentar.');
        }

        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        $user = model(UserModel::class)->where('username', $username)->first();

        if (! $user || (int) $user['is_active'] !== 1 || ! password_verify($password, $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Username atau password salah.');
        }

        session()->regenerate();
        session()->set('user', [
            'id'       => (int) $user['id'],
            'name'     => $user['name'],
            'username' => $user['username'],
            'role'     => $user['role'],
        ]);

        return redirect()->to(site_url('admin'));
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to(site_url('login'));
    }
}
