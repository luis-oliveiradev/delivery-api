<?php

namespace App\Database;

use PDO;

class Connection
{
    public static function getConnection(): PDO
    {
        return new PDO(
            "mysql:host=localhost;dbname=delivery_api;charset=utf8",
            "root",
            "84704003",
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );
    }
}