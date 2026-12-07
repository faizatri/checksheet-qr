<?php

namespace App\Controllers;

use App\Models\AssetModel;

/**
 * Beranda operator: masukkan kode objek atau pilih dari daftar (alternatif scan QR).
 */
class Operator extends AppController
{
    public function index()
    {
        if ($this->currentUser() === null) {
            return redirect()->to(site_url('login'));
        }

        $assets = model(AssetModel::class)
            ->where('is_active', 1)
            ->where('template_id IS NOT NULL')
            ->orderBy('name')
            ->findAll();

        return view('operator/home', ['title' => 'Beranda', 'assets' => $assets]);
    }

    public function go()
    {
        if ($this->currentUser() === null) {
            return redirect()->to(site_url('login'));
        }

        $code = trim((string) $this->request->getPost('code'));
        if ($code === '' || ! preg_match('/^[A-Za-z0-9_.-]+$/', $code)) {
            return redirect()->to(site_url('scan'))->with('error', 'Kode objek tidak valid.');
        }

        return redirect()->to(site_url('c/' . $code));
    }
}
