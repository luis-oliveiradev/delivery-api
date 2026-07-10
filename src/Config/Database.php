<?php

namespace App\Config;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $connection = null;

    public static function getConnection(): PDO
    {
        if (self::$connection === null) {

            try {

                $host = Config::get('DB_HOST');
                $port = Config::get('DB_PORT');
                $dbname = Config::get('DB_NAME');
                $user = Config::get('DB_USER');
                $password = Config::get('DB_PASS', '');

                $dsn = sprintf(
                    'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
                    $host,
                    $port,
                    $dbname
                );

                self::$connection = new PDO(
                    $dsn,
                    $user,
                    $password,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false,
                    ]
                );

            } catch (PDOException $e) {

                throw new PDOException(
                    'Erro ao conectar ao banco de dados.',
                    (int)$e->getCode(),
                    $e
                );

            }
        }

        return self::$connection;
    }
}