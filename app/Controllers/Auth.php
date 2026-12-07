<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends AppController
{
    public function index()
    {
        if ($user = $this->currentUser()) {
            return redirect()->to($this->homeFor($user));
        }

        return view('home/landing', ['title' => 'Checksheet QR']);
    }

    public function login()
    {
        if ($user = $this->currentUser()) {
            return redirect()->to($this->homeFor($user));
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

        // Kembali ke form checksheet yang tadi dibuka lewat scan QR (jika ada)
        $next = session()->get('after_login');
        session()->remove('after_login');
        if (is_string($next) && preg_match('#^c/[A-Za-z0-9_.-]+$#', $next)) {
            return redirect()->to(site_url($next));
        }

        return redirect()->to($this->homeFor(session()->get('user')));
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to(site_url('login'));
    }
}
