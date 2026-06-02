<?php

namespace App\Shared\Container;
use App\Infrastructure\Database\Database;
class Container
{
    private array $bindings = [];
    private array $instances = [];

    public function set(string $key, callable $resolver): void
    {
        $this->bindings[$key] = $resolver;
    }

    public function get(string $key)
    {
        if (isset($this->instances[$key])) {
            return $this->instances[$key];
        }

        if (!isset($this->bindings[$key])) {
            throw new \Exception("Service not found: $key");
        }

        $this->instances[$key] = $this->bindings[$key]($this);

        return $this->instances[$key];
    }
}