<?php

declare(strict_types=1);

final class Cors
{
    /**
     * @param array{allowed_origins: array<int, string>, allowed_methods: string, allowed_headers: string, max_age: string} $config
     */
    public static function apply(array $config): void
    {
        $origin = $_SERVER['HTTP_ORIGIN'] ?? null;

        if ($origin !== null && in_array($origin, $config['allowed_origins'], true)) {
            header("Access-Control-Allow-Origin: {$origin}");
            header('Vary: Origin');
            header('Access-Control-Allow-Credentials: true');
        }

        header("Access-Control-Allow-Methods: {$config['allowed_methods']}");
        header("Access-Control-Allow-Headers: {$config['allowed_headers']}");
        header("Access-Control-Max-Age: {$config['max_age']}");
    }
}
