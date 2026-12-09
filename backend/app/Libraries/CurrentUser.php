<?php

namespace App\Libraries;

final class CurrentUser
{
    private static ?array $user  = null;
    private static ?array $token = null;

    public static function set(array $user, array $token): void
    {
        self::$user  = $user;
        self::$token = $token;
    }

    public static function user(): array
    {
        return self::$user ?? throw new \RuntimeException('Pengguna belum terautentikasi');
    }

    public static function token(): array
    {
        return self::$token ?? throw new \RuntimeException('Token belum tersedia');
    }
}