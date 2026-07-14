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
        $client = $this->service->getById((int) $args['id']);

        if (!$client) {
            return ApiResponse::error(
                $response,
                "Cliente não encontrado.",
                404
            );
        }

        return ApiResponse::success(
            $response,
            "Cliente encontrado com sucesso.",
            $client
        );
    }

    public function create(Request $request, Response $response): Response
    {
        try {
            $data = $this->getJsonBody($request);

            $result = $this->service->create($data);

            return ApiResponse::success(
                $response,
                $result['message'],
                [],
                201
            );
        } catch (InvalidArgumentException $e) {
            return ApiResponse::error(
                $response,
                $e->getMessage(),
                400
            );
        }
    }

    public function update(Request $request, Response $response, array $args): Response
    {
        try {
            $data = $this->getJsonBody($request);

            $result = $this->service->update(
                (int) $args['id'],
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

        } catch (InvalidArgumentException $e) {
            return ApiResponse::error(
                $response,
                $e->getMessage(),
                400
            );
        }
    }

    public function delete(Request $request, Response $response, array $args): Response
    {
        $result = $this->service->delete(
            (int) $args['id']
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

    private function getJsonBody(Request $request): array
    {
        $data = $request->getParsedBody();

        if ($data === null) {
            $contents = (string) $request->getBody();
            $data = $contents === ''
                ? []
                : json_decode($contents, true);
        }

        if (!is_array($data)) {
            throw new InvalidArgumentException(
                "JSON inválido."
            );
        }

        return $data;
    }
}