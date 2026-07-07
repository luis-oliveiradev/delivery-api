<?php

namespace App\Middleware;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Slim\Psr7\Response;

class JwtMiddleware
{
    private string $secret;

    public function __construct()
    {
        $config = require __DIR__ . '/../Config/jwt.php';
        $this->secret = $config['secret'];
    }

    public function __invoke($request, $handler)
    {
        $authHeader = $request->getHeaderLine('Authorization');

        if (!$authHeader) {
            return $this->error("Token não informado.");
        }

        $token = str_replace('Bearer ', '', $authHeader);

        try {
            JWT::decode($token, new Key($this->secret, 'HS256'));

            return $handler->handle($request);

        } catch (\Exception $e) {
            return $this->error("Token inválido ou expirado.");
        }
    }

    private function error($msg)
    {
        $response = new Response();

        $response->getBody()->write(json_encode([
            "success" => false,
            "message" => $msg
        ]));

        return $response
            ->withStatus(401)
            ->withHeader('Content-Type', 'application/json');
    }
}