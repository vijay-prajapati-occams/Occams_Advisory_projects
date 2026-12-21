<?php

namespace App\Support;

final class Money
{
    private const array SYMBOLS = [
        'USD' => '$', 'EUR' => '€', 'GBP' => '£', 'INR' => '₹', 'AED' => 'AED ', 'SGD' => 'S$', 'MYR' => 'RM ',
        'THB' => '฿', 'IDR' => 'Rp ', 'AUD' => 'A$', 'CAD' => 'C$', 'SAR' => 'SAR ', 'QAR' => 'QAR ', 'JPY' => '¥',
    ];

    public const array CURRENCIES = ['USD', 'EUR', 'GBP', 'INR', 'AED', 'SGD', 'MYR', 'THB', 'IDR', 'AUD', 'CAD', 'SAR', 'QAR', 'JPY'];

    public static function format(float|string|null $amount, string $currency = 'USD', bool $decimals = false): string
    {
        if ($amount === null || $amount === '') {
            return '';
        }

        $amount = (float) $amount;
        $currency = strtoupper($currency);
        $symbol = self::SYMBOLS[$currency] ?? $currency.' ';
        $precision = ($decimals || fmod($amount, 1.0) !== 0.0) ? 2 : 0;

        return $symbol.number_format($amount, $precision);
    }
}
