<?php

namespace App\Support;

class Format
{
    public static function rupiah(int|float|null $amount): string
    {
        return 'Rp '.number_format((float) ($amount ?? 0), 0, ',', '.');
    }

    /** Nomor WhatsApp internasional dari input lokal, mis. 0812... -> 62812... */
    public static function whatsappNumber(string $number): string
    {
        $digits = preg_replace('/\D+/', '', $number);

        return str_starts_with($digits, '0') ? '62'.substr($digits, 1) : $digits;
    }

    /** 1.5 -> "1,5" ; 2.0 -> "2" (angka meter tanpa nol di belakang koma). */
    public static function number(int|float $value, int $decimals = 2): string
    {
        $text = number_format((float) $value, $decimals, ',', '.');

        return str_contains($text, ',') ? rtrim(rtrim($text, '0'), ',') : $text;
    }

    /** "2 × 1 m (2 m²)" dari ukuran dalam cm. */
    public static function sizeLabel(int $widthCm, int $heightCm): string
    {
        $area = $widthCm * $heightCm / 10000;

        return self::number($widthCm / 100).' × '.self::number($heightCm / 100).' m ('.self::number($area, 4).' m²)';
    }
}
