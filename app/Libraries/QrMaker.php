<?php

namespace App\Libraries;

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Writer\SvgWriter;

/**
 * Pembuat QR code (SVG, tanpa butuh ekstensi GD).
 * Membutuhkan: composer require endroid/qr-code:^5.1
 */
class QrMaker
{
    /** QR sebagai string SVG lengkap (dengan deklarasi XML). */
    public function svg(string $data, int $size = 300): string
    {
        $result = Builder::create()
            ->writer(new SvgWriter())
            ->data($data)
            ->encoding(new Encoding('UTF-8'))
            ->errorCorrectionLevel(ErrorCorrectionLevel::High)
            ->size($size)
            ->margin(8)
            ->build();

        return $result->getString();
    }

    /** SVG tanpa deklarasi <?xml ?> supaya aman ditempel langsung di HTML. */
    public function inlineSvg(string $data, int $size = 300): string
    {
        return preg_replace('/<\?xml.*?\?>\s*/s', '', $this->svg($data, $size));
    }
}
