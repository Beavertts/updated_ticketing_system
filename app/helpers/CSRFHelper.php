<?php

/**
 * Session-backed CSRF token helper for state-changing forms and requests.
 */
class CSRFHelper
{
    private const SESSION_KEY = 'csrf_token';

    public static function generateToken()
    {
        if (empty($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = bin2hex(random_bytes(32));
        }

        return $_SESSION[self::SESSION_KEY];
    }

    public static function getTokenField()
    {
        return '<input type="hidden" name="csrf_token" value="' .
            htmlspecialchars(self::generateToken(), ENT_QUOTES, 'UTF-8') . '">';
    }

    public static function validateToken($token)
    {
        return is_string($token) && hash_equals(self::generateToken(), $token);
    }
}