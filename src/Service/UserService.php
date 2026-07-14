<?php

namespace App\Service;

use App\Repository\UserRepository;
use App\Validator\UserValidator;

class UserService
{
    private UserRepository $repository;

    public function __construct()
    {
        $this->repository = new UserRepository();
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
        UserValidator::validate($data);

        if ($this->repository->findByEmail($data['email'])) {
            return [
                'success' => false,
                'message' => 'E-mail já cadastrado.'
            ];
        }

        $data['password'] = password_hash(
            $data['password'],
            PASSWORD_DEFAULT
        );

        $this->repository->create($data);

        return [
            'success' => true,
            'message' => 'Usuário criado com sucesso.'
        ];
    }

    public function update(int $id, array $data): array
    {
        $user = $this->repository->getById($id);

        if (!$user) {
            return [
                'success' => false,
                'message' => 'Usuário não encontrado.'
            ];
        }

        UserValidator::validate($data);

        if ($this->repository->findByEmail($data['email'])) {

            if ($user['email'] !== $data['email']) {
                return [
                    'success' => false,
                    'message' => 'E-mail já cadastrado.'
                ];
            }

        }

        $data['password'] = password_hash(
            $data['password'],
            PASSWORD_DEFAULT
        );

        $this->repository->update($id, $data);

        return [
            'success' => true,
            'message' => 'Usuário atualizado com sucesso.'
        ];
    }

    public function delete(int $id): array
    {
        if (!$this->repository->getById($id)) {
            return [
                'success' => false,
                'message' => 'Usuário não encontrado.'
            ];
        }

        $this->repository->delete($id);

        return [
            'success' => true,
            'message' => 'Usuário removido com sucesso.'
        ];
    }
}