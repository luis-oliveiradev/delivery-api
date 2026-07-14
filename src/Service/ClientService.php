<?php

namespace App\Service;

use App\Repository\ClientRepository;
use App\Validator\ClientValidator;

class ClientService
{
    private ClientRepository $repository;

    public function __construct()
    {
        $this->repository = new ClientRepository();
    }

    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function getById(int $id): ?array
    {
        return $this->repository->getById($id);
    }

    public function create(array $data): array
    {
        ClientValidator::validate($data);

        $this->repository->create($data);

        return [
            'success' => true,
            'message' => 'Cliente criado com sucesso.'
        ];
    }

    public function update(int $id, array $data): array
    {
        $client = $this->repository->getById($id);

        if (!$client) {
            return [
                'success' => false,
                'message' => 'Cliente não encontrado.'
            ];
        }

        ClientValidator::validate($data);

        $this->repository->update($id, $data);

        return [
            'success' => true,
            'message' => 'Cliente atualizado com sucesso.'
        ];
    }

    public function delete(int $id): array
    {
        $client = $this->repository->getById($id);

        if (!$client) {
            return [
                'success' => false,
                'message' => 'Cliente não encontrado.'
            ];
        }

        $this->repository->delete($id);

        return [
            'success' => true,
            'message' => 'Cliente removido com sucesso.'
        ];
    }
}