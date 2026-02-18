<?php

namespace Core;

use RuntimeException;

class Container
{
    protected array $bindings = [];

    public function bind($key, $resolver): void
    {
        $this->bindings[$key] = $resolver;
    }

    public function resolve($key): mixed
    {
        if (!array_key_exists($key, $this->bindings)) {
            throw new RuntimeException('No binding defined for key ' . $key);
        }

        $resolver = $this->bindings[$key];
        return call_user_func($resolver);
    }
}
