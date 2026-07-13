<?php

namespace App\Controller;

use App\Service\UserService;
use App\Util\ApiResponse;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class UserController
{
    private UserService $service;

    public function __construct()
    {
        $this->service = new UserService();
    }

    public function getAll(
        ServerRequestInterface $request,
        ResponseInterface $response
    ): ResponseInterface {

        return ApiResponse::success(
            $response,
            "Usuários listados com sucesso.",
            $this->service->getAll()
        );
    }

    public function getById(
        ServerRequestInterface $request,
        ResponseInterface $response,
        array $args
    ): ResponseInterface {

        $user = $this->service->getById((int)$args['id']);

        if (!$user) {
            return ApiResponse::error(
                $response,
                "Usuário não encontrado.",
                404
            );
        }

        return ApiResponse::success(
            $response,
            "Usuário encontrado.",
            $user
        );
    }

    public function create(
        ServerRequestInterface $request,
        ResponseInterface $response
    ): ResponseInterface {

        $data = $request->getParsedBody();

        $result = $this->service->create($data);

        if (!$result['success']) {
            return ApiResponse::error(
                $response,
                $result['message'],
                400
            );
        }

        return ApiResponse::success(
            $response,
            $result['message'],
            [],
            201
        );
    }

    public function update(
        ServerRequestInterface $request,
        ResponseInterface $response,
        array $args
    ): ResponseInterface {

        $data = $request->getParsedBody();

        $result = $this->service->update(
            (int)$args['id'],
            $data
        );

        if (!$result['success']) {
            return ApiResponse::error(
                $response,
                $result['message'],
                404
            );
        }

        return ApiResponse::success(
            $response,
            $result['message']
        );
    }

    public function delete(
        ServerRequestInterface $request,
        ResponseInterface $response,
        array $args
    ): ResponseInterface {

        $result = $this->service->delete(
            (int)$args['id']
        );

        if (!$result['success']) {
            return ApiResponse::error(
                $response,
                $result['message'],
                404
            );
        }

        return ApiResponse::success(
            $response,
            $result['message']
        );
    }
}