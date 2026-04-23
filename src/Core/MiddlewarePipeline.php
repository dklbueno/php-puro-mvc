<?php 

namespace App\Core;

class MiddlewarePipeline
{
    private array $middlewares;

    public function __construct(array $middlewares)
    {
        $this->middlewares = $middlewares;
    }

    public function handle($request, $core)
    {
        $pipeline = array_reduce(
            array_reverse($this->middlewares),
            fn($next, $middleware) => fn($req) => $middleware->handle($req, $next),
            $core
        );

        return $pipeline($request);
    }
}