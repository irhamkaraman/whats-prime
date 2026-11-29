<?php

namespace App\Services;

class PhoneNumberNormalizerService
{
    public function toChatId(string $recipient): string
    {
        $trimmed = trim($recipient);

        if (str_contains($trimmed, '@')) {
            return $trimmed;
        }

        return $this->toDigits($trimmed).'@c.us';
    }

    public function toDigits(string $phoneNumber): string
    {
        $digits = preg_replace('/\D+/', '', $phoneNumber) ?? '';

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        return $digits;
    }
}
