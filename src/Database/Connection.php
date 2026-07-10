<?php

namespace App\Database;

use App\Config\Database;
use PDO;

class Connection
{
    public static function getConnection(): PDO
    {
        return Database::getConnection();
    }
}
