<?php

namespace App\Repository;

use App\Database\Connection;

class ClientRepository
{
    public function getAll(): array
    {
        $pdo = Connection::getConnection();

        return $pdo->query("SELECT * FROM client")->fetchAll();
    }

    public function getById(int $id): array|false
    {
        $pdo = Connection::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM client WHERE id = :id");

        $stmt->execute([':id' => $id]);

        return $stmt->fetch();
    }

    public function create(array $data): bool
    {
        $pdo = Connection::getConnection();

        $stmt = $pdo->prepare("
            INSERT INTO client (name, url, type, dbname)
            VALUES (:name, :url, :type, :dbname)
        ");

        return $stmt->execute([
            ':name' => $data['name'],
            ':url' => $data['url'],
            ':type' => $data['type'],
            ':dbname' => $data['dbname'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $pdo = Connection::getConnection();

        $stmt = $pdo->prepare("
            UPDATE client
            SET name = :name,
                url = :url,
                type = :type,
                dbname = :dbname
            WHERE id = :id
        ");

        $stmt->execute([
            ':id' => $id,
            ':name' => $data['name'],
            ':url' => $data['url'],
            ':type' => $data['type'],
            ':dbname' => $data['dbname'],
        ]);

        return $stmt->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        $pdo = Connection::getConnection();
        $stmt = $pdo->prepare("DELETE FROM client WHERE id = :id");

        $stmt->execute([':id' => $id]);

        return $stmt->rowCount() > 0;
    }
}
