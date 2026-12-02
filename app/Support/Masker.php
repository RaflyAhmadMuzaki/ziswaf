<?php

namespace App\Support;

class Masker
{
    public static function maskEmail(?string $email): string
    {
        if ($email === null || trim($email) === '') {
            return '***';
        }

        $trimmed = trim($email);
        if (! str_contains($trimmed, '@')) {
            return '***';
        }

        [$local, $domain] = explode('@', $trimmed, 2);
        $length = mb_strlen($local);

        // ETHICS: Masking email mencegah ekspos alamat email utuh pada tampilan staf/dasbor (data minimization & hifz al-irdh).
        if ($length <= 1) {
            return '***@' . $domain;
        }

        $visibleCount = min(3, $length - 1);

        return mb_substr($local, 0, $visibleCount) . '***@' . $domain;
    }

    public static function maskName(?string $name): string
    {
        if ($name === null || trim($name) === '') {
            return 'Hamba Allah';
        }

        $words = preg_split('/\s+/u', trim($name)) ?: [];

        // ETHICS: Panjang bintang dibuat tetap (***) agar panjang nama asli tidak dapat ditebak dari jumlah karakter (larangan tajassus).
        $masked = array_map(static function (string $word): string {
            $length = mb_strlen($word);
            if ($length <= 1) {
                return '*';
            }

            return mb_substr($word, 0, 1) . '***';
        }, $words);

        return implode(' ', $masked);
    }
}
