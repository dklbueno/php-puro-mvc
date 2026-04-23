<?php

namespace App\Middlewares;

class JsonMiddleware
{
    public function handle($request, $next)
    {
        header('Content-Type: application/json');
        return $next($request);
    }
}