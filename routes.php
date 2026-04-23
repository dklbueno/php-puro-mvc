<?php

use FastRoute\RouteCollector;

return FastRoute\simpleDispatcher(function (RouteCollector $r) {
    $r->addRoute('GET', '/users', ['UserController', 'index']);
    $r->addRoute('POST', '/users', ['UserController', 'store']);
});