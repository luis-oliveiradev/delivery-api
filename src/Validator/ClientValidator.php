<?php

namespace App\Validator;

use Exception;

class ClientValidator
{
    public static function validate(array $data): void
    {
        $errors = [];

        if (empty($data['name'])) {
            $errors[] = "Name é obrigatório";
        }

        if (empty($data['url'])) {
            $errors[] = "URL é obrigatória";
        }

        if (empty($data['type'])) {
            $errors[] = "Type é obrigatório";
        }

        if (empty($data['dbname'])) {
            $errors[] = "DBName é obrigatório";
        }

        if (!empty($errors)) {
            throw new Exception(implode(", ", $errors));
        }
    }
}