<?php

namespace App\Libraries;

/**
 * Pembagian shift berdasarkan jam pengisian.
 * Pagi 06:00-13:59, Siang 14:00-21:59, Malam 22:00-05:59 (malam dihitung ke tanggal saat shift dimulai).
 */
class Shift
{
    public const SHIFTS = [
        'pagi'  => ['label' => 'Pagi',  'start' => '06:00'],
        'siang' => ['label' => 'Siang', 'start' => '14:00'],
        'malam' => ['label' => 'Malam', 'start' => '22:00'],
    ];

    private const DAYS   = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
    private const MONTHS = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    /** @return array{0:string,1:string} [tanggal shift Y-m-d, kunci shift] */
    public static function slot(string $datetime): array
    {
        $ts = strtotime($datetime);
        $h  = (int) date('G', $ts);

        if ($h >= 6 && $h < 14) {
            return [date('Y-m-d', $ts), 'pagi'];
        }
        if ($h >= 14 && $h < 22) {
            return [date('Y-m-d', $ts), 'siang'];
        }

        return [$h < 6 ? date('Y-m-d', strtotime('-1 day', $ts)) : date('Y-m-d', $ts), 'malam'];
    }

    /** Contoh: "Min, 6 Des 2026" */
    public static function dateId(string $ymd): string
    {
        $ts = strtotime($ymd);

        return self::DAYS[(int) date('w', $ts)] . ', ' . (int) date('j', $ts) . ' '
            . self::MONTHS[(int) date('n', $ts)] . ' ' . date('Y', $ts);
    }
}
