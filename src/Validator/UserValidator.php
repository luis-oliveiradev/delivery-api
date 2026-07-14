<?php

namespace App\Validator;

use InvalidArgumentException;

class UserValidator
{
    public static function validate(array $data): void
    {
        $errors = [];

        if (empty(trim((string) ($data['name'] ?? '')))) {
            $errors[] = 'O nome é obrigatório.';
        }

        if (empty(trim((string) ($data['email'] ?? '')))) {
            $errors[] = 'O e-mail é obrigatório.';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'E-mail inválido.';
        }

        if (empty(trim((string) ($data['password'] ?? '')))) {
            $errors[] = 'A senha é obrigatória.';
        } elseif (strlen($data['password']) < 6) {
            $errors[] = 'A senha deve possuir pelo menos 6 caracteres.';
        }

        if (!empty($errors)) {
            throw new InvalidArgumentException(
                implode(', ', $errors)
            );
        }
    }
}