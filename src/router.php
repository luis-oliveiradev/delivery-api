<?php

use App\Middleware\JwtMiddleware;

return function ($app) {

    $routesPath = __DIR__ . '/routes.json';

    if (!file_exists($routesPath)) {
        throw new Exception("Arquivo routes.json nao encontrado.");
    }

    $routes = json_decode(
        file_get_contents($routesPath),
        true
    );

    if (!is_array($routes) || json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception("Arquivo routes.json invalido.");
    }

    foreach ($routes as $route) {
        $method = strtolower($route['type']);
        $uri = $route['name'];
        $controllerClass = $route['controller'];
        $action = $route['method'];

        if (!method_exists($app, $method)) {
            throw new Exception("Metodo HTTP invalido: {$method}");
        }

        $routeDefinition = $app->$method(
            $uri,
            function ($request, $response, $args) use ($controllerClass, $action) {
                if (!class_exists($controllerClass)) {
                    throw new Exception("Controller nao encontrado: {$controllerClass}");
                }

                $controller = new $controllerClass();

                if (!method_exists($controller, $action)) {
                    throw new Exception("Metodo {$action} nao encontrado em {$controllerClass}");
                }

                return $controller->$action($request, $response, $args);
            }
        );

        if ($uri === "/login" || $uri === "/welcome") {
            continue;
        }

        $routeDefinition->add(new JwtMiddleware());
    }
};
