<?php

namespace App\Controllers\Admin;

use App\Controllers\AppController;
use App\Models\AnswerModel;

/** Menampilkan foto hasil pengisian (disimpan di writable/, jadi hanya bisa dilihat setelah login). */
class Photo extends AppController
{
    public function show(int $answerId)
    {
        if ($r = $this->guard()) {
            return $r;
        }

        $answer = model(AnswerModel::class)->find($answerId);
        if (! $answer || empty($answer['photo_path'])) {
            return $this->response->setStatusCode(404)->setBody('Not found');
        }

        $base = realpath(WRITEPATH . 'uploads');
        $path = realpath(WRITEPATH . 'uploads/' . $answer['photo_path']);

        // Cegah akses di luar folder uploads
        if ($base === false || $path === false || strpos($path, $base) !== 0 || ! is_file($path)) {
            return $this->response->setStatusCode(404)->setBody('Not found');
        }

        $mime = mime_content_type($path) ?: 'application/octet-stream';
        if (strpos($mime, 'image/') !== 0) {
            return $this->response->setStatusCode(404)->setBody('Not found');
        }

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setBody(file_get_contents($path));
    }
}
