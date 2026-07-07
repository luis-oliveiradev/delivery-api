<?php

namespace App\Controller;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class WebService
{
    public function welcome(Request $request, Response $response)
    {
        $response->getBody()->write(json_encode([
            "success" => true,
            "message" => "API funcionando corretamente 🚀",
            "data" => []
        ]));

        return $response->withHeader('Content-Type', 'application/json');
    }
}