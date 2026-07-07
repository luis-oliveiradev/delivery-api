<?php

namespace App\Repository;

use App\Database\Connection;

class ClientRepository
{
    public function getAll()
    {
        $pdo = Connection::getConnection();
        return $pdo->query("SELECT * FROM client")->fetchAll();
    }

    public function getById(int $id)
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
            ':dbname' => $data['dbname']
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

        return $stmt->execute([
            ':id' => $id,
            ':name' => $data['name'],
            ':url' => $data['url'],
            ':type' => $data['type'],
            ':dbname' => $data['dbname']
        ]);
    }
}