<?php

namespace App\Controller;

use App\Util\ApiResponse;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class HealthController
{
    public function index(
        Request $request,
        Response $response
    ): Response {

        return ApiResponse::success(
            $response,
            "API funcionando corretamente.",
            [
                "status" => "UP",
                "service" => "Delivery API"
            ]
        );
    }
}