<?php

namespace App\Controller;

use App\Service\ClientService;
use App\Util\ApiResponse;
use InvalidArgumentException;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class ClientController
{
    private ClientService $service;

    public function __construct()
    {
        $this->service = new ClientService();
    }

    public function getAll(Request $request, Response $response): Response
    {
        return ApiResponse::success(
            $response,
            "Clientes listados com sucesso.",
            $this->service->getAll()
        );
    }

    public function getById(Request $request, Response $response, array $args): Response
    {
        $data = $this->service->getById((int)$args['id']);

        if (!$data) {
            return ApiResponse::error($response, "Cliente nao encontrado.", 404);
        }

        return ApiResponse::success(
            $response,
            "Cliente encontrado com sucesso.",
            $data
        );
    }

    public function create(Request $request, Response $response): Response
    {
        try {
            $data = $this->getJsonBody($request);
            $this->service->create($data);
        } catch (InvalidArgumentException $e) {
            return ApiResponse::error($response, $e->getMessage(), 400);
        }

        return ApiResponse::success($response, "Cliente criado com sucesso.", null, 201);
    }

    public function update(Request $request, Response $response, array $args): Response
    {
        try {
            $data = $this->getJsonBody($request);
        } catch (InvalidArgumentException $e) {
            return ApiResponse::error($response, $e->getMessage(), 400);
        }

        try {
            $updated = $this->service->update((int)$args['id'], $data);
        } catch (InvalidArgumentException $e) {
            return ApiResponse::error($response, $e->getMessage(), 400);
        }

        if (!$updated) {
            return ApiResponse::error($response, "Cliente nao encontrado.", 404);
        }

        return ApiResponse::success($response, "Cliente atualizado com sucesso.");
    }

    public function delete(Request $request, Response $response, array $args): Response
    {
        if (!$this->service->delete((int)$args['id'])) {
            return ApiResponse::error($response, "Cliente nao encontrado.", 404);
        }

        return ApiResponse::success($response, "Cliente deletado com sucesso.");
    }

    private function getJsonBody(Request $request): array
    {
        $data = $request->getParsedBody();

        if ($data === null) {
            $contents = (string)$request->getBody();
            $data = $contents === '' ? [] : json_decode($contents, true);
        }

        if (!is_array($data)) {
            throw new InvalidArgumentException("JSON invalido.");
        }

        return $data;
    }
}
