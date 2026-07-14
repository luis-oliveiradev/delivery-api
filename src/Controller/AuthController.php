<?php

namespace App\Controller;

use App\Service\AuthService;
use App\Util\ApiResponse;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class AuthController
{
    private AuthService $service;

    public function __construct()
    {
        $this->service = new AuthService();
    }

    public function login(Request $request, Response $response): Response
    {
        $data = $request->getParsedBody();

        if ($data === null) {
            $contents = (string) $request->getBody();
            $data = $contents === '' ? [] : json_decode($contents, true);
        }

        if (!is_array($data)) {
            return ApiResponse::error(
                $response,
                "JSON inválido.",
                400
            );
        }

        $token = $this->service->login($data);

        if (!$token) {
            return ApiResponse::error(
                $response,
                "Credenciais inválidas.",
                401
            );
        }

        return ApiResponse::success(
            $response,
            "Login realizado com sucesso.",
            [
                "token" => $token
            ]
        );
    }
}