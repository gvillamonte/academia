<?php

class CmsConfig
{
    private static ?array $env = null;

    public static function load(): void
    {
        if (self::$env !== null) {
            return;
        }

        self::$env = [];
        $candidates = [
            dirname(__DIR__, 2) . '/.env',
            dirname(__DIR__) . '/.env',
        ];

        foreach ($candidates as $file) {
            if (is_file($file) && is_readable($file)) {
                $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                foreach ($lines as $line) {
                    $line = trim($line);
                    if ($line === '' || str_starts_with($line, '#')) {
                        continue;
                    }
                    $pos = strpos($line, '=');
                    if ($pos === false) {
                        continue;
                    }
                    $key = trim(substr($line, 0, $pos));
                    $val = trim(substr($line, $pos + 1));
                    $val = trim($val, "\"'");
                    self::$env[$key] = $val;
                }
                break;
            }
        }
    }

    public static function get(string $key, string $default = ''): string
    {
        self::load();
        if (array_key_exists($key, self::$env)) {
            return self::$env[$key];
        }
        $sys = getenv($key);
        if ($sys !== false) {
            return (string) $sys;
        }
        return $default;
    }

    public static function apiUrl(): string
    {
        return rtrim(self::get('API_URL', 'http://api.academy.com'), '/') . '/';
    }

    public static function webUrl(): string
    {
        return rtrim(self::get('WEB_URL', 'http://web.academy.com'), '/');
    }

    public static function cmsUrl(): string
    {
        return rtrim(self::get('CMS_URL', 'http://cms.academy.com'), '/');
    }

    public static function apiKey(): string
    {
        return self::get('API_KEY', 'sfgfgdfhdfhdgfhrtwertwedsfasdfasde');
    }
}
