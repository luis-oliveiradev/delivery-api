<?php

namespace App\Validator;

class UserValidator
{
    public static function validate(array $data): array
    {
        $errors = [];

        if (empty($data['name'])) {
            $errors[] = 'O nome é obrigatório.';
        }

        if (empty($data['email'])) {
            $errors[] = 'O e-mail é obrigatório.';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'E-mail inválido.';
        }

        if (empty($data['password'])) {
            $errors[] = 'A senha é obrigatória.';
        } elseif (strlen($data['password']) < 6) {
            $errors[] = 'A senha deve possuir pelo menos 6 caracteres.';
        }

        return $errors;
    }
}