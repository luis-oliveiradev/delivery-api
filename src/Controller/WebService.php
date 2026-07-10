<?php

namespace App\Controller;

use App\Util\ApiResponse;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class WebService
{
    public function welcome(Request $request, Response $response, array $args = []): Response
    {
        return ApiResponse::success($response, "API funcionando corretamente.", []);
    }
}
