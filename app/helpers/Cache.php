<?php

/**
 * Lightweight filesystem cache for dashboard queries.
 */
class Cache
{
    private static function directory()
    {
        return dirname(__DIR__, 2) . '/cache';
    }

    private static function filePath($key)
    {
        return self::directory() . '/' . hash('sha256', $key) . '.cache';
    }

    public static function get($key)
    {
        $file = self::filePath($key);

        if (!is_file($file)) {
            return false;
        }

        $cached = @unserialize(file_get_contents($file));

        if (!is_array($cached) || ($cached['expires_at'] ?? 0) < time()) {
            @unlink($file);
            return false;
        }

        return $cached['value'];
    }

    public static function set($key, $value, $ttl = 300)
    {
        $directory = self::directory();

        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            return false;
        }

        $cached = serialize([
            'expires_at' => time() + max(0, (int) $ttl),
            'value' => $value,
        ]);

        return file_put_contents(self::filePath($key), $cached, LOCK_EX) !== false;
    }
}