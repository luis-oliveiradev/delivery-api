<?php

namespace App\Middleware;

use App\Config\Config;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Slim\Psr7\Response;

class JwtMiddleware
{
    private string $secret;

    public function __construct()
    {
        $this->secret = Config::get('JWT_SECRET');
    }

    public function __invoke(
        ServerRequestInterface $request,
        RequestHandlerInterface $handler
    ): ResponseInterface {

        $authHeader = $request->getHeaderLine('Authorization');

        if (empty($authHeader)) {
            return $this->error('Token não informado.');
        }

        if (!preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
            return $this->error('Formato do token inválido.');
        }

        $token = trim($matches[1]);

        try {

            JWT::decode(
                $token,
                new Key($this->secret, 'HS256')
            );

            return $handler->handle($request);

        } catch (\Throwable $e) {

            return $this->error('Token inválido ou expirado.');

        }
    }

    private function error(string $message): ResponseInterface
    {
        $response = new Response();

        $response->getBody()->write(json_encode([
            'success' => false,
            'message' => $message
        ]));

        return $response
            ->withStatus(401)
            ->withHeader('Content-Type', 'application/json');
    }
}