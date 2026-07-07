<?php

namespace App\Middleware;

use App\Util\ApiResponse;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Throwable;

class ErrorMiddleware
{
    public function __invoke(
        ServerRequestInterface $request,
        RequestHandlerInterface $handler
    ): ResponseInterface {

        try {
            return $handler->handle($request);

        } catch (Throwable $e) {

            $response = new \Slim\Psr7\Response();

            return ApiResponse::error(
                $response,
                $e->getMessage(),
                500
            );
        }
    }
}