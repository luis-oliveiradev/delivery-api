<?php

namespace App\Service;

use Firebase\JWT\JWT;

class AuthService
{
    private string $secret;

    public function __construct()
    {
        $config = require __DIR__ . '/../Config/jwt.php';
        $this->secret = $config['secret'];
    }

    public function login(array $data): ?string
    {
        if (
            !isset($data['email']) ||
            !isset($data['password'])
        ) {
            return null;
        }

        if (
            $data['email'] !== 'admin@test.com' ||
            $data['password'] !== '123'
        ) {
            return null;
        }

        $payload = [
            "iss" => "api",
            "iat" => time(),
            "exp" => time() + 3600,
            "user" => $data['email']
        ];

        return JWT::encode($payload, $this->secret, 'HS256');
    }
}   