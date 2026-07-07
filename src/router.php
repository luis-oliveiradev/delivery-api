<?php

use App\Middleware\JwtMiddleware;

return function ($app) {

    $routesPath = __DIR__ . '/routes.json';

    if (!file_exists($routesPath)) {
        throw new Exception("Arquivo routes.json não encontrado.");
    }

    $routes = json_decode(
        file_get_contents($routesPath),
        true
    );

    if (!is_array($routes)) {
        throw new Exception("Arquivo routes.json inválido.");
    }

    foreach ($routes as $route) {

        $method = strtolower($route['type']);
        $uri = $route['name'];

        $controllerClass = $route['controller'];
        $action = $route['method'];

        $routeDefinition = $app->$method(
            $uri,
            function ($request, $response, $args)
            use ($controllerClass, $action) {

                if (!class_exists($controllerClass)) {
                    throw new Exception(
                        "Controller não encontrado: {$controllerClass}"
                    );
                }

                $controller = new $controllerClass();

                if (!method_exists($controller, $action)) {
                    throw new Exception(
                        "Método {$action} não encontrado em {$controllerClass}"
                    );
                }

                return $controller->$action(
                    $request,
                    $response,
                    $args
                );
            }
        );

        // Rotas públicas
        if (
            $uri === "/login" ||
            $uri === "/welcome"
        ) {
            continue;
        }

        // JWT nas demais rotas
        $routeDefinition->add(new JwtMiddleware());
    }
};