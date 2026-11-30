<?php

namespace App\Support;

final class PhoneNumber
{
    /**
     * Drop common formatting characters so phone values are stored as digits.
     * Letters are intentionally left in place so validation can reject them.
     */
    public static function normalize(?string $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        return preg_replace('/[\s\-()+]/', '', $value);
    }
}
