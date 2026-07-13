<?php

namespace App\Middleware;

use App\Config\Config;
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

            return ApiResponse::error(
                new Response(),
                $e->getMessage(),
                400
            );

        } catch (Throwable $e) {

            $debug = filter_var(
                Config::get('APP_DEBUG', false),
                FILTER_VALIDATE_BOOLEAN
            );

            return ApiResponse::error(
                new Response(),
                $debug
                    ? $e->getMessage()
                    : 'Erro interno do servidor.',
                500
            );
        }
    }
}