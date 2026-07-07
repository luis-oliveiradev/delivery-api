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

                self::$connection = new PDO(
                    "mysql:host=localhost;dbname=delivery_api;charset=utf8",
                    "root",
                    ""
                );

                self::$connection->setAttribute(
                    PDO::ATTR_ERRMODE,
                    PDO::ERRMODE_EXCEPTION
                );

                self::$connection->setAttribute(
                    PDO::ATTR_DEFAULT_FETCH_MODE,
                    PDO::FETCH_ASSOC
                );

            } catch (PDOException $e) {

                die(
                    "Erro ao conectar: "
                    . $e->getMessage()
                );

            }

        }

        return self::$connection;
    }
}