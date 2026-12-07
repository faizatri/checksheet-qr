<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Basis semua controller aplikasi: memuat helper dan menyediakan
 * pengecekan login/role (guard) tanpa perlu mengubah Config/Filters.
 */
abstract class AppController extends BaseController
{
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        helper(['form', 'url', 'text']);
    }

    /** Data user yang sedang login, atau null. */
    protected function currentUser(): ?array
    {
        $u = session()->get('user');

        return is_array($u) ? $u : null;
    }

    /**
     * Kembalikan redirect bila belum login / role tidak cocok, atau null bila boleh lanjut.
     * Pemakaian:  if ($r = $this->guard('admin')) { return $r; }
     */
    protected function guard(?string $role = null)
    {
        $user = $this->currentUser();

        if ($user === null) {
            return redirect()->to(site_url('login'));
        }
        // Area admin: operator (role 'user') tidak boleh masuk
        if ($user['role'] === 'user') {
            return redirect()->to(site_url('scan'))->with('error', 'Anda tidak punya akses ke halaman itu.');
        }
        if ($role !== null && $user['role'] !== $role) {
            return redirect()->to(site_url('admin'))->with('error', 'Anda tidak punya akses ke halaman itu.');
        }

        return null;
    }

    /** Halaman awal setelah login, sesuai role. */
    protected function homeFor(array $user): string
    {
        return site_url($user['role'] === 'user' ? 'scan' : 'admin');
    }
}
