<?php

namespace App\Controller;

use App\Service\ClientService;
use App\Util\ApiResponse;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class ClientController
{
    private ClientService $service;

    public function __construct()
    {
        $this->service = new ClientService();
    }

    public function getAll(Request $request, Response $response)
    {
        return ApiResponse::success($response, $this->service->getAll());
    }

    public function getById(Request $request, Response $response, array $args)
    {
        $data = $this->service->getById((int)$args['id']);

        if (!$data) {
            return ApiResponse::error($response, "Não encontrado", 404);
        }

        return ApiResponse::success($response, $data);
    }

    public function create(Request $request, Response $response)
    {
        $data = json_decode(file_get_contents("php://input"), true);

        $this->service->create($data);

        return ApiResponse::success($response, null, "Criado", 201);
    }

    public function update(Request $request, Response $response, array $args)
    {
        $data = json_decode(file_get_contents("php://input"), true);

        $this->service->update((int)$args['id'], $data);

        return ApiResponse::success($response, null, "Atualizado");
    }

    public function delete(Request $request, Response $response, array $args)
    {
        $this->service->delete((int)$args['id']);

        return ApiResponse::success($response, null, "Deletado");
    }
}