<?php

namespace App\Middleware;

use App\Util\ApiResponse;
use InvalidArgumentException;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Slim\Psr7\Response;
use Throwable;

class ErrorMiddleware
{
    public function __invoke(
        ServerRequestInterface $request,
        RequestHandlerInterface $handler
    ): ResponseInterface {
        try {
            return $handler->handle($request);
        } catch (InvalidArgumentException $e) {
            return ApiResponse::error(new Response(), $e->getMessage(), 400);
        } catch (Throwable $e) {
            return ApiResponse::error(new Response(), $e->getMessage(), 500);
        }
    }
}
