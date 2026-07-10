<?php

namespace App\Validator;

use InvalidArgumentException;

class ClientValidator
{
    public static function validate(array $data): void
    {
        $errors = [];

        if (empty(trim((string)($data['name'] ?? '')))) {
            $errors[] = "Name e obrigatorio";
        }

        if (empty(trim((string)($data['url'] ?? '')))) {
            $errors[] = "URL e obrigatoria";
        } elseif (!filter_var($data['url'], FILTER_VALIDATE_URL)) {
            $errors[] = "URL invalida";
        }

        if (empty(trim((string)($data['type'] ?? '')))) {
            $errors[] = "Type e obrigatorio";
        }

        if (empty(trim((string)($data['dbname'] ?? '')))) {
            $errors[] = "DBName e obrigatorio";
        }

        if (!empty($errors)) {
            throw new InvalidArgumentException(implode(", ", $errors));
        }
    }
}
