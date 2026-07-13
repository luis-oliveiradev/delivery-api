<?php

namespace App\Controller;

use App\Util\ApiResponse;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class HealthController
{
    public function welcome(
        ServerRequestInterface $request,
        ResponseInterface $response
    ): ResponseInterface {

        return ApiResponse::success(
            $response,
            "API funcionando corretamente 🚀",
            []
        );
    }
}