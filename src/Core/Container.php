<?php

namespace App\Core;

class Container
{
    private array $bindings = [];

    public function set($key, $resolver)
    {
        $this->bindings[$key] = $resolver;
    }

    public function get($key)
    {
        return $this->bindings[$key]($this);
    }
}