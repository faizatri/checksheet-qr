<?php

namespace App\Controllers;

use App\Models\AnswerModel;
use App\Models\AssetModel;
use App\Models\FindingModel;
use App\Models\SubmissionModel;
use App\Models\TemplateItemModel;

/**
 * Halaman publik yang dibuka lewat scan QR: /c/KODE-OBJEK
 */
class Check extends AppController
{
    private const MAX_PHOTO_MB = 8;
    private const PHOTO_EXT    = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

    private function findAsset(string $code): ?array
    {
        return model(AssetModel::class)
            ->where('code', $code)
            ->where('is_active', 1)
            ->first();
    }

    /** Wajib login; simpan tujuan agar kembali ke form setelah masuk. */
    private function requireLogin(string $code)
    {
        if ($this->currentUser() === null) {
            session()->set('after_login', 'c/' . $code);

            return redirect()->to(site_url('login'))->with('error', 'Silakan masuk dulu untuk mengisi checksheet.');
        }

        return null;
    }

    public function form(string $code)
    {
        if ($r = $this->requireLogin($code)) {
            return $r;
        }
        $asset = $this->findAsset($code);
        if (! $asset || empty($asset['template_id'])) {
            return $this->response->setStatusCode(404)->setBody(view('check/notfound', ['title' => 'Tidak ditemukan']));
        }

        $items = model(TemplateItemModel::class)->forTemplate((int) $asset['template_id']);

        return view('check/form', ['title' => 'Checksheet ' . $asset['name'], 'asset' => $asset, 'items' => $items]);
    }

    public function submit(string $code)
    {
        if ($r = $this->requireLogin($code)) {
            return $r;
        }
        $asset = $this->findAsset($code);
        if (! $asset || empty($asset['template_id'])) {
            return $this->response->setStatusCode(404)->setBody(view('check/notfound', ['title' => 'Tidak ditemukan']));
        }

        $items  = model(TemplateItemModel::class)->forTemplate((int) $asset['template_id']);
        $errors = [];

        // Nama pengisi diambil dari akun yang login
        $name = (string) $this->currentUser()['name'];

        $notes = trim((string) $this->request->getPost('notes'));
        if (mb_strlen($notes) > 1000) {
            $errors[] = 'Catatan terlalu panjang (maks 1000 karakter).';
        }

        // Kumpulkan & validasi jawaban tiap item
        $answers = [];
        $overall = 'OK';

        foreach ($items as $item) {
            $id       = (int) $item['id'];
            $required = (int) $item['is_required'] === 1;
            $label    = $item['label'];
            $row      = [
                'item_id'    => $id,
                'item_label' => $label,
                'item_type'  => $item['type'],
                'item_unit'  => $item['unit'],
                'value'      => null,
                'status'     => null,
                'photo_path' => null,
            ];

            switch ($item['type']) {
                case 'ok_ng':
                    $v = strtoupper(trim((string) $this->request->getPost('item_' . $id)));
                    if ($v === '') {
                        if ($required) {
                            $errors[] = "\"{$label}\" belum dipilih.";
                        }
                        break;
                    }
                    if (! in_array($v, ['OK', 'NG'], true)) {
                        $errors[] = "Jawaban \"{$label}\" tidak valid.";
                        break;
                    }
                    $row['value']  = $v;
                    $row['status'] = $v;
                    break;

                case 'number':
                    $v = trim((string) $this->request->getPost('item_' . $id));
                    $v = str_replace(',', '.', $v);
                    if ($v === '') {
                        if ($required) {
                            $errors[] = "\"{$label}\" belum diisi.";
                        }
                        break;
                    }
                    if (! is_numeric($v)) {
                        $errors[] = "\"{$label}\" harus berupa angka.";
                        break;
                    }
                    $num = (float) $v;
                    $ng  = ($item['min_value'] !== null && $num < (float) $item['min_value'])
                        || ($item['max_value'] !== null && $num > (float) $item['max_value']);
                    $row['value']  = $v;
                    $row['status'] = $ng ? 'NG' : 'OK';
                    break;

                case 'text':
                    $v = trim((string) $this->request->getPost('item_' . $id));
                    if ($v === '') {
                        if ($required) {
                            $errors[] = "\"{$label}\" belum diisi.";
                        }
                        break;
                    }
                    if (mb_strlen($v) > 1000) {
                        $errors[] = "\"{$label}\" terlalu panjang.";
                        break;
                    }
                    $row['value'] = $v;
                    break;

                case 'photo':
                    $file = $this->request->getFile('photo_' . $id);
                    if (! $file || $file->getError() === UPLOAD_ERR_NO_FILE) {
                        if ($required) {
                            $errors[] = "Foto \"{$label}\" belum diambil.";
                        }
                        break;
                    }
                    if (! $file->isValid()) {
                        $errors[] = "Foto \"{$label}\" gagal diunggah: " . $file->getErrorString() . '.';
                        break;
                    }
                    $ext = strtolower((string) $file->guessExtension());
                    if (! in_array($ext, self::PHOTO_EXT, true) || strpos((string) $file->getMimeType(), 'image/') !== 0) {
                        $errors[] = "File \"{$label}\" harus berupa gambar.";
                        break;
                    }
                    if ($file->getSizeByUnit('mb') > self::MAX_PHOTO_MB) {
                        $errors[] = "Foto \"{$label}\" terlalu besar (maks " . self::MAX_PHOTO_MB . ' MB).';
                        break;
                    }
                    $row['_file'] = $file; // dipindahkan setelah semua valid
                    break;
            }

            if ($row['status'] === 'NG') {
                $overall = 'NG';
            }
            $answers[] = $row;
        }

        if ($errors) {
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        // Simpan foto ke writable/uploads/YYYYMM (di luar folder publik)
        $subDir = date('Ym');
        $dir    = WRITEPATH . 'uploads/' . $subDir;
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        foreach ($answers as &$a) {
            if (isset($a['_file'])) {
                $file = $a['_file'];
                $new  = $file->getRandomName();
                $file->move($dir, $new);
                $a['photo_path'] = $subDir . '/' . $new;
                $a['value']      = '(foto)';
                unset($a['_file']);
            }
        }
        unset($a);

        $db = db_connect();
        $db->transStart();

        $subModel = model(SubmissionModel::class);
        $subModel->insert([
            'asset_id'       => $asset['id'],
            'template_id'    => $asset['template_id'],
            'submitter_name' => $name,
            'notes'          => $notes !== '' ? $notes : null,
            'overall_status' => $overall,
            'submitted_at'   => date('Y-m-d H:i:s'),
            'ip_address'     => $this->request->getIPAddress(),
        ]);
        $subId = (int) $subModel->getInsertID();

        $ansModel = model(AnswerModel::class);
        foreach ($answers as $a) {
            $a['submission_id'] = $subId;
            $ansModel->insert($a);
        }

        // Pengisian NG otomatis menjadi temuan yang harus ditindaklanjuti (batas 3 hari)
        if ($overall === 'NG') {
            $ngLines = [];
            foreach ($answers as $a) {
                if ($a['status'] === 'NG') {
                    $ngLines[] = '- ' . $a['item_label']
                        . ($a['item_type'] === 'number' ? ': ' . $a['value'] . ' ' . $a['item_unit'] : '');
                }
            }
            model(FindingModel::class)->insert([
                'asset_id'      => $asset['id'],
                'submission_id' => $subId,
                'title'         => 'NG: ' . $asset['name'],
                'detail'        => implode("\n", $ngLines),
                'due_date'      => date('Y-m-d', strtotime('+3 days')),
                'status'        => 'open',
                'created_by'    => $name,
                'created_at'    => date('Y-m-d H:i:s'),
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('errors', ['Gagal menyimpan data. Coba lagi.']);
        }

        return redirect()->to(site_url('c/' . $asset['code'] . '/selesai'))
            ->with('result', ['status' => $overall, 'name' => $name]);
    }

    public function done(string $code)
    {
        if ($r = $this->requireLogin($code)) {
            return $r;
        }
        $asset = $this->findAsset($code);
        if (! $asset) {
            return $this->response->setStatusCode(404)->setBody(view('check/notfound', ['title' => 'Tidak ditemukan']));
        }

        return view('check/done', [
            'title'  => 'Terkirim',
            'asset'  => $asset,
            'result' => session()->getFlashdata('result'),
        ]);
    }
}
