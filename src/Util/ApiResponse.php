<?php

namespace App\Util;

use Psr\Http\Message\ResponseInterface as Response;

class ApiResponse
{
    public static function success(
        Response $response,
        string $message = "OK",
        $data = null,
        int $status = 200
    ): Response {

        $payload = [
            "success" => true,
            "message" => $message,
            "data" => $data
        ];

        $response->getBody()->write(
            json_encode(
                $payload,
                JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
            )
        );

        return $response
            ->withStatus($status)
            ->withHeader("Content-Type", "application/json");
    }

    public static function error(
        Response $response,
        string $message = "Erro",
        int $status = 400,
        $data = null
    ): Response {

        $payload = [
            "success" => false,
            "message" => $message,
            "data" => $data
        ];

        $response->getBody()->write(
            json_encode(
                $payload,
                JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
            )
        );

        return $response
            ->withStatus($status)
            ->withHeader("Content-Type", "application/json");
    }
}