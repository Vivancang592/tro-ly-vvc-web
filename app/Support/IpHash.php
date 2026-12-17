<?php

namespace App\Support;

class IpHash
{
    /**
     * Băm địa chỉ IP kèm khoá ứng dụng để không lưu IP thật.
     */
    public static function make(string $ip): string
    {
        return hash_hmac('sha256', $ip, (string) config('app.key'));
    }
}
