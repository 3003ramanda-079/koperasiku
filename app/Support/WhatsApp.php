<?php

namespace App\Support;

class WhatsApp
{
    /** Ubah 0812... atau 812... menjadi 62812... (null jika tidak valid). */
    public static function nomor(?string $hp): ?string
    {
        $digit = preg_replace('/\D+/', '', (string) $hp);

        if ($digit === '') {
            return null;
        }

        if (str_starts_with($digit, '0')) {
            $digit = '62' . substr($digit, 1);
        } elseif (str_starts_with($digit, '8')) {
            $digit = '62' . $digit;
        }

        return strlen($digit) >= 10 ? $digit : null;
    }
}