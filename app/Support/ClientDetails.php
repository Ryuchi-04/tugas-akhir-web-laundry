<?php

namespace App\Support;

class ClientDetails
{
    public static function browser(?string $userAgent): string
    {
        $browsers = [
            '/Edg\/[\d.]+/' => 'Edge',
            '/OPR\/[\d.]+/' => 'Opera',
            '/SamsungBrowser\/[\d.]+/' => 'Samsung Internet',
            '/Chrome\/[\d.]+/' => 'Chrome',
            '/Firefox\/[\d.]+/' => 'Firefox',
            '/Version\/[\d.]+.*Safari/' => 'Safari',
            '/MSIE [\d.]+|Trident\/.*rv:[\d.]+/' => 'Internet Explorer',
        ];

        foreach ($browsers as $pattern => $name) {
            if ($userAgent !== null && preg_match($pattern, $userAgent)) {
                return $name;
            }
        }

        return $userAgent ? 'Browser lain' : 'Tidak diketahui';
    }

    public static function device(?string $userAgent): string
    {
        if ($userAgent === null || $userAgent === '') {
            return 'Tidak diketahui';
        }

        if (str_contains($userAgent, 'iPad')) {
            return 'iPad';
        }

        if (str_contains($userAgent, 'iPhone')) {
            return 'iPhone';
        }

        if (str_contains($userAgent, 'Android')) {
            return str_contains($userAgent, 'Mobile') ? 'Android mobile' : 'Android';
        }

        if (str_contains($userAgent, 'Windows')) {
            return 'Windows';
        }

        if (str_contains($userAgent, 'Macintosh') || str_contains($userAgent, 'Mac OS')) {
            return 'macOS';
        }

        if (str_contains($userAgent, 'Linux')) {
            return 'Linux';
        }

        return 'Perangkat lain';
    }
}
