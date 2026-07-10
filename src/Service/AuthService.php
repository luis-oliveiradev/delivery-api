<?php

namespace App\Service;

use App\Config\Config;
use App\Repository\UserRepository;
use Firebase\JWT\JWT;

class AuthService
{
    private string $secret;
    private int $expiration;
    private UserRepository $userRepository;

    public function __construct()
    {
        $this->secret = Config::get('JWT_SECRET');
        $this->expiration = (int) Config::get('JWT_EXPIRATION', 3600);

        $this->userRepository = new UserRepository();
    }

    public function login(array $data): ?string
    {
        $email = $data['email'] ?? '';
        $password = $data['password'] ?? '';

        $user = $this->userRepository->findByEmail($email);

        if (!$user) {
            return null;
        }

        if (!password_verify($password, $user['password'])) {
            return null;
        }

        $payload = [
            'iss' => 'delivery-api',
            'iat' => time(),
            'exp' => time() + $this->expiration,
            'user' => [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email']
            ]
        ];

        return JWT::encode(
            $payload,
            $this->secret,
            'HS256'
        );
    }
}