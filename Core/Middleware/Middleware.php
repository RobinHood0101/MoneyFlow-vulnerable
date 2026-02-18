<?php

namespace Core\Middleware;

use RuntimeException;

class Middleware
{
    public const array MAP = [
        'auth' => Auth::class,
        'guest' => Guest::class
    ];

    public static function resolve(?string $key): void
    {
        if (!$key) {
            return;
        }

        $middleware = static::MAP[$key] ?? false;

        if (!$middleware) {
            throw new RuntimeException("Middleware $key not found");
        }

        (new $middleware)->handle();
    }
}
