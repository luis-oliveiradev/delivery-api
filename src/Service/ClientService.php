<?php

namespace App\Service;

use Exception;
use App\Repository\ClientRepository;
use App\Validator\ClientValidator;

class ClientService
{
    private ClientRepository $repository;

    public function __construct()
    {
        $this->repository = new ClientRepository();
    }

    public function getAll()
    {
        return $this->repository->getAll();
    }

    public function getById(int $id)
    {
        return $this->repository->getById($id);
    }

    public function create(array $data)
    {
        // 🔥 VALIDAÇÃO CENTRALIZADA
        ClientValidator::validate($data);

        return $this->repository->create($data);
    }

    public function update(int $id, array $data)
    {
        // 🔥 VALIDAÇÃO CENTRALIZADA
        ClientValidator::validate($data);

        return $this->repository->update($id, $data);
    }

    public function delete(int $id)
    {
        return $this->repository->delete($id);
    }
}