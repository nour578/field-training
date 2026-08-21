<?php

namespace App\Core;

class CSRF
{
    private static string $sessionKey = '_csrf_token';

    public static function generateToken(): string
    {
        if (!Session::has(self::$sessionKey)) {
            $token = Security::generateToken(32);
            Session::set(self::$sessionKey, $token);
        }
        return Session::get(self::$sessionKey);
    }

    public static function verifyToken(?string $token): bool
    {
        if (!$token || !Session::has(self::$sessionKey)) {
            return false;
        }

        return hash_equals(Session::get(self::$sessionKey), $token);
    }

    public static function field(): string
    {
        $token = self::generateToken();
        return '<input type="hidden" name="_csrf_token" value="' . $token . '">';
    }
}
