<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Core\Container;
use App\Core\MiddlewarePipeline;
use App\Database\Connection;
use App\Repositories\UserRepository;
use App\Services\UserService;
use App\Controllers\UserController;
use App\Middlewares\JsonMiddleware;

// Container
$container = new Container();
$container->set('db', fn() => (new Connection())->connect());
$container->set('UserRepository', fn($c) => new UserRepository($c->get('db')));
$container->set('UserService', fn($c) => new UserService($c->get('UserRepository')));
$container->set('UserController', fn($c) => new UserController($c->get('UserService')));

// Dispatcher
$dispatcher = require __DIR__ . '/../routes.php';

$httpMethod = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$routeInfo = $dispatcher->dispatch($httpMethod, $uri);

switch ($routeInfo[0]) {
    case FastRoute\Dispatcher::FOUND:
        [$controllerName, $method] = $routeInfo[1];

        $controller = $container->get($controllerName);

        $pipeline = new MiddlewarePipeline([
            new JsonMiddleware()
        ]);

        $pipeline->handle($_REQUEST, fn() => $controller->$method());
        break;

    default:
        http_response_code(404);
        echo json_encode(['error' => 'Not found']);
}