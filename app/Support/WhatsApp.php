<?php

namespace App\Support;

/**
 * Builds click-to-chat links (https://wa.me/...). Opens the WhatsApp app on phones
 * and WhatsApp Web / Desktop on computers.
 */
class WhatsApp
{
    /**
     * Normalize a phone number to the international digits-only format WhatsApp expects.
     * Moroccan national numbers (06…, 07…, 05…) are converted to +212.
     */
    public static function normalizeNumber(?string $number): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $number);

        if ($digits === '' || $digits === null) {
            return null;
        }

        if (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        }

        if (strlen($digits) === 10 && str_starts_with($digits, '0')) {
            $digits = '212'.substr($digits, 1);
        }

        return $digits;
    }

    /**
     * Number as visitors know it: Moroccan numbers in the national format (06 05 09 34 74).
     */
    public static function displayNumber(?string $number): ?string
    {
        $digits = static::normalizeNumber($number);

        if ($digits === null) {
            return null;
        }

        return preg_match('/^212(\d{9})$/', $digits, $matches) === 1
            ? implode(' ', str_split('0'.$matches[1], 2))
            : "+{$digits}";
    }

    /**
     * Without a configured number the link still works: WhatsApp asks the visitor to pick a contact.
     */
    public static function url(?string $number, string $message): string
    {
        $digits = static::normalizeNumber($number);
        $query = http_build_query(['text' => $message], '', '&', PHP_QUERY_RFC3986);

        return $digits
            ? "https://wa.me/{$digits}?{$query}"
            : "https://wa.me/?{$query}";
    }
}
