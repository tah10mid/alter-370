<?php
declare(strict_types=1);

/**
 * Tiny .env loader. Reads key=value pairs from the project root .env
 * and exposes them via env('KEY', default).
 */

if (!function_exists('env')) {
    /**
     * @var array<string,string>|null
     */
    $GLOBALS['__env'] = $GLOBALS['__env'] ?? null;

    function env(string $key, ?string $default = null): ?string
    {
        if ($GLOBALS['__env'] === null) {
            $GLOBALS['__env'] = [];
            $path = dirname(__DIR__, 2) . '/.env';
            if (is_readable($path)) {
                $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                foreach ($lines as $line) {
                    $line = trim($line);
                    if ($line === '' || str_starts_with($line, '#')) {
                        continue;
                    }
                    [$k, $v] = array_pad(explode('=', $line, 2), 2, '');
                    $k = trim($k);
                    $v = trim($v);
                    // Strip surrounding quotes
                    if (strlen($v) >= 2
                        && (($v[0] === '"' && $v[-1] === '"')
                         || ($v[0] === "'" && $v[-1] === "'"))) {
                        $v = substr($v, 1, -1);
                    }
                    $GLOBALS['__env'][$k] = $v;
                }
            }
        }
        return $GLOBALS['__env'][$key] ?? $default;
    }
}
